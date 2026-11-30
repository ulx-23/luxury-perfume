<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('auth_user');
        if (! is_array($user) || empty($user['id'])) {
            session()->set('intended_url', current_url());
            return redirect()->to(base_url('login'))->with('warning', 'Silakan login ke portal administrator.');
        }

        $roleName = $user['role_name'] ?? 'customer';
        if ($roleName === 'customer') {
            return redirect()->to(base_url('account'))->with('error', 'Anda tidak memiliki hak akses ke halaman administrator.');
        }

        // Verify user still active & refresh live permissions from DB so role changes apply immediately
        $db     = db_connect();
        $dbUser = $db->table('users u')
            ->select('u.is_active, u.role_id, r.name as role_name, r.display_name as role_display_name')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.id', (int) $user['id'])
            ->get()
            ->getRowArray();

        if (! $dbUser || (int) $dbUser['is_active'] !== 1) {
            session()->remove('auth_user');
            return redirect()->to(base_url('login'))->with('error', 'Akun staf Anda telah dinonaktifkan.');
        }

        $permRows = $db->table('role_permissions rp')
            ->select('p.name')
            ->join('permissions p', 'p.id = rp.permission_id')
            ->where('rp.role_id', (int) $dbUser['role_id'])
            ->get()
            ->getResultArray();

        $livePermissions             = array_column($permRows, 'name');
        $user['role_id']             = (int) $dbUser['role_id'];
        $user['role_name']           = $dbUser['role_name'];
        $user['role_display_name']   = $dbUser['role_display_name'];
        $user['permissions']         = $livePermissions;
        session()->set('auth_user', $user);

        if (! empty($arguments) && $user['role_name'] !== 'super_admin') {
            foreach ($arguments as $required) {
                if ($required === 'super_admin') {
                    return redirect()->to(base_url('admin'))->with('error', 'Halaman ini khusus untuk Super Administrator.');
                }
                if (! in_array($required, $livePermissions, true)) {
                    return redirect()->to(base_url('admin'))->with('error', 'Role Anda tidak memiliki izin (' . $required . ') untuk mengakses modul tersebut.');
                }
            }
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
