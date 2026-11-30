<?php

namespace App\Controllers;

use App\Models\AnnouncementModel;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Models\PromotionalPopupModel;
use App\Services\CartService;
use App\Services\SettingService;
use App\Services\ThemeService;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    protected $helpers = ['url', 'form', 'text', 'perfume'];

    protected array $siteSettings = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        try {
            $settingService     = new SettingService();
            $themeService       = new ThemeService();
            $this->siteSettings = $settingService->getAll(false);
            $menus              = $settingService->getMenusByLocation();

            // Support Live Theme Preview for Staff/Admin before publishing
            $isPreviewMode = false;
            if (! is_cli() && is_staff_user() && $this->request->getGet('preview_theme') === '1') {
                $isPreviewMode = true;
                foreach (['primary_color', 'secondary_color', 'accent_color', 'font_heading', 'font_body', 'store_name', 'announcement_bar'] as $pk) {
                    $pv = $this->request->getGet($pk);
                    if ($pv !== null && $pv !== '') {
                        $this->siteSettings[$pk] = (string) $pv;
                    }
                }
            }

            $themeConfig = $themeService->getPublishedTheme($isPreviewMode);
            if ($isPreviewMode) {
                foreach (['primary_color', 'secondary_color', 'accent_color'] as $ck) {
                    if (! empty($this->siteSettings[$ck])) {
                        $themeConfig[$ck] = $this->siteSettings[$ck];
                    }
                }
                if (! empty($this->siteSettings['font_heading'])) {
                    $themeConfig['heading_font'] = $this->siteSettings['font_heading'];
                }
                if (! empty($this->siteSettings['font_body'])) {
                    $themeConfig['body_font'] = $this->siteSettings['font_body'];
                }
            }
            $globalThemeCss = $themeService->compileCssVariables($themeConfig);

            $tz = $this->siteSettings['timezone'] ?? 'Asia/Jakarta';
            if ($tz !== '' && in_array($tz, timezone_identifiers_list(), true)) {
                date_default_timezone_set($tz);
            }

            $headerCategories = (new CategoryModel())
                ->where('is_active', 1)
                ->orderBy('sort_order', 'ASC')
                ->findAll(12);

            $headerBrands = (new BrandModel())
                ->where('is_active', 1)
                ->orderBy('is_featured', 'DESC')
                ->orderBy('sort_order', 'ASC')
                ->findAll(8);

            $user                = current_user();
            $cartCount           = 0;
            $miniCartSummary     = ['items' => [], 'subtotal' => 0, 'total_qty' => 0];
            $wishlistCount       = 0;
            $unreadNotifCount    = 0;
            $activeAnnouncements = [];
            $activePopup         = null;

            if (! is_cli()) {
                $miniCartSummary = (new CartService())->getCartSummary();
                $cartCount       = (int) ($miniCartSummary['total_qty'] ?? 0);

                $db = db_connect();
                if ($user) {
                    $wishlistCount    = $db->table('wishlists')->where('user_id', (int) $user['id'])->countAllResults();
                    $unreadNotifCount = $db->table('notifications')
                        ->where('user_id', (int) $user['id'])
                        ->where('is_read', 0)
                        ->countAllResults();
                }

                if ($db->tableExists('announcements')) {
                    $activeAnnouncements = (new AnnouncementModel())->getActiveScheduled();
                }
                if ($db->tableExists('promotional_popups')) {
                    $activePopup = (new PromotionalPopupModel())->getActiveForVisitor(! empty($user));
                }
            }

            service('renderer')->setData([
                'siteSettings'        => $this->siteSettings,
                'globalThemeCss'      => $globalThemeCss,
                'navMenus'            => $menus,
                'headerCategories'    => $headerCategories,
                'headerBrands'        => $headerBrands,
                'currentUser'         => $user,
                'cartCount'           => $cartCount,
                'miniCartSummary'     => $miniCartSummary,
                'wishlistCount'       => $wishlistCount,
                'unreadNotifCount'    => $unreadNotifCount,
                'isThemePreview'      => $isPreviewMode,
                'announcementActive'  => $settingService->isAnnouncementActive($this->siteSettings),
                'activeAnnouncements' => $activeAnnouncements,
                'activePopup'         => $activePopup,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'BaseController init warning: ' . $e->getMessage());
        }
    }
}
