<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BrandModel;
use App\Models\CategoryModel;
use App\Services\AuditService;

class CatalogMetaController extends BaseController
{
    public function categories()
    {
        $items = (new CategoryModel())->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        return view('admin/categories', [
            'pageTitle'  => 'Manajemen Kategori Parfum',
            'adminNav'   => 'categories',
            'categories' => $items,
        ]);
    }

    public function saveCategory()
    {
        $model = new CategoryModel();
        $id    = (int) $this->request->getPost('id');
        $name  = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return redirect()->back()->with('error', 'Nama kategori wajib diisi.');
        }

        $slug = url_title(trim((string) ($this->request->getPost('slug') ?: $name)), '-', true);
        $dup  = $model->where('slug', $slug);
        if ($id > 0) {
            $dup->where('id !=', $id);
        }
        if ($dup->first()) {
            $slug .= '-' . time();
        }

        $payload = [
            'name'             => $name,
            'slug'             => $slug,
            'description'      => trim((string) $this->request->getPost('description')),
            'discount_percent' => max(0, min(90, (float) $this->request->getPost('discount_percent'))),
            'sort_order'       => (int) $this->request->getPost('sort_order'),
            'is_active'        => $this->request->getPost('is_active') === '1' ? 1 : 0,
        ];

        $img = $this->request->getFile('image');
        if ($img && $img->isValid() && ! $img->hasMoved() && $img->getSizeByUnit('mb') <= 3) {
            $fname = 'cat_' . $slug . '_' . time() . '.' . $img->getExtension();
            $img->move(FCPATH . 'uploads/categories', $fname);
            $payload['image'] = 'uploads/categories/' . $fname;
        } elseif ($id === 0) {
            $payload['image'] = 'uploads/categories/unisex.svg';
        }

        if ($id > 0) {
            $model->update($id, $payload);
            AuditService::log('update_category', 'categories', 'Update kategori: ' . $name, 'category', $id);
        } else {
            $newId = $model->insert($payload);
            AuditService::log('create_category', 'categories', 'Tambah kategori: ' . $name, 'category', $newId);
        }

        return redirect()->to(base_url('admin/categories'))->with('success', 'Kategori parfum berhasil disimpan.');
    }

    public function deleteCategory(int $id)
    {
        $model = new CategoryModel();
        $cat   = $model->find($id);
        if ($cat) {
            $model->delete($id);
            AuditService::log('delete_category', 'categories', 'Hapus kategori: ' . $cat['name'], 'category', $id);
        }
        return redirect()->to(base_url('admin/categories'))->with('success', 'Kategori berhasil dihapus.');
    }

    public function brands()
    {
        $items = (new BrandModel())->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        return view('admin/brands', [
            'pageTitle' => 'Manajemen Merek / Rumah Parfum',
            'adminNav'  => 'brands',
            'brands'    => $items,
        ]);
    }

    public function saveBrand()
    {
        $model = new BrandModel();
        $id    = (int) $this->request->getPost('id');
        $name  = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return redirect()->back()->with('error', 'Nama merek wajib diisi.');
        }

        $slug = url_title(trim((string) ($this->request->getPost('slug') ?: $name)), '-', true);
        $dup  = $model->where('slug', $slug);
        if ($id > 0) {
            $dup->where('id !=', $id);
        }
        if ($dup->first()) {
            $slug .= '-' . time();
        }

        $payload = [
            'name'           => $name,
            'slug'           => $slug,
            'country_origin' => trim((string) $this->request->getPost('country_origin')),
            'description'    => trim((string) $this->request->getPost('description')),
            'is_featured'    => $this->request->getPost('is_featured') === '1' ? 1 : 0,
            'is_active'      => $this->request->getPost('is_active') === '1' ? 1 : 0,
            'sort_order'     => (int) $this->request->getPost('sort_order'),
        ];

        $logo = $this->request->getFile('logo');
        if ($logo && $logo->isValid() && ! $logo->hasMoved() && $logo->getSizeByUnit('mb') <= 3) {
            $fname = 'brand_' . $slug . '_' . time() . '.' . $logo->getExtension();
            $logo->move(FCPATH . 'uploads/brands', $fname);
            $payload['logo'] = 'uploads/brands/' . $fname;
        } elseif ($id === 0) {
            $payload['logo'] = 'uploads/brands/maison-royale.svg';
        }

        if ($id > 0) {
            $model->update($id, $payload);
            AuditService::log('update_brand', 'brands', 'Update merek: ' . $name, 'brand', $id);
        } else {
            $newId = $model->insert($payload);
            AuditService::log('create_brand', 'brands', 'Tambah merek: ' . $name, 'brand', $newId);
        }

        return redirect()->to(base_url('admin/brands'))->with('success', 'Informasi merek parfum berhasil disimpan.');
    }

    public function deleteBrand(int $id)
    {
        $model = new BrandModel();
        $br    = $model->find($id);
        if ($br) {
            $model->delete($id);
            AuditService::log('delete_brand', 'brands', 'Hapus merek: ' . $br['name'], 'brand', $id);
        }
        return redirect()->to(base_url('admin/brands'))->with('success', 'Merek berhasil dihapus.');
    }
}
