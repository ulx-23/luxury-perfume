<?php

namespace App\Controllers;

use App\Models\CustomerAddressModel;
use App\Models\NotificationModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\ReviewModel;
use App\Models\UserModel;
use App\Models\WishlistModel;
use App\Services\AuditService;
use App\Services\AuthService;
use App\Services\InventoryService;
use App\Services\OrderService;

class CustomerController extends BaseController
{
    public function dashboard()
    {
        (new InventoryService())->releaseExpiredReservations();
        $userId = (int) current_user()['id'];
        $db     = db_connect();

        $counts = [
            'all'              => $db->table('orders')->where('user_id', $userId)->countAllResults(),
            'awaiting_payment' => $db->table('orders')->where('user_id', $userId)->whereIn('order_status', ['awaiting_payment', 'awaiting_confirmation'])->countAllResults(),
            'processing'       => $db->table('orders')->where('user_id', $userId)->whereIn('order_status', ['payment_success', 'processing', 'packed'])->countAllResults(),
            'shipped'          => $db->table('orders')->where('user_id', $userId)->whereIn('order_status', ['shipped', 'in_transit', 'delivered'])->countAllResults(),
            'completed'        => $db->table('orders')->where('user_id', $userId)->where('order_status', 'completed')->countAllResults(),
            'cancelled'        => $db->table('orders')->where('user_id', $userId)->where('order_status', 'cancelled')->countAllResults(),
        ];

        $recentOrders = (new OrderModel())
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll(5);

        return view('customer/dashboard', [
            'metaTitle'    => 'Dashboard Akun Saya',
            'activeMenu'   => 'dashboard',
            'counts'       => $counts,
            'recentOrders' => $recentOrders,
        ]);
    }

    public function profile()
    {
        $user = (new UserModel())->find((int) current_user()['id']);
        return view('customer/profile', [
            'metaTitle'  => 'Profil Saya',
            'activeMenu' => 'profile',
            'user'       => $user,
        ]);
    }

