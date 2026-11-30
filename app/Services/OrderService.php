<?php

namespace App\Services;

use App\Models\CouponUsageModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\OrderStatusHistoryModel;
use App\Models\PaymentModel;
use App\Models\ShipmentModel;

class OrderService
{
    private OrderModel $orders;
    private OrderItemModel $orderItems;
    private OrderStatusHistoryModel $histories;
    private PaymentModel $payments;
    private ShipmentModel $shipments;
    private InventoryService $inventory;
    private CartService $cartService;
    private CodService $codService;
    private MidtransService $midtrans;
    private SettingService $settings;

    public function __construct()
    {
        $this->orders      = new OrderModel();
        $this->orderItems  = new OrderItemModel();
        $this->histories   = new OrderStatusHistoryModel();
        $this->payments    = new PaymentModel();
        $this->shipments   = new ShipmentModel();
        $this->inventory   = new InventoryService();
        $this->cartService = new CartService();
        $this->codService  = new CodService();
        $this->midtrans    = new MidtransService();
        $this->settings    = new SettingService();
    }

    private function generateUniqueOrderNumber(): string
    {
        do {
            $candidate = 'LP-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $exists    = $this->orders->where('order_number', $candidate)->first();
        } while ($exists);

        return $candidate;
    }

    /**
     * Creates a new order atomically from customer's cart (FR-010, FR-012..FR-017, FR-018, FR-019, FR-029).
     */
    public function placeOrder(int $userId, array $checkoutData): array
    {
        $this->inventory->releaseExpiredReservations();

        $province = trim((string) ($checkoutData['province'] ?? ''));
        $summary  = $this->cartService->getCartSummary($province);

        if (empty($summary['items'])) {
            return ['success' => false, 'message' => 'Keranjang belanja Anda masih kosong.'];
        }
        if ($summary['has_stock_issue']) {
            return ['success' => false, 'message' => 'Terdapat produk di keranjang yang melebihi stok tersedia. Silakan sesuaikan jumlah terlebih dahulu.'];
        }

        $paymentMethod = strtolower(trim((string) ($checkoutData['payment_method'] ?? 'midtrans')));
        if (! in_array($paymentMethod, ['midtrans', 'cod'], true)) {
            return ['success' => false, 'message' => 'Metode pembayaran tidak valid.'];
        }

        $subtotal       = (float) $summary['subtotal'];
        $couponDiscount = (float) $summary['coupon_discount'];
        $shippingTier   = strtolower(trim((string) ($checkoutData['shipping_tier'] ?? 'reguler'))) === 'express' ? 'express' : 'reguler';
        $shippingLabel  = $shippingTier === 'express' ? 'Express Priority VIP (1-2 Hari)' : 'Reguler Berasuransi (2-4 Hari)';
        $shippingCost   = $this->cartService->calculateShippingCost($province, $subtotal, (int) $summary['total_weight_grams'], $shippingTier);
        $baseTotal      = max(0, $subtotal - $couponDiscount + $shippingCost);
        $codFee         = 0.0;

        if ($paymentMethod === 'midtrans') {
            if (! $this->midtrans->isEnabled()) {
                return ['success' => false, 'message' => 'Pembayaran Midtrans sedang dinonaktifkan.'];
            }
        } else {
            $codCheck = $this->codService->checkEligibility($province, $baseTotal);
            if (! $codCheck['eligible']) {
                return ['success' => false, 'message' => $codCheck['reason']];
            }
            $codFee = (float) $codCheck['fee'];
        }

        // Re-validate coupon right before creating transaction (PRD 3.6)
        $coupon = null;
        if (! empty($summary['coupon_code'])) {
            $couponValidation = $this->cartService->validateCoupon($summary['coupon_code'], $subtotal, $summary['items'], $userId);
            if (! $couponValidation['valid']) {
                return ['success' => false, 'message' => $couponValidation['message']];
            }
            $coupon         = $couponValidation['coupon'];
            $couponDiscount = (float) $couponValidation['discount_amount'];
        }

        $grandTotal   = max(0, $subtotal - $couponDiscount + $shippingCost + $codFee);
        $orderNumber  = $this->generateUniqueOrderNumber();
        $now          = date('Y-m-d H:i:s');
        $expiryHours  = max(1, (int) $this->settings->get('payment_expiry_hours', 24));
        $deadline     = date('Y-m-d H:i:s', strtotime("+{$expiryHours} hours"));
        $codHoldUntil = date('Y-m-d H:i:s', strtotime('+7 days'));

        $initialPaymentStatus = $paymentMethod === 'midtrans' ? 'pending' : 'unpaid';
        $initialOrderStatus   = $paymentMethod === 'midtrans' ? 'awaiting_payment' : 'awaiting_confirmation';

        $db = db_connect();
        $db->transBegin();

        try {
            $orderId = (int) $this->orders->insert([
                'order_number'           => $orderNumber,
                'user_id'                => $userId,
                'coupon_id'              => $coupon['id'] ?? null,
                'coupon_code'            => $coupon['code'] ?? null,
                'recipient_name'         => trim($checkoutData['recipient_name']),
                'recipient_phone'        => trim($checkoutData['recipient_phone']),
                'recipient_email'        => trim($checkoutData['recipient_email']),
                'province'               => $province,
                'city'                   => trim($checkoutData['city']),
                'district'               => trim($checkoutData['district']),
                'subdistrict'            => trim($checkoutData['subdistrict']),
                'postal_code'            => trim($checkoutData['postal_code']),
                'full_address'           => trim($checkoutData['full_address']),
                'order_notes'            => trim((string) ($checkoutData['order_notes'] ?? '')),
                'subtotal'               => $subtotal,
                'product_discount_total' => (float) $summary['product_discount_total'],
                'coupon_discount'        => $couponDiscount,
                'shipping_cost'          => $shippingCost,
                'shipping_service'       => $shippingLabel,
                'cod_fee'                => $codFee,
                'grand_total'            => $grandTotal,
                'payment_method'         => $paymentMethod,
                'payment_status'         => $initialPaymentStatus,
                'order_status'           => $initialOrderStatus,
                'payment_deadline'       => $paymentMethod === 'midtrans' ? $deadline : null,
            ]);

            $savedItems = [];
            foreach ($summary['items'] as $item) {
                $this->inventory->reserveForOrderItem(
                    $orderId,
                    $orderNumber,
                    (int) $item['product_id'],
                    $item['product_variant_id'] ? (int) $item['product_variant_id'] : null,
                    (int) $item['quantity'],
                    $paymentMethod === 'midtrans' ? $deadline : $codHoldUntil,
                    $userId
                );

                $itemRow = [
                    'order_id'           => $orderId,
                    'product_id'         => (int) $item['product_id'],
                    'product_variant_id' => $item['product_variant_id'] ? (int) $item['product_variant_id'] : null,
                    'product_name'       => $item['product_name'],
                    'brand_name'         => $item['brand_name'],
                    'variant_name'       => $item['variant_name'],
                    'sku'                => $item['sku'],
                    'volume_ml'          => (int) $item['volume_ml'],
                    'weight_grams'       => (int) $item['weight_grams'],
                    'original_price'     => (float) $item['original_price'],
                    'unit_price'         => (float) $item['unit_price'],
                    'quantity'           => (int) $item['quantity'],
                    'subtotal'           => (float) $item['line_total'],
                    'product_image'      => $item['image'],
                    'is_reviewed'        => 0,
                ];
                $this->orderItems->insert($itemRow);
                $savedItems[] = $itemRow;
            }

            if ($coupon) {
                (new CouponUsageModel())->insert([
                    'coupon_id'       => (int) $coupon['id'],
                    'user_id'         => $userId,
                    'order_id'        => $orderId,
                    'discount_amount' => $couponDiscount,
                    'used_at'         => $now,
                ]);
                $db->query('UPDATE coupons SET used_count = used_count + 1 WHERE id = ?', [(int) $coupon['id']]);
            }

            $this->shipments->insert([
                'order_id'           => $orderId,
                'courier_name'       => $shippingTier === 'express' ? 'L\'ESSENCE Priority Express' : 'Luxury Express Insured',
                'service_name'       => $shippingCost == 0 ? 'Complimentary Insured Delivery' : $shippingLabel,
                'shipping_cost'      => $shippingCost,
                'weight_total_grams' => (int) $summary['total_weight_grams'],
                'status'             => 'pending',
            ]);

            $paymentId = (int) $this->payments->insert([
                'order_id'          => $orderId,
                'payment_method'    => $paymentMethod,
                'gateway'           => $paymentMethod === 'midtrans' ? 'midtrans_snap' : 'cod',
                'midtrans_order_id' => $paymentMethod === 'midtrans' ? $orderNumber : null,
                'gross_amount'      => $grandTotal,
                'status'            => $initialPaymentStatus,
                'expired_at'        => $paymentMethod === 'midtrans' ? $deadline : null,
            ]);

            $this->histories->insert([
                'order_id'       => $orderId,
                'status'         => $initialOrderStatus,
                'payment_status' => $initialPaymentStatus,
                'title'          => $paymentMethod === 'midtrans'
                    ? 'Pesanan Dibuat – Menunggu Pembayaran Midtrans'
                    : 'Pesanan COD Dibuat – Menunggu Konfirmasi Admin',
                'notes'          => 'Total tagihan: ' . format_rupiah($grandTotal),
                'changed_by'     => $userId,
                'actor_role'     => 'customer',
                'created_at'     => $now,
            ]);

            $orderRecord = $this->orders->find($orderId);

            if ($paymentMethod === 'midtrans') {
                $snapRes = $this->midtrans->createSnapTransaction($orderRecord, $savedItems);
                if (! $snapRes['success']) {
                    throw new \RuntimeException($snapRes['message'] ?? 'Gagal membuat sesi pembayaran Midtrans.');
                }
                $this->payments->update($paymentId, [
                    'snap_token'        => $snapRes['snap_token'],
                    'snap_redirect_url' => $snapRes['redirect_url'],
                    'raw_response'      => $snapRes['raw_response'],
                ]);
            }

            $this->cartService->clearCart();

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }

        AuditService::log('create_order', 'orders', 'Pesanan baru dibuat: ' . $orderNumber . ' (' . strtoupper($paymentMethod) . ')', 'order', $orderId);
        AuditService::notifyUser(
            $userId,
            'order',
            'Pesanan ' . $orderNumber . ' Berhasil Dibuat',
            $paymentMethod === 'midtrans'
                ? 'Silakan selesaikan pembayaran sebelum ' . date('d M Y H:i', strtotime($deadline)) . ' WIB.'
                : 'Pesanan COD Anda sedang menunggu konfirmasi tim kami.',
            '/account/orders/' . $orderNumber
        );

        return [
            'success'        => true,
            'order_id'       => $orderId,
            'order_number'   => $orderNumber,
            'payment_method' => $paymentMethod,
        ];
    }

