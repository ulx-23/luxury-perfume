<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setAutoRoute(false);

// =========================================================================
// 1. PUBLIC STOREFRONT, BRANDS, SEO & INTERACTIVE JSON API ROUTES
// =========================================================================
$routes->get('/', 'LandingPageController::index');
$routes->get('home-legacy', 'HomeController::index');
$routes->get('brands', 'HomeController::brands');
$routes->get('sitemap.xml', 'SeoController::sitemap');
$routes->post('newsletter/subscribe', 'HomeController::subscribeNewsletter', ['filter' => 'ratelimit:10,60']);
$routes->get('page/(:segment)', 'HomeController::page/$1');
$routes->get('blog', 'HomeController::blogIndex');
$routes->get('blog/(:segment)', 'HomeController::blogDetail/$1');
$routes->get('track-order', 'HomeController::trackOrder');

$routes->get('catalog', 'CatalogController::index');
$routes->get('product/(:segment)', 'CatalogController::detail/$1');

// Interactive Storefront AJAX Endpoints (Autocomplete + Quick View)
$routes->get('api/search/suggest', 'CatalogController::suggest');
$routes->get('api/product/quick-view/(:num)', 'CatalogController::quickView/$1');

// Shopping Cart & Slide-out Mini Cart
$routes->get('cart', 'CartController::index');
$routes->get('cart/mini', 'CartController::mini');
$routes->post('cart/add', 'CartController::add');
$routes->post('cart/update', 'CartController::update');
$routes->post('cart/remove', 'CartController::remove');
$routes->post('cart/coupon', 'CartController::applyCoupon');
$routes->post('cart/shipping', 'CartController::estimateShipping');

// =========================================================================
// 2. AUTHENTICATION ROUTES (Rate-Limited)
// =========================================================================
$routes->get('login', 'AuthController::loginForm');
$routes->post('login', 'AuthController::loginSubmit', ['filter' => 'ratelimit:12,60']);
$routes->get('register', 'AuthController::registerForm');
$routes->post('register', 'AuthController::registerSubmit', ['filter' => 'ratelimit:8,60']);
$routes->get('register/verify-otp', 'AuthController::verifyRegisterOtpForm');
$routes->post('register/verify-otp', 'AuthController::verifyRegisterOtpSubmit', ['filter' => 'ratelimit:10,60']);
$routes->post('register/resend-otp', 'AuthController::resendRegisterOtp', ['filter' => 'ratelimit:4,60']);
$routes->post('logout', 'AuthController::logout');
$routes->get('forgot-password', 'AuthController::forgotPasswordForm');
$routes->post('forgot-password', 'AuthController::forgotPasswordSubmit', ['filter' => 'ratelimit:6,60']);
$routes->get('forgot-password/verify-otp', 'AuthController::verifyResetOtpForm');
$routes->post('forgot-password/verify-otp', 'AuthController::verifyResetOtpSubmit', ['filter' => 'ratelimit:10,60']);
$routes->post('forgot-password/resend-otp', 'AuthController::resendResetOtp', ['filter' => 'ratelimit:4,60']);
$routes->get('reset-password/(:segment)', 'AuthController::resetPasswordForm/$1');
$routes->post('reset-password/(:segment)', 'AuthController::resetPasswordSubmit/$1', ['filter' => 'ratelimit:6,60']);

// =========================================================================
// 3. MIDTRANS WEBHOOK ENDPOINT (CSRF Exempt, Signature & Rate-Limit Protected)
// =========================================================================
$routes->post('webhook/midtrans', 'WebhookController::midtrans', ['filter' => 'ratelimit:60,60']);

// Public Review Report Action
$routes->post('account/reviews/report/(:num)', 'CustomerController::reportReview/$1', ['filter' => 'ratelimit:10,60']);