    public function updateProfile()
    {
        $userId = (int) current_user()['id'];
        $rules  = [
            'full_name' => 'required|min_length[3]|max_length[120]',
            'phone'     => 'required|min_length[9]|max_length[25]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $updateData = [
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'phone'     => trim((string) $this->request->getPost('phone')),
        ];

        $avatar = $this->request->getFile('avatar');
        if ($avatar && $avatar->isValid() && ! $avatar->hasMoved()) {
            $validMime = ['image/jpeg', 'image/png', 'image/webp'];
            if (! in_array($avatar->getMimeType(), $validMime, true) || $avatar->getSizeByUnit('mb') > 2) {
                return redirect()->back()->with('error', 'Foto profil wajib berformat JPG/PNG/WEBP dengan ukuran maks 2MB.');
            }
            $newName = 'avatar_' . $userId . '_' . time() . '.' . $avatar->getExtension();
            $avatar->move(FCPATH . 'uploads/avatars', $newName);
            $updateData['avatar'] = 'uploads/avatars/' . $newName;
        }

        (new UserModel())->update($userId, $updateData);
        (new AuthService())->refreshSessionUser($userId);

        return redirect()->back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function changePasswordForm()
    {
        return view('customer/change_password', [
            'metaTitle'  => 'Ubah Password | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'activeMenu' => 'change_password',
        ]);
    }

    public function changePassword()
    {
        $userId    = (int) current_user()['id'];
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        $currentPass = (string) $this->request->getPost('current_password');
        $newPass     = (string) $this->request->getPost('new_password');
        $confirmPass = (string) $this->request->getPost('confirm_password');

        if (! password_verify($currentPass, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password saat ini tidak sesuai.');
        }
        if (strlen($newPass) < 8 || $newPass !== $confirmPass) {
            return redirect()->back()->with('error', 'Password baru minimal 8 karakter dan konfirmasi harus cocok.');
        }

        $userModel->update($userId, ['password_hash' => password_hash($newPass, PASSWORD_DEFAULT)]);
        AuditService::log('change_password', 'auth', 'Pelanggan memperbarui password', 'user', $userId);

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }

    public function addresses()
    {
        $userId    = (int) current_user()['id'];
        $addresses = (new CustomerAddressModel())->where('user_id', $userId)->orderBy('is_default', 'DESC')->findAll();

        return view('customer/addresses', [
            'metaTitle'  => 'Alamat Pengiriman Saya',
            'activeMenu' => 'addresses',
            'addresses'  => $addresses,
            'provinces'  => indonesia_provinces(),
        ]);
    }

    public function saveAddress()
    {
        $userId = (int) current_user()['id'];
        $id     = (int) $this->request->getPost('id');

        $rules = [
            'label'          => 'required|max_length[60]',
            'recipient_name' => 'required|min_length[3]|max_length[120]',
            'phone'          => 'required|min_length[9]|max_length[25]',
            'province'       => 'required',
            'city'           => 'required',
            'district'       => 'required',
            'subdistrict'    => 'required',
            'postal_code'    => 'required|regex_match[/^[0-9]{5}$/]',
            'full_address'   => 'required|min_length[10]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model     = new CustomerAddressModel();
        $isDefault = $this->request->getPost('is_default') === '1' ? 1 : 0;

        if ($isDefault === 1) {
            $model->where('user_id', $userId)->set(['is_default' => 0])->update();
        }

        $payload = [
            'user_id'        => $userId,
            'label'          => trim((string) $this->request->getPost('label')),
            'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
            'phone'          => trim((string) $this->request->getPost('phone')),
            'province'       => trim((string) $this->request->getPost('province')),
            'city'           => trim((string) $this->request->getPost('city')),
            'district'       => trim((string) $this->request->getPost('district')),
            'subdistrict'    => trim((string) $this->request->getPost('subdistrict')),
            'postal_code'    => trim((string) $this->request->getPost('postal_code')),
            'full_address'   => trim((string) $this->request->getPost('full_address')),
            'notes'          => trim((string) $this->request->getPost('notes')),
            'is_default'     => $isDefault,
        ];

        if ($id > 0) {
            $existing = $model->where('id', $id)->where('user_id', $userId)->first();
            if ($existing) {
                $model->update($id, $payload);
            }
        } else {
            $model->insert($payload);
        }

        return redirect()->to(base_url('account/addresses'))->with('success', 'Alamat pengiriman berhasil disimpan.');
    }

    public function deleteAddress(int $id)
    {
        $userId = (int) current_user()['id'];
        (new CustomerAddressModel())->where('id', $id)->where('user_id', $userId)->delete();
        return redirect()->to(base_url('account/addresses'))->with('success', 'Alamat berhasil dihapus.');
    }

    public function orders()
    {
        (new InventoryService())->releaseExpiredReservations();

        $userId = (int) current_user()['id'];
        $tab    = trim((string) ($this->request->getGet('tab') ?: 'all'));

        $model = new OrderModel();
        $model->where('user_id', $userId);

        switch ($tab) {
            case 'awaiting_payment':
                $model->whereIn('order_status', ['awaiting_payment', 'awaiting_confirmation']);
                break;
            case 'processing':
                $model->whereIn('order_status', ['payment_success', 'processing', 'packed']);
                break;
            case 'shipped':
                $model->whereIn('order_status', ['shipped', 'in_transit', 'delivered']);
                break;
            case 'completed':
                $model->where('order_status', 'completed');
                break;
            case 'cancelled':
                $model->where('order_status', 'cancelled');
                break;
        }

        $orders = $model->orderBy('id', 'DESC')->paginate(10, 'orders');

        return view('customer/orders', [
            'metaTitle'  => 'Pesanan Saya',
            'activeMenu' => $tab === 'all' ? 'orders' : ('orders_' . $tab),
            'tab'        => $tab,
            'orders'     => $orders,
            'pager'      => $model->pager,
        ]);
    }

    public function orderDetail(string $orderNumber)
    {
        (new InventoryService())->releaseExpiredReservations();

        $userId = (int) current_user()['id'];
        $order  = (new OrderModel())->getFullOrderByNumber($orderNumber);

        if (! $order || ((int) $order['user_id'] !== $userId && ! is_staff_user())) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('customer/order_detail', [
            'metaTitle'  => 'Detail Pesanan ' . $order['order_number'],
            'activeMenu' => 'orders',
            'order'      => $order,
        ]);
    }

    public function invoice(string $orderNumber)
    {
        $userId = (int) current_user()['id'];
        $order  = (new OrderModel())->getFullOrderByNumber($orderNumber);

        if (! $order || ((int) $order['user_id'] !== $userId && ! is_staff_user())) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('customer/invoice', [
            'order' => $order,
        ]);
    }

    public function completeOrder(string $orderNumber)
    {
        $userId = (int) current_user()['id'];
        $order  = (new OrderModel())->where('order_number', $orderNumber)->where('user_id', $userId)->first();
        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }
        if (! in_array($order['order_status'], ['shipped', 'in_transit', 'delivered'], true)) {
            return redirect()->back()->with('error', 'Pesanan belum berada pada tahap pengiriman/penerimaan.');
        }

        $res = (new OrderService())->updateOrderStage((int) $order['id'], 'completed', [
            'notes' => 'Dikonfirmasi diterima & selesai oleh pelanggan.',
        ]);

        return redirect()->back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function cancelOrder(string $orderNumber)
    {
        $userId = (int) current_user()['id'];
        $order  = (new OrderModel())->where('order_number', $orderNumber)->where('user_id', $userId)->first();
        if (! $order) {
            return redirect()->back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $reason = trim((string) ($this->request->getPost('cancel_reason') ?: 'Dibatalkan oleh pelanggan'));
        $res    = (new OrderService())->cancelOrder((int) $order['id'], $reason, true);

        return redirect()->back()->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function wishlist()
    {
        $userId = (int) current_user()['id'];
        $rows   = db_connect()->table('wishlists w')
            ->select('p.*, b.name as brand_name, c.discount_percent as category_discount_percent')
            ->join('products p', 'p.id = w.product_id')
            ->join('brands b', 'b.id = p.brand_id', 'left')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->where('w.user_id', $userId)
            ->where('p.is_active', 1)
            ->orderBy('w.id', 'DESC')
            ->get()
            ->getResultArray();

        $products    = (new ProductModel())->enrichProductsPricing($rows);
        $wishlistIds = array_map('intval', array_column($products, 'id'));

        return view('customer/wishlist', [
            'metaTitle'       => 'Wishlist Parfum Saya',
            'activeMenu'      => 'wishlist',
            'products'        => $products,
            'userWishlistIds' => $wishlistIds,
        ]);
    }

    public function toggleWishlist()
    {
        $userId    = (int) current_user()['id'];
        $productId = (int) $this->request->getPost('product_id');
        $model     = new WishlistModel();

        $existing = $model->where('user_id', $userId)->where('product_id', $productId)->first();
        if ($existing) {
            $model->delete((int) $existing['id']);
            $inWishlist = false;
            $msg        = 'Parfum dihapus dari wishlist.';
        } else {
            $model->insert([
                'user_id'    => $userId,
                'product_id' => $productId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $inWishlist = true;
            $msg        = 'Parfum disimpan ke wishlist Anda.';
        }

        $count = $model->where('user_id', $userId)->countAllResults();
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'        => true,
                'in_wishlist'    => $inWishlist,
                'wishlist_count' => $count,
                'message'        => $msg,
            ]);
        }

        return redirect()->back()->with('success', $msg);
    }

    public function reviews()
    {
        $userId = (int) current_user()['id'];
        $db     = db_connect();

        // Eligible unreviewed items from completed orders (PRD 3.8)
        $pendingItems = $db->table('order_items oi')
            ->select('oi.*, o.order_number, o.completed_at, p.slug as product_slug')
            ->join('orders o', 'o.id = oi.order_id')
            ->join('products p', 'p.id = oi.product_id', 'left')
            ->where('o.user_id', $userId)
            ->where('o.order_status', 'completed')
            ->where('oi.is_reviewed', 0)
            ->where('oi.product_id IS NOT NULL', null, false)
            ->orderBy('o.completed_at', 'DESC')
            ->get()
            ->getResultArray();

        $myReviews = $db->table('reviews r')
            ->select('r.*, p.name as product_name, p.slug as product_slug, p.main_image, o.order_number')
            ->join('products p', 'p.id = r.product_id')
            ->join('orders o', 'o.id = r.order_id')
            ->where('r.user_id', $userId)
            ->orderBy('r.id', 'DESC')
            ->get()
            ->getResultArray();

        return view('customer/reviews', [
            'metaTitle'    => 'Ulasan Produk Saya',
            'activeMenu'   => 'reviews',
            'pendingItems' => $pendingItems,
            'myReviews'    => $myReviews,
        ]);
    }

    public function submitReview()
    {
        $userId      = (int) current_user()['id'];
        $reviewId    = (int) $this->request->getPost('review_id');
        $orderItemId = (int) $this->request->getPost('order_item_id');
        $rating      = max(1, min(5, (int) $this->request->getPost('rating')));
        $title       = trim((string) $this->request->getPost('title'));
        $reviewText  = trim((string) $this->request->getPost('review_text'));

        if (strlen($reviewText) < 5) {
            return redirect()->back()->with('error', 'Ulasan minimal terdiri dari 5 karakter.');
        }

        $photoPath = null;
        $photo     = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && ! $photo->hasMoved()) {
            $validMime = ['image/jpeg', 'image/png', 'image/webp'];
            if (! in_array($photo->getMimeType(), $validMime, true) || $photo->getSizeByUnit('mb') > 3) {
                return redirect()->back()->with('error', 'Foto ulasan wajib JPG/PNG/WEBP maksimal 3MB.');
            }
            $fname = 'rev_' . $userId . '_' . time() . '.' . $photo->getExtension();
            $photo->move(FCPATH . 'uploads/reviews', $fname);
            $photoPath = 'uploads/reviews/' . $fname;
        }

        $reviewModel  = new ReviewModel();
        $productModel = new ProductModel();

        // Editing own review
        if ($reviewId > 0) {
            $existing = $reviewModel->where('id', $reviewId)->where('user_id', $userId)->first();
            if (! $existing) {
                return redirect()->back()->with('error', 'Ulasan tidak ditemukan.');
            }
            $upd = ['rating' => $rating, 'title' => $title, 'review_text' => $reviewText];
            if ($photoPath) {
                $upd['photo_path'] = $photoPath;
            }
            $reviewModel->update($reviewId, $upd);
            $productModel->refreshRatingSummary((int) $existing['product_id']);
            return redirect()->to(base_url('account/reviews'))->with('success', 'Ulasan berhasil diperbarui.');
        }

        // Creating new review: MUST verify valid completed order belonging to this customer! (PRD 3.8)
        $validItem = db_connect()->table('order_items oi')
            ->select('oi.*, o.user_id, o.order_status')
            ->join('orders o', 'o.id = oi.order_id')
            ->where('oi.id', $orderItemId)
            ->where('o.user_id', $userId)
            ->where('o.order_status', 'completed')
            ->where('oi.is_reviewed', 0)
            ->get()
            ->getRowArray();

        if (! $validItem || empty($validItem['product_id'])) {
            return redirect()->back()->with('error', 'Ulasan hanya dapat dikirim untuk produk dari pesanan yang telah selesai.');
        }

        $reviewModel->insert([
            'user_id'       => $userId,
            'product_id'    => (int) $validItem['product_id'],
            'order_id'      => (int) $validItem['order_id'],
            'order_item_id' => $orderItemId,
            'rating'        => $rating,
            'title'         => $title,
            'review_text'   => $reviewText,
            'photo_path'    => $photoPath,
            'status'        => 'approved',
        ]);

        (new OrderItemModel())->update($orderItemId, ['is_reviewed' => 1]);
        $productModel->refreshRatingSummary((int) $validItem['product_id']);

        return redirect()->to(base_url('account/reviews'))->with('success', 'Terima kasih atas ulasan dan rating Anda!');
    }

    public function reportReview(int $reviewId)
    {
        $reason = trim((string) ($this->request->getPost('reason') ?: 'Dilaporkan pelanggan'));
        $model  = new ReviewModel();
        $rev    = $model->find($reviewId);
        if ($rev) {
            $model->update($reviewId, [
                'is_reported'   => 1,
                'report_reason' => $reason,
            ]);
        }
        return redirect()->back()->with('success', 'Laporan ulasan telah dikirim kepada tim moderator.');
    }

    public function notifications()
    {
        $userId = (int) current_user()['id'];
        $model  = new NotificationModel();
        $items  = $model->where('user_id', $userId)->orderBy('id', 'DESC')->findAll(40);

        // Mark unread as read
        $model->where('user_id', $userId)->where('is_read', 0)->set([
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s'),
        ])->update();

        return view('customer/notifications', [
            'metaTitle'     => 'Notifikasi Saya',
            'activeMenu'    => 'notifications',
            'notifications' => $items,
        ]);
    }
}
