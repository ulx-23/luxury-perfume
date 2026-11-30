<?php

namespace App\Services;

use App\Models\CartItemModel;
use App\Models\CartModel;
use App\Models\CouponModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;

class CartService
{
    private CartModel $carts;
    private CartItemModel $cartItems;
    private ProductModel $products;
    private ProductVariantModel $variants;
    private SettingService $settings;

    public function __construct()
    {
        $this->carts     = new CartModel();
        $this->cartItems = new CartItemModel();
        $this->products  = new ProductModel();
        $this->variants  = new ProductVariantModel();
        $this->settings  = new SettingService();
    }

    public function getOrCreateCart(): array
    {
        $user  = current_user();
        $token = $this->resolveSessionToken();

        if ($user && ($user['role_name'] ?? 'customer') === 'customer') {
            $cart = $this->carts->where('user_id', (int) $user['id'])->orderBy('id', 'DESC')->first();
            if (! $cart) {
                $id   = $this->carts->insert(['user_id' => (int) $user['id'], 'session_token' => $token]);
                $cart = $this->carts->find($id);
            }
            return $cart;
        }

        $cart = $this->carts->where('session_token', $token)->where('user_id IS NULL', null, false)->orderBy('id', 'DESC')->first();
        if (! $cart) {
            $id   = $this->carts->insert(['session_token' => $token]);
            $cart = $this->carts->find($id);
        }

        return $cart;
    }

    private function resolveSessionToken(): string
    {
        $token = session()->get('lp_cart_token');
        if (! $token && isset($_COOKIE['lp_cart_token']) && preg_match('/^[a-f0-9]{32,64}$/', $_COOKIE['lp_cart_token'])) {
            $token = $_COOKIE['lp_cart_token'];
            session()->set('lp_cart_token', $token);
        }
        if (! $token) {
            $token = bin2hex(random_bytes(20));
            session()->set('lp_cart_token', $token);
            if (! headers_sent()) {
                setcookie('lp_cart_token', $token, time() + 86400 * 30, '/', '', false, true);
            }
        }
        return $token;
    }

    public function mergeGuestCartToUser(int $userId): void
    {
        $token     = $this->resolveSessionToken();
        $guestCart = $this->carts->where('session_token', $token)->where('user_id IS NULL', null, false)->first();
        if (! $guestCart) {
            return;
        }

        $userCart = $this->carts->where('user_id', $userId)->orderBy('id', 'DESC')->first();
        if (! $userCart) {
            $this->carts->update((int) $guestCart['id'], ['user_id' => $userId]);
            return;
        }

        $guestItems = $this->cartItems->where('cart_id', (int) $guestCart['id'])->findAll();
        foreach ($guestItems as $gi) {
            $existing = $this->cartItems
                ->where('cart_id', (int) $userCart['id'])
                ->where('product_id', (int) $gi['product_id'])
                ->where('product_variant_id', $gi['product_variant_id'])
                ->first();

            if ($existing) {
                $this->cartItems->update((int) $existing['id'], [
                    'quantity' => (int) $existing['quantity'] + (int) $gi['quantity'],
                ]);
            } else {
                $this->cartItems->insert([
                    'cart_id'            => (int) $userCart['id'],
                    'product_id'         => (int) $gi['product_id'],
                    'product_variant_id' => $gi['product_variant_id'],
                    'quantity'           => (int) $gi['quantity'],
                ]);
            }
        }

        if (! empty($guestCart['coupon_code']) && empty($userCart['coupon_code'])) {
            $this->carts->update((int) $userCart['id'], ['coupon_code' => $guestCart['coupon_code']]);
        }

        $this->carts->delete((int) $guestCart['id']);
    }

