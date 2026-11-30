<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NavigationMenuModel;
use App\Models\NewsletterSubscriberModel;
use App\Models\PageModel;
use App\Models\TestimonialModel;
use App\Services\AuditService;

class CmsController extends BaseController
{
    public function pages()
    {
        $type  = trim((string) $this->request->getGet('type'));
        $model = new PageModel();
        if ($type !== '') {
            $model->where('page_type', $type);
        }
        $pages = $model->orderBy('page_type', 'ASC')->orderBy('id', 'DESC')->findAll();

        return view('admin/cms_pages', [
            'pageTitle' => 'Manajemen Konten Halaman & Blog Jurnal',
            'adminNav'  => 'pages',
            'pages'     => $pages,
            'type'      => $type,
        ]);
    }

    public function savePage()
    {
        $model = new PageModel();
        $id    = (int) $this->request->getPost('id');
        $title = trim((string) $this->request->getPost('title'));
        if ($title === '') {
            return redirect()->back()->with('error', 'Judul halaman wajib diisi.');
        }

        $slug = url_title(trim((string) ($this->request->getPost('slug') ?: $title)), '-', true);
        $dup  = $model->where('slug', $slug);
        if ($id > 0) {
            $dup->where('id !=', $id);
        }
        if ($dup->first()) {
            $slug .= '-' . time();
        }

        $payload = [
            'page_type'        => in_array($this->request->getPost('page_type'), ['page', 'article', 'promo'], true) ? $this->request->getPost('page_type') : 'page',
            'title'            => $title,
            'slug'             => $slug,
            'excerpt'          => trim((string) $this->request->getPost('excerpt')),
            'content'          => (string) $this->request->getPost('content'),
            'author_name'      => trim((string) ($this->request->getPost('author_name') ?: (current_user()['full_name'] ?? 'Admin'))),
            'meta_title'       => $title,
            'meta_description' => trim((string) $this->request->getPost('excerpt')),
            'is_published'     => $this->request->getPost('is_published') === '1' ? 1 : 0,
            'published_at'     => date('Y-m-d H:i:s'),
        ];

        $img = $this->request->getFile('featured_image');
        if ($img && $img->isValid() && ! $img->hasMoved() && $img->getSizeByUnit('mb') <= 4) {
            $fname = 'cms_' . time() . '.' . $img->getExtension();
            $img->move(FCPATH . 'uploads/banners', $fname);
            $payload['featured_image'] = 'uploads/banners/' . $fname;
        }

        if ($id > 0) {
            $model->update($id, $payload);
            AuditService::log('update_page', 'cms', 'Update halaman/artikel: ' . $title, 'page', $id);
        } else {
            $newId = $model->insert($payload);
            AuditService::log('create_page', 'cms', 'Tambah halaman/artikel: ' . $title, 'page', $newId);
        }

        return redirect()->to(base_url('admin/pages'))->with('success', 'Konten halaman/artikel berhasil disimpan.');
    }

    public function deletePage(int $id)
    {
        (new PageModel())->delete($id);
        AuditService::log('delete_page', 'cms', 'Hapus halaman CMS #' . $id, 'page', $id);
        return redirect()->to(base_url('admin/pages'))->with('success', 'Halaman dihapus.');
    }

    public function menus()
    {
        $menus        = (new NavigationMenuModel())->orderBy('location', 'ASC')->orderBy('sort_order', 'ASC')->findAll();
        $testimonials = (new TestimonialModel())->orderBy('sort_order', 'ASC')->findAll();
        $subscribers  = (new NewsletterSubscriberModel())->orderBy('id', 'DESC')->findAll(30);

        $db         = db_connect();
        $categories = $db->table('categories')->select('name, slug')->where('is_active', 1)->orderBy('name', 'ASC')->get()->getResultArray();
        $brands     = $db->table('brands')->select('name, slug')->where('is_active', 1)->orderBy('name', 'ASC')->get()->getResultArray();
        $products   = $db->table('products')->select('name, slug')->where('is_active', 1)->orderBy('name', 'ASC')->get()->getResultArray();
        $cmsPages   = $db->table('pages')->select('title, slug, page_type')->where('is_published', 1)->orderBy('title', 'ASC')->get()->getResultArray();

        return view('admin/cms_menus', [
            'pageTitle'    => 'Navigation Management, Testimonials & Newsletter',
            'adminNav'     => 'menus',
            'menus'        => $menus,
            'testimonials' => $testimonials,
            'subscribers'  => $subscribers,
            'categories'   => $categories,
            'brands'       => $brands,
            'products'     => $products,
            'cmsPages'     => $cmsPages,
        ]);
    }

    public function saveMenu()
    {
        $model = new NavigationMenuModel();
        $id    = (int) $this->request->getPost('id');
        $title = trim((string) $this->request->getPost('title'));
        $url   = trim((string) $this->request->getPost('url'));

        if ($title === '' || $url === '') {
            return redirect()->back()->with('error', 'Judul dan tautan menu wajib diisi.');
        }

        $parentId = (int) $this->request->getPost('parent_id');
        if ($parentId <= 0 || $parentId === $id) {
            $parentId = null;
        }

        $payload = [
            'parent_id'  => $parentId,
            'location'   => in_array($this->request->getPost('location'), ['header', 'footer_shop', 'footer_info'], true) ? $this->request->getPost('location') : 'header',
            'title'      => $title,
            'url'        => $url,
            'target'     => $this->request->getPost('target') === '_blank' ? '_blank' : '_self',
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        if ($id > 0) {
            $model->update($id, $payload);
        } else {
            $model->insert($payload);
        }

        (new \App\Services\SettingService())->invalidateCache();
        AuditService::log('save_menu', 'cms', 'Simpan menu navigasi: ' . $title);
        return redirect()->to(base_url('admin/menus'))->with('success', 'Menu navigasi berhasil diperbarui.');
    }

    public function deleteMenu(int $id)
    {
        (new NavigationMenuModel())->delete($id);
        (new \App\Services\SettingService())->invalidateCache();
        return redirect()->to(base_url('admin/menus'))->with('success', 'Menu navigasi dihapus.');
    }

    public function saveTestimonial()
    {
        $model = new TestimonialModel();
        $id    = (int) $this->request->getPost('id');
        $name  = trim((string) $this->request->getPost('customer_name'));
        $quote = trim((string) $this->request->getPost('quote'));

        if ($name === '' || $quote === '') {
            return redirect()->back()->with('error', 'Nama pelanggan dan kutipan testimoni wajib diisi.');
        }

        $payload = [
            'customer_name'  => $name,
            'customer_title' => trim((string) $this->request->getPost('customer_title')),
            'product_name'   => trim((string) $this->request->getPost('product_name')),
            'rating'         => max(1, min(5, (int) $this->request->getPost('rating'))),
            'quote'          => $quote,
            'sort_order'     => (int) $this->request->getPost('sort_order'),
            'is_active'      => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        if ($id > 0) {
            $model->update($id, $payload);
        } else {
            $model->insert($payload);
        }

        return redirect()->to(base_url('admin/menus'))->with('success', 'Testimoni homepage berhasil disimpan.');
    }

    public function deleteTestimonial(int $id)
    {
        (new TestimonialModel())->delete($id);
        return redirect()->to(base_url('admin/menus'))->with('success', 'Testimoni dihapus.');
    }
}
