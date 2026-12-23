<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ProgramKerjaController extends Controller
{
    public function index()
    {
        $db = db_connect();
        $role = session()->get('role_slug');
        $q = trim((string) $this->request->getGet('q'));
        $tahun = (int) $this->request->getGet('tahun');
        $status = trim((string) $this->request->getGet('status'));
        $unit = trim((string) $this->request->getGet('unit'));

        $builder = $db->table('program_kerja pk')
            ->select('pk.*, kp.nama AS kampung_nama')
            ->join('kampung kp', 'kp.id = pk.kampung_id', 'left');

        if ($role === 'admin_kampung') {
            $builder->where('pk.kampung_id', session()->get('kampung_id'));
        } elseif ($unit === 'kelurahan') {
            $builder->where('pk.kampung_id IS NULL', null, false);
        } elseif (ctype_digit($unit) && (int) $unit > 0) {
            $builder->where('pk.kampung_id', (int) $unit);
        }

        if ($q !== '') {
            $builder->groupStart()
                ->like('pk.judul', $q)
                ->orLike('pk.deskripsi', $q)
                ->orLike('pk.alasan_status', $q)
                ->groupEnd();
        }
        if ($tahun >= 2020 && $tahun <= 2100) {
            $builder->where('pk.tahun', $tahun);
        }
        if ($status === 'menunggu') {
            $builder->where('pk.status IS NULL', null, false);
        } elseif (in_array($status, ['terlaksana', 'tidak_terlaksana', 'dibatalkan'], true)) {
            $builder->where('pk.status', $status);
        }

        $yearRows = $db->table('program_kerja')->select('DISTINCT tahun', false)->orderBy('tahun', 'DESC')->get()->getResultArray();
        $years = array_map(static fn ($r) => (int) $r['tahun'], $yearRows);
        $kampung = $db->table('kampung')->orderBy('nama')->get()->getResultArray();

        return view('program_kerja/index', [
            'title'    => 'Program Kerja',
            'programs' => $builder->orderBy('pk.id', 'DESC')->get()->getResultArray(),
            'years'    => $years,
            'kampung'  => $kampung,
            'filters'  => ['q' => $q, 'tahun' => $tahun, 'status' => $status, 'unit' => $unit],
            'tahun'    => $tahun,
        ]);
    }

    public function store()
    {
        helper('simkel');
        if (! $this->validate(['judul' => 'required|max_length[150]', 'tahun' => 'required|integer|greater_than_equal_to[2020]|less_than_equal_to[2100]', 'tanggal_mulai' => 'required|valid_date', 'tanggal_selesai' => 'required|valid_date', 'anggaran' => 'required|numeric|greater_than_equal_to[0]'])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $mulai = (string) $this->request->getPost('tanggal_mulai'); $selesai = (string) $this->request->getPost('tanggal_selesai');
        if ($selesai < $mulai) return redirect()->back()->withInput()->with('error', 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
        $role = session()->get('role_slug'); $db = db_connect(); $judul = trim((string) $this->request->getPost('judul'));
        $db->table('program_kerja')->insert([
            'kelurahan_id' => $role === 'admin_kelurahan' ? session()->get('kelurahan_id') : null,
            'kampung_id' => $role === 'admin_kampung' ? session()->get('kampung_id') : null,
            'judul' => $judul, 'deskripsi' => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'tahun' => (int) $this->request->getPost('tahun'), 'tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai,
            'anggaran' => (float) $this->request->getPost('anggaran'), 'status' => null,
        ]);
        simkel_audit('create', 'program_kerja', (int) $db->insertID(), 'Tambah program: ' . $judul);
        return redirect()->to('/program-kerja')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        helper('simkel');
        $db = db_connect();
        $program = $db->table('program_kerja')->where('id', $id)->get()->getRowArray();
        $role = session()->get('role_slug');
        if (! $program || ($role === 'admin_kampung' && (int) $program['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Tidak berhak mengubah program ini.']));
        }
        $mulai = (string) $this->request->getPost('tanggal_mulai'); $selesai = (string) $this->request->getPost('tanggal_selesai');
        if ($selesai < $mulai) return redirect()->back()->with('error', 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
        $db->table('program_kerja')->where('id', $id)->update([
            'judul' => trim((string) $this->request->getPost('judul')),
            'tahun' => (int) $this->request->getPost('tahun'),
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'anggaran' => (float) $this->request->getPost('anggaran'),
        ]);
        simkel_audit('update', 'program_kerja', $id, 'Ubah detail program ID ' . $id);
        return redirect()->to('/program-kerja')->with('success', 'Program kerja diperbarui.');
    }

    public function updateStatus(int $id)
    {
        helper('simkel');
        $status = (string) $this->request->getPost('status'); $alasan = trim((string) $this->request->getPost('alasan_status'));
        if (! in_array($status, ['terlaksana', 'tidak_terlaksana', 'dibatalkan'], true)) return redirect()->back()->with('error', 'Status tidak valid.');
        if (in_array($status, ['tidak_terlaksana', 'dibatalkan'], true) && $alasan === '') return redirect()->back()->with('error', 'Alasan wajib diisi.');
        $db = db_connect(); $program = $db->table('program_kerja')->where('id', $id)->get()->getRowArray(); $role = session()->get('role_slug');
        if (! $program || ($role === 'admin_kampung' && (int) $program['kampung_id'] !== (int) session()->get('kampung_id')) || ($role === 'admin_kampung' && $program['status'] !== null)) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Tidak berhak mengubah status program kerja ini.']));
        }
        $db->table('program_kerja')->where('id', $id)->update([
            'status' => $status, 'alasan_status' => $status === 'terlaksana' ? null : $alasan,
            'status_diubah_oleh' => session()->get('user_id'), 'status_diubah_pada' => date('Y-m-d H:i:s'),
        ]);
        simkel_audit('status_change', 'program_kerja', $id, 'Status program menjadi ' . $status);
        return redirect()->to('/program-kerja')->with('success', 'Status program kerja diperbarui.');
    }
}
