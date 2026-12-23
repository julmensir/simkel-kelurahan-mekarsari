<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class AuthController extends Controller
{
    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        helper('simkel');
        $throttler = service('throttler');
        $key = 'login_' . md5($this->request->getIPAddress());

        if ($throttler->check($key, 5, MINUTE) === false) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan login. Tunggu 1 menit.');
        }

        if (! $this->validate(['email' => 'required|valid_email', 'password' => 'required|min_length[6]'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak valid.');
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $user = db_connect()->table('users u')
            ->select('u.*, r.slug AS role_slug, r.nama AS role_nama')
            ->join('roles r', 'r.id = u.role_id')
            ->where('u.email', $email)
            ->get()->getRowArray();

        if (! $user || (int) $user['is_active'] !== 1 || ! password_verify($password, $user['password'])) {
            simkel_audit('login_gagal', 'users', $user['id'] ?? null, 'Percobaan login gagal untuk ' . $email, null);
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi salah, atau akun tidak aktif.');
        }

        session()->regenerate(true);
        session()->set([
            'user_id'      => $user['id'],
            'user_name'    => $user['name'],
            'user_email'   => $user['email'],
            'role_slug'    => $user['role_slug'],
            'role_nama'    => $user['role_nama'],
            'kelurahan_id' => $user['kelurahan_id'],
            'kampung_id'   => $user['kampung_id'],
            'rw_id'        => $user['rw_id'],
            'rt_id'        => $user['rt_id'],
        ]);

        simkel_audit('login', 'users', (int) $user['id'], 'Login berhasil sebagai ' . $user['role_nama'], (int) $user['id']);
        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        helper('simkel');
        if (session()->get('user_id')) {
            simkel_audit('logout', 'users', (int) session()->get('user_id'), 'Logout sistem');
        }
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
