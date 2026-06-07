<?php

namespace App\Controllers;

use App\Models\ReportModel;

class Dashboard extends BaseController
{
    protected $reportModel;

    public function __construct()
    {
        $this->reportModel = new ReportModel();
    }

    // =========================
    // HALAMAN UTAMA DASHBOARD
    // =========================
    public function index()
    {
        // ambil semua laporan + username
        $reports = $this->reportModel->getReportsWithUser();

        // filter laporan tanpa koordinat (biar marker tidak error)
        $reports = array_filter($reports, function ($r) {
            return !empty($r['latitude']) && !empty($r['longitude']);
        });

        return view('dashboard/index', [
            'reports' => $reports
        ]);
    }
}
