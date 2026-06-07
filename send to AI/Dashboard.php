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
    // HALAMAN UTAMA
    // =========================
    public function index()
    {
        // ambil semua laporan + join user
        $reports = $this->reportModel
            ->select('reports.*, users.username')
            ->join('users', 'users.id = reports.user_id')
            ->orderBy('reports.created_at', 'DESC')
            ->findAll();

        return view('dashboard/index', [
            'reports' => $reports
        ]);
    }
}