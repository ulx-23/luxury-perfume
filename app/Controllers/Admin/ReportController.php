<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\ReportService;

class ReportController extends BaseController
{
    private ReportService $reports;

    public function __construct()
    {
        $this->reports = new ReportService();
    }

    public function index()
    {
        $type   = trim((string) ($this->request->getGet('type') ?: 'sales'));
        $format = trim((string) $this->request->getGet('export'));

        $filters = [
            'period'         => trim((string) ($this->request->getGet('period') ?: 'month')),
            'start_date'     => trim((string) $this->request->getGet('start_date')),
            'end_date'       => trim((string) $this->request->getGet('end_date')),
            'status'         => trim((string) $this->request->getGet('status')),
            'payment_method' => trim((string) $this->request->getGet('payment_method')),
        ];

        $data     = $this->reports->getReportData($type, $filters);
        $filename = 'laporan_' . $type . '_' . date('Ymd_His');

        if ($format === 'excel') {
            $this->reports->exportExcel($data['title'], $data['headers'], $data['rows'], $filename);
        }

        if ($format === 'pdf') {
            $html = view('admin/reports_print', [
                'report'       => $data,
                'siteSettings' => $this->siteSettings,
                'isPdf'        => true,
            ]);
            $this->reports->exportPdf($html, $filename);
        }

        if ($format === 'print') {
            return view('admin/reports_print', [
                'report'       => $data,
                'siteSettings' => $this->siteSettings,
                'isPdf'        => false,
            ]);
        }

        return view('admin/reports', [
            'pageTitle' => 'Pusat Laporan Operasional & Penjualan',
            'adminNav'  => 'reports',
            'type'      => $type,
            'filters'   => $filters,
            'report'    => $data,
        ]);
    }
}
