<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $table            = 'reports';
    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'user_id',
        'title',
        'description',
        'address',
        'latitude',
        'longitude'
        // geom tidak perlu, otomatis dari PostGIS trigger
    ];

    protected $useTimestamps = false;

    // =========================
    // OPTIONAL: AMBIL DENGAN USER
    // =========================
    public function getReportsWithUser()
    {
        return $this->select('reports.*, users.username')
                    ->join('users', 'users.id = reports.user_id')
                    ->orderBy('reports.created_at', 'DESC')
                    ->findAll();
    }

    // =========================
    // OPTIONAL: AMBIL 1 DATA DETAIL
    // =========================
    public function getDetail($id)
    {
        return $this->select('reports.*, users.username')
                    ->join('users', 'users.id = reports.user_id')
                    ->where('reports.id', $id)
                    ->first();
    }
}