    public function addItem(int $productId, ?int $variantId, int $qty = 1): array
    {
        $qty     = max(1, $qty);
        $product = $this->products->where('id', $productId)->where('is_active', 1)->first();
        if (! $product) {
            return ['success' => false, 'message' => 'Produk tidak ditemukan atau sedang tidak tersedia.'];
        }

        if (! $variantId) {
            $defVariant = $this->variants->where('product_id', $productId)->where('is_active', 1)->orderBy('is_default', 'DESC')->first();
            $variantId  = $defVariant ? (int) $defVariant['id'] : null;
        }

        $availableStock = (int) $product['stock'];
        if ($variantId) {
            $variant = $this->variants->where('id', $variantId)->where('product_id', $productId)->where('is_active', 1)->first();
            if (! $variant) {
                return ['success' => false, 'message' => 'Variasi ukuran parfum tidak valid.'];
            }
            $availableStock = (int) $variant['stock'];
        }

        if ($availableStock <= 0) {
            return ['success' => false, 'message' => 'Mohon maaf, stok variasi parfum ini sedang habis.'];
        }

        $cart     = $this->getOrCreateCart();
        $existing = $this->cartItems
            ->where('cart_id', (int) $cart['id'])
            ->where('product_id', $productId)
            ->where('product_variant_id', $variantId)
            ->first();

        $newQty = $qty + ($existing ? (int) $existing['quantity'] : 0);
        if ($newQty > $availableStock) {
            return ['success' => false, 'message' => 'Jumlah melebihi stok tersedia (' . $availableStock . ' botol).'];
        }

        if ($existing) {
            $this->cartItems->update((int) $existing['id'], ['quantity' => $newQty]);
        } else {
            $this->cartItems->insert([
                'cart_id'            => (int) $cart['id'],
                'product_id'         => $productId,
                'product_variant_id' => $variantId,
                'quantity'           => $qty,
            ]);
        }

        $summary = $this->getCartSummary();
        return [
            'success'    => true,
            'message'    => 'Parfum berhasil ditambahkan ke keranjang belanja.',
            'cart_count' => $summary['total_qty'],
            'summary'    => $summary,
        ];
    }

    public function updateItemQuantity(int $cartItemId, int $qty): array
    {
        $cart = $this->getOrCreateCart();
        $item = $this->cartItems->where('id', $cartItemId)->where('cart_id', (int) $cart['id'])->first();
        if (! $item) {
            return ['success' => false, 'message' => 'Item keranjang tidak ditemukan.'];
        }

        if ($qty <= 0) {
            $this->cartItems->delete($cartItemId);
            return ['success' => true, 'message' => 'Produk dihapus dari keranjang.', 'summary' => $this->getCartSummary()];
        }

        $availableStock = 0;
        if ($item['product_variant_id']) {
            $variant        = $this->variants->find((int) $item['product_variant_id']);
            $availableStock = (int) ($variant['stock'] ?? 0);
        } else {
            $prod           = $this->products->find((int) $item['product_id']);
            $availableStock = (int) ($prod['stock'] ?? 0);
        }

        if ($qty > $availableStock) {
            return ['success' => false, 'message' => 'Stok tersedia hanya ' . $availableStock . ' botol.'];
        }

        $this->cartItems->update($cartItemId, ['quantity' => $qty]);
        return ['success' => true, 'message' => 'Jumlah produk diperbarui.', 'summary' => $this->getCartSummary()];
    }

    public function removeItem(int $cartItemId): array
    {
        $cart = $this->getOrCreateCart();
        $this->cartItems->where('id', $cartItemId)->where('cart_id', (int) $cart['id'])->delete();
        return ['success' => true, 'message' => 'Produk dihapus dari keranjang.', 'summary' => $this->getCartSummary()];
    }

