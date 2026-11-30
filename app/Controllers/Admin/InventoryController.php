<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\InventoryService;

class InventoryController extends BaseController
{
    private InventoryService $inventory;

    public function __construct()
    {
        $this->inventory = new InventoryService();
    }

    public function index()
    {
        $this->inventory->releaseExpiredReservations();

        $filter = trim((string) $this->request->getGet('filter'));
        $db     = db_connect();

        $vb = $db->table('product_variants pv')
            ->select('pv.*, p.name as product_name, p.main_image, b.name as brand_name')
            ->join('products p', 'p.id = pv.product_id')
            ->join('brands b', 'b.id = p.brand_id', 'left')
            ->where('pv.is_active', 1);

        if ($filter === 'low') {
            $vb->where('pv.stock <= pv.low_stock_threshold', null, false)->where('pv.stock >', 0);
        } elseif ($filter === 'out') {
            $vb->where('pv.stock <=', 0);
        }

        $variants = $vb->orderBy('pv.stock', 'ASC')->get()->getResultArray();

        $movements = $db->table('inventory_movements im')
            ->select('im.*, p.name as product_name, pv.variant_name, pv.sku as variant_sku, u.full_name as actor_name')
            ->join('products p', 'p.id = im.product_id')
            ->join('product_variants pv', 'pv.id = im.product_variant_id', 'left')
            ->join('users u', 'u.id = im.created_by', 'left')
            ->orderBy('im.id', 'DESC')
            ->limit(50)
            ->get()
            ->getResultArray();

        $reservations = $db->table('inventory_reservations ir')
            ->select('ir.*, o.order_number, p.name as product_name, pv.variant_name')
            ->join('orders o', 'o.id = ir.order_id')
            ->join('products p', 'p.id = ir.product_id')
            ->join('product_variants pv', 'pv.id = ir.product_variant_id', 'left')
            ->orderBy('ir.id', 'DESC')
            ->limit(30)
            ->get()
            ->getResultArray();

        return view('admin/inventory', [
            'pageTitle'    => 'Manajemen Persediaan & Mutasi Stok',
            'adminNav'     => 'inventory',
            'filter'       => $filter,
            'variants'     => $variants,
            'movements'    => $movements,
            'reservations' => $reservations,
        ]);
    }

    public function adjust()
    {
        $variantId = (int) $this->request->getPost('variant_id');
        $type      = trim((string) $this->request->getPost('movement_type'));
        $qty       = (int) $this->request->getPost('quantity');
        $notes     = trim((string) $this->request->getPost('notes'));
        $ref       = trim((string) $this->request->getPost('reference_code'));

        $res = $this->inventory->adjustVariantStock($variantId, $type, $qty, $notes, $ref ?: null);
        if (! $res['success']) {
            return redirect()->back()->with('error', $res['message']);
        }

        return redirect()->to(base_url('admin/inventory'))
            ->with('success', "Mutasi stok berhasil dicatat ({$res['stock_before']} → {$res['stock_after']} botol).");
    }

    public function releaseExpired()
    {
        $count = $this->inventory->releaseExpiredReservations();
        return redirect()->to(base_url('admin/inventory'))
            ->with('success', "Pemeriksaan reservasi selesai. {$count} reservasi kedaluwarsa dilepas.");
    }
}
