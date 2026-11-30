<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\ReviewModel;
use App\Models\UserModel;
use App\Services\AuditService;

class EngagementController extends BaseController
{
    public function reviews()
    {
        $filter  = trim((string) $this->request->getGet('filter'));
        $builder = db_connect()->table('reviews r')
            ->select('r.*, u.full_name as customer_name, u.email as customer_email, p.name as product_name, p.slug as product_slug, o.order_number')
            ->join('users u', 'u.id = r.user_id')
            ->join('products p', 'p.id = r.product_id')
            ->join('orders o', 'o.id = r.order_id');

        if ($filter === 'reported') {
            $builder->where('r.is_reported', 1);
        } elseif ($filter !== '') {
            $builder->where('r.status', $filter);
        }

        $reviews = $builder->orderBy('r.id', 'DESC')->get()->getResultArray();

        return view('admin/reviews', [
            'pageTitle' => 'Moderasi Ulasan & Rating Pelanggan',
            'adminNav'  => 'reviews',
            'reviews'   => $reviews,
            'filter'    => $filter,
        ]);
    }

    public function moderateReview(int $id)
    {
        $model = new ReviewModel();
        $rev   = $model->find($id);
        if (! $rev) {
            return redirect()->back()->with('error', 'Ulasan tidak ditemukan.');
        }

        $status = trim((string) $this->request->getPost('status'));
        $reply  = trim((string) $this->request->getPost('admin_reply'));

        if (! in_array($status, ['approved', 'rejected', 'pending'], true)) {
            $status = $rev['status'];
        }

        $model->update($id, [
            'status'      => $status,
            'admin_reply' => $reply ?: null,
            'is_reported' => $status === 'approved' ? 0 : $rev['is_reported'],
        ]);

        (new ProductModel())->refreshRatingSummary((int) $rev['product_id']);
        AuditService::log('moderate_review', 'reviews', "Moderasi ulasan #{$id} -> {$status}", 'review', $id);

        return redirect()->to(base_url('admin/reviews'))->with('success', 'Status moderasi & balasan ulasan berhasil disimpan.');
    }

    public function customers()
    {
        $q = trim((string) $this->request->getGet('q'));
        $b = db_connect()->table('users u')
            ->select('u.*, COUNT(o.id) as orders_count, COALESCE(SUM(CASE WHEN o.payment_status = "paid" AND o.order_status != "cancelled" THEN o.grand_total ELSE 0 END), 0) as total_spent', false)
            ->join('roles r', 'r.id = u.role_id')
            ->join('orders o', 'o.user_id = u.id', 'left')
            ->where('r.name', 'customer');

        if ($q !== '') {
            $b->groupStart()
                ->like('u.full_name', $q)
                ->orLike('u.email', $q)
                ->orLike('u.phone', $q)
                ->groupEnd();
        }

        $customers = $b->groupBy('u.id')->orderBy('u.id', 'DESC')->get()->getResultArray();

        return view('admin/customers', [
            'pageTitle' => 'Manajemen Data Pelanggan',
            'adminNav'  => 'customers',
            'customers' => $customers,
            'q'         => $q,
        ]);
    }

    public function toggleCustomerStatus(int $id)
    {
        $model = new UserModel();
        $user  = $model->findWithRole($id);
        if (! $user || $user['role_name'] !== 'customer') {
            return redirect()->back()->with('error', 'Pelanggan tidak ditemukan.');
        }

        $newState = (int) $user['is_active'] === 1 ? 0 : 1;
        $model->update($id, ['is_active' => $newState]);
        AuditService::log('toggle_customer', 'customers', 'Ubah status aktif pelanggan ' . $user['email'] . ' -> ' . $newState, 'user', $id);

        return redirect()->to(base_url('admin/customers'))->with('success', 'Status akun pelanggan diperbarui.');
    }

    public function saveCustomer()
    {
        $userModel = new UserModel();
        $id        = (int) $this->request->getPost('id');
        $fullName  = trim((string) $this->request->getPost('full_name'));
        $email     = strtolower(trim((string) $this->request->getPost('email')));
        $phone     = trim((string) $this->request->getPost('phone'));
        $password  = (string) $this->request->getPost('password');

        if ($fullName === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Nama lengkap dan alamat email valid wajib diisi.');
        }

        $dup = $userModel->where('email', $email);
        if ($id > 0) {
            $dup->where('id !=', $id);
        }
        if ($dup->first()) {
            return redirect()->back()->with('error', 'Alamat email sudah digunakan akun lain.');
        }

        $custRole = db_connect()->table('roles')->where('name', 'customer')->get()->getRowArray();
        $roleId   = (int) ($custRole['id'] ?? 6);

        $payload = [
            'role_id'   => $roleId,
            'full_name' => $fullName,
            'email'     => $email,
            'phone'     => $phone,
            'is_active' => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        if ($password !== '') {
            if (strlen($password) < 8) {
                return redirect()->back()->with('error', 'Password minimal 8 karakter.');
            }
            $payload['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        } elseif ($id === 0) {
            return redirect()->back()->with('error', 'Password wajib diisi saat membuat pelanggan baru.');
        }

        if ($id > 0) {
            $userModel->update($id, $payload);
            AuditService::log('update_customer', 'customers', 'Update data pelanggan: ' . $email, 'user', $id);
        } else {
            $payload['email_verified_at'] = date('Y-m-d H:i:s');
            $newId = (int) $userModel->insert($payload);
            AuditService::log('create_customer', 'customers', 'Tambah pelanggan baru oleh admin: ' . $email, 'user', $newId);
        }

        return redirect()->to(base_url('admin/customers'))->with('success', 'Data pelanggan berhasil disimpan.');
    }

    public function deleteCustomer(int $id)
    {
        $model = new UserModel();
        $user  = $model->findWithRole($id);
        if (! $user || ($user['role_name'] ?? '') !== 'customer') {
            return redirect()->back()->with('error', 'Pelanggan tidak ditemukan.');
        }

        $orderCount = db_connect()->table('orders')->where('user_id', $id)->countAllResults();
        if ($orderCount > 0) {
            return redirect()->back()->with('error', 'Pelanggan ini memiliki ' . $orderCount . ' riwayat pesanan. Gunakan tombol Nonaktifkan agar arsip faktur transaksi tetap utuh.');
        }

        $model->delete($id);
        AuditService::log('delete_customer', 'customers', 'Hapus akun pelanggan: ' . $user['email'], 'user', $id);

        return redirect()->to(base_url('admin/customers'))->with('success', 'Akun pelanggan berhasil dihapus.');
    }
}
