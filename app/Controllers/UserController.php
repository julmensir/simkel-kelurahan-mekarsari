<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class UserController extends Controller
{
    public function index()
    {
        $db = db_connect();
        $q = trim((string) $this->request->getGet('q'));
        $roleId = (int) $this->request->getGet('role_id');
        $status = trim((string) $this->request->getGet('status'));

        $builder = $db->table('users u')
            ->select('u.id, u.role_id, u.name, u.email, u.is_active, u.kelurahan_id, u.kampung_id, u.rw_id, u.rt_id, r.nama AS role_nama, r.slug AS role_slug, kl.nama AS kelurahan_nama, kp.nama AS kampung_nama, rw.nomor AS rw_nomor, rt.nomor AS rt_nomor')
            ->join('roles r', 'r.id = u.role_id')
            ->join('kelurahan kl', 'kl.id = u.kelurahan_id', 'left')
            ->join('kampung kp', 'kp.id = u.kampung_id', 'left')
            ->join('rw', 'rw.id = u.rw_id', 'left')
            ->join('rt', 'rt.id = u.rt_id', 'left');

        if ($q !== '') {
            $builder->groupStart()
                ->like('u.name', $q)
                ->orLike('u.email', $q)
                ->groupEnd();
        }
        if ($roleId > 0) {
            $builder->where('u.role_id', $roleId);
        }
        if ($status === 'aktif') {
            $builder->where('u.is_active', 1);
        } elseif ($status === 'nonaktif') {
            $builder->where('u.is_active', 0);
        }

        return view('users/index', [
            'title'   => 'Kelola Akun Admin',
            'users'   => $builder->orderBy('r.id, u.name')->get()->getResultArray(),
            'roles'   => $db->table('roles')->orderBy('id')->get()->getResultArray(),
            'kampung' => $db->table('kampung')->orderBy('nama')->get()->getResultArray(),
            'rwList'  => $db->table('rw')->select('rw.*, kp.nama AS kampung_nama')->join('kampung kp', 'kp.id = rw.kampung_id')->get()->getResultArray(),
            'rtList'  => $db->table('rt')->select('rt.*, rw.nomor AS rw_nomor, kp.nama AS kampung_nama')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id')->get()->getResultArray(),
            'filters' => ['q' => $q, 'role_id' => $roleId, 'status' => $status],
        ]);
    }

    public function store()
    {
        helper('simkel');
        if (! $this->validate([
            'role_id'  => 'required|in_list[1,2,3,4]',
            'name'     => 'required|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $roleId = (int) $this->request->getPost('role_id');
        $data = [
            'role_id'      => $roleId,
            'name'         => trim((string) $this->request->getPost('name')),
            'email'        => trim((string) $this->request->getPost('email')),
            'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'kelurahan_id' => $roleId === 1 ? (int) session()->get('kelurahan_id') : null,
            'kampung_id'   => $roleId === 2 ? ((int) $this->request->getPost('kampung_id') ?: null) : null,
            'rw_id'        => $roleId === 3 ? ((int) $this->request->getPost('rw_id') ?: null) : null,
            'rt_id'        => $roleId === 4 ? ((int) $this->request->getPost('rt_id') ?: null) : null,
            'is_active'    => 1,
        ];

        $filled = (int) ($data['kelurahan_id'] !== null) + (int) ($data['kampung_id'] !== null)
            + (int) ($data['rw_id'] !== null) + (int) ($data['rt_id'] !== null);
        if ($filled !== 1) return redirect()->back()->withInput()->with('error', 'Pilih tepat satu cakupan wilayah sesuai peran.');

        $db = db_connect();
        $db->table('users')->insert($data);
        simkel_audit('create', 'users', (int) $db->insertID(), 'Buat akun admin: ' . $data['email']);
        return redirect()->to('/users')->with('success', 'Akun admin berhasil dibuat.');
    }

    public function update(int $id)
    {
        helper('simkel');
        $db = db_connect();
        $existing = $db->table('users')->where('id', $id)->get()->getRowArray();
        if (! $existing) return redirect()->back()->with('error', 'Akun tidak ditemukan.');

        if (! $this->validate([
            'role_id' => 'required|in_list[1,2,3,4]',
            'name'    => 'required|max_length[100]',
            'email'   => "required|valid_email|is_unique[users.email,id,{$id}]",
        ])) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $roleId = (int) $this->request->getPost('role_id');
        $data = [
            'role_id'      => $roleId,
            'name'         => trim((string) $this->request->getPost('name')),
            'email'        => trim((string) $this->request->getPost('email')),
            'kelurahan_id' => $roleId === 1 ? (int) session()->get('kelurahan_id') : null,
            'kampung_id'   => $roleId === 2 ? ((int) $this->request->getPost('kampung_id') ?: null) : null,
            'rw_id'        => $roleId === 3 ? ((int) $this->request->getPost('rw_id') ?: null) : null,
            'rt_id'        => $roleId === 4 ? ((int) $this->request->getPost('rt_id') ?: null) : null,
        ];

        $newPwd = (string) $this->request->getPost('password');
        if ($newPwd !== '') {
            if (strlen($newPwd) < 8) return redirect()->back()->with('error', 'Password baru minimal 8 karakter.');
            $data['password'] = password_hash($newPwd, PASSWORD_BCRYPT);
        }

        $filled = (int) ($data['kelurahan_id'] !== null) + (int) ($data['kampung_id'] !== null)
            + (int) ($data['rw_id'] !== null) + (int) ($data['rt_id'] !== null);
        if ($filled !== 1) return redirect()->back()->with('error', 'Pilih tepat satu cakupan wilayah.');

        $db->table('users')->where('id', $id)->update($data);
        simkel_audit('update', 'users', $id, 'Ubah data akun: ' . $data['email']);
        return redirect()->to('/users')->with('success', 'Data akun berhasil diperbarui.');
    }

    public function toggle(int $id)
    {
        helper('simkel');
        if ($id === (int) session()->get('user_id')) return redirect()->back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        $db = db_connect();
        $user = $db->table('users')->where('id', $id)->get()->getRowArray();
        if (! $user) return redirect()->back()->with('error', 'Akun tidak ditemukan.');
        $newState = (int) $user['is_active'] === 1 ? 0 : 1;
        $db->table('users')->where('id', $id)->update(['is_active' => $newState]);
        simkel_audit($newState === 0 ? 'deactivate' : 'update', 'users', $id, ($newState === 0 ? 'Nonaktifkan' : 'Aktifkan') . ' akun ' . $user['email']);
        return redirect()->to('/users')->with('success', 'Status akun diperbarui.');
    }
}
