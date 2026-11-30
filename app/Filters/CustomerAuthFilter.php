<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CustomerAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('auth_user');
        if (! is_array($user) || empty($user['id'])) {
            if ($request->isAJAX()) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => 'Silakan login terlebih dahulu.', 'redirect' => base_url('login')]);
            }
            $intended = current_url();
            session()->set('intended_url', $intended);
            return redirect()->to(base_url('login'))->with('warning', 'Silakan login untuk melanjutkan.');
        }

        // Verify account is still active
        $dbUser = db_connect()->table('users')->select('is_active')->where('id', (int) $user['id'])->get()->getRowArray();
        if (! $dbUser || (int) $dbUser['is_active'] !== 1) {
            session()->remove('auth_user');
            return redirect()->to(base_url('login'))->with('error', 'Akun Anda sedang dinonaktifkan.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