    public function applyCoupon(string $code): array
    {
        $code = strtoupper(trim($code));
        $cart = $this->getOrCreateCart();
        if ($code === '') {
            $this->carts->update((int) $cart['id'], ['coupon_code' => null]);
            return ['success' => true, 'message' => 'Kupon dihapus.', 'summary' => $this->getCartSummary()];
        }

        $summary    = $this->getCartSummary();
        $validation = $this->validateCoupon($code, $summary['subtotal'], $summary['items'], current_user()['id'] ?? null);
        if (! $validation['valid']) {
            return ['success' => false, 'message' => $validation['message']];
        }

        $this->carts->update((int) $cart['id'], ['coupon_code' => $code]);
        return [
            'success' => true,
            'message' => 'Voucher ' . $code . ' berhasil diterapkan (Hemat ' . format_rupiah($validation['discount_amount']) . ').',
            'summary' => $this->getCartSummary(),
        ];
    }

    public function updateShippingEstimate(string $province, string $city = ''): array
    {
        $cart = $this->getOrCreateCart();
        $summary = $this->getCartSummary();
        $cost = $this->calculateShippingCost($province, $summary['subtotal'], $summary['total_weight_grams']);

        $this->carts->update((int) $cart['id'], [
            'shipping_province' => $province,
            'shipping_city'     => $city,
            'shipping_cost'     => $cost,
        ]);

        return ['success' => true, 'shipping_cost' => $cost, 'summary' => $this->getCartSummary()];
    }

    public function calculateShippingCost(string $province, float $subtotal, int $totalWeightGrams = 500, string $serviceTier = 'reguler'): float
    {
        if (trim($province) === '') {
            return 0.0;
        }

        $freeMin = (float) $this->settings->get('free_shipping_min', 1500000);
        if ($serviceTier !== 'express' && $freeMin > 0 && $subtotal >= $freeMin) {
            return 0.0;
        }

        $jabodetabek = ['DKI Jakarta', 'Banten', 'Jawa Barat'];
        $jawaBali    = ['Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur', 'Bali'];

        if (in_array($province, $jabodetabek, true)) {
            $baseRate = (float) $this->settings->get('shipping_jabodetabek', 18000);
        } elseif (in_array($province, $jawaBali, true)) {
            $baseRate = (float) $this->settings->get('shipping_jawa_bali', 28000);
        } else {
            $baseRate = (float) $this->settings->get('shipping_luar_jawa', 48000);
        }

        $kgMultiplier = max(1, (int) ceil($totalWeightGrams / 1000));
        $cost         = $baseRate * $kgMultiplier;

        if ($serviceTier === 'express') {
            $expressMult = max(1.2, (float) $this->settings->get('shipping_express_multiplier', 1.6));
            $cost        = round(($cost * $expressMult) / 1000) * 1000;
        }

        return (float) $cost;
    }

