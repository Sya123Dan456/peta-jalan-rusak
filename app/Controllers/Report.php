<?php

namespace App\Controllers;

use App\Models\ReportModel;

class Report extends BaseController
{
    protected $reportModel;

    public function __construct()
    {
        $this->reportModel = new ReportModel();
        helper(['form']);
    }

    // =========================
    // VIEW FORM TAMBAH
    // =========================
    public function form()
    {
        // hanya untuk user login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return view('report/form');
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function add()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $user_id    = session()->get('user_id');
        $title      = $this->request->getPost('title');
        $address    = $this->request->getPost('address');
        $description= $this->request->getPost('description');
        $latitude   = $this->request->getPost('latitude');
        $longitude  = $this->request->getPost('longitude');

        // validasi dasar
        if (!$latitude || !$longitude) {
            session()->setFlashdata('error', 'Silakan pilih lokasi di map');
            return redirect()->back();
        }

        if (!$address) {
            session()->setFlashdata('error', 'Alamat wajib diisi');
            return redirect()->back();
        }

        // simpan ke database
        $this->reportModel->save([
            'user_id'    => $user_id,
            'title'      => $title,
            'address'    => $address,
            'description'=> $description,
            'latitude'   => $latitude,
            'longitude'  => $longitude
            // geom otomatis via trigger PostGIS
        ]);

        return redirect()->to('/');
    }

    // =========================
    // HAPUS DATA
    // =========================
    public function delete($id)
    {
        $report = $this->reportModel->find($id);

        if (!$report) {
            return redirect()->to('/');
        }

        $user_id = session()->get('user_id');
        $role    = session()->get('role');

        // hanya pemilik atau admin
        if ($report['user_id'] != $user_id && $role !== 'admin') {
            return redirect()->to('/');
        }

        $this->reportModel->delete($id);

        return redirect()->to('/');
    }

    // =========================
    // DETAIL LAPORAN
    // =========================
    public function detail($id)
    {
        $report = $this->reportModel
            ->select('reports.*, users.username')
            ->join('users', 'users.id = reports.user_id')
            ->where('reports.id', $id)
            ->first();

        if (!$report) {
            return redirect()->to('/');
        }

        return view('report/detail', [
            'report' => $report
        ]);
    }
}