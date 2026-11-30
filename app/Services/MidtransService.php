<?php

namespace App\Services;

use App\Models\OrderModel;
use App\Models\OrderStatusHistoryModel;
use App\Models\PaymentModel;
use App\Models\PaymentNotificationModel;

class MidtransService
{
    private SettingService $settings;
    private InventoryService $inventory;

    public function __construct()
    {
        $this->settings  = new SettingService();
        $this->inventory = new InventoryService();
    }

    public function isEnabled(): bool
    {
        return (string) $this->settings->get('midtrans_enabled', '1') === '1';
    }

    public function isProduction(): bool
    {
        $env = strtolower((string) $this->settings->get('midtrans_environment', 'sandbox'));
        return $env === 'production';
    }

    public function getClientKey(): string
    {
        return $this->settings->getSecret('midtrans_client_key', 'midtrans.clientKey');
    }

    public function getServerKey(): string
    {
        return $this->settings->getSecret('midtrans_server_key', 'midtrans.serverKey');
    }

    /**
     * Effective signing key used for SHA-512 webhook verification.
     * Uses configured Midtrans Server Key; in Sandbox mode when no external key is set yet,
     * falls back to an internal server-only HMAC secret derived from encryption.key (never exposed to browser).
     */
    public function getEffectiveSigningKey(): string
    {
        $serverKey = $this->getServerKey();
        if ($serverKey !== '') {
            return $serverKey;
        }
        return 'LP-SANDBOX-SERVER-SECRET-' . substr(hash('sha256', (string) env('encryption.key', 'lp-secret')), 0, 24);
    }

    public function hasLiveApiKeys(): bool
    {
        return $this->getServerKey() !== '' && $this->getClientKey() !== '';
    }

    public function getSnapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function getSnapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function getCoreApiBaseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Generates Midtrans Snap Token from the server (PRD 3.2.B).
     */
    public function createSnapTransaction(array $order, array $items): array
    {
        $midtransOrderId = $order['order_number'];
        $grossAmount     = (int) round((float) $order['grand_total']);
        $expiryHours     = max(1, (int) $this->settings->get('payment_expiry_hours', 24));

        $itemDetails = [];
        foreach ($items as $it) {
            $itemDetails[] = [
                'id'       => (string) ($it['sku'] ?? $it['product_id']),
                'price'    => (int) round((float) $it['unit_price']),
                'quantity' => (int) $it['quantity'],
                'name'     => mb_substr($it['product_name'] . ' (' . ($it['variant_name'] ?? '') . ')', 0, 50),
            ];
        }

        if ((float) $order['shipping_cost'] > 0) {
            $itemDetails[] = [
                'id'       => 'SHIPPING',
                'price'    => (int) round((float) $order['shipping_cost']),
                'quantity' => 1,
                'name'     => 'Ongkos Kirim Berasuransi',
            ];
        }

        if ((float) $order['coupon_discount'] > 0) {
            $itemDetails[] = [
                'id'       => 'COUPON-' . ($order['coupon_code'] ?: 'DISC'),
                'price'    => -(int) round((float) $order['coupon_discount']),
                'quantity' => 1,
                'name'     => 'Diskon Voucher ' . ($order['coupon_code'] ?? ''),
            ];
        }

        $enabledPaymentsRaw = (string) $this->settings->get('midtrans_enabled_payments', '');
        $enabledPayments    = array_values(array_filter(array_map('trim', explode(',', $enabledPaymentsRaw))));

        $payload = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details'     => $itemDetails,
            'customer_details' => [
                'first_name' => $order['recipient_name'],
                'email'      => $order['recipient_email'],
                'phone'      => $order['recipient_phone'],
                'shipping_address' => [
                    'first_name'   => $order['recipient_name'],
                    'phone'        => $order['recipient_phone'],
                    'address'      => $order['full_address'] . ', ' . $order['subdistrict'] . ', ' . $order['district'],
                    'city'         => $order['city'],
                    'postal_code'  => $order['postal_code'],
                    'country_code' => 'IDN',
                ],
            ],
            'callbacks' => [
                'finish' => base_url('account/orders/' . $order['order_number']),
            ],
            'expiry' => [
                'start_time' => date('Y-m-d H:i:s O'),
                'unit'       => 'hours',
                'duration'   => $expiryHours,
            ],
        ];

        if (! empty($enabledPayments)) {
            $payload['enabled_payments'] = $enabledPayments;
        }

