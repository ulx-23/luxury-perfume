<?php

namespace App\Controllers;

use App\Models\BannerModel;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Models\NewsletterSubscriberModel;
use App\Models\OrderModel;
use App\Models\PageModel;
use App\Models\ProductModel;
use App\Models\TestimonialModel;
use App\Services\InventoryService;
use App\Services\SettingService;

class HomeController extends BaseController
{
    public function index()
    {
        (new InventoryService())->releaseExpiredReservations();

        $settingService = new SettingService();
        $productModel   = new ProductModel();
        $bannerModel    = new BannerModel();
        $catModel       = new CategoryModel();
        $brandModel     = new BrandModel();
        $testiModel     = new TestimonialModel();

        $sectionsConfig = $settingService->getHomepageSections();
        $heroBanners    = $bannerModel->getActiveByPosition('hero');
        $promoBanners   = $bannerModel->getActiveByPosition('promo');

        $sectionData = [];
        foreach ($sectionsConfig as $sec) {
            if (empty($sec['enabled'])) {
                continue;
            }
            $limit = max(1, (int) ($sec['limit'] ?? 4));
            $key   = $sec['key'];

            switch ($key) {
                case 'categories':
                    $sectionData[$key] = $catModel->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll($limit);
                    break;
                case 'featured':
                case 'discounted':
                case 'bestsellers':
                case 'newest':
                case 'recommended':
                    $sectionData[$key] = $productModel->getSectionProducts($key, $limit);
                    break;
                case 'brands':
                    $sectionData[$key] = $brandModel->where('is_active', 1)->orderBy('is_featured', 'DESC')->orderBy('sort_order', 'ASC')->findAll($limit);
                    break;
                case 'testimonials':
                    $sectionData[$key] = $testiModel->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll($limit);
                    break;
            }
        }

        $wishlistIds = [];
        if ($u = current_user()) {
            $rows        = db_connect()->table('wishlists')->select('product_id')->where('user_id', (int) $u['id'])->get()->getResultArray();
            $wishlistIds = array_map('intval', array_column($rows, 'product_id'));
        }

        $latestArticles = (new PageModel())
            ->where('page_type', 'article')
            ->where('is_published', 1)
            ->orderBy('id', 'DESC')
            ->findAll(4);

        return view('storefront/home', [
            'heroBanners'     => $heroBanners,
            'promoBanners'    => $promoBanners,
            'sectionsConfig'  => $sectionsConfig,
            'sectionData'     => $sectionData,
            'userWishlistIds' => $wishlistIds,
            'latestArticles'  => $latestArticles,
        ]);
    }

    public function brands()
    {
        $q       = trim((string) $this->request->getGet('q'));
        $country = trim((string) $this->request->getGet('country'));
        $db      = db_connect();

        $builder = $db->table('brands b')
            ->select('b.*, COUNT(p.id) as product_count')
            ->join('products p', 'p.brand_id = b.id AND p.is_active = 1', 'left')
            ->where('b.is_active', 1);

        if ($q !== '') {
            $builder->groupStart()
                ->like('b.name', $q)
                ->orLike('b.description', $q)
                ->groupEnd();
        }
        if ($country !== '') {
            $builder->where('b.country_origin', $country);
        }

        $brands = $builder->groupBy('b.id')->orderBy('b.sort_order', 'ASC')->get()->getResultArray();

        $countriesRows = $db->table('brands')
            ->select('DISTINCT(country_origin) as country_origin', false)
            ->where('is_active', 1)
            ->where('country_origin IS NOT NULL', null, false)
            ->where('country_origin !=', '')
            ->get()
            ->getResultArray();
        $countries = array_column($countriesRows, 'country_origin');

        return view('storefront/brands', [
            'metaTitle'       => 'Maison & Brand Parfum Resmi | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'metaDescription' => 'Jelajahi direktori rumah parfum internasional dan artisan Nusantara di L\'ESSENCE Haute Parfumerie.',
            'brands'          => $brands,
            'countries'       => $countries,
            'q'               => $q,
            'selectedCountry' => $country,
        ]);
    }

    public function subscribeNewsletter()
    {
        $email     = strtolower(trim((string) $this->request->getPost('email')));
        $customMsg = trim(strip_tags((string) $this->request->getPost('custom_success_message')));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Format alamat email tidak valid.');
        }

