<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\AuditService;
use App\Services\SettingService;

class SettingController extends BaseController
{
    private SettingService $settings;

    public function __construct()
    {
        $this->settings = new SettingService();
    }

    public function index()
    {
        return view('admin/settings_general', [
            'pageTitle'        => 'Dynamic Brand, Theme, Homepage & SEO Configuration',
            'adminNav'         => 'settings',
            'settings'         => $this->settings->getAll(false),
            'homepageSections' => $this->settings->getHomepageSections(),
        ]);
    }

    public function saveGeneral()
    {
        $userId = (int) (current_user()['id'] ?? 1);

        $generalKeys = [
            'store_name', 'store_tagline', 'store_description', 'store_address',
            'store_email', 'store_phone', 'store_whatsapp', 'whatsapp_greeting',
            'currency_code', 'currency_symbol', 'timezone',
            'social_instagram', 'social_tiktok', 'social_facebook', 'social_youtube',
            'shipping_jabodetabek', 'shipping_jawa_bali', 'shipping_luar_jawa',
            'free_shipping_min', 'shipping_express_multiplier',
            'seo_default_title', 'seo_default_description', 'seo_keywords',
        ];

        $generalPayload = [];
        foreach ($generalKeys as $k) {
            if ($this->request->getPost($k) !== null) {
                $generalPayload[$k] = trim((string) $this->request->getPost($k));
            }
        }
        $generalPayload['whatsapp_enabled'] = $this->request->getPost('whatsapp_enabled') === '1' ? '1' : '0';
        $this->settings->setMany($generalPayload, 'general', $userId);

        $appearancePayload = [
            'primary_color'    => trim((string) ($this->request->getPost('primary_color') ?: '#151515')),
            'secondary_color'  => trim((string) ($this->request->getPost('secondary_color') ?: '#F8F6F2')),
            'accent_color'     => trim((string) ($this->request->getPost('accent_color') ?: '#C6A36B')),
            'font_heading'     => trim((string) ($this->request->getPost('font_heading') ?: 'Cormorant Garamond')),
            'font_body'        => trim((string) ($this->request->getPost('font_body') ?: 'Inter')),
            'footer_about'     => trim((string) $this->request->getPost('footer_about')),
            'footer_copyright' => trim((string) $this->request->getPost('footer_copyright')),
        ];

        foreach (['logo_header', 'logo_footer', 'favicon'] as $fileKey) {
            $file = $this->request->getFile($fileKey);
            if ($file && $file->isValid() && ! $file->hasMoved() && $file->getSizeByUnit('mb') <= 3) {
                $fname = $fileKey . '_' . time() . '.' . $file->getExtension();
                $file->move(FCPATH . 'uploads/logos', $fname);
                $appearancePayload[$fileKey] = 'uploads/logos/' . $fname;
            }
        }
        $this->settings->setMany($appearancePayload, 'appearance', $userId);

        // Homepage Dynamic Sections, Announcement Bar & Brand Introduction
        $secKeys    = (array) ($this->request->getPost('sec_key') ?? []);
        $secLabels  = (array) ($this->request->getPost('sec_label') ?? []);
        $secLimits  = (array) ($this->request->getPost('sec_limit') ?? []);
        $secOrders  = (array) ($this->request->getPost('sec_order') ?? []);
        $secEnabled = (array) ($this->request->getPost('sec_enabled') ?? []);

        $sections = [];
        foreach ($secKeys as $idx => $sk) {
            $sections[] = [
                'order'   => (int) ($secOrders[$idx] ?? ($idx + 1)),
                'key'     => (string) $sk,
                'label'   => trim((string) ($secLabels[$idx] ?? ucfirst((string) $sk))),
                'enabled' => in_array((string) $sk, $secEnabled, true),
                'limit'   => max(1, min(16, (int) ($secLimits[$idx] ?? 4))),
            ];
        }
        usort($sections, static fn ($a, $b) => $a['order'] <=> $b['order']);
        foreach ($sections as &$s) {
            unset($s['order']);
        }
        unset($s);

        $homepagePayload = [
            'homepage_sections'       => json_encode($sections, JSON_UNESCAPED_UNICODE),
            'products_per_row'        => (string) ($this->request->getPost('products_per_row') ?: '4'),
            'announcement_enabled'    => $this->request->getPost('announcement_enabled') === '1' ? '1' : '0',
            'announcement_bar'        => trim((string) $this->request->getPost('announcement_bar')),
            'announcement_bg_color'   => trim((string) ($this->request->getPost('announcement_bg_color') ?: '#151515')),
            'announcement_text_color' => trim((string) ($this->request->getPost('announcement_text_color') ?: '#F8F6F2')),
            'announcement_url'        => trim((string) $this->request->getPost('announcement_url')),
            'announcement_start_date' => trim((string) $this->request->getPost('announcement_start_date')),
            'announcement_end_date'   => trim((string) $this->request->getPost('announcement_end_date')),
            'brand_intro_eyebrow'     => trim((string) $this->request->getPost('brand_intro_eyebrow')),
            'brand_intro_title'       => trim((string) $this->request->getPost('brand_intro_title')),
            'brand_intro_body'        => trim((string) $this->request->getPost('brand_intro_body')),
            'brand_intro_cta_text'    => trim((string) $this->request->getPost('brand_intro_cta_text')),
            'brand_intro_cta_url'     => trim((string) $this->request->getPost('brand_intro_cta_url')),
        ];

        $introImg = $this->request->getFile('brand_intro_image');
        if ($introImg && $introImg->isValid() && ! $introImg->hasMoved() && $introImg->getSizeByUnit('mb') <= 4) {
            $iname = 'brand_intro_' . time() . '.' . $introImg->getExtension();
            $introImg->move(FCPATH . 'uploads/banners', $iname);
            $homepagePayload['brand_intro_image'] = 'uploads/banners/' . $iname;
        }

        $this->settings->setMany($homepagePayload, 'homepage', $userId);

        AuditService::log('update_website_settings', 'settings', 'Memperbarui identitas brand, tema, announcement bar, brand intro, dan SEO dinamis');

        return redirect()->to(base_url('admin/settings'))->with('success', 'Seluruh konfigurasi dinamis website berhasil diperbarui & cache telah disegarkan.');
    }