        // If live Midtrans Server Key is configured, call Midtrans Snap API directly
        if ($this->hasLiveApiKeys()) {
            $ch = curl_init($this->getSnapApiUrl());
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_HTTPHEADER     => [
                    'Accept: application/json',
                    'Content-Type: application/json',
                    'Authorization: Basic ' . base64_encode($this->getServerKey() . ':'),
                ],
                CURLOPT_TIMEOUT        => 25,
            ]);

            $responseBody = curl_exec($ch);
            $httpCode     = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr      = curl_error($ch);
            curl_close($ch);

            if ($responseBody !== false && $httpCode >= 200 && $httpCode < 300) {
                $decoded = json_decode($responseBody, true);
                if (! empty($decoded['token'])) {
                    return [
                        'success'           => true,
                        'mode'              => $this->isProduction() ? 'production' : 'sandbox_live',
                        'snap_token'        => $decoded['token'],
                        'redirect_url'      => $decoded['redirect_url'] ?? null,
                        'midtrans_order_id' => $midtransOrderId,
                        'raw_response'      => $responseBody,
                    ];
                }
            }

            if ($this->isProduction()) {
                return [
                    'success' => false,
                    'message' => 'Gagal menghubungi Midtrans Production API: ' . ($curlErr ?: $responseBody),
                ];
            }
            log_message('warning', 'Midtrans Snap API fallback to local sandbox simulator: HTTP ' . $httpCode . ' ' . $responseBody);
        }

        if ($this->isProduction()) {
            return [
                'success' => false,
                'message' => 'Server Key & Client Key Midtrans Production belum dikonfigurasi.',
            ];
        }

        // Sandbox Simulator Token (allows full local Sandbox webhook verification even before Midtrans API keys are added)
        $simToken = 'SANDBOX-SNAP-' . strtoupper(bin2hex(random_bytes(8)));
        return [
            'success'           => true,
            'mode'              => 'sandbox_simulator',
            'snap_token'        => $simToken,
            'redirect_url'      => base_url('checkout/pay/' . $order['order_number']),
            'midtrans_order_id' => $midtransOrderId,
            'raw_response'      => json_encode(['simulator' => true, 'payload' => $payload]),
        ];
    }

    /**
     * Queries Midtrans Core API /v2/{order_id}/status to officially verify status from server.
     */
    public function fetchRemoteTransactionStatus(string $midtransOrderId): ?array
    {
        if (! $this->hasLiveApiKeys()) {
            return null;
        }

        $url = $this->getCoreApiBaseUrl() . '/' . rawurlencode($midtransOrderId) . '/status';
        $ch  = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => [
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Basic ' . base64_encode($this->getServerKey() . ':'),
            ],
            CURLOPT_TIMEOUT        => 20,
        ]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false || $code < 200 || $code >= 300) {
            return null;
        }
        $data = json_decode($body, true);
        return is_array($data) ? $data : null;
    }

    public function generateSignature(string $orderId, string $statusCode, string $grossAmount): string
    {
        return hash('sha512', $orderId . $statusCode . $grossAmount . $this->getEffectiveSigningKey());
    }

    /**
     * Processes Midtrans Webhook Notification with strict SHA-512 signature validation & idempotency (FR-020, FR-021, FR-024).
     */
    public function verifyAndProcessWebhook(array $payload, string $ipAddress = '127.0.0.1'): array
    {
        $midtransOrderId   = (string) ($payload['order_id'] ?? '');
        $statusCode        = (string) ($payload['status_code'] ?? '');
        $grossAmount       = (string) ($payload['gross_amount'] ?? '');
        $signatureKey      = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus       = strtolower((string) ($payload['fraud_status'] ?? 'accept'));
        $paymentType       = (string) ($payload['payment_type'] ?? 'midtrans');
        $transactionId     = (string) ($payload['transaction_id'] ?? '');

        if ($midtransOrderId === '' || $transactionStatus === '' || $statusCode === '' || $grossAmount === '') {
            return ['http_code' => 400, 'success' => false, 'message' => 'Payload notifikasi tidak lengkap.'];
        }

        // 1. Validate SHA-512 signature_key
        $expectedSignature = $this->generateSignature($midtransOrderId, $statusCode, $grossAmount);
        $isSignatureValid  = hash_equals($expectedSignature, $signatureKey);

        $notifModel     = new PaymentNotificationModel();
        $orderModel     = new OrderModel();
        $paymentModel   = new PaymentModel();
        $order          = $orderModel->where('order_number', $midtransOrderId)->first();
        $payment        = $order ? $paymentModel->where('order_id', (int) $order['id'])->orderBy('id', 'DESC')->first() : null;
        $now            = date('Y-m-d H:i:s');

        // Idempotency key combines order_id + transaction_id + transaction_status + status_code + gross_amount
        $idempotencyBase = implode('|', [
            $midtransOrderId,
            $transactionId ?: 'no-tx',
            $transactionStatus,
            $fraudStatus,
            $statusCode,
            $grossAmount,
            $isSignatureValid ? 'valid' : ('invalid-' . substr($signatureKey, 0, 12)),
        ]);
        $idempotencyKey = hash('sha256', $idempotencyBase);

        // 2. Idempotency check (FR-021): if this exact notification was already processed, return 200 without re-running!
        $existingNotif = $notifModel->where('idempotency_key', $idempotencyKey)->first();
        if ($existingNotif && (int) $existingNotif['is_processed'] === 1) {
            return [
                'http_code'  => 200,
                'success'    => true,
                'idempotent' => true,
                'message'    => 'Notifikasi sudah diproses sebelumnya (idempotent skip).',
            ];
        }

        if (! $existingNotif) {
            $notifId = $notifModel->insert([
                'order_id'           => $order['id'] ?? null,
                'payment_id'         => $payment['id'] ?? null,
                'idempotency_key'    => $idempotencyKey,
                'midtrans_order_id'  => $midtransOrderId,
                'transaction_id'     => $transactionId,
                'transaction_status' => $transactionStatus,
                'payment_type'       => $paymentType,
                'status_code'        => $statusCode,
                'gross_amount'       => $grossAmount,
                'signature_key'      => $signatureKey,
                'is_signature_valid' => $isSignatureValid ? 1 : 0,
                'is_processed'       => 0,
                'payload'            => json_encode($payload, JSON_UNESCAPED_UNICODE),
                'ip_address'         => $ipAddress,
                'created_at'         => $now,
            ]);
        } else {
            $notifId = (int) $existingNotif['id'];
        }

        if (! $isSignatureValid) {
            AuditService::log('webhook_invalid_signature', 'payment', 'Signature Midtrans tidak valid untuk ' . $midtransOrderId, 'order', $order['id'] ?? null);
            return ['http_code' => 403, 'success' => false, 'message' => 'Signature key tidak valid.'];
        }

        if (! $order || ! $payment) {
            return ['http_code' => 404, 'success' => false, 'message' => 'Pesanan tidak ditemukan.'];
        }

        // Verify gross_amount matches order total
        if ((int) round((float) $grossAmount) !== (int) round((float) $order['grand_total'])) {
            return ['http_code' => 422, 'success' => false, 'message' => 'Nominal gross_amount tidak sesuai dengan nilai pesanan.'];
        }

        // Optional server-to-server status verification when live Midtrans API keys are active
        if ($this->hasLiveApiKeys() && empty($payload['_sandbox_simulated'])) {
            $remote = $this->fetchRemoteTransactionStatus($midtransOrderId);
            if ($remote && ! empty($remote['transaction_status'])) {
                $transactionStatus = strtolower((string) $remote['transaction_status']);
                $fraudStatus       = strtolower((string) ($remote['fraud_status'] ?? $fraudStatus));
                $paymentType       = (string) ($remote['payment_type'] ?? $paymentType);
                $transactionId     = (string) ($remote['transaction_id'] ?? $transactionId);
            }
        }

        // Map Midtrans status -> internal payment_status & order_status
        $newPaymentStatus = $order['payment_status'];
        $newOrderStatus   = $order['order_status'];
        $historyTitle     = 'Pembaruan Status Pembayaran Midtrans';
        $historyNotes     = 'Midtrans status: ' . $transactionStatus . ' (' . strtoupper($paymentType) . ')';
        $commitStock      = false;
        $releaseStock     = false;

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $newPaymentStatus = 'paid';
                if (in_array($order['order_status'], ['awaiting_payment', 'awaiting_confirmation'], true)) {
                    $newOrderStatus = 'payment_success';
                }
                $historyTitle = 'Pembayaran Kartu Kredit Berhasil Diverifikasi';
                $commitStock  = true;
            } else {
                $newPaymentStatus = 'pending';
                $historyTitle     = 'Pembayaran Menunggu Verifikasi Anti-Fraud';
            }
        } elseif ($transactionStatus === 'settlement') {
            $newPaymentStatus = 'paid';
            if (in_array($order['order_status'], ['awaiting_payment', 'awaiting_confirmation'], true)) {
                $newOrderStatus = 'payment_success';
            }
            $historyTitle = 'Pembayaran Berhasil (Settlement)';
            $commitStock  = true;
        } elseif ($transactionStatus === 'pending') {
            if ($order['payment_status'] !== 'paid') {
                $newPaymentStatus = 'pending';
                $newOrderStatus   = 'awaiting_payment';
                $historyTitle     = 'Menunggu Penyelesaian Pembayaran Pelanggan';
            }
        } elseif ($transactionStatus === 'deny') {
            if ($order['payment_status'] !== 'paid') {
                $newPaymentStatus = 'failed';
                $newOrderStatus   = 'cancelled';
                $historyTitle     = 'Pembayaran Ditolak oleh Penyedia Pembayaran';
                $releaseStock     = true;
            }
        } elseif ($transactionStatus === 'expire') {
            if ($order['payment_status'] !== 'paid') {
                $newPaymentStatus = 'expired';
                $newOrderStatus   = 'cancelled';
                $historyTitle     = 'Transaksi Pembayaran Kedaluwarsa';
                $releaseStock     = true;
            }
        } elseif ($transactionStatus === 'cancel') {
            if ($order['payment_status'] !== 'paid') {
                $newPaymentStatus = 'cancelled';
                $newOrderStatus   = 'cancelled';
                $historyTitle     = 'Transaksi Dibatalkan';
                $releaseStock     = true;
            }
        } elseif (in_array($transactionStatus, ['refund', 'partial_refund'], true)) {
            $newPaymentStatus = 'refunded';
            $newOrderStatus   = 'cancelled';
            $historyTitle     = 'Dana Transaksi Dikembalikan (Refund)';
            $releaseStock     = true;
        }

        // Extract VA number if provided
        $vaNumber = $payment['va_number'] ?? null;
        $bankName = $payment['bank'] ?? null;
        if (! empty($payload['va_numbers'][0]['va_number'])) {
            $vaNumber = $payload['va_numbers'][0]['va_number'];
            $bankName = strtoupper((string) ($payload['va_numbers'][0]['bank'] ?? ''));
        } elseif (! empty($payload['permata_va_number'])) {
            $vaNumber = $payload['permata_va_number'];
            $bankName = 'PERMATA';
        }

        $db = db_connect();
        $db->transStart();

        $orderUpdate = [
            'payment_status' => $newPaymentStatus,
            'order_status'   => $newOrderStatus,
        ];
        if ($newOrderStatus === 'cancelled' && empty($order['cancelled_at'])) {
            $orderUpdate['cancelled_at']  = $now;
            $orderUpdate['cancel_reason'] = $historyTitle;
        }
        $orderModel->update((int) $order['id'], $orderUpdate);

        $paymentUpdate = [
            'transaction_id' => $transactionId ?: $payment['transaction_id'],
            'payment_type'   => $paymentType,
            'va_number'      => $vaNumber,
            'bank'           => $bankName,
            'status'         => $newPaymentStatus,
            'fraud_status'   => $fraudStatus,
            'raw_response'   => json_encode($payload, JSON_UNESCAPED_UNICODE),
        ];
        if ($newPaymentStatus === 'paid' && empty($payment['paid_at'])) {
            $paymentUpdate['paid_at'] = $payload['settlement_time'] ?? $now;
        }
        $paymentModel->update((int) $payment['id'], $paymentUpdate);

        if ($commitStock) {
            $this->inventory->commitOrderReservation((int) $order['id']);
        } elseif ($releaseStock) {
            $this->inventory->releaseOrderStockInternal(
                (int) $order['id'],
                $newPaymentStatus === 'expired' ? 'expired' : 'released',
                $historyTitle
            );
        }

        (new OrderStatusHistoryModel())->insert([
            'order_id'       => (int) $order['id'],
            'status'         => $newOrderStatus,
            'payment_status' => $newPaymentStatus,
            'title'          => $historyTitle,
            'notes'          => $historyNotes . ($transactionId ? ' • ID Transaksi: ' . $transactionId : ''),
            'actor_role'     => 'midtrans_webhook',
            'created_at'     => $now,
        ]);

        $notifModel->update($notifId, [
            'is_processed' => 1,
            'processed_at' => $now,
        ]);

        $db->transComplete();

        if (! $db->transStatus()) {
            return ['http_code' => 500, 'success' => false, 'message' => 'Gagal menyimpan pembaruan status transaksi.'];
        }

        AuditService::notifyUser(
            (int) $order['user_id'],
            'payment',
            $historyTitle . ' (' . $order['order_number'] . ')',
            'Status pembayaran pesanan ' . $order['order_number'] . ' saat ini: ' . payment_status_label($newPaymentStatus) . '.',
            '/account/orders/' . $order['order_number']
        );

        return [
            'http_code'      => 200,
            'success'        => true,
            'idempotent'     => false,
            'payment_status' => $newPaymentStatus,
            'order_status'   => $newOrderStatus,
            'message'        => 'Webhook berhasil diverifikasi dan diproses.',
        ];
    }
}
