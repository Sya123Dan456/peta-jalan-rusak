<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    // =========================
    // SEBELUM REQUEST
    // =========================
    public function before(RequestInterface $request, $arguments = null)
    {
        // jika belum login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }
    }

    // =========================
    // SETELAH REQUEST
    // =========================
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak perlu apa-apa
    }
}