<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Models\InventoryMovementModel;
use App\Models\ProductImageModel;
use App\Models\ProductModel;
use App\Models\ProductVariantModel;
use App\Services\AuditService;
use App\Services\LandingPageService;

class ProductController extends BaseController
{
    private ProductModel $products;
    private ProductVariantModel $variants;
    private ProductImageModel $images;

    public function __construct()
    {
        $this->products = new ProductModel();
        $this->variants = new ProductVariantModel();
        $this->images   = new ProductImageModel();
    }

    /**
     * READ (List + Multi-Filter + Pagination)
     */
    public function index()
    {
        $filters = [
            'q'           => trim((string) $this->request->getGet('q')),
            'category_id' => trim((string) $this->request->getGet('category_id')),
            'brand_id'    => trim((string) $this->request->getGet('brand_id')),
            'status'      => trim((string) $this->request->getGet('status')),
            'stock'       => trim((string) $this->request->getGet('stock')),
        ];

        $builder = $this->products->select('products.*, brands.name as brand_name, categories.name as category_name, (SELECT COUNT(*) FROM product_variants pv WHERE pv.product_id = products.id AND pv.is_active = 1) as variants_count')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left');

        if ($filters['q'] !== '') {
            $builder->groupStart()
                ->like('products.name', $filters['q'])
                ->orLike('products.sku', $filters['q'])
                ->orLike('brands.name', $filters['q'])
                ->groupEnd();
        }
        if ($filters['category_id'] !== '') {
            $builder->where('products.category_id', (int) $filters['category_id']);
        }
        if ($filters['brand_id'] !== '') {
            $builder->where('products.brand_id', (int) $filters['brand_id']);
        }
        if ($filters['status'] === 'active') {
            $builder->where('products.is_active', 1);
        } elseif ($filters['status'] === 'inactive') {
            $builder->where('products.is_active', 0);
        }
        if ($filters['stock'] === 'low') {
            $builder->where('products.stock <= products.low_stock_threshold', null, false)->where('products.stock >', 0);
        } elseif ($filters['stock'] === 'out') {
            $builder->where('products.stock <=', 0);
        }

        $items      = $builder->orderBy('products.id', 'DESC')->paginate(15, 'admin_products');
        $categories = (new CategoryModel())->orderBy('name', 'ASC')->findAll();
        $brands     = (new BrandModel())->orderBy('name', 'ASC')->findAll();

        return view('admin/products/index', [
            'pageTitle'  => 'Products & Multi-Size Variants',
            'adminNav'   => 'products',
            'products'   => $items,
            'pager'      => $this->products->pager,
            'filters'    => $filters,
            'categories' => $categories,
            'brands'     => $brands,
        ]);
    }

    /**
     * READ (Single Product Complete Detail, Variants, Gallery & Stock History)
     */
    public function show(int $id)
    {
        $product = $this->products->select('products.*, brands.name as brand_name, brands.country_origin as brand_origin, categories.name as category_name')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.id', $id)
            ->first();

        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk parfum tidak ditemukan.');
        }

        $variants  = $this->variants->where('product_id', $id)->orderBy('volume_ml', 'ASC')->findAll();
        $gallery   = $this->images->where('product_id', $id)->orderBy('sort_order', 'ASC')->findAll();
        $db        = db_connect();
        $extraCats = $db->table('product_category pc')
            ->select('c.name, c.slug')
            ->join('categories c', 'c.id = pc.category_id')
            ->where('pc.product_id', $id)
            ->get()
            ->getResultArray();

        $movements = $db->table('inventory_movements im')
            ->select('im.*, pv.variant_name, u.full_name as actor_name')
            ->join('product_variants pv', 'pv.id = im.product_variant_id', 'left')
            ->join('users u', 'u.id = im.created_by', 'left')
            ->where('im.product_id', $id)
            ->orderBy('im.id', 'DESC')
            ->limit(15)
            ->get()
            ->getResultArray();

