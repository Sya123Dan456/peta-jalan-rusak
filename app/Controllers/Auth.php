<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form']);
    }

    // =========================
    // VIEW LOGIN
    // =========================
    public function login()
    {
        return view('auth/login');
    }

    // =========================
    // PROSES LOGIN
    // =========================
    public function loginProcess()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            session()->setFlashdata('error', 'Email tidak ditemukan');
            return redirect()->to('/login');
        }

        // cek password hash
        if (!password_verify($password, $user['password'])) {
            session()->setFlashdata('error', 'Password salah');
            return redirect()->to('/login');
        }

        // set session
        session()->set([
            'user_id'  => $user['id'],
            'username' => $user['username'],
            'role'     => $user['role'],
            'logged_in'=> true
        ]);

        return redirect()->to('/');
    }

    // =========================
    // VIEW REGISTER
    // =========================
    public function register()
    {
        return view('auth/register');
    }

    // =========================
    // PROSES REGISTER
    // =========================
    public function registerProcess()
    {
        $username = $this->request->getPost('username');
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirm  = $this->request->getPost('confirm_password');

        // validasi sederhana
        if ($password !== $confirm) {
            session()->setFlashdata('error', 'Konfirmasi password tidak cocok');
            return redirect()->to('/register');
        }

        // cek email sudah ada
        $existing = $this->userModel->where('email', $email)->first();
        if ($existing) {
            session()->setFlashdata('error', 'Email sudah terdaftar');
            return redirect()->to('/register');
        }

        // simpan user
        $this->userModel->save([
            'username' => $username,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role'     => 'user'
        ]);

        session()->setFlashdata('success', 'Registrasi berhasil, silakan login');
        return redirect()->to('/login');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}