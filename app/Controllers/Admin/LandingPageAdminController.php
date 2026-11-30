<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LandingPageRevisionModel;
use App\Services\LandingPageService;
use App\Services\ThemeService;

class LandingPageAdminController extends BaseController
{
    private LandingPageService $landing;
    private ThemeService $themes;

    public function __construct()
    {
        $this->landing = new LandingPageService();
        $this->themes  = new ThemeService();
    }

    /**
     * Three-Pane Visual Landing Page Builder (/admin/website/builder)
     */
    public function builder()
    {
        // Clear any stale ephemeral stage when freshly loading the Builder so it starts from saved Draft / Published state
        session()->remove('lp_live_preview_sections');

        $page      = $this->landing->getOrCreateHomePage();
        $pageId    = (int) $page['id'];
        $sections  = $this->landing->getWorkingSections($pageId);
        $catalog   = $this->landing->getSectionCatalog();
        $revisions = (new LandingPageRevisionModel())->getHistoryWithAuthor($pageId, 30);

        $db = db_connect();
        $lookupData = [
            'categories'   => $db->table('categories')->select('id, name, slug')->where('is_active', 1)->orderBy('sort_order', 'ASC')->get()->getResultArray(),
            'brands'       => $db->table('brands')->select('id, name, slug, country_origin')->where('is_active', 1)->orderBy('sort_order', 'ASC')->get()->getResultArray(),
            'products'     => $db->table('products p')
                ->select('p.id, p.name, p.sku, b.name as brand_name')
                ->join('brands b', 'b.id = p.brand_id', 'left')
                ->where('p.is_active', 1)
                ->orderBy('p.name', 'ASC')
                ->get()->getResultArray(),
            'testimonials' => $db->table('testimonials')->select('id, customer_name, customer_title, rating')->where('is_active', 1)->orderBy('sort_order', 'ASC')->get()->getResultArray(),
            'articles'     => $db->table('pages')->select('id, title, slug')->where('page_type', 'article')->where('is_published', 1)->orderBy('id', 'DESC')->get()->getResultArray(),
        ];

        return view('admin/website/builder', [
            'pageTitle'  => 'Landing Page Visual Builder',
            'adminNav'   => 'ws_builder',
            'page'       => $page,
            'sections'   => $sections,
            'catalog'    => $catalog,
            'revisions'  => $revisions,
            'lookupData' => $lookupData,
            'focusKey'   => trim((string) $this->request->getGet('focus')),
        ]);
    }

    /**
     * Authenticated Live Preview Renderer (/admin/website/preview)
     * Strictly protected inside admin group — never exposes drafts to guests!
     */
    public function preview()
    {
        $mode   = (string) ($this->request->getGet('mode') ?: 'draft');
        $page   = $this->landing->getOrCreateHomePage();
        $pageId = (int) $page['id'];

        if ($mode === 'published') {
            $sections  = $this->landing->getPublishedSections('home');
            $themeData = $this->themes->getPublishedTheme(false);
        } else {
            $staged = session()->get('lp_live_preview_sections');
            if (is_array($staged)) {
                $sections = $staged;
            } else {
                $sections = $this->landing->getWorkingSections($pageId);
            }
            $themeData = $this->themes->getPublishedTheme(true);
        }

        $wishlistIds = [];
        if ($u = current_user()) {
            $rows        = db_connect()->table('wishlists')->select('product_id')->where('user_id', (int) $u['id'])->get()->getResultArray();
            $wishlistIds = array_map('intval', array_column($rows, 'product_id'));
        }

        $renderedHtml = $this->landing->renderSections($sections, [
            'userWishlistIds' => $wishlistIds,
        ], true);

        return view('landing/home_cms', [
            'metaTitle'       => '[PREVIEW ' . strtoupper($mode) . '] ' . ($this->siteSettings['store_name'] ?? 'L\'ESSENCE'),
            'renderedSections'=> $renderedHtml,
            'isBuilderPreview'=> true,
            'previewMode'     => $mode,
            'activeThemeCss'  => $this->themes->compileCssVariables($themeData),
        ]);
    }

