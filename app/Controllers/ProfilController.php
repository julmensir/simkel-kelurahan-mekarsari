<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ProfilController extends Controller
{
    public function index()
    {
        $db = db_connect();
        $userId = (int) session()->get('user_id');
        $user = $db->table('users u')
            ->select('u.id, u.name, u.email, r.nama AS role_nama, kl.nama AS kelurahan_nama, kp.nama AS kampung_nama, rw.nomor AS rw_nomor, rt.nomor AS rt_nomor')
            ->join('roles r', 'r.id = u.role_id')
            ->join('kelurahan kl', 'kl.id = u.kelurahan_id', 'left')
            ->join('kampung kp', 'kp.id = u.kampung_id', 'left')
            ->join('rw', 'rw.id = u.rw_id', 'left')
            ->join('rt', 'rt.id = u.rt_id', 'left')
            ->where('u.id', $userId)->get()->getRowArray();

        $cakupan = $user['kelurahan_nama']
            ?? ($user['kampung_nama'] ? 'Kampung ' . $user['kampung_nama']
            : ($user['rw_nomor'] ? 'RW ' . $user['rw_nomor']
            : ($user['rt_nomor'] ? 'RT ' . $user['rt_nomor'] : '-')));

        return view('profil/index', [
            'title'   => 'Profil Saya',
            'user'    => $user,
            'cakupan' => $cakupan,
        ]);
    }

    public function updateProfil()
    {
        helper('simkel');
        if (! $this->validate(['name' => 'required|min_length[3]|max_length[100]'])) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $userId = (int) session()->get('user_id');
        $newName = trim((string) $this->request->getPost('name'));
        db_connect()->table('users')->where('id', $userId)->update(['name' => $newName]);
        session()->set('user_name', $newName);
        simkel_audit('update_profil', 'users', $userId, 'Memperbarui nama profil mandiri');
        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword()
    {
        helper('simkel');
        if (! $this->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]',
            'confirm_password' => 'required|matches[new_password]',
        ])) {
            return redirect()->back()->with('error', 'Periksa kembali sandi lama, sandi baru (min. 8 karakter), dan konfirmasi sandi.');
        }

        $db = db_connect();
        $userId = (int) session()->get('user_id');
        $row = $db->table('users')->select('id, password')->where('id', $userId)->get()->getRowArray();
        if (! $row || ! password_verify((string) $this->request->getPost('current_password'), $row['password'])) {
            return redirect()->back()->with('error', 'Kata sandi saat ini tidak sesuai.');
        }

        $db->table('users')->where('id', $userId)->update([
            'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_BCRYPT),
        ]);
        simkel_audit('change_password', 'users', $userId, 'Mengubah kata sandi akun secara mandiri');
        return redirect()->to('/profil')->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
