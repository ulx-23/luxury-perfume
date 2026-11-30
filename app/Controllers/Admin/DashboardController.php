<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\InventoryService;
use App\Services\ReportService;

class DashboardController extends BaseController
{
    public function index()
    {
        (new InventoryService())->releaseExpiredReservations();

        $period    = trim((string) ($this->request->getGet('period') ?: 'month'));
        $startDate = trim((string) $this->request->getGet('start_date'));
        $endDate   = trim((string) $this->request->getGet('end_date'));

        $reportService = new ReportService();
        $range         = $reportService->resolveDateRange($period, $startDate, $endDate);
        $stats         = $reportService->getDashboardStats($range);

        return view('admin/dashboard', [
            'pageTitle' => 'Dashboard Analitik Toko',
            'adminNav'  => 'dashboard',
            'range'     => $range,
            'stats'     => $stats,
        ]);
    }
}
