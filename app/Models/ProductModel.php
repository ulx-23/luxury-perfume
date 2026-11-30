<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'brand_id', 'category_id', 'sku', 'name', 'slug', 'short_description',
        'description', 'base_price', 'discount_price', 'stock', 'low_stock_threshold',
        'weight_grams', 'volume_ml', 'concentration', 'gender', 'fragrance_family',
        'scent_character', 'longevity_info', 'sillage_info', 'top_notes', 'middle_notes',
        'base_notes', 'main_image', 'hover_image', 'is_featured', 'is_recommended',
        'is_flash_sale', 'flash_sale_end', 'is_active', 'sold_count', 'rating_avg',
        'rating_count', 'meta_title', 'meta_description',
    ];

    /**
     * Build filtered, sorted query for public catalog (supports single & multi-select filters, notes, rating, price range).
     */
    public function getFilteredCatalog(array $filters = [], int $perPage = 9): array
    {
        $builder = $this->select('products.*, brands.name as brand_name, brands.slug as brand_slug, categories.name as category_name, categories.slug as category_slug, categories.discount_percent as category_discount_percent')
            ->select('COALESCE(products.discount_price, products.base_price) as effective_price', false)
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1);

        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('products.name', $q)
                ->orLike('products.sku', $q)
                ->orLike('products.scent_character', $q)
                ->orLike('products.fragrance_family', $q)
                ->orLike('products.top_notes', $q)
                ->orLike('products.middle_notes', $q)
                ->orLike('products.base_notes', $q)
                ->orLike('brands.name', $q)
                ->groupEnd();
        }

        if (! empty($filters['notes'])) {
            $note = trim((string) $filters['notes']);
            $builder->groupStart()
                ->like('products.top_notes', $note)
                ->orLike('products.middle_notes', $note)
                ->orLike('products.base_notes', $note)
                ->orLike('products.scent_character', $note)
                ->orLike('products.fragrance_family', $note)
                ->groupEnd();
        }

        // Category filter (single slug/id OR multi-select array)
        $catList = [];
        if (! empty($filters['categories']) && is_array($filters['categories'])) {
            $catList = array_filter(array_map('trim', $filters['categories']));
        } elseif (! empty($filters['category'])) {
            $catList = [trim((string) $filters['category'])];
        }

        if (! empty($catList)) {
            $resolvedCatIds = [];
            foreach ($catList as $cVal) {
                if (is_numeric($cVal)) {
                    $resolvedCatIds[] = (int) $cVal;
                } else {
                    $cat = $this->db->table('categories')->select('id')->where('slug', $cVal)->where('is_active', 1)->get()->getRowArray();
                    if ($cat) {
                        $resolvedCatIds[] = (int) $cat['id'];
                    }
                }
            }
            if (! empty($resolvedCatIds)) {
                $builder->whereIn('products.id', static function ($sub) use ($resolvedCatIds) {
                    $sub->select('product_id')->from('product_category')->whereIn('category_id', $resolvedCatIds);
                });
            } else {
                $builder->where('1 = 0', null, false);
            }
        }

        // Brand filter (single OR multi-select)
        $brandList = [];
        if (! empty($filters['brands']) && is_array($filters['brands'])) {
            $brandList = array_filter(array_map('trim', $filters['brands']));
        } elseif (! empty($filters['brand'])) {
            $brandList = [trim((string) $filters['brand'])];
        }
        if (! empty($brandList)) {
            $numericBrands = array_filter($brandList, 'is_numeric');
            if (count($numericBrands) === count($brandList)) {
                $builder->whereIn('products.brand_id', array_map('intval', $brandList));
            } else {
                $builder->whereIn('brands.slug', $brandList);
            }
        }

        // Gender filter (single OR multi-select)
        $genderList = ! empty($filters['genders']) && is_array($filters['genders'])
            ? array_filter(array_map('trim', $filters['genders']))
            : (! empty($filters['gender']) ? [trim((string) $filters['gender'])] : []);
        if (! empty($genderList)) {
            $builder->whereIn('products.gender', $genderList);
        }

        // Concentration filter (single OR multi-select)
        $concList = ! empty($filters['concentrations']) && is_array($filters['concentrations'])
            ? array_filter(array_map('trim', $filters['concentrations']))
            : (! empty($filters['concentration']) ? [trim((string) $filters['concentration'])] : []);
        if (! empty($concList)) {
            $builder->whereIn('products.concentration', $concList);
        }

        // Volume filter
        if (! empty($filters['volume'])) {
            $vol = (int) $filters['volume'];
            $builder->whereIn('products.id', static function ($sub) use ($vol) {
                $sub->select('product_id')
                    ->from('product_variants')
                    ->where('volume_ml', $vol)
                    ->where('is_active', 1);
            });
        }

        // Price range
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $builder->where('COALESCE(products.discount_price, products.base_price) >=', (float) $filters['min_price']);
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $builder->where('COALESCE(products.discount_price, products.base_price) <=', (float) $filters['max_price']);
        }

        // Minimum Rating
        if (! empty($filters['rating']) && (float) $filters['rating'] > 0) {
            $builder->where('products.rating_avg >=', (float) $filters['rating']);
        }

        // Availability
        if (! empty($filters['availability'])) {
            if ($filters['availability'] === 'in_stock') {
                $builder->where('products.stock >', 0);
            } elseif ($filters['availability'] === 'out_of_stock') {
                $builder->where('products.stock <=', 0);
            }
        }

        if (! empty($filters['discounted'])) {
            $builder->groupStart()
                ->where('products.discount_price IS NOT NULL AND products.discount_price < products.base_price', null, false)
                ->orWhere('categories.discount_percent >', 0)
                ->groupEnd();
        }

        $sort = $filters['sort'] ?? 'newest';
        switch ($sort) {
            case 'price_asc':
                $builder->orderBy('effective_price', 'ASC');
                break;
            case 'price_desc':
                $builder->orderBy('effective_price', 'DESC');
                break;
            case 'bestseller':
                $builder->orderBy('products.sold_count', 'DESC')->orderBy('products.is_featured', 'DESC');
                break;
            case 'rating':
                $builder->orderBy('products.rating_avg', 'DESC')->orderBy('products.rating_count', 'DESC');
                break;
            case 'newest':
            default:
                $builder->orderBy('products.created_at', 'DESC')->orderBy('products.id', 'DESC');
                break;
        }

        $items = $builder->paginate($perPage, 'catalog');

        return [
            'products' => $this->enrichProductsPricing($items),
            'pager'    => $this->pager,
            'total'    => $this->pager ? $this->pager->getTotal('catalog') : count($items),
        ];
    }

    public function getSectionProducts(string $section, int $limit = 4): array
    {
        $builder = $this->select('products.*, brands.name as brand_name, brands.slug as brand_slug, categories.name as category_name, categories.discount_percent as category_discount_percent')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1);

        switch ($section) {
            case 'featured':
                $builder->where('products.is_featured', 1)->orderBy('products.id', 'ASC');
                break;
            case 'discounted':
                $builder->groupStart()
                    ->where('products.discount_price IS NOT NULL', null, false)
                    ->orWhere('categories.discount_percent >', 0)
                    ->groupEnd()
                    ->orderBy('products.is_flash_sale', 'DESC')
                    ->orderBy('products.id', 'ASC');
                break;
            case 'bestsellers':
                $builder->orderBy('products.sold_count', 'DESC')->orderBy('products.is_featured', 'DESC');
                break;
            case 'recommended':
                $builder->where('products.is_recommended', 1)->orderBy('products.rating_avg', 'DESC');
                break;
            case 'newest':
            default:
                $builder->orderBy('products.id', 'DESC');
                break;
        }

        return $this->enrichProductsPricing($builder->findAll($limit));
    }

    public function enrichProductsPricing(array $products): array
    {
        foreach ($products as &$p) {
            $base    = (float) ($p['base_price'] ?? 0);
            $disc    = $p['discount_price'] !== null ? (float) $p['discount_price'] : null;
            $catDisc = (float) ($p['category_discount_percent'] ?? 0);

            $final = $base;
            if ($disc !== null && $disc > 0 && $disc < $base) {
                $final = $disc;
            } elseif ($catDisc > 0 && $base > 0) {
                $final = round($base * (1 - ($catDisc / 100)), 0);
            }

            $p['final_price']      = $final;
            $p['has_discount']     = $final < $base && $base > 0;
            $p['discount_percent'] = $p['has_discount'] ? (int) round((($base - $final) / $base) * 100) : 0;
        }
        unset($p);
        return $products;
    }

    public function findActiveBySlug(string $slug): ?array
    {
        $row = $this->select('products.*, brands.name as brand_name, brands.slug as brand_slug, brands.logo as brand_logo, brands.country_origin as brand_origin, categories.name as category_name, categories.slug as category_slug, categories.discount_percent as category_discount_percent')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.slug', $slug)
            ->where('products.is_active', 1)
            ->first();

        if (! $row) {
            return null;
        }
        $enriched = $this->enrichProductsPricing([$row]);
        return $enriched[0];
    }

    public function findActiveById(int $id): ?array
    {
        $row = $this->select('products.*, brands.name as brand_name, brands.slug as brand_slug, categories.name as category_name, categories.discount_percent as category_discount_percent')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.id', $id)
            ->where('products.is_active', 1)
            ->first();

        if (! $row) {
            return null;
        }
        return $this->enrichProductsPricing([$row])[0];
    }

    /**
     * Autocomplete search suggestions across product names, brands, and olfactory notes.
     */
    public function searchAutocomplete(string $q): array
    {
        $q = trim($q);
        if (mb_strlen($q) < 2) {
            return ['products' => [], 'brands' => [], 'notes' => []];
        }

        $rawProducts = $this->select('products.id, products.name, products.slug, products.main_image, products.base_price, products.discount_price, products.concentration, products.top_notes, products.middle_notes, products.base_notes, brands.name as brand_name, categories.discount_percent as category_discount_percent')
            ->join('brands', 'brands.id = products.brand_id', 'left')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.is_active', 1)
            ->groupStart()
                ->like('products.name', $q)
                ->orLike('brands.name', $q)
                ->orLike('products.top_notes', $q)
                ->orLike('products.middle_notes', $q)
                ->orLike('products.base_notes', $q)
                ->orLike('products.scent_character', $q)
            ->groupEnd()
            ->orderBy('products.is_featured', 'DESC')
            ->findAll(5);

        $enriched = $this->enrichProductsPricing($rawProducts);
        $products = [];
        $matchedNotes = [];

        foreach ($enriched as $p) {
            $products[] = [
                'id'              => (int) $p['id'],
                'name'            => $p['name'],
                'brand'           => $p['brand_name'] ?? 'L\'ESSENCE',
                'concentration'   => $p['concentration'],
                'price_formatted' => format_rupiah($p['final_price']),
                'image'           => media_url($p['main_image']),
                'url'             => base_url('product/' . $p['slug']),
            ];

            $allNotes = implode(',', [$p['top_notes'] ?? '', $p['middle_notes'] ?? '', $p['base_notes'] ?? '']);
            foreach (explode(',', $allNotes) as $n) {
                $n = trim($n);
                if ($n !== '' && stripos($n, $q) !== false) {
                    $matchedNotes[$n] = $n;
                }
            }
        }

        $brands = $this->db->table('brands')
            ->select('name, slug')
            ->where('is_active', 1)
            ->like('name', $q)
            ->limit(4)
            ->get()
            ->getResultArray();

        return [
            'products' => $products,
            'brands'   => $brands,
            'notes'    => array_slice(array_values($matchedNotes), 0, 5),
        ];
    }

    public function syncAggregateStock(int $productId): void
    {
        $sumRow = $this->db->table('product_variants')
            ->select('COALESCE(SUM(stock), 0) as total_stock, MIN(price) as min_price')
            ->where('product_id', $productId)
            ->where('is_active', 1)
            ->get()
            ->getRowArray();

        if ($sumRow) {
            $this->update($productId, [
                'stock' => max(0, (int) $sumRow['total_stock']),
            ]);
        }
    }

    public function refreshRatingSummary(int $productId): void
    {
        $row = $this->db->table('reviews')
            ->select('COUNT(id) as cnt, COALESCE(AVG(rating), 0) as avg_rating')
            ->where('product_id', $productId)
            ->where('status', 'approved')
            ->get()
            ->getRowArray();

        $this->update($productId, [
            'rating_count' => (int) ($row['cnt'] ?? 0),
            'rating_avg'   => round((float) ($row['avg_rating'] ?? 0), 2),
        ]);
    }
}
