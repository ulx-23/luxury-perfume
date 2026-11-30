<?php

namespace App\Controllers;

use App\Services\MidtransService;

class WebhookController extends BaseController
{
    /**
     * Official Midtrans Payment Notification Webhook Endpoint (POST /webhook/midtrans)
     * Validates SHA-512 signature_key, enforces idempotency, and updates payment/order/stock atomically.
     */
    public function midtrans()
    {
        $rawBody = (string) $this->request->getBody();
        $payload = json_decode($rawBody, true);

        if (! is_array($payload) || empty($payload)) {
            $payload = $this->request->getPost();
        }

        if (! is_array($payload) || empty($payload)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Empty or invalid JSON notification payload.',
            ]);
        }

        $service = new MidtransService();
        $result  = $service->verifyAndProcessWebhook($payload, $this->request->getIPAddress());

        return $this->response->setStatusCode($result['http_code'])->setJSON([
            'status'     => $result['success'] ? 'ok' : 'error',
            'idempotent' => $result['idempotent'] ?? false,
            'message'    => $result['message'],
        ]);
    }
}
