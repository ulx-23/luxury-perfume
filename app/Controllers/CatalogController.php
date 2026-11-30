<?php

namespace App\Controllers;

use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;
use App\Services\InventoryService;

class CatalogController extends BaseController
{
    public function index()
    {
        (new InventoryService())->releaseExpiredReservations();

        $perPage = (int) ($this->request->getGet('per_page') ?: 9);
        if (! in_array($perPage, [9, 12, 24], true)) {
            $perPage = 9;
        }

        $filters = [
            'q'              => trim((string) $this->request->getGet('q')),
            'notes'          => trim((string) $this->request->getGet('notes')),
            'category'       => trim((string) $this->request->getGet('category')),
            'categories'     => (array) ($this->request->getGet('categories') ?? []),
            'brand'          => trim((string) $this->request->getGet('brand')),
            'brands'         => (array) ($this->request->getGet('brands') ?? []),
            'gender'         => trim((string) $this->request->getGet('gender')),
            'genders'        => (array) ($this->request->getGet('genders') ?? []),
            'concentration'  => trim((string) $this->request->getGet('concentration')),
            'concentrations' => (array) ($this->request->getGet('concentrations') ?? []),
            'volume'         => trim((string) $this->request->getGet('volume')),
            'min_price'      => trim((string) $this->request->getGet('min_price')),
            'max_price'      => trim((string) $this->request->getGet('max_price')),
            'rating'         => trim((string) $this->request->getGet('rating')),
            'availability'   => trim((string) $this->request->getGet('availability')),
            'discounted'     => trim((string) $this->request->getGet('discounted')),
            'sort'           => trim((string) ($this->request->getGet('sort') ?: 'newest')),
            'per_page'       => $perPage,
        ];

        $productModel = new ProductModel();
        $result       = $productModel->getFilteredCatalog($filters, $perPage);

        $categories = (new CategoryModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll();
        $brands     = (new BrandModel())->where('is_active', 1)->orderBy('name', 'ASC')->findAll();

        // Contextual Catalog Header (Active Category or Brand Title & Description — Section 5.1)
        $catalogTitle = 'Koleksi Haute Parfumerie';
        $catalogDesc  = 'Eksplorasi mahakarya parfum kurasi berdasarkan arsitektur notes, konsentrasi, ukuran flacon, dan rumah parfum.';

        $singleCat = $filters['category'] ?: (count($filters['categories']) === 1 ? $filters['categories'][0] : '');
        $singleBr  = $filters['brand'] ?: (count($filters['brands']) === 1 ? $filters['brands'][0] : '');

        if ($singleCat !== '') {
            foreach ($categories as $c) {
                if ($c['slug'] === $singleCat || (string) $c['id'] === (string) $singleCat) {
                    $catalogTitle = $c['name'];
                    $catalogDesc  = $c['description'] ?: $catalogDesc;
                    break;
                }
            }
        } elseif ($singleBr !== '') {
            foreach ($brands as $b) {
                if ($b['slug'] === $singleBr || (string) $b['id'] === (string) $singleBr) {
                    $catalogTitle = $b['name'];
                    $catalogDesc  = $b['description'] ?: $catalogDesc;
                    break;
                }
            }
        } elseif ($filters['gender'] !== '') {
            $catalogTitle = 'Koleksi Parfum ' . $filters['gender'];
        } elseif ($filters['discounted'] !== '') {
            $catalogTitle = 'Special Offers & Privilège';
        }

        $volumesRows = db_connect()->table('product_variants')
            ->select('DISTINCT(volume_ml) as volume_ml', false)
            ->where('is_active', 1)
            ->orderBy('volume_ml', 'ASC')
            ->get()
            ->getResultArray();
        $volumes = array_column($volumesRows, 'volume_ml');

        $wishlistIds = [];
        if ($u = current_user()) {
            $rows        = db_connect()->table('wishlists')->select('product_id')->where('user_id', (int) $u['id'])->get()->getResultArray();
            $wishlistIds = array_map('intval', array_column($rows, 'product_id'));
        }

        return view('storefront/catalog', [
            'metaTitle'       => $catalogTitle . ' | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'metaDescription' => $catalogDesc,
            'catalogTitle'    => $catalogTitle,
            'catalogDesc'     => $catalogDesc,
            'products'        => $result['products'],
            'totalProducts'   => $result['total'],
            'pager'           => $result['pager'],
            'filters'         => $filters,
            'categories'      => $categories,
            'brands'          => $brands,
            'volumes'         => $volumes,
            'concentrations'  => ['Extrait de Parfum', 'Eau de Parfum', 'Eau de Toilette', 'Eau de Cologne'],
            'genders'         => ['Unisex', 'Pria', 'Wanita'],
            'popularNotes'    => ['Oud', 'Rose', 'Bergamot', 'Sandalwood', 'Vanilla', 'Jasmine', 'Neroli', 'Amber', 'Vetiver', 'Saffron'],
            'userWishlistIds' => $wishlistIds,
        ]);
    }

    public function detail(string $slug)
    {
        (new InventoryService())->releaseExpiredReservations();

        $productModel = new ProductModel();
        $product      = $productModel->findActiveBySlug($slug);
        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Parfum tidak ditemukan.');
        }

        $catDiscount = (float) ($product['category_discount_percent'] ?? 0);
        $variants    = (new ProductVariantModel())->getActiveForProduct((int) $product['id'], $catDiscount);
        $gallery     = (new ProductImageModel())
            ->where('product_id', (int) $product['id'])
            ->orderBy('is_primary', 'DESC')
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        if (empty($gallery) && ! empty($product['main_image'])) {
            $gallery = [['image_path' => $product['main_image'], 'alt_text' => $product['name'], 'is_primary' => 1]];
        }

        $defaultVariant = null;
        foreach ($variants as $v) {
            if ((int) $v['is_default'] === 1 && (int) $v['stock'] > 0) {
                $defaultVariant = $v;
                break;
            }
        }
        if (! $defaultVariant && ! empty($variants)) {
            foreach ($variants as $v) {
                if ((int) $v['stock'] > 0) {
                    $defaultVariant = $v;
                    break;
                }
            }
            $defaultVariant = $defaultVariant ?? $variants[0];
        }

        // Reviews + Filter (all, 5..1 star, with_photo)
        $revFilter  = trim((string) $this->request->getGet('review_filter'));
        $revBuilder = db_connect()->table('reviews r')
            ->select('r.*, u.full_name, u.avatar')
            ->join('users u', 'u.id = r.user_id')
            ->where('r.product_id', (int) $product['id'])
            ->where('r.status', 'approved');

        if ($revFilter === 'with_photo') {
            $revBuilder->where('r.photo_path IS NOT NULL', null, false)->where('r.photo_path !=', '');
        } elseif (in_array($revFilter, ['5', '4', '3', '2', '1'], true)) {
            $revBuilder->where('r.rating', (int) $revFilter);
        }

        $reviews = $revBuilder->orderBy('r.id', 'DESC')->get()->getResultArray();

        // Rating star distribution
        $distRows = db_connect()->table('reviews')
            ->select('rating, COUNT(id) as cnt')
            ->where('product_id', (int) $product['id'])
            ->where('status', 'approved')
            ->groupBy('rating')
            ->get()
            ->getResultArray();
        $ratingBreakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($distRows as $dr) {
            $ratingBreakdown[(int) $dr['rating']] = (int) $dr['cnt'];
        }

        $relatedRaw = $productModel->select('products.*, brands.name as brand_name, categories.discount_percent as category_discount_percent')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1)
            ->where('products.id !=', (int) $product['id'])
            ->groupStart()
                ->where('products.category_id', $product['category_id'])
                ->orWhere('products.brand_id', $product['brand_id'])
                ->orWhere('products.gender', $product['gender'])
            ->groupEnd()
            ->findAll(4);
        $relatedProducts = $productModel->enrichProductsPricing($relatedRaw);