    public function validateCoupon(string $code, float $subtotal, array $cartItems, ?int $userId = null): array
    {
        $code   = strtoupper(trim($code));
        $coupon = (new CouponModel())->where('code', $code)->where('is_active', 1)->first();

        if (! $coupon) {
            return ['valid' => false, 'message' => 'Kode voucher tidak ditemukan atau tidak aktif.', 'discount_amount' => 0];
        }

        $now = time();
        if (strtotime($coupon['start_date']) > $now) {
            return ['valid' => false, 'message' => 'Periode promo voucher belum dimulai.', 'discount_amount' => 0];
        }
        if (strtotime($coupon['end_date']) < $now) {
            return ['valid' => false, 'message' => 'Masa berlaku voucher telah berakhir.', 'discount_amount' => 0];
        }

        if ($coupon['usage_limit'] !== null && (int) $coupon['used_count'] >= (int) $coupon['usage_limit']) {
            return ['valid' => false, 'message' => 'Kuota penggunaan voucher ini telah habis.', 'discount_amount' => 0];
        }

        if ($userId) {
            $userUsed = db_connect()->table('coupon_usages')
                ->where('coupon_id', (int) $coupon['id'])
                ->where('user_id', $userId)
                ->countAllResults();

            if ((int) $coupon['usage_limit_per_user'] > 0 && $userUsed >= (int) $coupon['usage_limit_per_user']) {
                return ['valid' => false, 'message' => 'Anda telah mencapai batas maksimum pemakaian voucher ini.', 'discount_amount' => 0];
            }
        }

        $minPurchase = (float) $coupon['min_purchase'];
        if ($subtotal < $minPurchase) {
            return ['valid' => false, 'message' => 'Minimum belanja untuk voucher ini adalah ' . format_rupiah($minPurchase) . '.', 'discount_amount' => 0];
        }

        $eligibleSubtotal = $subtotal;
        if (! empty($coupon['category_id'])) {
            $catId            = (int) $coupon['category_id'];
            $eligibleSubtotal = 0.0;
            $db               = db_connect();
            foreach ($cartItems as $ci) {
                $inCat = $db->table('product_category')
                    ->where('product_id', (int) $ci['product_id'])
                    ->where('category_id', $catId)
                    ->countAllResults();
                if ($inCat > 0 || (int) ($ci['category_id'] ?? 0) === $catId) {
                    $eligibleSubtotal += (float) $ci['line_total'];
                }
            }
            if ($eligibleSubtotal <= 0) {
                return ['valid' => false, 'message' => 'Voucher ini hanya berlaku untuk kategori produk tertentu.', 'discount_amount' => 0];
            }
        }

        if ($coupon['discount_type'] === 'percentage') {
            $discount = round($eligibleSubtotal * ((float) $coupon['discount_value'] / 100), 0);
            if ($coupon['max_discount'] !== null && (float) $coupon['max_discount'] > 0) {
                $discount = min($discount, (float) $coupon['max_discount']);
            }
        } else {
            $discount = min($eligibleSubtotal, (float) $coupon['discount_value']);
        }

        return [
            'valid'           => true,
            'coupon'          => $coupon,
            'discount_amount' => (float) $discount,
            'message'         => 'Voucher valid.',
        ];
    }