        return view('admin/products/show', [
            'pageTitle' => 'Detail Parfum: ' . $product['name'],
            'adminNav'  => 'products',
            'product'   => $product,
            'variants'  => $variants,
            'gallery'   => $gallery,
            'extraCats' => $extraCats,
            'movements' => $movements,
        ]);
    }

    /**
     * Bulk Actions on Selected Products
     */
    public function bulkAction()
    {
        $ids    = array_values(array_filter(array_map('intval', (array) ($this->request->getPost('product_ids') ?? []))));
        $action = trim((string) $this->request->getPost('bulk_action'));

        if (empty($ids)) {
            return redirect()->back()->with('error', 'Pilih minimal satu produk terlebih dahulu.');
        }

        $db = db_connect();
        switch ($action) {
            case 'activate':
                $this->products->whereIn('id', $ids)->set(['is_active' => 1])->update();
                $msg = count($ids) . ' produk berhasil diaktifkan.';
                break;
            case 'deactivate':
                $this->products->whereIn('id', $ids)->set(['is_active' => 0])->update();
                $msg = count($ids) . ' produk berhasil dinonaktifkan.';
                break;
            case 'feature':
                $this->products->whereIn('id', $ids)->set(['is_featured' => 1])->update();
                $msg = count($ids) . ' produk ditandai sebagai Signature Collection.';
                break;
            case 'unfeature':
                $this->products->whereIn('id', $ids)->set(['is_featured' => 0])->update();
                $msg = count($ids) . ' produk dihapus dari Signature Collection.';
                break;
            case 'delete':
                // Detach historical order_items FK so past transaction records stay intact
                $db->table('order_items')->whereIn('product_id', $ids)->update([
                    'product_id'         => null,
                    'product_variant_id' => null,
                ]);
                $this->products->whereIn('id', $ids)->delete();
                $msg = count($ids) . ' produk berhasil dihapus.';
                break;
            default:
                return redirect()->back()->with('error', 'Pilih aksi massal yang valid.');
        }

        (new LandingPageService())->invalidateCache();
        AuditService::log('bulk_' . $action, 'products', $msg . ' IDs: ' . implode(',', $ids));
        return redirect()->to(base_url('admin/products'))->with('success', $msg);
    }

    /**
     * CREATE Form
     */
    public function create()
    {
        return $this->renderForm(null);
    }

    /**
     * UPDATE Form
     */
    public function edit(int $id)
    {
        $product = $this->products->find($id);
        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        return $this->renderForm($product);
    }

    /**
     * DUPLICATE Product & Multi-Size Variants
     */
    public function duplicate(int $id)
    {
        $src = $this->products->find($id);
        if (! $src) {
            return redirect()->to(base_url('admin/products'))->with('error', 'Produk sumber tidak ditemukan.');
        }

        $suffix  = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        $newSku  = substr($src['sku'], 0, 60) . '-CP' . $suffix;
        $newName = $src['name'] . ' (Copy)';
        $newSlug = url_title($src['slug'] . '-copy-' . strtolower($suffix), '-', true);

        $copyData = $src;
        unset($copyData['id'], $copyData['created_at'], $copyData['updated_at']);
        $copyData['sku']          = $newSku;
        $copyData['name']         = $newName;
        $copyData['slug']         = $newSlug;
        $copyData['is_active']    = 0; // Created as draft/inactive until reviewed
        $copyData['sold_count']   = 0;
        $copyData['rating_avg']   = 0;
        $copyData['rating_count'] = 0;

        $db = db_connect();
        $db->transStart();

        $newId = (int) $this->products->insert($copyData);

        $srcCats = $db->table('product_category')->where('product_id', $id)->get()->getResultArray();
        foreach ($srcCats as $sc) {
            $db->table('product_category')->insert([
                'product_id'  => $newId,
                'category_id' => (int) $sc['category_id'],
            ]);
        }

        $srcVars = $this->variants->where('product_id', $id)->where('is_active', 1)->findAll();
        foreach ($srcVars as $i => $sv) {
            $vCopy = $sv;
            unset($vCopy['id'], $vCopy['created_at'], $vCopy['updated_at']);
            $vCopy['product_id']     = $newId;
            $vCopy['sku']            = $newSku . '-' . ($sv['volume_ml'] ?: ($i + 1));
            $vCopy['reserved_stock'] = 0;
            $this->variants->insert($vCopy);
        }

        $this->products->syncAggregateStock($newId);
        $db->transComplete();

        AuditService::log('duplicate_product', 'products', 'Duplikasi produk #' . $id . ' menjadi #' . $newId . ' (' . $newName . ')', 'product', $newId);

        return redirect()->to(base_url('admin/products/edit/' . $newId))
            ->with('success', 'Produk berhasil diduplikasi sebagai Nonaktif (Draft). Silakan sesuaikan detail & aktifkan.');
    }

    private function renderForm(?array $product)
    {
        $categories = (new CategoryModel())->orderBy('sort_order', 'ASC')->findAll();
        $brands     = (new BrandModel())->orderBy('name', 'ASC')->findAll();
        $variants   = [];
        $gallery    = [];
        $catIds     = [];

        if ($product) {
            $variants = $this->variants->where('product_id', (int) $product['id'])->where('is_active', 1)->orderBy('volume_ml', 'ASC')->findAll();
            $gallery  = $this->images->where('product_id', (int) $product['id'])->orderBy('sort_order', 'ASC')->findAll();
            $rows     = db_connect()->table('product_category')->where('product_id', (int) $product['id'])->get()->getResultArray();
            $catIds   = array_map('intval', array_column($rows, 'category_id'));
        }

        return view('admin/products/form', [
            'pageTitle'    => $product ? ('Edit Parfum: ' . $product['name']) : 'Tambah Produk Parfum Baru',
            'adminNav'     => 'products',
            'product'      => $product,
            'variants'     => $variants,
            'gallery'      => $gallery,
            'selectedCats' => $catIds,
            'categories'   => $categories,
            'brands'       => $brands,
        ]);
    }

    /**
     * CREATE / UPDATE Persist Handler
     */
    public function save()
    {
        $id   = (int) $this->request->getPost('id');
        $name = trim((string) $this->request->getPost('name'));
        $sku  = strtoupper(trim((string) $this->request->getPost('sku')));
        $slug = url_title(trim((string) ($this->request->getPost('slug') ?: $name)), '-', true);

        if ($name === '' || $sku === '') {
            return redirect()->back()->withInput()->with('error', 'Nama produk dan SKU utama wajib diisi.');
        }

        $skuCheck = $this->products->where('sku', $sku);
        if ($id > 0) {
            $skuCheck->where('id !=', $id);
        }
        if ($skuCheck->first()) {
            return redirect()->back()->withInput()->with('error', 'SKU utama "' . $sku . '" sudah digunakan produk lain.');
        }

        $slugCheck = $this->products->where('slug', $slug);
        if ($id > 0) {
            $slugCheck->where('id !=', $id);
        }
        if ($slugCheck->first()) {
            $slug .= '-' . time();
        }

        $discRaw = trim((string) $this->request->getPost('discount_price'));
        $payload = [
            'brand_id'            => $this->request->getPost('brand_id') ? (int) $this->request->getPost('brand_id') : null,
            'category_id'         => $this->request->getPost('category_id') ? (int) $this->request->getPost('category_id') : null,
            'sku'                 => $sku,
            'name'                => $name,
            'slug'                => $slug,
            'short_description'   => trim((string) $this->request->getPost('short_description')),
            'description'         => (string) $this->request->getPost('description'),
            'base_price'          => max(0, (float) $this->request->getPost('base_price')),
            'discount_price'      => $discRaw !== '' ? (float) $discRaw : null,
            'weight_grams'        => max(50, (int) ($this->request->getPost('weight_grams') ?: 350)),
            'volume_ml'           => max(5, (int) ($this->request->getPost('volume_ml') ?: 100)),
            'concentration'       => trim((string) ($this->request->getPost('concentration') ?: 'Eau de Parfum')),
            'gender'              => trim((string) ($this->request->getPost('gender') ?: 'Unisex')),
            'fragrance_family'    => trim((string) $this->request->getPost('fragrance_family')),
            'scent_character'     => trim((string) $this->request->getPost('scent_character')),
            'longevity_info'      => trim((string) $this->request->getPost('longevity_info')),
            'sillage_info'        => trim((string) $this->request->getPost('sillage_info')),
            'top_notes'           => trim((string) $this->request->getPost('top_notes')),
            'middle_notes'        => trim((string) $this->request->getPost('middle_notes')),
            'base_notes'          => trim((string) $this->request->getPost('base_notes')),
            'is_featured'         => $this->request->getPost('is_featured') === '1' ? 1 : 0,
            'is_recommended'      => $this->request->getPost('is_recommended') === '1' ? 1 : 0,
            'is_flash_sale'       => $this->request->getPost('is_flash_sale') === '1' ? 1 : 0,
            'flash_sale_end'      => $this->request->getPost('flash_sale_end') ?: null,
            'is_active'           => $this->request->getPost('is_active') === '1' ? 1 : 0,
            'low_stock_threshold' => max(1, (int) ($this->request->getPost('low_stock_threshold') ?: 5)),
            'meta_title'          => trim((string) ($this->request->getPost('meta_title') ?: ($name . ' | L\'ESSENCE'))),
            'meta_description'    => trim((string) ($this->request->getPost('meta_description') ?: $this->request->getPost('short_description'))),
        ];

        $validMime = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];

        // Support Media Library path OR Direct File Upload for Main & Hover Image
        $pickedMain  = trim((string) $this->request->getPost('main_image_path'));
        $pickedHover = trim((string) $this->request->getPost('hover_image_path'));
        if ($pickedMain !== '') {
            $payload['main_image'] = $pickedMain;
        }
        if ($pickedHover !== '') {
            $payload['hover_image'] = $pickedHover;
        }

        $mainFile = $this->request->getFile('main_image');
        if ($mainFile && $mainFile->isValid() && ! $mainFile->hasMoved() && in_array($mainFile->getMimeType(), $validMime, true) && $mainFile->getSizeByUnit('mb') <= 4) {
            $fname = 'prod_' . $slug . '_' . time() . '.' . $mainFile->getExtension();
            $mainFile->move(FCPATH . 'uploads/products', $fname);
            $payload['main_image'] = 'uploads/products/' . $fname;
        } elseif ($id === 0 && empty($payload['main_image'])) {
            $payload['main_image'] = 'uploads/products/oud-velours.webp';
        }

        $hoverFile = $this->request->getFile('hover_image');
        if ($hoverFile && $hoverFile->isValid() && ! $hoverFile->hasMoved() && in_array($hoverFile->getMimeType(), $validMime, true) && $hoverFile->getSizeByUnit('mb') <= 4) {
            $hname = 'hover_' . $slug . '_' . time() . '.' . $hoverFile->getExtension();
            $hoverFile->move(FCPATH . 'uploads/products', $hname);
            $payload['hover_image'] = 'uploads/products/' . $hname;
        }

        $db = db_connect();
        $db->transStart();

        if ($id > 0) {
            $this->products->update($id, $payload);
            $productId = $id;
        } else {
            $productId = (int) $this->products->insert($payload);
        }

        $extraCats = (array) ($this->request->getPost('extra_categories') ?? []);
        if (! empty($payload['category_id'])) {
            $extraCats[] = $payload['category_id'];
        }
        $extraCats = array_unique(array_filter(array_map('intval', $extraCats)));
        $db->table('product_category')->where('product_id', $productId)->delete();
        foreach ($extraCats as $cid) {
            $db->table('product_category')->insert(['product_id' => $productId, 'category_id' => $cid]);
        }

        $galleryFiles = $this->request->getFileMultiple('gallery_images');
        if ($galleryFiles) {
            foreach ($galleryFiles as $gf) {
                if ($gf && $gf->isValid() && ! $gf->hasMoved() && $gf->getSizeByUnit('mb') <= 4) {
                    $gname = 'gal_' . $productId . '_' . bin2hex(random_bytes(3)) . '.' . $gf->getExtension();
                    $gf->move(FCPATH . 'uploads/products', $gname);
                    $this->images->insert([
                        'product_id' => $productId,
                        'image_path' => 'uploads/products/' . $gname,
                        'alt_text'   => $name,
                        'is_primary' => 0,
                        'sort_order' => 10,
                    ]);
                }
            }
        }

        // Sync Variants
        $varIds     = (array) ($this->request->getPost('var_id') ?? []);
        $varNames   = (array) ($this->request->getPost('var_name') ?? []);
        $varSkus    = (array) ($this->request->getPost('var_sku') ?? []);
        $varVolumes = (array) ($this->request->getPost('var_volume') ?? []);
        $varPrices  = (array) ($this->request->getPost('var_price') ?? []);
        $varDiscs   = (array) ($this->request->getPost('var_discount') ?? []);
        $varStocks  = (array) ($this->request->getPost('var_stock') ?? []);
        $varWeights = (array) ($this->request->getPost('var_weight') ?? []);
        $defIndex   = (int) ($this->request->getPost('var_default_index') ?? 0);

        $keptVariantIds = [];
        foreach ($varNames as $idx => $vName) {
            $vName = trim((string) $vName);
            if ($vName === '') {
                continue;
            }
            $vid  = (int) ($varIds[$idx] ?? 0);
            $vSku = strtoupper(trim((string) ($varSkus[$idx] ?? '')));
            if ($vSku === '') {
                $vSku = $sku . '-' . ($varVolumes[$idx] ?? ($idx + 1));
            }
            $vVol    = max(1, (int) ($varVolumes[$idx] ?? 50));
            $vPrice  = max(0, (float) ($varPrices[$idx] ?? $payload['base_price']));
            $vDiscR  = trim((string) ($varDiscs[$idx] ?? ''));
            $vDisc   = $vDiscR !== '' ? (float) $vDiscR : null;
            $vStock  = max(0, (int) ($varStocks[$idx] ?? 0));
            $vWeight = max(50, (int) ($varWeights[$idx] ?? 250));

            $vData = [
                'product_id'     => $productId,
                'sku'            => $vSku,
                'variant_name'   => $vName,
                'volume_ml'      => $vVol,
                'price'          => $vPrice,
                'discount_price' => $vDisc,
                'weight_grams'   => $vWeight,
                'is_default'     => ($idx === $defIndex) ? 1 : 0,
                'is_active'      => 1,
            ];

            if ($vid > 0) {
                $oldVar         = $this->variants->find($vid);
                $vData['stock'] = $vStock;
                $this->variants->update($vid, $vData);
                $keptVariantIds[] = $vid;

                if ($oldVar && (int) $oldVar['stock'] !== $vStock) {
                    (new InventoryMovementModel())->insert([
                        'product_id'         => $productId,
                        'product_variant_id' => $vid,
                        'movement_type'      => 'adjustment',
                        'quantity'           => $vStock - (int) $oldVar['stock'],
                        'stock_before'       => (int) $oldVar['stock'],
                        'stock_after'        => $vStock,
                        'reference_code'     => 'PROD-EDIT',
                        'notes'              => 'Penyesuaian stok melalui form produk',
                        'created_by'         => current_user()['id'] ?? null,
                        'created_at'         => date('Y-m-d H:i:s'),
                    ]);
                }
            } else {
                $vData['stock']   = $vStock;
                $newVid           = (int) $this->variants->insert($vData);
                $keptVariantIds[] = $newVid;

                if ($vStock > 0) {
                    (new InventoryMovementModel())->insert([
                        'product_id'         => $productId,
                        'product_variant_id' => $newVid,
                        'movement_type'      => 'in',
                        'quantity'           => $vStock,
                        'stock_before'       => 0,
                        'stock_after'        => $vStock,
                        'reference_code'     => 'NEW-VARIANT',
                        'notes'              => 'Stok awal variasi baru',
                        'created_by'         => current_user()['id'] ?? null,
                        'created_at'         => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }

        if (! empty($keptVariantIds)) {
            $this->variants->where('product_id', $productId)->whereNotIn('id', $keptVariantIds)->set(['is_active' => 0])->update();
        }

        $this->products->syncAggregateStock($productId);

        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan produk & variasi. Pastikan SKU setiap variasi unik.');
        }

        (new LandingPageService())->invalidateCache();
        AuditService::log($id > 0 ? 'update_product' : 'create_product', 'products', 'Simpan produk: ' . $name, 'product', $productId);

        return redirect()->to(base_url('admin/products'))->with('success', 'Data produk parfum & variasi berhasil disimpan.');
    }

    /**
     * DELETE Single Product (Safely preserves historical order_items snapshot records)
     */
    public function delete(int $id)
    {
        $prod = $this->products->find($id);
        if (! $prod) {
            return redirect()->to(base_url('admin/products'))->with('error', 'Produk tidak ditemukan.');
        }

        $db = db_connect();
        $db->transStart();
        // Detach historical order_items FK so invoice history stays intact
        $db->table('order_items')->where('product_id', $id)->update([
            'product_id'         => null,
            'product_variant_id' => null,
        ]);
        $this->products->delete($id);
        $db->transComplete();

        (new LandingPageService())->invalidateCache();
        AuditService::log('delete_product', 'products', 'Hapus produk: ' . $prod['name'] . ' (' . $prod['sku'] . ')', 'product', $id);

        return redirect()->to(base_url('admin/products'))->with('success', 'Produk "' . $prod['name'] . '" berhasil dihapus.');
    }

    public function deleteImage(int $imageId)
    {
        $this->images->delete($imageId);
        return redirect()->back()->with('success', 'Foto galeri dihapus.');
    }
}
