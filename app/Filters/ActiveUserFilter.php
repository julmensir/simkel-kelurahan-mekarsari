<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ActiveUserFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $userId = session()->get('user_id');
        if (! $userId) {
            return redirect()->to('/login');
        }

        $user = db_connect()->table('users')->select('is_active')->where('id', $userId)->get()->getRowArray();
        if (! $user || (int) $user['is_active'] !== 1) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda sudah dinonaktifkan.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