    public function getCartSummary(?string $overrideProvince = null): array
    {
        $cart = $this->getOrCreateCart();
        $db   = db_connect();

        $rows = $db->table('cart_items ci')
            ->select('ci.*, p.name as product_name, p.slug as product_slug, p.sku as product_sku, p.main_image, p.base_price, p.discount_price as product_discount_price, p.stock as product_stock, p.weight_grams as product_weight, p.volume_ml as product_volume, p.is_active as product_active, p.category_id, b.name as brand_name, c.discount_percent as category_discount_percent, pv.sku as variant_sku, pv.variant_name, pv.volume_ml as variant_volume, pv.price as variant_price, pv.discount_price as variant_discount_price, pv.stock as variant_stock, pv.weight_grams as variant_weight, pv.is_active as variant_active')
            ->join('products p', 'p.id = ci.product_id')
            ->join('brands b', 'b.id = p.brand_id', 'left')
            ->join('categories c', 'c.id = p.category_id', 'left')
            ->join('product_variants pv', 'pv.id = ci.product_variant_id', 'left')
            ->where('ci.cart_id', (int) $cart['id'])
            ->orderBy('ci.id', 'ASC')
            ->get()
            ->getResultArray();

        $items               = [];
        $subtotal            = 0.0;
        $productSavingsTotal = 0.0;
        $totalQty            = 0;
        $totalWeight         = 0;
        $hasStockIssue       = false;

        foreach ($rows as $r) {
            $hasVariant = ! empty($r['product_variant_id']);
            $origPrice  = $hasVariant ? (float) $r['variant_price'] : (float) $r['base_price'];
            $discPrice  = $hasVariant
                ? ($r['variant_discount_price'] !== null ? (float) $r['variant_discount_price'] : null)
                : ($r['product_discount_price'] !== null ? (float) $r['product_discount_price'] : null);
            $catDisc    = (float) ($r['category_discount_percent'] ?? 0);

            $unitPrice = $origPrice;
            if ($discPrice !== null && $discPrice > 0 && $discPrice < $origPrice) {
                $unitPrice = $discPrice;
            } elseif ($catDisc > 0 && $origPrice > 0) {
                $unitPrice = round($origPrice * (1 - ($catDisc / 100)), 0);
            }

            $stockAvailable = $hasVariant ? (int) $r['variant_stock'] : (int) $r['product_stock'];
            $isActive       = ((int) $r['product_active'] === 1) && (! $hasVariant || (int) $r['variant_active'] === 1);
            $qty            = (int) $r['quantity'];
            $weight         = $hasVariant ? (int) $r['variant_weight'] : (int) $r['product_weight'];
            $lineTotal      = $unitPrice * $qty;
            $lineSavings    = max(0, ($origPrice - $unitPrice) * $qty);

            $itemValid = $isActive && $stockAvailable >= $qty && $qty > 0;
            if (! $itemValid) {
                $hasStockIssue = true;
            }

            $subtotal            += $lineTotal;
            $productSavingsTotal += $lineSavings;
            $totalQty            += $qty;
            $totalWeight         += ($weight * $qty);

            $items[] = [
                'id'                 => (int) $r['id'],
                'product_id'         => (int) $r['product_id'],
                'product_variant_id' => $hasVariant ? (int) $r['product_variant_id'] : null,
                'category_id'        => (int) ($r['category_id'] ?? 0),
                'product_name'       => $r['product_name'],
                'product_slug'       => $r['product_slug'],
                'brand_name'         => $r['brand_name'],
                'variant_name'       => $hasVariant ? $r['variant_name'] : ($r['product_volume'] . ' ml'),
                'sku'                => $hasVariant ? $r['variant_sku'] : $r['product_sku'],
                'volume_ml'          => $hasVariant ? (int) $r['variant_volume'] : (int) $r['product_volume'],
                'weight_grams'       => $weight,
                'image'              => $r['main_image'],
                'original_price'     => $origPrice,
                'unit_price'         => $unitPrice,
                'quantity'           => $qty,
                'stock_available'    => $stockAvailable,
                'is_valid'           => $itemValid,
                'line_total'         => $lineTotal,
            ];
        }

        $couponCode     = $cart['coupon_code'] ?? null;
        $couponDiscount = 0.0;
        $couponData     = null;
        $couponError    = null;

        if (! empty($couponCode) && ! empty($items)) {
            $check = $this->validateCoupon($couponCode, $subtotal, $items, current_user()['id'] ?? null);
            if ($check['valid']) {
                $couponDiscount = $check['discount_amount'];
                $couponData     = $check['coupon'];
            } else {
                $couponError = $check['message'];
                $this->carts->update((int) $cart['id'], ['coupon_code' => null]);
                $couponCode = null;
            }
        }

        $province     = $overrideProvince !== null ? $overrideProvince : (string) ($cart['shipping_province'] ?? '');
        $shippingCost = (! empty($items) && $province !== '')
            ? $this->calculateShippingCost($province, $subtotal, $totalWeight)
            : 0.0;

        $grandTotal = max(0, $subtotal - $couponDiscount + $shippingCost);

        return [
            'cart'                   => $cart,
            'items'                  => $items,
            'total_qty'              => $totalQty,
            'total_weight_grams'     => $totalWeight,
            'subtotal'               => $subtotal,
            'product_discount_total' => $productSavingsTotal,
            'coupon_code'            => $couponCode,
            'coupon'                 => $couponData,
            'coupon_discount'        => $couponDiscount,
            'coupon_error'           => $couponError,
            'shipping_province'      => $province,
            'shipping_city'          => $cart['shipping_city'] ?? '',
            'shipping_cost'          => $shippingCost,
            'grand_total'            => $grandTotal,
            'has_stock_issue'        => $hasStockIssue,
        ];
    }

    public function clearCart(): void
    {
        $cart = $this->getOrCreateCart();
        $this->cartItems->where('cart_id', (int) $cart['id'])->delete();
        $this->carts->update((int) $cart['id'], ['coupon_code' => null, 'shipping_cost' => 0]);
    }
}
