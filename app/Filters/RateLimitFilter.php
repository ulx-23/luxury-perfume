<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RateLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $maxRequests = isset($arguments[0]) ? (int) $arguments[0] : 20;
        $seconds     = isset($arguments[1]) ? (int) $arguments[1] : 60;

        $throttler = service('throttler');
        $bucketKey = md5('lp_rl_' . $request->getIPAddress() . '_' . $request->getUri()->getPath());

        if ($throttler->check($bucketKey, $maxRequests, $seconds) === false) {
            if ($request->isAJAX() || str_starts_with($request->getUri()->getPath(), 'webhook')) {
                return service('response')
                    ->setStatusCode(429)
                    ->setJSON(['success' => false, 'message' => 'Terlalu banyak permintaan. Silakan coba beberapa saat lagi.']);
            }
            return redirect()->back()->with('error', 'Terlalu banyak percobaan dalam waktu singkat. Mohon tunggu sebentar.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
