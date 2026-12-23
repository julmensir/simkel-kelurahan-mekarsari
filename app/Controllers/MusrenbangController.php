<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class MusrenbangController extends Controller
{
    public function index()
    {
        $db   = db_connect();
        $role = session()->get('role_slug');
        $q = trim((string) $this->request->getGet('q'));
        $tahun = (int) $this->request->getGet('tahun');
        $status = trim((string) $this->request->getGet('status'));
        $kampungId = (int) $this->request->getGet('kampung_id');

        $builder = $db->table('musrenbang m')
            ->select('m.*, rw.nomor AS rw_nomor, kp.nama AS kampung_nama, u.name AS pengaju_nama')
            ->join('rw', 'rw.id = m.rw_id')
            ->join('kampung kp', 'kp.id = rw.kampung_id')
            ->join('users u', 'u.id = m.diajukan_oleh');

        if ($role === 'admin_kampung') {
            $builder->where('kp.id', session()->get('kampung_id'));
        } elseif ($role === 'admin_rw') {
            $builder->where('m.rw_id', session()->get('rw_id'));
        } elseif ($kampungId > 0) {
            $builder->where('kp.id', $kampungId);
        }

        if ($q !== '') {
            $builder->groupStart()
                ->like('m.judul', $q)
                ->orLike('m.lokasi', $q)
                ->orLike('m.uraian', $q)
                ->orLike('m.catatan', $q)
                ->groupEnd();
        }
        if ($tahun >= 2020 && $tahun <= 2100) {
            $builder->where('m.tahun', $tahun);
        }
        if (in_array($status, ['diajukan', 'diverifikasi', 'diteruskan', 'ditolak'], true)) {
            $builder->where('m.status', $status);
        }

        $yearRows = $db->table('musrenbang')->select('DISTINCT tahun', false)->orderBy('tahun', 'DESC')->get()->getResultArray();
        $years = array_map(static fn ($r) => (int) $r['tahun'], $yearRows);
        $kampung = $db->table('kampung')->orderBy('nama')->get()->getResultArray();

        return view('musrenbang/index', [
            'title'   => 'Usulan Musrenbang',
            'usulan'  => $builder->orderBy('m.tahun', 'DESC')->orderBy('m.prioritas', 'ASC')->get()->getResultArray(),
            'years'   => $years,
            'kampung' => $kampung,
            'filters' => ['q' => $q, 'tahun' => $tahun, 'status' => $status, 'kampung_id' => $kampungId],
        ]);
    }

    public function store()
    {
        helper('simkel');
        $role = session()->get('role_slug');
        if ($role !== 'admin_rw') {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Usulan baru diajukan oleh Admin RW.']));
        }

        if (! $this->validate([
            'tahun'           => 'required|integer|greater_than_equal_to[2020]|less_than_equal_to[2100]',
            'prioritas'       => 'required|integer|greater_than_equal_to[1]',
            'judul'           => 'required|max_length[150]',
            'uraian'          => 'required',
            'lokasi'          => 'required|max_length[150]',
            'volume'          => 'required|numeric|greater_than[0]',
            'satuan'          => 'required|max_length[20]',
            'perkiraan_biaya' => 'required|numeric|greater_than_equal_to[0]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $db = db_connect();
        try {
            $judul = trim((string) $this->request->getPost('judul'));
            $db->table('musrenbang')->insert([
                'rw_id'           => session()->get('rw_id'),
                'diajukan_oleh'   => session()->get('user_id'),
                'tahun'           => (int) $this->request->getPost('tahun'),
                'prioritas'       => (int) $this->request->getPost('prioritas'),
                'judul'           => $judul,
                'uraian'          => trim((string) $this->request->getPost('uraian')),
                'lokasi'          => trim((string) $this->request->getPost('lokasi')),
                'volume'          => (float) $this->request->getPost('volume'),
                'satuan'          => trim((string) $this->request->getPost('satuan')),
                'perkiraan_biaya' => (float) $this->request->getPost('perkiraan_biaya'),
                'status'          => 'diajukan',
            ]);
            simkel_audit('create', 'musrenbang', (int) $db->insertID(), 'Ajukan musrenbang: ' . $judul);
            return redirect()->to('/musrenbang')->with('success', 'Usulan Musrenbang berhasil diajukan.');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Nomor prioritas sudah dipakai pada tahun yang sama untuk RW Anda.');
        }
    }

    public function verifikasi(int $id)
    {
        helper('simkel');
        $role = session()->get('role_slug');
        if (! in_array($role, ['admin_kampung', 'admin_kelurahan'], true)) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Tidak berhak memverifikasi usulan.']));
        }

        $db  = db_connect();
        $row = $db->table('musrenbang m')->select('m.*, rw.kampung_id')->join('rw', 'rw.id = m.rw_id')->where('m.id', $id)->get()->getRowArray();
        if (! $row || $row['status'] !== 'diajukan' || ($role === 'admin_kampung' && (int) $row['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Usulan tidak dapat diverifikasi.']));
        }

        $db->table('musrenbang')->where('id', $id)->update([
            'status'        => 'diverifikasi',
            'diproses_oleh' => session()->get('user_id'),
            'diproses_pada' => date('Y-m-d H:i:s'),
        ]);
        simkel_audit('status_change', 'musrenbang', $id, 'Verifikasi usulan musrenbang');
        return redirect()->to('/musrenbang')->with('success', 'Usulan telah diverifikasi.');
    }

    public function keputusan(int $id)
    {
        helper('simkel');
        if (session()->get('role_slug') !== 'admin_kelurahan') {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Hanya Admin Kelurahan yang menetapkan keputusan akhir.']));
        }

        $status  = (string) $this->request->getPost('status');
        $catatan = trim((string) $this->request->getPost('catatan'));
        if (! in_array($status, ['diteruskan', 'ditolak'], true)) {
            return redirect()->back()->with('error', 'Keputusan tidak valid.');
        }
        if ($status === 'ditolak' && $catatan === '') {
            return redirect()->back()->with('error', 'Catatan alasan wajib diisi saat menolak usulan.');
        }

        $db = db_connect();
        $db->table('musrenbang')->where('id', $id)->update([
            'status'        => $status,
            'catatan'       => $catatan ?: null,
            'diproses_oleh' => session()->get('user_id'),
            'diproses_pada' => date('Y-m-d H:i:s'),
        ]);
        simkel_audit('status_change', 'musrenbang', $id, 'Keputusan musrenbang: ' . $status);
        return redirect()->to('/musrenbang')->with('success', 'Keputusan usulan berhasil disimpan.');
    }
}
