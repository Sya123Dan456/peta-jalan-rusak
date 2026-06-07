<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';

    protected $useAutoIncrement = true;

    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'username',
        'email',
        'password',
        'role'
    ];

    protected $useTimestamps = false;

    // =========================
    // AMBIL USER BERDASARKAN EMAIL
    // =========================
    public function getByEmail($email)
    {
        return $this->where('email', $email)->first();
    }
}