// =========================================================================
// 4. PROTECTED CHECKOUT & CUSTOMER DASHBOARD ROUTES
// =========================================================================
$routes->group('checkout', ['filter' => 'customerauth'], static function ($routes) {
    $routes->get('/', 'CheckoutController::index');
    $routes->post('quote', 'CheckoutController::quote');
    $routes->post('process', 'CheckoutController::process', ['filter' => 'ratelimit:10,60']);
    $routes->get('pay/(:segment)', 'CheckoutController::pay/$1');
    $routes->post('check-status/(:segment)', 'CheckoutController::checkStatus/$1');
    $routes->post('simulate-webhook/(:segment)', 'CheckoutController::simulateSandboxWebhook/$1');
});

$routes->group('account', ['filter' => 'customerauth'], static function ($routes) {
    $routes->get('/', 'CustomerController::dashboard');
    $routes->get('profile', 'CustomerController::profile');
    $routes->post('profile', 'CustomerController::updateProfile');
    $routes->get('change-password', 'CustomerController::changePasswordForm');
    $routes->post('password', 'CustomerController::changePassword');

    $routes->get('addresses', 'CustomerController::addresses');
    $routes->post('addresses/save', 'CustomerController::saveAddress');
    $routes->post('addresses/delete/(:num)', 'CustomerController::deleteAddress/$1');

    $routes->get('orders', 'CustomerController::orders');
    $routes->get('orders/(:segment)', 'CustomerController::orderDetail/$1');
    $routes->get('orders/(:segment)/invoice', 'CustomerController::invoice/$1');
    $routes->post('orders/(:segment)/complete', 'CustomerController::completeOrder/$1');
    $routes->post('orders/(:segment)/cancel', 'CustomerController::cancelOrder/$1');

    $routes->get('wishlist', 'CustomerController::wishlist');
    $routes->post('wishlist/toggle', 'CustomerController::toggleWishlist');

    $routes->get('reviews', 'CustomerController::reviews');
    $routes->post('reviews/submit', 'CustomerController::submitReview');

    $routes->get('notifications', 'CustomerController::notifications');
});

