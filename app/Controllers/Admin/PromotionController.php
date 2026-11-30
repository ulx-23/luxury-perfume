<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BannerModel;
use App\Models\CategoryModel;
use App\Models\CouponModel;
use App\Services\AuditService;

class PromotionController extends BaseController
{
    public function coupons()
    {
        $coupons    = (new CouponModel())->orderBy('id', 'DESC')->findAll();
        $categories = (new CategoryModel())->where('is_active', 1)->findAll();

        return view('admin/coupons', [
            'pageTitle'  => 'Manajemen Voucher & Promosi',
            'adminNav'   => 'coupons',
            'coupons'    => $coupons,
            'categories' => $categories,
        ]);
    }

    public function saveCoupon()
    {
        $model = new CouponModel();
        $id    = (int) $this->request->getPost('id');
        $code  = strtoupper(preg_replace('/[^A-Z0-9_-]/', '', strtoupper(trim((string) $this->request->getPost('code')))));
        $name  = trim((string) $this->request->getPost('name'));

        if ($code === '' || $name === '') {
            return redirect()->back()->with('error', 'Kode kupon dan nama promosi wajib diisi.');
        }

        $dup = $model->where('code', $code);
        if ($id > 0) {
            $dup->where('id !=', $id);
        }
        if ($dup->first()) {
            return redirect()->back()->with('error', 'Kode kupon "' . $code . '" sudah digunakan.');
        }

        $maxRaw     = trim((string) $this->request->getPost('max_discount'));
        $limitRaw   = trim((string) $this->request->getPost('usage_limit'));
        $catRaw     = trim((string) $this->request->getPost('category_id'));

        $payload = [
            'code'                 => $code,
            'name'                 => $name,
            'description'          => trim((string) $this->request->getPost('description')),
            'discount_type'        => $this->request->getPost('discount_type') === 'fixed' ? 'fixed' : 'percentage',
            'discount_value'       => max(1, (float) $this->request->getPost('discount_value')),
            'min_purchase'         => max(0, (float) $this->request->getPost('min_purchase')),
            'max_discount'         => $maxRaw !== '' ? (float) $maxRaw : null,
            'category_id'          => $catRaw !== '' ? (int) $catRaw : null,
            'usage_limit'          => $limitRaw !== '' ? (int) $limitRaw : null,
            'usage_limit_per_user' => max(1, (int) ($this->request->getPost('usage_limit_per_user') ?: 1)),
            'start_date'           => $this->request->getPost('start_date') ?: date('Y-m-d 00:00:00'),
            'end_date'             => $this->request->getPost('end_date') ?: date('Y-m-d 23:59:59', strtotime('+30 days')),
            'is_active'            => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        if ($id > 0) {
            $model->update($id, $payload);
            AuditService::log('update_coupon', 'promotions', 'Update kupon: ' . $code, 'coupon', $id);
        } else {
            $newId = $model->insert($payload);
            AuditService::log('create_coupon', 'promotions', 'Tambah kupon: ' . $code, 'coupon', $newId);
        }

        return redirect()->to(base_url('admin/coupons'))->with('success', 'Data kupon promosi berhasil disimpan.');
    }

    public function deleteCoupon(int $id)
    {
        (new CouponModel())->delete($id);
        AuditService::log('delete_coupon', 'promotions', 'Hapus kupon #' . $id, 'coupon', $id);
        return redirect()->to(base_url('admin/coupons'))->with('success', 'Kupon dihapus.');
    }

    public function banners()
    {
        $banners = (new BannerModel())->orderBy('position', 'ASC')->orderBy('sort_order', 'ASC')->findAll();
        return view('admin/banners', [
            'pageTitle' => 'Manajemen Banner Hero & Promosi',
            'adminNav'  => 'banners',
            'banners'   => $banners,
        ]);
    }

    public function saveBanner()
    {
        $model = new BannerModel();
        $id    = (int) $this->request->getPost('id');
        $title = trim((string) $this->request->getPost('title'));
        if ($title === '') {
            return redirect()->back()->with('error', 'Judul banner wajib diisi.');
        }

        $payload = [
            'title'                 => $title,
            'subtitle'              => trim((string) $this->request->getPost('subtitle')),
            'badge_text'            => trim((string) $this->request->getPost('badge_text')),
            'description'           => trim((string) $this->request->getPost('description')),
            'button_text'           => trim((string) $this->request->getPost('button_text')),
            'button_url'            => trim((string) $this->request->getPost('button_url')),
            'secondary_button_text' => trim((string) $this->request->getPost('secondary_button_text')) ?: null,
            'secondary_button_url'  => trim((string) $this->request->getPost('secondary_button_url')) ?: null,
            'position'              => $this->request->getPost('position') === 'promo' ? 'promo' : 'hero',
            'sort_order'            => (int) $this->request->getPost('sort_order'),
            'start_date'            => $this->request->getPost('start_date') ?: null,
            'end_date'              => $this->request->getPost('end_date') ?: null,
            'is_active'             => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        $img = $this->request->getFile('image_path');
        if ($img && $img->isValid() && ! $img->hasMoved() && $img->getSizeByUnit('mb') <= 4) {
            $fname = 'banner_' . time() . '.' . $img->getExtension();
            $img->move(FCPATH . 'uploads/banners', $fname);
            $payload['image_path'] = 'uploads/banners/' . $fname;
        } elseif ($id === 0) {
            $payload['image_path'] = 'uploads/banners/hero-1.svg';
        }

        if ($id > 0) {
            $model->update($id, $payload);
            AuditService::log('update_banner', 'promotions', 'Update banner: ' . $title, 'banner', $id);
        } else {
            $newId = $model->insert($payload);
            AuditService::log('create_banner', 'promotions', 'Tambah banner: ' . $title, 'banner', $newId);
        }

        return redirect()->to(base_url('admin/banners'))->with('success', 'Banner berhasil disimpan.');
    }

    public function deleteBanner(int $id)
    {
        (new BannerModel())->delete($id);
        AuditService::log('delete_banner', 'promotions', 'Hapus banner #' . $id, 'banner', $id);
        return redirect()->to(base_url('admin/banners'))->with('success', 'Banner dihapus.');
    }
}