    /**
     * Ephemeral Live Preview Stage (Updates Center Preview Instantaneously Without Touching Public DB)
     */
    public function stagePreview()
    {
        $payload  = $this->readJsonOrPost();
        $sections = $payload['sections'] ?? [];
        if (! is_array($sections)) {
            return $this->jsonFail('Format konfigurasi section tidak valid.');
        }

        $normalized = [];
        $catalog    = $this->landing->getSectionCatalog();
        foreach ($sections as $idx => $sec) {
            if (! is_array($sec)) {
                continue;
            }
            $type = (string) ($sec['section_type'] ?? 'custom_content');
            if (! isset($catalog[$type])) {
                continue;
            }
            $normalized[] = [
                'id'           => (int) ($sec['id'] ?? 0),
                'section_type' => $type,
                'section_name' => trim((string) ($sec['section_name'] ?? $catalog[$type]['label'])),
                'section_key'  => preg_replace('/[^a-zA-Z0-9_\-]/', '', (string) ($sec['section_key'] ?? ($type . '_' . ($idx + 1)))) ?: ($type . '_' . ($idx + 1)),
                'config'       => $this->landing->normalizeSectionConfig($type, is_array($sec['config'] ?? null) ? $sec['config'] : []),
                'sort_order'   => $idx + 1,
                'is_active'    => ! empty($sec['is_active']) ? 1 : 0,
            ];
        }

        session()->set('lp_live_preview_sections', $normalized);

        return $this->response->setJSON([
            'success'   => true,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Save Working Draft to Database (Public Homepage Remains Untouched)
     */
    public function saveDraft()
    {
        $userId   = (int) (current_user()['id'] ?? 1);
        $page     = $this->landing->getOrCreateHomePage();
        $payload  = $this->readJsonOrPost();
        $sections = $payload['sections'] ?? null;

        if (! is_array($sections)) {
            return $this->jsonFail('Data section draft tidak ditemukan.');
        }

        $saved = $this->landing->saveDraftSections((int) $page['id'], $sections, $userId);
        session()->remove('lp_live_preview_sections');

        return $this->response->setJSON([
            'success'   => true,
            'message'   => 'Draft berhasil disimpan! Perubahan belum tampil ke pengunjung umum hingga Anda menekan tombol Publish.',
            'sections'  => $saved,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Publish Landing Page & Record Version History Atomically
     */
    public function publish()
    {
        $userId   = (int) (current_user()['id'] ?? 1);
        $page     = $this->landing->getOrCreateHomePage();
        $pageId   = (int) $page['id'];
        $payload  = $this->readJsonOrPost();
        $sections = $payload['sections'] ?? null;
        $summary  = trim((string) ($payload['summary'] ?? ''));

        if (is_array($sections)) {
            $this->landing->saveDraftSections($pageId, $sections, $userId);
        }

        $res = $this->landing->publish($pageId, $userId, $summary);
        if (! $res['success']) {
            return $this->jsonFail($res['message'] ?? 'Gagal mempublikasikan landing page.', 500);
        }

        session()->remove('lp_live_preview_sections');
        $revisions = (new LandingPageRevisionModel())->getHistoryWithAuthor($pageId, 30);

        return $this->response->setJSON([
            'success'   => true,
            'message'   => 'Homepage berhasil dipublikasikan (Versi v' . $res['version'] . ') dan tampil di website publik!',
            'version'   => $res['version'],
            'sections'  => $res['sections'],
            'revisions' => $revisions,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Unpublish Landing Page
     */
    public function unpublish()
    {
        $userId = (int) (current_user()['id'] ?? 1);
        $page   = $this->landing->getOrCreateHomePage();
        $this->landing->unpublish((int) $page['id'], $userId);

        return $this->response->setJSON([
            'success'   => true,
            'message'   => 'Landing page diubah ke status Unpublished.',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Restore a Specific Revision Version into Draft or Published
     */
    public function restoreRevision(int $revisionId)
    {
        $userId     = (int) (current_user()['id'] ?? 1);
        $page       = $this->landing->getOrCreateHomePage();
        $pageId     = (int) $page['id'];
        $payload    = $this->readJsonOrPost();
        $publishNow = ! empty($payload['publish_now']);

        $res = $this->landing->restoreRevision($pageId, $revisionId, $userId, $publishNow);
        if (! $res['success']) {
            return $this->jsonFail($res['message'] ?? 'Gagal memulihkan revisi.', 404);
        }

        session()->remove('lp_live_preview_sections');
        $revisions = (new LandingPageRevisionModel())->getHistoryWithAuthor($pageId, 30);

        return $this->response->setJSON([
            'success'   => true,
            'message'   => $publishNow
                ? 'Revisi berhasil dipulihkan dan langsung dipublikasikan!'
                : ('Revisi v' . ($res['restored_version'] ?? '') . ' berhasil dimuat ke Draft Editor. Periksa preview lalu klik Publish.'),
            'sections'  => $res['sections'],
            'revisions' => $revisions,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    private function readJsonOrPost(): array
    {
        $raw = (string) $this->request->getBody();
        if ($raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        $jsonPost = (string) $this->request->getPost('payload_json');
        if ($jsonPost !== '') {
            $decoded = json_decode($jsonPost, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }
        return $this->request->getPost() ?: [];
    }

    private function jsonFail(string $msg, int $code = 422)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'success'   => false,
            'message'   => $msg,
            'csrf_hash' => csrf_hash(),
        ]);
    }
}