        $model = new NewsletterSubscriberModel();
        if ($model->where('email', $email)->first()) {
            return redirect()->back()->with('success', 'Email Anda sudah terdaftar dalam Private Journal kami.');
        }

        $model->insert([
            'email'         => $email,
            'is_active'     => 1,
            'subscribed_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', $customMsg !== '' ? $customMsg : 'Terima kasih telah bergabung dengan L\'ESSENCE Private Journal.');
    }

    public function page(string $slug)
    {
        $page = (new PageModel())
            ->where('slug', $slug)
            ->where('is_published', 1)
            ->first();

        if (! $page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Halaman tidak ditemukan.');
        }

        $activeCoupons = [];
        if ($page['page_type'] === 'promo' || $slug === 'halaman-promosi') {
            $now           = date('Y-m-d H:i:s');
            $activeCoupons = db_connect()->table('coupons')
                ->where('is_active', 1)
                ->where('end_date >=', $now)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();
        }

        return view('storefront/page', [
            'metaTitle'       => $page['meta_title'] ?: ($page['title'] . ' | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE')),
            'metaDescription' => $page['meta_description'] ?: $page['excerpt'],
            'page'            => $page,
            'activeCoupons'   => $activeCoupons,
        ]);
    }

    public function blogIndex()
    {
        $pageModel = new PageModel();
        $articles  = $pageModel->where('page_type', 'article')
            ->where('is_published', 1)
            ->orderBy('published_at', 'DESC')
            ->paginate(9, 'blog');

        return view('storefront/blog_index', [
            'metaTitle'       => 'Jurnal Aroma & Edukasi Olfaktori | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'metaDescription' => 'Panduan memilih parfum, perbedaan EDP, EDT, dan Extrait de Parfum, serta tips penggunaan parfum.',
            'articles'        => $articles,
            'pager'           => $pageModel->pager,
        ]);
    }

    public function blogDetail(string $slug)
    {
        $article = (new PageModel())
            ->where('slug', $slug)
            ->where('page_type', 'article')
            ->where('is_published', 1)
            ->first();

        if (! $article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $otherArticles = (new PageModel())
            ->where('page_type', 'article')
            ->where('is_published', 1)
            ->where('id !=', (int) $article['id'])
            ->findAll(3);

        return view('storefront/blog_detail', [
            'metaTitle'       => $article['meta_title'] ?: $article['title'],
            'metaDescription' => $article['meta_description'] ?: $article['excerpt'],
            'ogType'          => 'article',
            'ogImage'         => media_url($article['featured_image']),
            'article'         => $article,
            'otherArticles'   => $otherArticles,
        ]);
    }

    public function trackOrder()
    {
        (new InventoryService())->releaseExpiredReservations();

        $orderNumber = trim((string) ($this->request->getGet('order_number') ?? ''));
        $phoneOrMail = trim((string) ($this->request->getGet('verify') ?? ''));
        $order       = null;
        $searchError = null;

        if ($orderNumber !== '') {
            $found = (new OrderModel())->getFullOrderByNumber($orderNumber);
            if (! $found) {
                $searchError = 'Nomor pesanan tidak ditemukan. Pastikan format nomor pesanan benar (contoh: LP-...).';
            } else {
                $u        = current_user();
                $isOwner  = $u && ((int) $u['id'] === (int) $found['user_id'] || is_staff_user());
                $verified = $isOwner;
                if (! $verified && $phoneOrMail !== '') {
                    $cleanInput = preg_replace('/[^0-9]/', '', $phoneOrMail);
                    $cleanOrder = preg_replace('/[^0-9]/', '', $found['recipient_phone']);
                    if (
                        strcasecmp($phoneOrMail, $found['recipient_email']) === 0
                        || ($cleanInput !== '' && strlen($cleanInput) >= 4 && str_ends_with($cleanOrder, $cleanInput))
                    ) {
                        $verified = true;
                    }
                }
                if ($verified) {
                    $order = $found;
                } else {
                    $searchError = 'Masukkan email penerima atau 4 digit terakhir nomor telepon penerima untuk memverifikasi pelacakan pesanan.';
                }
            }
        }

        return view('storefront/track_order', [
            'metaTitle'   => 'Lacak Status Pesanan | ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'orderNumber' => $orderNumber,
            'verify'      => $phoneOrMail,
            'order'       => $order,
            'searchError' => $searchError,
        ]);
    }
}