    /**
     * Updates order workflow stage from Admin / Staff (PRD 3.3).
     */
    public function updateOrderStage(int $orderId, string $newStage, array $extra = []): array
    {
        $order = $this->orders->getFullOrder($orderId);
        if (! $order) {
            return ['success' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }
        if ($order['order_status'] === 'cancelled') {
            return ['success' => false, 'message' => 'Pesanan yang telah dibatalkan tidak dapat diubah lagi.'];
        }

        $now   = date('Y-m-d H:i:s');
        $actor = current_user();
        $notes = trim((string) ($extra['notes'] ?? ''));
        $db    = db_connect();
        $db->transStart();

        $orderUpdate = ['order_status' => $newStage];
        $title       = 'Status Pesanan Diperbarui: ' . order_status_label($newStage);

        if ($newStage === 'processing') {
            $title = 'Pesanan Dikonfirmasi & Sedang Diproses';
            if ($order['payment_method'] === 'cod') {
                // Commit reservation so stock stays permanently allocated to this COD order
                $this->inventory->commitOrderReservation($orderId);
            }
        } elseif ($newStage === 'packed') {
            $title = 'Pesanan Telah Dikemas dengan Pelindung Ekstra';
            if ($order['shipment']) {
                $this->shipments->update((int) $order['shipment']['id'], ['status' => 'packed', 'updated_by' => $actor['id'] ?? null]);
            }
        } elseif ($newStage === 'shipped') {
            $resi    = trim((string) ($extra['tracking_number'] ?? ''));
            $courier = trim((string) ($extra['courier_name'] ?? ($order['shipment']['courier_name'] ?? 'Luxury Express')));
            if ($resi === '' && empty($order['shipment']['tracking_number'])) {
                $db->transRollback();
                return ['success' => false, 'message' => 'Nomor resi wajib diisi saat mengubah status menjadi Dikirim.'];
            }
            $finalResi = $resi !== '' ? $resi : $order['shipment']['tracking_number'];
            $title     = 'Pesanan Dikirim (Resi: ' . $finalResi . ')';
            if ($order['shipment']) {
                $this->shipments->update((int) $order['shipment']['id'], [
                    'courier_name'    => $courier,
                    'tracking_number' => $finalResi,
                    'status'          => 'shipped',
                    'shipped_at'      => $order['shipment']['shipped_at'] ?: $now,
                    'shipping_notes'  => $notes ?: ($order['shipment']['shipping_notes'] ?? null),
                    'updated_by'      => $actor['id'] ?? null,
                ]);
            }
        } elseif ($newStage === 'in_transit') {
            $title = 'Paket Sedang Dalam Perjalanan Kurir';
            if ($order['shipment']) {
                $this->shipments->update((int) $order['shipment']['id'], ['status' => 'in_transit', 'updated_by' => $actor['id'] ?? null]);
            }
        } elseif ($newStage === 'delivered') {
            $title      = 'Paket Telah Diterima di Alamat Tujuan';
            $receivedBy = trim((string) ($extra['received_by'] ?? $order['recipient_name']));
            if ($order['shipment']) {
                $this->shipments->update((int) $order['shipment']['id'], [
                    'status'       => 'delivered',
                    'delivered_at' => $now,
                    'received_by'  => $receivedBy,
                    'updated_by'   => $actor['id'] ?? null,
                ]);
            }
        } elseif ($newStage === 'completed') {
            if ($order['payment_method'] === 'cod' && $order['payment_status'] !== 'paid') {
                $db->transRollback();
                return ['success' => false, 'message' => 'Untuk pesanan COD, harap konfirmasi penerimaan uang pembayaran COD terlebih dahulu sebelum menyelesaikan pesanan.'];
            }
            $title                       = 'Pesanan Selesai';
            $orderUpdate['completed_at'] = $now;
            $this->inventory->commitOrderReservation($orderId);
        }

        $this->orders->update($orderId, $orderUpdate);

        $this->histories->insert([
            'order_id'       => $orderId,
            'status'         => $newStage,
            'payment_status' => $order['payment_status'],
            'title'          => $title,
            'notes'          => $notes ?: null,
            'changed_by'     => $actor['id'] ?? null,
            'actor_role'     => $actor['role_name'] ?? 'admin',
            'created_at'     => $now,
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return ['success' => false, 'message' => 'Gagal memperbarui status pesanan.'];
        }

        AuditService::log('update_order_status', 'orders', "Pesanan {$order['order_number']} -> {$newStage}", 'order', $orderId);
        AuditService::notifyUser(
            (int) $order['user_id'],
            'shipment',
            $title,
            'Status pesanan ' . $order['order_number'] . ' diperbarui menjadi ' . order_status_label($newStage) . '.',
            '/account/orders/' . $order['order_number']
        );

        return ['success' => true, 'message' => 'Status pesanan berhasil diperbarui.'];
    }

    /**
     * Confirms receipt of cash for a COD order (FR-025).
     */
    public function confirmCodPaymentCollection(int $orderId, string $codNotes = ''): array
    {
        $order = $this->orders->getFullOrder($orderId);
        if (! $order || $order['payment_method'] !== 'cod') {
            return ['success' => false, 'message' => 'Pesanan COD tidak ditemukan.'];
        }
        if ($order['payment_status'] === 'paid') {
            return ['success' => false, 'message' => 'Pembayaran COD sudah tercatat lunas sebelumnya.'];
        }

        $now   = date('Y-m-d H:i:s');
        $actor = current_user();
        $db    = db_connect();
        $db->transStart();

        $this->orders->update($orderId, ['payment_status' => 'paid']);

        if ($order['payment']) {
            $this->payments->update((int) $order['payment']['id'], [
                'status'           => 'paid',
                'transaction_id'   => 'COD-PAID-' . date('YmdHis'),
                'payment_type'     => 'cash_on_delivery',
                'paid_at'          => $now,
                'cod_collected_by' => $actor['id'] ?? null,
                'cod_collected_at' => $now,
                'cod_notes'        => $codNotes ?: 'Pembayaran tunai diterima saat paket diserahkan.',
            ]);
        }

        $this->inventory->commitOrderReservation($orderId);

        $this->histories->insert([
            'order_id'       => $orderId,
            'status'         => $order['order_status'],
            'payment_status' => 'paid',
            'title'          => 'Pembayaran Tunai COD Diterima & Diverifikasi',
            'notes'          => $codNotes ?: ('Dikonfirmasi oleh ' . ($actor['full_name'] ?? 'Petugas')),
            'changed_by'     => $actor['id'] ?? null,
            'actor_role'     => $actor['role_name'] ?? 'admin',
            'created_at'     => $now,
        ]);

        $db->transComplete();

        AuditService::log('confirm_cod_payment', 'payments', 'Konfirmasi penerimaan uang COD untuk ' . $order['order_number'], 'order', $orderId);
        AuditService::notifyUser(
            (int) $order['user_id'],
            'payment',
            'Pembayaran COD Diterima (' . $order['order_number'] . ')',
            'Pembayaran COD sebesar ' . format_rupiah($order['grand_total']) . ' telah diterima. Terima kasih!',
            '/account/orders/' . $order['order_number']
        );

        return ['success' => true, 'message' => 'Penerimaan pembayaran COD berhasil dicatat sebagai Lunas.'];
    }

    /**
     * Cancels an order with reason and restores stock inside DB transaction (FR-030).
     */
    public function cancelOrder(int $orderId, string $reason, bool $isCustomerAction = false): array
    {
        $order = $this->orders->getFullOrder($orderId);
        if (! $order) {
            return ['success' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }
        if ($order['order_status'] === 'cancelled') {
            return ['success' => false, 'message' => 'Pesanan sudah dalam status dibatalkan.'];
        }
        if ($order['order_status'] === 'completed') {
            return ['success' => false, 'message' => 'Pesanan yang telah selesai tidak dapat dibatalkan.'];
        }
        if ($isCustomerAction && ! in_array($order['order_status'], ['awaiting_payment', 'awaiting_confirmation'], true)) {
            return ['success' => false, 'message' => 'Pesanan yang sudah diproses tidak dapat dibatalkan sendiri. Hubungi admin toko.'];
        }
        if (trim($reason) === '') {
            return ['success' => false, 'message' => 'Alasan pembatalan wajib diisi.'];
        }

        $now   = date('Y-m-d H:i:s');
        $actor = current_user();
        $db    = db_connect();
        $db->transStart();

        $newPaymentStatus = $order['payment_status'] === 'paid' ? 'refunded' : 'cancelled';

        $this->orders->update($orderId, [
            'order_status'   => 'cancelled',
            'payment_status' => $newPaymentStatus,
            'cancel_reason'  => trim($reason),
            'cancelled_by'   => $actor['id'] ?? null,
            'cancelled_at'   => $now,
        ]);

        if ($order['payment']) {
            $this->payments->update((int) $order['payment']['id'], [
                'status' => $newPaymentStatus,
            ]);
        }

        $this->inventory->releaseOrderStockInternal($orderId, 'released', 'Pembatalan pesanan: ' . trim($reason));

        $this->histories->insert([
            'order_id'       => $orderId,
            'status'         => 'cancelled',
            'payment_status' => $newPaymentStatus,
            'title'          => 'Pesanan Dibatalkan',
            'notes'          => 'Alasan: ' . trim($reason),
            'changed_by'     => $actor['id'] ?? null,
            'actor_role'     => $actor['role_name'] ?? ($isCustomerAction ? 'customer' : 'admin'),
            'created_at'     => $now,
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return ['success' => false, 'message' => 'Gagal membatalkan pesanan.'];
        }

        AuditService::log('cancel_order', 'orders', "Pesanan {$order['order_number']} dibatalkan: {$reason}", 'order', $orderId);
        AuditService::notifyUser(
            (int) $order['user_id'],
            'order',
            'Pesanan ' . $order['order_number'] . ' Dibatalkan',
            'Pesanan telah dibatalkan. Alasan: ' . trim($reason),
            '/account/orders/' . $order['order_number']
        );

        return ['success' => true, 'message' => 'Pesanan berhasil dibatalkan dan stok produk telah dikembalikan.'];
    }
}