        $wishlistIds = [];
        if ($u = current_user()) {
            $rows        = db_connect()->table('wishlists')->select('product_id')->where('user_id', (int) $u['id'])->get()->getResultArray();
            $wishlistIds = array_map('intval', array_column($rows, 'product_id'));
        }

        $eligibleOrderItem = null;
        if ($u = current_user()) {
            $eligibleOrderItem = db_connect()->table('order_items oi')
                ->select('oi.id as order_item_id, oi.order_id, o.order_number')
                ->join('orders o', 'o.id = oi.order_id')
                ->where('o.user_id', (int) $u['id'])
                ->where('o.order_status', 'completed')
                ->where('oi.product_id', (int) $product['id'])
                ->where('oi.is_reviewed', 0)
                ->orderBy('oi.id', 'DESC')
                ->get()
                ->getRowArray();
        }

        return view('storefront/product_detail', [
            'metaTitle'         => $product['meta_title'] ?: ($product['name'] . ' | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE')),
            'metaDescription'   => $product['meta_description'] ?: $product['short_description'],
            'ogType'            => 'product',
            'ogImage'           => media_url($product['main_image']),
            'product'           => $product,
            'variants'          => $variants,
            'defaultVariant'    => $defaultVariant,
            'gallery'           => $gallery,
            'reviews'           => $reviews,
            'reviewFilter'      => $revFilter,
            'ratingBreakdown'   => $ratingBreakdown,
            'relatedProducts'   => $relatedProducts,
            'userWishlistIds'   => $wishlistIds,
            'eligibleOrderItem' => $eligibleOrderItem,
        ]);
    }

    /**
     * JSON Autocomplete Search Endpoint (GET /api/search/suggest?q=...)
     */
    public function suggest()
    {
        $q    = trim((string) $this->request->getGet('q'));
        $data = (new ProductModel())->searchAutocomplete($q);
        return $this->response->setJSON($data);
    }

    /**
     * JSON Quick View Modal Endpoint (GET /api/product/quick-view/(:num))
     */
    public function quickView(int $id)
    {
        $product = (new ProductModel())->findActiveById($id);
        if (! $product) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Parfum tidak ditemukan.',
            ]);
        }

        $variants       = (new ProductVariantModel())->getActiveForProduct($id, (float) ($product['category_discount_percent'] ?? 0));
        $defaultVariant = null;
        foreach ($variants as $v) {
            if ((int) $v['is_default'] === 1 && (int) $v['stock'] > 0) {
                $defaultVariant = $v;
                break;
            }
        }
        $defaultVariant = $defaultVariant ?? ($variants[0] ?? null);

        $html = view('partials/quick_view_content', [
            'product'        => $product,
            'variants'       => $variants,
            'defaultVariant' => $defaultVariant,
        ]);

        return $this->response->setJSON([
            'success' => true,
            'html'    => $html,
        ]);
    }
}
