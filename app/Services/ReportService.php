<?php

namespace App\Services;

use Dompdf\Dompdf;
use Dompdf\Options;
use Shuchkin\SimpleXLSXGen;

class ReportService
{
    private \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function resolveDateRange(string $period = 'month', ?string $startDate = null, ?string $endDate = null): array
    {
        $today = date('Y-m-d');
        switch ($period) {
            case 'today':
                $start = $today;
                $end   = $today;
                break;
            case 'week':
                $start = date('Y-m-d', strtotime('monday this week'));
                $end   = $today;
                break;
            case 'year':
                $start = date('Y-01-01');
                $end   = $today;
                break;
            case 'custom':
                $start = ! empty($startDate) ? $startDate : date('Y-m-01');
                $end   = ! empty($endDate) ? $endDate : $today;
                break;
            case 'all':
                $start = '2020-01-01';
                $end   = '2035-12-31';
                break;
            case 'month':
            default:
                $start = date('Y-m-01');
                $end   = $today;
                break;
        }

        return [
            'period'     => $period,
            'start_date' => $start,
            'end_date'   => $end,
            'start_dt'   => $start . ' 00:00:00',
            'end_dt'     => $end . ' 23:59:59',
        ];
    }

    /**
     * Dashboard KPIs, Charts, Low Stock, Best Sellers, Recent Orders (PRD 3.9).
     */
    public function getDashboardStats(array $range): array
    {
        $salesRow = $this->db->table('orders')
            ->select('COALESCE(SUM(CASE WHEN payment_status = "paid" AND order_status != "cancelled" THEN grand_total ELSE 0 END), 0) as total_sales', false)
            ->select('COUNT(id) as total_transactions')
            ->select('SUM(CASE WHEN order_status IN ("awaiting_payment", "awaiting_confirmation", "payment_success") THEN 1 ELSE 0 END) as new_orders', false)
            ->select('SUM(CASE WHEN payment_status IN ("unpaid", "pending") AND order_status != "cancelled" THEN 1 ELSE 0 END) as awaiting_payment', false)
            ->select('SUM(CASE WHEN order_status IN ("processing", "packed") THEN 1 ELSE 0 END) as processing_orders', false)
            ->select('SUM(CASE WHEN payment_method = "cod" AND order_status != "cancelled" THEN 1 ELSE 0 END) as cod_orders', false)
            ->select('SUM(CASE WHEN order_status = "completed" THEN 1 ELSE 0 END) as completed_orders', false)
            ->where('created_at >=', $range['start_dt'])
            ->where('created_at <=', $range['end_dt'])
            ->get()
            ->getRowArray();

        $totalCustomers = $this->db->table('users u')
            ->join('roles r', 'r.id = u.role_id')
            ->where('r.name', 'customer')
            ->countAllResults();

        $totalProducts = $this->db->table('products')->countAllResults();

        $lowStockVariants = $this->db->table('product_variants pv')
            ->select('pv.*, p.name as product_name, p.slug as product_slug, p.main_image')
            ->join('products p', 'p.id = pv.product_id')
            ->where('pv.is_active', 1)
            ->where('pv.stock <= pv.low_stock_threshold', null, false)
            ->orderBy('pv.stock', 'ASC')
            ->limit(8)
            ->get()
            ->getResultArray();

        // Sales chart grouped by date
        $dailyRows = $this->db->table('orders')
            ->select('DATE(created_at) as trx_date, COALESCE(SUM(grand_total), 0) as revenue, COUNT(id) as orders_count', false)
            ->where('payment_status', 'paid')
            ->where('order_status !=', 'cancelled')
            ->where('created_at >=', $range['start_dt'])
            ->where('created_at <=', $range['end_dt'])
            ->groupBy('DATE(created_at)')
            ->orderBy('trx_date', 'ASC')
            ->get()
            ->getResultArray();

        $paymentSplit = $this->db->table('orders')
            ->select('payment_method, COUNT(id) as total_count, COALESCE(SUM(grand_total), 0) as total_amount')
            ->where('order_status !=', 'cancelled')
            ->where('created_at >=', $range['start_dt'])
            ->where('created_at <=', $range['end_dt'])
            ->groupBy('payment_method')
            ->get()
            ->getResultArray();

        $bestSellers = $this->db->table('products p')
            ->select('p.id, p.name, p.sku, p.main_image, p.sold_count, p.stock, p.base_price, b.name as brand_name')
            ->join('brands b', 'b.id = p.brand_id', 'left')
            ->orderBy('p.sold_count', 'DESC')
            ->orderBy('p.is_featured', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $recentOrders = $this->db->table('orders o')
            ->select('o.*, u.full_name as customer_name')
            ->join('users u', 'u.id = o.user_id', 'left')
            ->orderBy('o.id', 'DESC')
            ->limit(8)
            ->get()
            ->getResultArray();

        $recentCustomers = $this->db->table('users u')
            ->select('u.id, u.full_name, u.email, u.phone, u.created_at, COUNT(o.id) as orders_count')
            ->join('roles r', 'r.id = u.role_id')
            ->join('orders o', 'o.user_id = u.id', 'left')
            ->where('r.name', 'customer')
            ->groupBy('u.id')
            ->orderBy('u.id', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $orderStatusBreakdown = $this->db->table('orders')
            ->select('order_status, COUNT(id) as cnt')
            ->where('created_at >=', $range['start_dt'])
            ->where('created_at <=', $range['end_dt'])
            ->groupBy('order_status')
            ->get()
            ->getResultArray();

        return [
            'kpis' => [
                'total_sales'        => (float) ($salesRow['total_sales'] ?? 0),
                'total_transactions' => (int) ($salesRow['total_transactions'] ?? 0),
                'total_customers'    => $totalCustomers,
                'total_products'     => $totalProducts,
                'new_orders'         => (int) ($salesRow['new_orders'] ?? 0),
                'awaiting_payment'   => (int) ($salesRow['awaiting_payment'] ?? 0),
                'processing_orders'  => (int) ($salesRow['processing_orders'] ?? 0),
                'cod_orders'         => (int) ($salesRow['cod_orders'] ?? 0),
                'completed_orders'   => (int) ($salesRow['completed_orders'] ?? 0),
                'low_stock_count'    => count($lowStockVariants),
            ],
            'daily_sales'            => $dailyRows,
            'payment_split'          => $paymentSplit,
            'order_status_breakdown' => $orderStatusBreakdown,
            'low_stock_variants'     => $lowStockVariants,
            'best_sellers'           => $bestSellers,
            'recent_orders'          => $recentOrders,
            'recent_customers'       => $recentCustomers,
        ];
    }

    /**
     * Generates all 9 required reports (PRD 3.11).
     */
    public function getReportData(string $type, array $filters = []): array
    {
        $range = $this->resolveDateRange(
            $filters['period'] ?? 'month',
            $filters['start_date'] ?? null,
            $filters['end_date'] ?? null
        );
        $statusFilter = $filters['status'] ?? '';
        $methodFilter = $filters['payment_method'] ?? '';

        switch ($type) {
            case 'sales':
                $b = $this->db->table('orders o')
                    ->select('DATE(o.created_at) as tanggal, COUNT(o.id) as jumlah_pesanan, SUM(o.subtotal) as subtotal, SUM(o.coupon_discount) as diskon_kupon, SUM(o.shipping_cost) as ongkir, SUM(o.cod_fee) as biaya_cod, SUM(o.grand_total) as total_pendapatan', false)
                    ->where('o.payment_status', 'paid')
                    ->where('o.order_status !=', 'cancelled')
                    ->where('o.created_at >=', $range['start_dt'])
                    ->where('o.created_at <=', $range['end_dt']);
                if ($methodFilter !== '') {
                    $b->where('o.payment_method', $methodFilter);
                }
                $rows = $b->groupBy('DATE(o.created_at)')->orderBy('tanggal', 'DESC')->get()->getResultArray();
                return [
                    'title'   => 'Laporan Penjualan Harian',
                    'headers' => ['Tanggal', 'Jumlah Pesanan Lunas', 'Subtotal Produk', 'Potongan Voucher', 'Ongkos Kirim', 'Biaya COD', 'Total Pendapatan'],
                    'rows'    => array_map(static fn ($r) => [
                        $r['tanggal'],
                        (int) $r['jumlah_pesanan'],
                        format_rupiah($r['subtotal']),
                        format_rupiah($r['diskon_kupon']),
                        format_rupiah($r['ongkir']),
                        format_rupiah($r['biaya_cod']),
                        format_rupiah($r['total_pendapatan']),
                    ], $rows),
                    'raw'   => $rows,
                    'range' => $range,
                ];

            case 'transactions':
                $b = $this->db->table('orders o')
                    ->select('o.*, u.full_name as customer_name')
                    ->join('users u', 'u.id = o.user_id', 'left')
                    ->where('o.created_at >=', $range['start_dt'])
                    ->where('o.created_at <=', $range['end_dt']);
                if ($statusFilter !== '') {
                    $b->where('o.order_status', $statusFilter);
                }
                if ($methodFilter !== '') {
                    $b->where('o.payment_method', $methodFilter);
                }
                $rows = $b->orderBy('o.id', 'DESC')->get()->getResultArray();
                return [
                    'title'   => 'Laporan Seluruh Transaksi',
                    'headers' => ['No. Pesanan', 'Waktu', 'Pelanggan', 'Metode', 'Status Bayar', 'Status Pesanan', 'Total'],
                    'rows'    => array_map(static fn ($r) => [
                        $r['order_number'],
                        $r['created_at'],
                        $r['recipient_name'],
                        strtoupper($r['payment_method']),
                        payment_status_label($r['payment_status']),
                        order_status_label($r['order_status']),
                        format_rupiah($r['grand_total']),
                    ], $rows),
                    'raw'   => $rows,
                    'range' => $range,
                ];

            case 'midtrans':
                $b = $this->db->table('payments p')
                    ->select('p.*, o.order_number, o.recipient_name, o.order_status')
                    ->join('orders o', 'o.id = p.order_id')
                    ->where('p.payment_method', 'midtrans')
                    ->where('p.created_at >=', $range['start_dt'])
                    ->where('p.created_at <=', $range['end_dt']);
                if ($statusFilter !== '') {
                    $b->where('p.status', $statusFilter);
                }
                $rows = $b->orderBy('p.id', 'DESC')->get()->getResultArray();
                return [
                    'title'   => 'Laporan Pembayaran Midtrans',
                    'headers' => ['No. Pesanan', 'Transaction ID', 'Tipe Pembayaran', 'Bank / Kanal', 'Status Bayar', 'Waktu Bayar', 'Nominal'],
                    'rows'    => array_map(static fn ($r) => [
                        $r['order_number'],
                        $r['transaction_id'] ?: '-',
                        strtoupper((string) ($r['payment_type'] ?: 'SNAP')),
                        $r['bank'] ?: '-',
                        payment_status_label($r['status']),
                        $r['paid_at'] ?: '-',
                        format_rupiah($r['gross_amount']),
                    ], $rows),
                    'raw'   => $rows,
                    'range' => $range,
                ];

            case 'cod':
                $b = $this->db->table('orders o')
                    ->select('o.*, p.cod_collected_at, s.tracking_number, u2.full_name as collector_name')
                    ->join('payments p', 'p.order_id = o.id', 'left')
                    ->join('shipments s', 's.order_id = o.id', 'left')
                    ->join('users u2', 'u2.id = p.cod_collected_by', 'left')
                    ->where('o.payment_method', 'cod')
                    ->where('o.created_at >=', $range['start_dt'])
                    ->where('o.created_at <=', $range['end_dt']);
                if ($statusFilter !== '') {
                    $b->where('o.order_status', $statusFilter);
                }
                $rows = $b->orderBy('o.id', 'DESC')->get()->getResultArray();
                return [
                    'title'   => 'Laporan Pembayaran Cash on Delivery (COD)',
                    'headers' => ['No. Pesanan', 'Penerima & Provinsi', 'Biaya COD', 'Total Tagihan', 'Status Dana COD', 'Waktu Setor', 'Status Pesanan'],
                    'rows'    => array_map(static fn ($r) => [
                        $r['order_number'],
                        $r['recipient_name'] . ' (' . $r['province'] . ')',
                        format_rupiah($r['cod_fee']),
                        format_rupiah($r['grand_total']),
                        payment_status_label($r['payment_status']),
                        $r['cod_collected_at'] ?: '-',
                        order_status_label($r['order_status']),
                    ], $rows),
                    'raw'   => $rows,
                    'range' => $range,
                ];

            case 'bestsellers':
                $rows = $this->db->table('products p')
                    ->select('p.sku, p.name, b.name as brand_name, c.name as category_name, p.sold_count, p.stock, COALESCE(SUM(CASE WHEN o.payment_status = "paid" AND o.order_status != "cancelled" THEN oi.subtotal ELSE 0 END), 0) as revenue', false)
                    ->join('brands b', 'b.id = p.brand_id', 'left')
                    ->join('categories c', 'c.id = p.category_id', 'left')
                    ->join('order_items oi', 'oi.product_id = p.id', 'left')
                    ->join('orders o', 'o.id = oi.order_id', 'left')
                    ->groupBy('p.id')
                    ->orderBy('p.sold_count', 'DESC')
                    ->get()
                    ->getResultArray();
                return [
                    'title'   => 'Laporan Produk Parfum Terlaris',
                    'headers' => ['SKU', 'Nama Parfum', 'Merek', 'Kategori', 'Unit Terjual', 'Sisa Stok', 'Total Omzet'],
                    'rows'    => array_map(static fn ($r) => [
                        $r['sku'],
                        $r['name'],
                        $r['brand_name'] ?: '-',
                        $r['category_name'] ?: '-',
                        (int) $r['sold_count'],
                        (int) $r['stock'],
                        format_rupiah($r['revenue']),
                    ], $rows),
                    'raw'   => $rows,
                    'range' => $range,
                ];

            case 'stock':
                $rows = $this->db->table('product_variants pv')
                    ->select('pv.*, p.name as product_name, b.name as brand_name')
                    ->join('products p', 'p.id = pv.product_id')
                    ->join('brands b', 'b.id = p.brand_id', 'left')
                    ->orderBy('pv.stock', 'ASC')
                    ->get()
                    ->getResultArray();
                return [
                    'title'   => 'Laporan Persediaan & Stok Variasi Parfum',
                    'headers' => ['SKU Variasi', 'Nama Parfum', 'Merek', 'Ukuran', 'Harga', 'Stok Tersedia', 'Stok Direservasi', 'Status Stok'],
                    'rows'    => array_map(static fn ($r) => [
                        $r['sku'],
                        $r['product_name'],
                        $r['brand_name'] ?: '-',
                        $r['variant_name'] . ' (' . $r['volume_ml'] . ' ml)',
                        format_rupiah($r['price']),
                        (int) $r['stock'],
                        (int) $r['reserved_stock'],
                        (int) $r['stock'] <= 0 ? 'HABIS' : ((int) $r['stock'] <= (int) $r['low_stock_threshold'] ? 'MENIPIS' : 'AMAN'),
                    ], $rows),
                    'raw'   => $rows,
                    'range' => $range,
                ];

            case 'customers':
                $rows = $this->db->table('users u')
                    ->select('u.id, u.full_name, u.email, u.phone, u.created_at, COUNT(o.id) as total_orders, COALESCE(SUM(CASE WHEN o.payment_status = "paid" AND o.order_status != "cancelled" THEN o.grand_total ELSE 0 END), 0) as total_spent', false)
                    ->join('roles r', 'r.id = u.role_id')
                    ->join('orders o', 'o.user_id = u.id', 'left')
                    ->where('r.name', 'customer')
                    ->groupBy('u.id')
                    ->orderBy('total_spent', 'DESC')
                    ->get()
                    ->getResultArray();
                return [
                    'title'   => 'Laporan Pelanggan & Nilai Belanja',
                    'headers' => ['Nama Pelanggan', 'Email', 'Telepon', 'Terdaftar Pada', 'Total Pesanan', 'Total Belanja Lunas'],
                    'rows'    => array_map(static fn ($r) => [
                        $r['full_name'],
                        $r['email'],
                        $r['phone'] ?: '-',
                        $r['created_at'],
                        (int) $r['total_orders'],
                        format_rupiah($r['total_spent']),
                    ], $rows),
                    'raw'   => $rows,
                    'range' => $range,
                ];

            case 'cancellations':
                $rows = $this->db->table('orders o')
                    ->select('o.*')
                    ->where('o.order_status', 'cancelled')
                    ->where('o.created_at >=', $range['start_dt'])
                    ->where('o.created_at <=', $range['end_dt'])
                    ->orderBy('o.cancelled_at', 'DESC')
                    ->get()
                    ->getResultArray();
                return [
                    'title'   => 'Laporan Pembatalan Pesanan',
                    'headers' => ['No. Pesanan', 'Pelanggan', 'Metode', 'Status Bayar', 'Waktu Batal', 'Alasan Pembatalan', 'Nominal'],
                    'rows'    => array_map(static fn ($r) => [
                        $r['order_number'],
                        $r['recipient_name'],
                        strtoupper($r['payment_method']),
                        payment_status_label($r['payment_status']),
                        $r['cancelled_at'] ?: $r['updated_at'],
                        $r['cancel_reason'] ?: '-',
                        format_rupiah($r['grand_total']),
                    ], $rows),
                    'raw'   => $rows,
                    'range' => $range,
                ];

            case 'vouchers':
            default:
                $rows = $this->db->table('coupons c')
                    ->select('c.*, COUNT(cu.id) as usage_records, COALESCE(SUM(cu.discount_amount), 0) as total_discount_given')
                    ->join('coupon_usages cu', 'cu.coupon_id = c.id', 'left')
                    ->groupBy('c.id')
                    ->orderBy('c.used_count', 'DESC')
                    ->get()
                    ->getResultArray();
                return [
                    'title'   => 'Laporan Penggunaan Voucher & Promosi',
                    'headers' => ['Kode Voucher', 'Nama Promo', 'Tipe', 'Nilai Diskon', 'Kuota Terpakai', 'Total Potongan Diberikan', 'Periode Akhir'],
                    'rows'    => array_map(static fn ($r) => [
                        $r['code'],
                        $r['name'],
                        $r['discount_type'] === 'percentage' ? 'Persentase' : 'Nominal',
                        $r['discount_type'] === 'percentage' ? ((float) $r['discount_value'] . '%') : format_rupiah($r['discount_value']),
                        $r['used_count'] . ' / ' . ($r['usage_limit'] ?? '∞'),
                        format_rupiah($r['total_discount_given']),
                        $r['end_date'],
                    ], $rows),
                    'raw'   => $rows,
                    'range' => $range,
                ];
        }
    }

    public function exportPdf(string $html, string $filename): void
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '.pdf"');
        echo $dompdf->output();
        exit;
    }

    public function exportExcel(string $title, array $headers, array $rows, string $filename): void
    {
        $sheetData = [
            ['<b>' . strtoupper($title) . '</b>'],
            ['Dicetak pada: ' . date('d M Y H:i:s') . ' WIB'],
            [],
            array_map(static fn ($h) => '<b>' . $h . '</b>', $headers),
        ];

        foreach ($rows as $r) {
            $sheetData[] = $r;
        }

        $xlsx = SimpleXLSXGen::fromArray($sheetData, substr($title, 0, 30));
        $xlsx->downloadAs($filename . '.xlsx');
        exit;
    }
}