    public function payments()
    {
        return view('admin/settings_payments', [
            'pageTitle' => 'Midtrans Snap & COD Payment Configuration',
            'adminNav'  => 'payments',
            'settings'  => $this->settings->getAll(false),
            'provinces' => indonesia_provinces(),
        ]);
    }

    public function savePayments()
    {
        $userId = (int) (current_user()['id'] ?? 1);

        $paymentPayload = [
            'midtrans_enabled'          => $this->request->getPost('midtrans_enabled') === '1' ? '1' : '0',
            'midtrans_environment'      => $this->request->getPost('midtrans_environment') === 'production' ? 'production' : 'sandbox',
            'midtrans_merchant_id'      => trim((string) $this->request->getPost('midtrans_merchant_id')),
            'midtrans_client_key'       => trim((string) $this->request->getPost('midtrans_client_key')),
            'midtrans_server_key'       => trim((string) $this->request->getPost('midtrans_server_key')),
            'midtrans_enabled_payments' => trim((string) $this->request->getPost('midtrans_enabled_payments')),
            'payment_expiry_hours'      => (string) max(1, (int) ($this->request->getPost('payment_expiry_hours') ?: 24)),
        ];

        if ($this->request->getPost('clear_midtrans_keys') === '1') {
            $this->settings->clearSecret('midtrans_client_key', $userId);
            $this->settings->clearSecret('midtrans_server_key', $userId);
            unset($paymentPayload['midtrans_client_key'], $paymentPayload['midtrans_server_key']);
        }

        $this->settings->setMany($paymentPayload, 'payment', $userId);

        $codProvinces = (array) ($this->request->getPost('cod_provinces_list') ?? []);
        $codPayload   = [
            'cod_enabled'           => $this->request->getPost('cod_enabled') === '1' ? '1' : '0',
            'cod_fee'               => (string) max(0, (float) $this->request->getPost('cod_fee')),
            'cod_min_amount'        => (string) max(0, (float) $this->request->getPost('cod_min_amount')),
            'cod_max_amount'        => (string) max(0, (float) $this->request->getPost('cod_max_amount')),
            'cod_allowed_provinces' => implode(',', array_map('trim', $codProvinces)),
        ];
        $this->settings->setMany($codPayload, 'cod', $userId);

        AuditService::log('update_payment_settings', 'payments', 'Memperbarui konfigurasi Midtrans & parameter COD');

        return redirect()->to(base_url('admin/settings/payments'))->with('success', 'Konfigurasi pembayaran Midtrans & COD berhasil disimpan secara aman.');
    }
}
