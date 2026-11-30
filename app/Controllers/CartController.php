<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Services\CartService;

class CartController extends BaseController
{
    private CartService $cartService;

    public function __construct()
    {
        $this->cartService = new CartService();
    }

    public function index()
    {
        $summary = $this->cartService->getCartSummary();

        $now     = date('Y-m-d H:i:s');
        $coupons = db_connect()->table('coupons')
            ->where('is_active', 1)
            ->where('start_date <=', $now)
            ->where('end_date >=', $now)
            ->get()
            ->getResultArray();

        $recommended = [];
        $wishlistIds = [];
        if (empty($summary['items'])) {
            $recommended = (new ProductModel())->getSectionProducts('featured', 4);
            if ($u = current_user()) {
                $rows        = db_connect()->table('wishlists')->select('product_id')->where('user_id', (int) $u['id'])->get()->getResultArray();
                $wishlistIds = array_map('intval', array_column($rows, 'product_id'));
            }
        }

        return view('storefront/cart', [
            'metaTitle'       => 'Tas Belanja | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'summary'         => $summary,
            'activeCoupons'   => $coupons,
            'provinces'       => indonesia_provinces(),
            'recommended'     => $recommended,
            'userWishlistIds' => $wishlistIds,
        ]);
    }

    public function mini()
    {
        $summary = $this->cartService->getCartSummary();
        $html    = view('partials/mini_cart_items', ['summary' => $summary]);

        return $this->response->setJSON([
            'success'    => true,
            'cart_count' => (int) ($summary['total_qty'] ?? 0),
            'html'       => $html,
        ]);
    }

    public function add()
    {
        $productId = (int) $this->request->getPost('product_id');
        $variantId = $this->request->getPost('variant_id') ? (int) $this->request->getPost('variant_id') : null;
        $qty       = max(1, (int) ($this->request->getPost('quantity') ?: 1));

        $res = $this->cartService->addItem($productId, $variantId, $qty);
        if ($this->request->isAJAX()) {
            return $this->response->setJSON($res);
        }

        return redirect()->to(base_url('cart'))->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function update()
    {
        $itemId = (int) $this->request->getPost('cart_item_id');
        $qty    = (int) $this->request->getPost('quantity');

        $res = $this->cartService->updateItemQuantity($itemId, $qty);
        if ($this->request->isAJAX()) {
            return $this->response->setJSON($res);
        }

        return redirect()->to(base_url('cart'))->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function remove()
    {
        $itemId = (int) $this->request->getPost('cart_item_id');
        $res    = $this->cartService->removeItem($itemId);
        if ($this->request->isAJAX()) {
            return $this->response->setJSON($res);
        }

        return redirect()->to(base_url('cart'))->with('success', $res['message']);
    }

    public function applyCoupon()
    {
        $code = (string) $this->request->getPost('coupon_code');
        $res  = $this->cartService->applyCoupon($code);
        if ($this->request->isAJAX()) {
            return $this->response->setJSON($res);
        }

        return redirect()->to(base_url('cart'))->with($res['success'] ? 'success' : 'error', $res['message']);
    }

    public function estimateShipping()
    {
        $province = trim((string) $this->request->getPost('province'));
        $city     = trim((string) $this->request->getPost('city'));
        $res      = $this->cartService->updateShippingEstimate($province, $city);
        if ($this->request->isAJAX()) {
            return $this->response->setJSON($res);
        }

        return redirect()->to(base_url('cart'))->with('success', 'Estimasi ongkos kirim berhasil diperbarui.');
    }
}
