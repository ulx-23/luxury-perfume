<?php

namespace App\Controllers;

use App\Models\CustomerAddressModel;
use App\Models\OrderModel;
use App\Services\CartService;
use App\Services\CodService;
use App\Services\InventoryService;
use App\Services\MidtransService;
use App\Services\OrderService;

class CheckoutController extends BaseController
{
    private CartService $cartService;
    private CodService $codService;
    private MidtransService $midtrans;
    private OrderService $orderService;

    public function __construct()
    {
        $this->cartService  = new CartService();
        $this->codService   = new CodService();
        $this->midtrans     = new MidtransService();
        $this->orderService = new OrderService();
    }

    public function index()
    {
        (new InventoryService())->releaseExpiredReservations();

        $user      = current_user();
        $addresses = (new CustomerAddressModel())
            ->where('user_id', (int) $user['id'])
            ->orderBy('is_default', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        $defaultAddr     = $addresses[0] ?? null;
        $initialProvince = $defaultAddr['province'] ?? null;
        $summary         = $this->cartService->getCartSummary($initialProvince);

        if (empty($summary['items'])) {
            return redirect()->to(base_url('cart'))->with('warning', 'Keranjang belanja Anda masih kosong.');
        }
        if ($summary['has_stock_issue']) {
            return redirect()->to(base_url('cart'))->with('error', 'Terdapat produk yang melebihi stok tersedia. Harap perbarui keranjang.');
        }

        $baseTotal = max(0, (float) $summary['subtotal'] - (float) $summary['coupon_discount'] + (float) $summary['shipping_cost']);
        $codCheck  = $this->codService->checkEligibility((string) ($summary['shipping_province'] ?? ''), $baseTotal);

        return view('storefront/checkout', [
            'metaTitle'       => 'Checkout Pesanan | ' . ($this->siteSettings['store_name'] ?? ''),
            'summary'         => $summary,
            'addresses'       => $addresses,
            'defaultAddress'  => $defaultAddr,
            'provinces'       => indonesia_provinces(),
            'midtransEnabled' => $this->midtrans->isEnabled(),
            'codEnabled'      => $this->codService->isEnabled(),
            'codCheck'        => $codCheck,
        ]);
    }

    /**
     * Live AJAX quote endpoint for dynamic shipping + COD eligibility + grand total calculation.
     */
    public function quote()
    {
        $province = trim((string) $this->request->getPost('province'));
        $method   = strtolower(trim((string) ($this->request->getPost('payment_method') ?: 'midtrans')));
        $tier     = strtolower(trim((string) ($this->request->getPost('shipping_tier') ?: 'reguler'))) === 'express' ? 'express' : 'reguler';

        $summary      = $this->cartService->getCartSummary($province);
        $regCost      = $this->cartService->calculateShippingCost($province, (float) $summary['subtotal'], (int) $summary['total_weight_grams'], 'reguler');
        $expCost      = $this->cartService->calculateShippingCost($province, (float) $summary['subtotal'], (int) $summary['total_weight_grams'], 'express');
        $shippingCost = $tier === 'express' ? $expCost : $regCost;

        $baseTotal    = max(0, (float) $summary['subtotal'] - (float) $summary['coupon_discount'] + $shippingCost);
        $codCheck     = $this->codService->checkEligibility($province, $baseTotal);

        $codFee     = ($method === 'cod' && $codCheck['eligible']) ? (float) $codCheck['fee'] : 0.0;
        $grandTotal = $baseTotal + $codFee;

        return $this->response->setJSON([
            'success'            => true,
            'shipping_cost'      => $shippingCost,
            'reguler_formatted'  => $province !== '' ? ($regCost > 0 ? format_rupiah($regCost) : 'GRATIS') : '-',
            'express_formatted'  => $province !== '' ? format_rupiah($expCost) : '-',
            'shipping_formatted' => $province !== '' ? ($shippingCost > 0 ? format_rupiah($shippingCost) : 'GRATIS') : 'Pilih provinsi',
            'cod_eligible'       => $codCheck['eligible'],
            'cod_reason'         => $codCheck['reason'],
            'cod_fee'            => $codFee,
            'cod_fee_formatted'  => format_rupiah($codFee),
            'grand_total'        => $grandTotal,
            'total_formatted'    => format_rupiah($grandTotal),
        ]);
    }

    public function process()
    {
        $user = current_user();

        $rules = [
            'recipient_name'  => 'required|min_length[3]|max_length[120]',
            'recipient_phone' => 'required|regex_match[/^[0-9+\-\s]{9,20}$/]',
            'recipient_email' => 'required|valid_email',
            'province'        => 'required|max_length[100]',
            'city'            => 'required|min_length[2]|max_length[100]',
            'district'        => 'required|min_length[2]|max_length[100]',
            'subdistrict'     => 'required|min_length[2]|max_length[100]',
            'postal_code'     => 'required|regex_match[/^[0-9]{5}$/]',
            'full_address'    => 'required|min_length[10]',
            'payment_method'  => 'required|in_list[midtrans,cod]',
        ];

        $messages = [
            'recipient_phone' => ['regex_match' => 'Format nomor telepon tidak valid (9-20 digit angka).'],
            'postal_code'     => ['regex_match' => 'Kode pos wajib terdiri dari 5 digit angka.'],
            'full_address'    => ['min_length' => 'Alamat lengkap minimal 10 karakter (sertakan nama jalan & nomor rumah).'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        // Save address if requested
        if ($this->request->getPost('save_address') === '1') {
            $addrModel = new CustomerAddressModel();
            $hasAddr   = $addrModel->where('user_id', (int) $user['id'])->countAllResults();
            $addrModel->insert([
                'user_id'        => (int) $user['id'],
                'label'          => 'Alamat Checkout',
                'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
                'phone'          => trim((string) $this->request->getPost('recipient_phone')),
                'province'       => trim((string) $this->request->getPost('province')),
                'city'           => trim((string) $this->request->getPost('city')),
                'district'       => trim((string) $this->request->getPost('district')),
                'subdistrict'    => trim((string) $this->request->getPost('subdistrict')),
                'postal_code'    => trim((string) $this->request->getPost('postal_code')),
                'full_address'   => trim((string) $this->request->getPost('full_address')),
                'is_default'     => $hasAddr === 0 ? 1 : 0,
            ]);
        }

        $res = $this->orderService->placeOrder((int) $user['id'], $this->request->getPost());
        if (! $res['success']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        if ($res['payment_method'] === 'midtrans') {
            return redirect()->to(base_url('checkout/pay/' . $res['order_number']))
                ->with('success', 'Pesanan ' . $res['order_number'] . ' berhasil dibuat. Silakan selesaikan pembayaran.');
        }

        return redirect()->to(base_url('account/orders/' . $res['order_number']))
            ->with('success', 'Pesanan COD ' . $res['order_number'] . ' berhasil dibuat dan sedang menunggu konfirmasi toko.');
    }

    public function pay(string $orderNumber)
    {
        (new InventoryService())->releaseExpiredReservations();

        $user  = current_user();
        $order = (new OrderModel())->getFullOrderByNumber($orderNumber);

        if (! $order || ((int) $order['user_id'] !== (int) $user['id'] && ! is_staff_user())) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($order['payment_method'] !== 'midtrans') {
            return redirect()->to(base_url('account/orders/' . $orderNumber));
        }

        return view('storefront/payment', [
            'metaTitle'       => 'Pembayaran Midtrans ' . $order['order_number'],
            'order'           => $order,
            'payment'         => $order['payment'] ?? null,
            'snapJsUrl'       => $this->midtrans->getSnapJsUrl(),
            'clientKey'       => $this->midtrans->getClientKey(),
            'hasLiveApiKeys'  => $this->midtrans->hasLiveApiKeys(),
            'isSandbox'       => ! $this->midtrans->isProduction(),
        ]);
    }

    /**
     * Server-side Midtrans Transaction Status Check (never trusts client browser redirect!).
     */
    public function checkStatus(string $orderNumber)
    {
        $user  = current_user();
        $order = (new OrderModel())->getFullOrderByNumber($orderNumber);
        if (! $order || ((int) $order['user_id'] !== (int) $user['id'] && ! is_staff_user())) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if ($this->midtrans->hasLiveApiKeys()) {
            $remote = $this->midtrans->fetchRemoteTransactionStatus($orderNumber);
            if ($remote && ! empty($remote['transaction_status'])) {
                $statusCode  = (string) ($remote['status_code'] ?? '200');
                $grossAmount = (string) ($remote['gross_amount'] ?? (int) round((float) $order['grand_total']));
                $remote['signature_key'] = $this->midtrans->generateSignature($orderNumber, $statusCode, $grossAmount);
                $this->midtrans->verifyAndProcessWebhook($remote, $this->request->getIPAddress());
            }
        }

        return redirect()->to(base_url('account/orders/' . $orderNumber))
            ->with('success', 'Status transaksi terbaru telah disinkronkan dari server.');
    }

    /**
     * Sandbox-only Simulator Action: constructs a valid signed Midtrans webhook payload on the server
     * and feeds it through the exact same SHA-512 Webhook Processor for end-to-end Sandbox verification!
     */
    public function simulateSandboxWebhook(string $orderNumber)
    {
        if ($this->midtrans->isProduction()) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Simulator hanya tersedia pada mode Sandbox.']);
        }

        $user  = current_user();
        $order = (new OrderModel())->getFullOrderByNumber($orderNumber);
        if (! $order || ((int) $order['user_id'] !== (int) $user['id'] && ! is_staff_user())) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
        }

        $simStatus   = strtolower(trim((string) ($this->request->getPost('transaction_status') ?: 'settlement')));
        $paymentType = trim((string) ($this->request->getPost('payment_type') ?: 'bca_va'));
        $tamperSig   = $this->request->getPost('tamper_signature') === '1';

        $statusCode = match ($simStatus) {
            'settlement', 'capture' => '200',
            'pending'               => '201',
            default                 => '202',
        };
        $grossAmount = number_format((float) $order['grand_total'], 2, '.', '');
        $signature   = $tamperSig
            ? hash('sha512', 'INVALID-TAMPERED-SIGNATURE')
            : $this->midtrans->generateSignature($orderNumber, $statusCode, $grossAmount);

        $txId = $order['payment']['transaction_id'] ?: ('MID-SBX-' . strtoupper(substr(md5($orderNumber), 0, 10)));

        $payload = [
            'transaction_time'   => date('Y-m-d H:i:s'),
            'transaction_status' => $simStatus,
            'transaction_id'     => $txId,
            'status_message'     => 'midtrans payment notification',
            'status_code'        => $statusCode,
            'signature_key'      => $signature,
            'payment_type'       => $paymentType,
            'order_id'           => $orderNumber,
            'gross_amount'       => $grossAmount,
            'fraud_status'       => 'accept',
            'settlement_time'    => $simStatus === 'settlement' ? date('Y-m-d H:i:s') : null,
            'va_numbers'         => str_ends_with($paymentType, '_va') ? [
                ['bank' => str_replace('_va', '', $paymentType), 'va_number' => '88010' . substr(preg_replace('/[^0-9]/', '', $order['recipient_phone']), -8)],
            ] : [],
            '_sandbox_simulated' => true,
        ];

        $result = $this->midtrans->verifyAndProcessWebhook($payload, $this->request->getIPAddress());

        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode($result['http_code'])->setJSON($result);
        }

        if ($result['success']) {
            $msg = ! empty($result['idempotent'])
                ? 'Notifikasi duplikat terdeteksi & diabaikan dengan aman (Idempotent Protection Aktif).'
                : ('Webhook Midtrans Sandbox (' . strtoupper($simStatus) . ') berhasil diverifikasi & diproses.');
            return redirect()->to(base_url('checkout/pay/' . $orderNumber))->with('success', $msg);
        }

        return redirect()->to(base_url('checkout/pay/' . $orderNumber))->with('error', $result['message']);
    }
}