// =========================================================================
// 5. ADMIN & SUPER ADMIN PORTAL ROUTES (RBAC Permission Protected)
// =========================================================================
$routes->group('admin', ['namespace' => 'App\Controllers\Admin', 'filter' => 'adminauth'], static function ($routes) {
    $routes->get('/', 'DashboardController::index', ['filter' => 'adminauth:view_dashboard']);

    // Orders & Shipments
    $routes->get('orders', 'OrderController::index', ['filter' => 'adminauth:manage_orders']);
    $routes->get('orders/(:num)', 'OrderController::show/$1', ['filter' => 'adminauth:manage_orders']);
    $routes->post('orders/(:num)/status', 'OrderController::updateStatus/$1', ['filter' => 'adminauth:manage_orders']);
    $routes->post('orders/(:num)/confirm-cod', 'OrderController::confirmCodPayment/$1', ['filter' => 'adminauth:manage_orders']);
    $routes->post('orders/(:num)/cancel', 'OrderController::cancel/$1', ['filter' => 'adminauth:manage_orders']);

    // Products & Bulk Actions (Complete CRUD: List, Show, Create, Edit, Duplicate, Save, Delete)
    $routes->get('products', 'ProductController::index', ['filter' => 'adminauth:manage_products']);
    $routes->get('products/show/(:num)', 'ProductController::show/$1', ['filter' => 'adminauth:manage_products']);
    $routes->post('products/bulk', 'ProductController::bulkAction', ['filter' => 'adminauth:manage_products']);
    $routes->get('products/create', 'ProductController::create', ['filter' => 'adminauth:manage_products']);
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1', ['filter' => 'adminauth:manage_products']);
    $routes->post('products/duplicate/(:num)', 'ProductController::duplicate/$1', ['filter' => 'adminauth:manage_products']);
    $routes->post('products/save', 'ProductController::save', ['filter' => 'adminauth:manage_products']);
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1', ['filter' => 'adminauth:manage_products']);
    $routes->post('products/image/delete/(:num)', 'ProductController::deleteImage/$1', ['filter' => 'adminauth:manage_products']);

    // Categories & Brands
    $routes->get('categories', 'CatalogMetaController::categories', ['filter' => 'adminauth:manage_categories']);
    $routes->post('categories/save', 'CatalogMetaController::saveCategory', ['filter' => 'adminauth:manage_categories']);
    $routes->post('categories/delete/(:num)', 'CatalogMetaController::deleteCategory/$1', ['filter' => 'adminauth:manage_categories']);

    $routes->get('brands', 'CatalogMetaController::brands', ['filter' => 'adminauth:manage_brands']);
    $routes->post('brands/save', 'CatalogMetaController::saveBrand', ['filter' => 'adminauth:manage_brands']);
    $routes->post('brands/delete/(:num)', 'CatalogMetaController::deleteBrand/$1', ['filter' => 'adminauth:manage_brands']);

    // Inventory
    $routes->get('inventory', 'InventoryController::index', ['filter' => 'adminauth:manage_inventory']);
    $routes->post('inventory/adjust', 'InventoryController::adjust', ['filter' => 'adminauth:manage_inventory']);
    $routes->post('inventory/release-expired', 'InventoryController::releaseExpired', ['filter' => 'adminauth:manage_inventory']);

    // Promotions & Banners
    $routes->get('coupons', 'PromotionController::coupons', ['filter' => 'adminauth:manage_promotions']);
    $routes->post('coupons/save', 'PromotionController::saveCoupon', ['filter' => 'adminauth:manage_promotions']);
    $routes->post('coupons/delete/(:num)', 'PromotionController::deleteCoupon/$1', ['filter' => 'adminauth:manage_promotions']);

    $routes->get('banners', 'PromotionController::banners', ['filter' => 'adminauth:manage_promotions']);
    $routes->post('banners/save', 'PromotionController::saveBanner', ['filter' => 'adminauth:manage_promotions']);
    $routes->post('banners/delete/(:num)', 'PromotionController::deleteBanner/$1', ['filter' => 'adminauth:manage_promotions']);

    // Reviews & Customers
    $routes->get('reviews', 'EngagementController::reviews', ['filter' => 'adminauth:manage_reviews']);
    $routes->post('reviews/moderate/(:num)', 'EngagementController::moderateReview/$1', ['filter' => 'adminauth:manage_reviews']);

    $routes->get('customers', 'EngagementController::customers', ['filter' => 'adminauth:manage_customers']);
    $routes->post('customers/save', 'EngagementController::saveCustomer', ['filter' => 'adminauth:manage_customers']);
    $routes->post('customers/toggle/(:num)', 'EngagementController::toggleCustomerStatus/$1', ['filter' => 'adminauth:manage_customers']);
    $routes->post('customers/delete/(:num)', 'EngagementController::deleteCustomer/$1', ['filter' => 'adminauth:manage_customers']);

    // Reports (PDF / Excel / Print)
    $routes->get('reports', 'ReportController::index', ['filter' => 'adminauth:view_reports']);

    // Dynamic Website Settings & Payments
    $routes->get('settings', 'SettingController::index', ['filter' => 'adminauth:manage_settings']);
    $routes->post('settings/general', 'SettingController::saveGeneral', ['filter' => 'adminauth:manage_settings']);
    $routes->get('settings/payments', 'SettingController::payments', ['filter' => 'adminauth:manage_payments']);
    $routes->post('settings/payments', 'SettingController::savePayments', ['filter' => 'adminauth:manage_payments']);

    // =====================================================================
    // DYNAMIC LANDING PAGE CMS & WEBSITE MANAGEMENT SUITE
    // =====================================================================
    $routes->group('website', ['filter' => 'adminauth:manage_landing_page'], static function ($routes) {
        // Visual 3-Pane Landing Page Builder + Draft / Preview / Publish / Revisions
        $routes->get('builder', 'LandingPageAdminController::builder');
        $routes->get('preview', 'LandingPageAdminController::preview');
        $routes->post('builder/stage-preview', 'LandingPageAdminController::stagePreview');
        $routes->post('builder/save-draft', 'LandingPageAdminController::saveDraft');
        $routes->post('builder/publish', 'LandingPageAdminController::publish');
        $routes->post('builder/unpublish', 'LandingPageAdminController::unpublish');
        $routes->post('builder/restore/(:num)', 'LandingPageAdminController::restoreRevision/$1');

        // Sections, Global Theme, Header, Footer, Popups & Announcements, SEO
        $routes->get('sections', 'WebsiteManagementController::sections');
        $routes->get('theme', 'WebsiteManagementController::theme');
        $routes->post('theme', 'WebsiteManagementController::saveTheme');
        $routes->get('header', 'WebsiteManagementController::headerSettings');
        $routes->post('header', 'WebsiteManagementController::saveHeaderSettings');
        $routes->get('footer', 'WebsiteManagementController::footerSettings');
        $routes->post('footer', 'WebsiteManagementController::saveFooterSettings');
        $routes->get('popups', 'WebsiteManagementController::popups');
        $routes->post('popups/save', 'WebsiteManagementController::savePopup');
        $routes->post('popups/delete/(:num)', 'WebsiteManagementController::deletePopup/$1');
        $routes->post('announcements/save', 'WebsiteManagementController::saveAnnouncement');
        $routes->post('announcements/delete/(:num)', 'WebsiteManagementController::deleteAnnouncement/$1');
        $routes->get('seo', 'WebsiteManagementController::seoSettings');
        $routes->post('seo', 'WebsiteManagementController::saveSeoSettings');

        // Media Library & Asset Manager
        $routes->get('media', 'MediaLibraryController::index');
        $routes->get('media/list', 'MediaLibraryController::listJson');
        $routes->post('media/upload', 'MediaLibraryController::upload');
        $routes->post('media/update/(:num)', 'MediaLibraryController::update/$1');
        $routes->post('media/delete/(:num)', 'MediaLibraryController::delete/$1');
    });

    // CMS Pages, Articles, Menus, Testimonials
    $routes->get('pages', 'CmsController::pages', ['filter' => 'adminauth:manage_cms']);
    $routes->post('pages/save', 'CmsController::savePage', ['filter' => 'adminauth:manage_cms']);
    $routes->post('pages/delete/(:num)', 'CmsController::deletePage/$1', ['filter' => 'adminauth:manage_cms']);

    $routes->get('menus', 'CmsController::menus', ['filter' => 'adminauth:manage_cms']);
    $routes->post('menus/save', 'CmsController::saveMenu', ['filter' => 'adminauth:manage_cms']);
    $routes->post('menus/delete/(:num)', 'CmsController::deleteMenu/$1', ['filter' => 'adminauth:manage_cms']);
    $routes->post('testimonials/save', 'CmsController::saveTestimonial', ['filter' => 'adminauth:manage_cms']);
    $routes->post('testimonials/delete/(:num)', 'CmsController::deleteTestimonial/$1', ['filter' => 'adminauth:manage_cms']);

    // Super Admin Exclusive
    $routes->get('staff', 'SuperAdminController::staff', ['filter' => 'adminauth:manage_admins']);
    $routes->post('staff/save', 'SuperAdminController::saveStaff', ['filter' => 'adminauth:manage_admins']);
    $routes->post('staff/delete/(:num)', 'SuperAdminController::deleteStaff/$1', ['filter' => 'adminauth:manage_admins']);
    $routes->post('staff/permissions', 'SuperAdminController::updateRolePermissions', ['filter' => 'adminauth:manage_admins']);
    $routes->get('system', 'SuperAdminController::system', ['filter' => 'adminauth:manage_system']);
    $routes->get('system/backup', 'SuperAdminController::downloadBackup', ['filter' => 'adminauth:manage_system']);
});
