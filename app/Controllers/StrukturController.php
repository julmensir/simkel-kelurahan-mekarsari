<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class StrukturController extends Controller
{
    public function index()
    {
        $db = db_connect(); $role = session()->get('role_slug');
        $builder = $db->table('struktur_organisasi so')
            ->select('so.*, p.nama AS periode_nama, kp.nama AS kampung_nama, at.jabatan AS atasan_jabatan')
            ->join('periode_kepengurusan p', 'p.id = so.periode_id')
            ->join('kampung kp', 'kp.id = so.kampung_id', 'left')
            ->join('struktur_organisasi at', 'at.id = so.atasan_id', 'left');
        if ($role === 'admin_kampung') $builder->where('so.kampung_id', session()->get('kampung_id'));
        return view('struktur/index', [
            'title' => 'Struktur Organisasi',
            'struktur' => $builder->orderBy('p.tanggal_mulai', 'DESC')->orderBy('so.id')->get()->getResultArray(),
            'periode' => $db->table('periode_kepengurusan')->orderBy('tanggal_mulai', 'DESC')->get()->getResultArray(),
        ]);
    }

    public function storePeriode()
    {
        helper('simkel');
        if (session()->get('role_slug') !== 'admin_kelurahan') return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Hanya Admin Kelurahan.']));
        $nama = trim((string) $this->request->getPost('nama')); $mulai = (string) $this->request->getPost('tanggal_mulai'); $selesai = (string) $this->request->getPost('tanggal_selesai');
        if ($nama === '' || $selesai <= $mulai) return redirect()->back()->with('error', 'Data periode tidak valid.');
        $db = db_connect();
        try {
            $db->table('periode_kepengurusan')->insert(['nama' => $nama, 'tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai]);
            simkel_audit('create', 'periode_kepengurusan', (int) $db->insertID(), 'Tambah periode: ' . $nama);
            return redirect()->to('/struktur')->with('success', 'Periode ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Nama periode sudah terdaftar.');
        }
    }

    public function store()
    {
        helper('simkel');
        if (! $this->validate(['periode_id' => 'required|is_natural_no_zero', 'jabatan' => 'required|max_length[80]', 'nama_pejabat' => 'required|max_length[100]'])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $role = session()->get('role_slug'); $atasanId = (int) $this->request->getPost('atasan_id') ?: null; $db = db_connect();
        try {
            $jabatan = trim((string) $this->request->getPost('jabatan'));
            $db->table('struktur_organisasi')->insert([
                'periode_id' => (int) $this->request->getPost('periode_id'),
                'kelurahan_id' => $role === 'admin_kelurahan' ? session()->get('kelurahan_id') : null,
                'kampung_id' => $role === 'admin_kampung' ? session()->get('kampung_id') : null,
                'atasan_id' => $atasanId, 'jabatan' => $jabatan, 'nama_pejabat' => trim((string) $this->request->getPost('nama_pejabat')),
            ]);
            simkel_audit('create', 'struktur_organisasi', (int) $db->insertID(), 'Tambah jabatan: ' . $jabatan);
            return redirect()->to('/struktur')->with('success', 'Jabatan ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Jabatan ganda pada periode & unit yang sama.');
        }
    }

    public function update(int $id)
    {
        helper('simkel');
        $db = db_connect(); $row = $db->table('struktur_organisasi')->where('id', $id)->get()->getRowArray(); $role = session()->get('role_slug');
        if (! $row || ($role === 'admin_kampung' && (int) $row['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Akses ditolak.']));
        }
        $atasanId = (int) $this->request->getPost('atasan_id') ?: null;
        if ($atasanId === $id) return redirect()->back()->with('error', 'Jabatan tidak boleh menjadi atasan dirinya sendiri.');
        try {
            $db->table('struktur_organisasi')->where('id', $id)->update([
                'atasan_id' => $atasanId,
                'jabatan' => trim((string) $this->request->getPost('jabatan')),
                'nama_pejabat' => trim((string) $this->request->getPost('nama_pejabat')),
            ]);
            simkel_audit('update', 'struktur_organisasi', $id, 'Ubah jabatan ID ' . $id);
            return redirect()->to('/struktur')->with('success', 'Data struktur diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui: jabatan mungkin sudah ada.');
        }
    }
}
