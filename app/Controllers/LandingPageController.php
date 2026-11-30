<?php

namespace App\Controllers;

use App\Services\InventoryService;
use App\Services\LandingPageService;

class LandingPageController extends BaseController
{
    /**
     * Public Dynamic Landing Page Renderer (Strictly serves Published state only).
     */
    public function index()
    {
        (new InventoryService())->releaseExpiredReservations();

        $landingService = new LandingPageService();
        $sections       = $landingService->getPublishedSections('home');

        $wishlistIds = [];
        if ($u = current_user()) {
            $rows        = db_connect()->table('wishlists')->select('product_id')->where('user_id', (int) $u['id'])->get()->getResultArray();
            $wishlistIds = array_map('intval', array_column($rows, 'product_id'));
        }

        $renderedHtml = $landingService->renderSections($sections, [
            'userWishlistIds' => $wishlistIds,
        ], false);

        return view('landing/home_cms', [
            'renderedSections'  => $renderedHtml,
            'isBuilderPreview'  => false,
        ]);
    }
}
