<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AnnouncementModel;
use App\Models\PromotionalPopupModel;
use App\Services\AuditService;
use App\Services\HtmlSanitizerService;
use App\Services\LandingPageService;
use App\Services\SettingService;
use App\Services\ThemeService;

class WebsiteManagementController extends BaseController
{
    private SettingService $settings;
    private ThemeService $themes;
    private LandingPageService $landing;

    public function __construct()
    {
        $this->settings = new SettingService();
        $this->themes   = new ThemeService();
        $this->landing  = new LandingPageService();
    }

    // =========================================================================
    // 1. HOMEPAGE SECTIONS OVERVIEW (/admin/website/sections)
    // =========================================================================
    public function sections()
    {
        $page      = $this->landing->getOrCreateHomePage();
        $working   = $this->landing->getWorkingSections((int) $page['id']);
        $published = $this->landing->getPublishedSections('home');
        $catalog   = $this->landing->getSectionCatalog();

        return view('admin/website/sections', [
            'pageTitle' => 'Homepage Sections Management',
            'adminNav'  => 'ws_sections',
            'page'      => $page,
            'working'   => $working,
            'published' => $published,
            'catalog'   => $catalog,
        ]);
    }

    // =========================================================================
    // 2. GLOBAL THEME & APPEARANCE (/admin/website/theme)
    // =========================================================================
    public function theme()
    {
        return view('admin/website/theme', [
            'pageTitle'    => 'Global Theme & Appearance Settings',
            'adminNav'     => 'ws_theme',
            'theme'        => $this->themes->getPublishedTheme(true),
            'defaults'     => $this->themes->getDefaults(),
            'allowedFonts' => $this->themes->getAllowedFonts(),
        ]);
    }

    public function saveTheme()
    {
        $userId = (int) (current_user()['id'] ?? 1);
        $mode   = (string) ($this->request->getPost('save_mode') ?: 'publish');

        if ($mode === 'reset') {
            $this->themes->saveTheme($this->themes->getDefaults(), $userId, false);
            $this->landing->invalidateCache();
            AuditService::log('reset_website_theme', 'website_cms', 'Mereset Global Theme ke identitas default L\'ESSENCE');
            return redirect()->to(base_url('admin/website/theme'))->with('success', 'Tema global berhasil dikembalikan ke palet default L\'ESSENCE Haute Parfumerie.');
        }

        $asDraft = ($mode === 'draft');
        $this->themes->saveTheme($this->request->getPost(), $userId, $asDraft);
        if (! $asDraft) {
            $this->landing->invalidateCache();
        }

        AuditService::log(
            $asDraft ? 'draft_website_theme' : 'publish_website_theme',
            'website_cms',
            ($asDraft ? 'Menyimpan draft pratinjau' : 'Mempublikasikan') . ' pengaturan Global Theme & Appearance'
        );

        $msg = $asDraft
            ? 'Draft tema berhasil disimpan! Klik tombol Preview Website untuk memeriksa tampilan sebelum dipublikasikan.'
            : 'Pengaturan Global Theme & Appearance berhasil dipublikasikan ke seluruh website.';

        return redirect()->to(base_url('admin/website/theme'))->with('success', $msg);
    }

    // =========================================================================
    // 3. HEADER SETTINGS (/admin/website/header)
    // =========================================================================
    public function headerSettings()
    {
        return view('admin/website/header', [
            'pageTitle'     => 'Header & Brand Logos Management',
            'adminNav'      => 'ws_header',
            'settings'      => $this->settings->getAll(false),
            'announcements' => (new AnnouncementModel())->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function saveHeaderSettings()
    {
        $userId = (int) (current_user()['id'] ?? 1);

        $payload = [
            'store_name'                => trim((string) ($this->request->getPost('store_name') ?: 'L\'ESSENCE')),
            'store_tagline'             => trim((string) ($this->request->getPost('store_tagline') ?: 'HAUTE PARFUMERIE')),
            'logo_header'               => trim((string) $this->request->getPost('logo_header')),
            'logo_mobile'               => trim((string) $this->request->getPost('logo_mobile')),
            'logo_alt'                  => trim((string) $this->request->getPost('logo_alt')),
            'logo_small'                => trim((string) $this->request->getPost('logo_small')),
            'favicon'                   => trim((string) $this->request->getPost('favicon')),
            'header_bg_color'           => HtmlSanitizerService::sanitizeColor((string) $this->request->getPost('header_bg_color'), '#FFFFFF'),
            'header_text_color'         => HtmlSanitizerService::sanitizeColor((string) $this->request->getPost('header_text_color'), '#151515'),
            'header_sticky'             => $this->request->getPost('header_sticky') === '1' ? '1' : '0',
            'header_transparent'        => $this->request->getPost('header_transparent') === '1' ? '1' : '0',
            'header_show_search'        => $this->request->getPost('header_show_search') === '1' ? '1' : '0',
            'header_show_wishlist'      => $this->request->getPost('header_show_wishlist') === '1' ? '1' : '0',
            'header_show_cart'          => $this->request->getPost('header_show_cart') === '1' ? '1' : '0',
            'header_show_account'       => $this->request->getPost('header_show_account') === '1' ? '1' : '0',
            'announcement_enabled'      => $this->request->getPost('announcement_enabled') === '1' ? '1' : '0',
            'announcement_rotation_sec' => (string) max(2, min(20, (int) ($this->request->getPost('announcement_rotation_sec') ?: 5))),
        ];

        $this->settings->setMany($payload, 'website_header', $userId);
        AuditService::log('save_header_settings', 'website_cms', 'Memperbarui konfigurasi Header & Logo');

        return redirect()->to(base_url('admin/website/header'))->with('success', 'Pengaturan Header & Logo berhasil disimpan.');
    }

    // =========================================================================
    // 4. FOOTER SETTINGS & COLUMN BUILDER (/admin/website/footer)
    // =========================================================================
    public function footerSettings()
    {
        $all  = $this->settings->getAll(false);
        $cols = json_decode((string) ($all['footer_columns_json'] ?? '[]'), true);
        if (! is_array($cols)) {
            $cols = [];
        }

        return view('admin/website/footer', [
            'pageTitle'     => 'Footer Builder & Concierge Information',
            'adminNav'      => 'ws_footer',
            'settings'      => $all,
            'footerColumns' => $cols,
        ]);
    }

    public function saveFooterSettings()
    {
        $userId = (int) (current_user()['id'] ?? 1);

        // Parse dynamic footer columns JSON submitted from form builder
        $rawColsJson = (string) $this->request->getPost('footer_columns_json');
        $parsedCols  = json_decode($rawColsJson, true);
        $cleanCols   = [];
        if (is_array($parsedCols)) {
            foreach (array_slice($parsedCols, 0, 5) as $col) {
                $colTitle = trim(strip_tags((string) ($col['title'] ?? '')));
                if ($colTitle === '') {
                    continue;
                }
                $links = [];
                foreach (array_slice((array) ($col['links'] ?? []), 0, 14) as $lnk) {
                    $lbl = trim(strip_tags((string) ($lnk['label'] ?? '')));
                    $url = HtmlSanitizerService::sanitizeUrl((string) ($lnk['url'] ?? ''), '/');
                    if ($lbl !== '') {
                        $links[] = ['label' => $lbl, 'url' => $url];
                    }
                }
                $cleanCols[] = ['title' => $colTitle, 'links' => $links];
            }
        }

        $payload = [
            'logo_footer'           => trim((string) $this->request->getPost('logo_footer')),
            'footer_about'          => trim((string) $this->request->getPost('footer_about')),
            'store_address'         => trim((string) $this->request->getPost('store_address')),
            'store_phone'           => trim((string) $this->request->getPost('store_phone')),
            'store_email'           => trim((string) $this->request->getPost('store_email')),
            'store_whatsapp'        => trim((string) $this->request->getPost('store_whatsapp')),
            'whatsapp_enabled'      => $this->request->getPost('whatsapp_enabled') === '1' ? '1' : '0',
            'whatsapp_greeting'     => trim((string) $this->request->getPost('whatsapp_greeting')),
            'social_instagram'      => HtmlSanitizerService::sanitizeUrl((string) $this->request->getPost('social_instagram')),
            'social_facebook'       => HtmlSanitizerService::sanitizeUrl((string) $this->request->getPost('social_facebook')),
            'social_tiktok'         => HtmlSanitizerService::sanitizeUrl((string) $this->request->getPost('social_tiktok')),
            'social_youtube'        => HtmlSanitizerService::sanitizeUrl((string) $this->request->getPost('social_youtube')),
            'footer_payment_badges' => trim((string) $this->request->getPost('footer_payment_badges')),
            'footer_shipping_info'  => trim((string) $this->request->getPost('footer_shipping_info')),
            'footer_bg_color'       => HtmlSanitizerService::sanitizeColor((string) $this->request->getPost('footer_bg_color'), '#151515'),
            'footer_text_color'     => HtmlSanitizerService::sanitizeColor((string) $this->request->getPost('footer_text_color'), '#A9A39A'),
            'footer_copyright'      => trim((string) $this->request->getPost('footer_copyright')),
            'footer_columns_json'   => json_encode($cleanCols, JSON_UNESCAPED_UNICODE),
        ];

        $this->settings->setMany($payload, 'website_footer', $userId);
        AuditService::log('save_footer_settings', 'website_cms', 'Memperbarui Footer Builder & kolom navigasi bawah');

        return redirect()->to(base_url('admin/website/footer'))->with('success', 'Konfigurasi Footer Builder berhasil disimpan.');
    }

    // =========================================================================
    // 5. POPUP & ANNOUNCEMENT MANAGEMENT (/admin/website/popups)
    // =========================================================================
    public function popups()
    {
        return view('admin/website/popups', [
            'pageTitle'     => 'Popup & Multi-Announcement Management',
            'adminNav'      => 'ws_popups',
            'settings'      => $this->settings->getAll(false),
            'popups'        => (new PromotionalPopupModel())->orderBy('id', 'DESC')->findAll(),
            'announcements' => (new AnnouncementModel())->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function saveAnnouncement()
    {
        $model = new AnnouncementModel();
        $id    = (int) $this->request->getPost('id');
        $msg   = trim((string) $this->request->getPost('message'));

        if ($msg === '') {
            return redirect()->back()->with('error', 'Teks announcement wajib diisi.');
        }

        $start = trim((string) $this->request->getPost('start_date'));
        $end   = trim((string) $this->request->getPost('end_date'));

        $payload = [
            'message'    => $msg,
            'link_url'   => HtmlSanitizerService::sanitizeUrl((string) $this->request->getPost('link_url')),
            'bg_color'   => HtmlSanitizerService::sanitizeColor((string) $this->request->getPost('bg_color'), '#151515'),
            'text_color' => HtmlSanitizerService::sanitizeColor((string) $this->request->getPost('text_color'), '#F8F6F2'),
            'start_date' => $start !== '' ? date('Y-m-d H:i:s', strtotime($start)) : null,
            'end_date'   => $end !== '' ? date('Y-m-d H:i:s', strtotime($end)) : null,
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        if ($id > 0) {
            $model->update($id, $payload);
        } else {
            $model->insert($payload);
        }

        // Also mirror top active announcement into legacy setting keys for full backward compatibility
        $topActive = $model->where('is_active', 1)->orderBy('sort_order', 'ASC')->first();
        if ($topActive) {
            $this->settings->setMany([
                'announcement_bar'        => $topActive['message'],
                'announcement_url'        => (string) ($topActive['link_url'] ?? ''),
                'announcement_bg_color'   => $topActive['bg_color'],
                'announcement_text_color' => $topActive['text_color'],
            ], 'homepage', (int) (current_user()['id'] ?? 1));
        } else {
            $this->settings->invalidateCache();
        }

        AuditService::log('save_announcement', 'website_cms', 'Menyimpan pesan Announcement Bar: ' . $msg);

        return redirect()->to(base_url('admin/website/popups'))->with('success', 'Item Announcement Bar berhasil disimpan.');
    }

    public function deleteAnnouncement(int $id)
    {
        (new AnnouncementModel())->delete($id);
        $this->settings->invalidateCache();
        AuditService::log('delete_announcement', 'website_cms', 'Menghapus Announcement #' . $id);
        return redirect()->to(base_url('admin/website/popups'))->with('success', 'Item Announcement dihapus.');
    }

    public function savePopup()
    {
        $model = new PromotionalPopupModel();
        $id    = (int) $this->request->getPost('id');
        $title = trim((string) $this->request->getPost('title'));

        if ($title === '') {
            return redirect()->back()->with('error', 'Judul popup promosi wajib diisi.');
        }

        $start = trim((string) $this->request->getPost('start_date'));
        $end   = trim((string) $this->request->getPost('end_date'));
        $freq  = (string) $this->request->getPost('frequency');
        if (! in_array($freq, ['once_per_session', 'once_per_day', 'once_per_week', 'once_ever'], true)) {
            $freq = 'once_per_day';
        }
        $aud = (string) $this->request->getPost('target_audience');
        if (! in_array($aud, ['all', 'guest', 'logged_in'], true)) {
            $aud = 'all';
        }
        $pType = (string) $this->request->getPost('popup_type');
        if (! in_array($pType, ['welcome_discount', 'newsletter', 'campaign', 'seasonal'], true)) {
            $pType = 'campaign';
        }

        $payload = [
            'title'           => $title,
            'subtitle'        => trim((string) $this->request->getPost('subtitle')),
            'description'     => trim((string) $this->request->getPost('description')),
            'popup_type'      => $pType,
            'image_path'      => trim((string) $this->request->getPost('image_path')),
            'cta_text'        => trim((string) $this->request->getPost('cta_text')),
            'cta_url'         => HtmlSanitizerService::sanitizeUrl((string) $this->request->getPost('cta_url'), '/catalog'),
            'coupon_code'     => strtoupper(trim((string) $this->request->getPost('coupon_code'))),
            'bg_color'        => HtmlSanitizerService::sanitizeColor((string) $this->request->getPost('bg_color'), '#F8F6F2'),
            'text_color'      => HtmlSanitizerService::sanitizeColor((string) $this->request->getPost('text_color'), '#151515'),
            'delay_seconds'   => max(0, min(60, (int) ($this->request->getPost('delay_seconds') ?? 5))),
            'frequency'       => $freq,
            'target_audience' => $aud,
            'show_desktop'    => $this->request->getPost('show_desktop') === '1' ? 1 : 0,
            'show_mobile'     => $this->request->getPost('show_mobile') === '1' ? 1 : 0,
            'start_date'      => $start !== '' ? date('Y-m-d H:i:s', strtotime($start)) : null,
            'end_date'        => $end !== '' ? date('Y-m-d H:i:s', strtotime($end)) : null,
            'is_active'       => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        if ($id > 0) {
            $model->update($id, $payload);
        } else {
            $model->insert($payload);
        }

        AuditService::log('save_popup', 'website_cms', 'Menyimpan konfigurasi Promotional Popup: ' . $title);

        return redirect()->to(base_url('admin/website/popups'))->with('success', 'Konfigurasi Promotional Popup berhasil disimpan.');
    }

    public function deletePopup(int $id)
    {
        (new PromotionalPopupModel())->delete($id);
        AuditService::log('delete_popup', 'website_cms', 'Menghapus Promotional Popup #' . $id);
        return redirect()->to(base_url('admin/website/popups'))->with('success', 'Popup promosi dihapus.');
    }

    // =========================================================================
    // 6. SEO SETTINGS (/admin/website/seo)
    // =========================================================================
    public function seoSettings()
    {
        return view('admin/website/seo', [
            'pageTitle' => 'SEO, Open Graph & Structured Data Settings',
            'adminNav'  => 'ws_seo',
            'settings'  => $this->settings->getAll(false),
        ]);
    }

    public function saveSeoSettings()
    {
        $userId  = (int) (current_user()['id'] ?? 1);
        $robots  = (string) $this->request->getPost('seo_robots');
        if (! in_array($robots, ['index, follow', 'noindex, follow', 'noindex, nofollow'], true)) {
            $robots = 'index, follow';
        }

        $payload = [
            'seo_default_title'       => trim((string) $this->request->getPost('seo_default_title')),
            'seo_default_description' => trim((string) $this->request->getPost('seo_default_description')),
            'seo_keywords'            => trim((string) $this->request->getPost('seo_keywords')),
            'seo_og_image'            => trim((string) $this->request->getPost('seo_og_image')),
            'seo_robots'              => $robots,
            'seo_enable_schema'       => $this->request->getPost('seo_enable_schema') === '1' ? '1' : '0',
        ];

        $this->settings->setMany($payload, 'seo', $userId);
        AuditService::log('save_seo_settings', 'website_cms', 'Memperbarui pengaturan SEO Global & Open Graph');

        return redirect()->to(base_url('admin/website/seo'))->with('success', 'Pengaturan SEO Global & Open Graph berhasil diperbarui.');
    }
}
