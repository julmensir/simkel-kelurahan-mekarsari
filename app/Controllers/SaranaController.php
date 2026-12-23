<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class SaranaController extends Controller
{
    public function index()
    {
        $db = db_connect();
        $role = session()->get('role_slug');
        $q = trim((string) $this->request->getGet('q'));
        $kondisi = trim((string) $this->request->getGet('kondisi'));
        $jenis = trim((string) $this->request->getGet('jenis'));
        $kampungId = (int) $this->request->getGet('kampung_id');

        $builder = $db->table('sarana_umum s')
            ->select('s.*, kp.nama AS kampung_nama')
            ->join('kampung kp', 'kp.id = s.kampung_id');

        if ($role === 'admin_kampung') {
            $builder->where('s.kampung_id', session()->get('kampung_id'));
        } elseif ($kampungId > 0) {
            $builder->where('s.kampung_id', $kampungId);
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('s.nama', $q)
                ->orLike('s.jenis', $q)
                ->orLike('s.lokasi', $q)
                ->orLike('s.keterangan', $q)
                ->groupEnd();
        }
        if ($kondisi === 'rusak') {
            $builder->whereIn('s.kondisi', ['rusak_ringan', 'rusak_berat']);
        } elseif (in_array($kondisi, ['baik', 'rusak_ringan', 'rusak_berat'], true)) {
            $builder->where('s.kondisi', $kondisi);
        }
        if ($jenis !== '') {
            $builder->where('s.jenis', $jenis);
        }

        $jenisRows = $db->table('sarana_umum')->select('DISTINCT jenis', false)->orderBy('jenis', 'ASC')->get()->getResultArray();
        $jenisList = array_values(array_filter(array_map(static fn ($r) => (string) $r['jenis'], $jenisRows)));

        return view('sarana/index', [
            'title'     => 'Sarana Umum',
            'sarana'    => $builder->orderBy('s.id', 'DESC')->get()->getResultArray(),
            'kampung'   => $db->table('kampung')->orderBy('nama')->get()->getResultArray(),
            'jenisList' => $jenisList,
            'filters'   => ['q' => $q, 'kondisi' => $kondisi, 'jenis' => $jenis, 'kampung_id' => $kampungId],
        ]);
    }

    public function store()
    {
        helper('simkel');
        $role = session()->get('role_slug');
        $kampungId = $role === 'admin_kampung' ? (int) session()->get('kampung_id') : (int) $this->request->getPost('kampung_id');
        if ($kampungId <= 0) return redirect()->back()->with('error', 'Kampung wajib dipilih.');
        $db = db_connect(); $nama = trim((string) $this->request->getPost('nama'));
        $db->table('sarana_umum')->insert([
            'kampung_id' => $kampungId, 'nama' => $nama, 'jenis' => trim((string) $this->request->getPost('jenis')),
            'lokasi' => trim((string) $this->request->getPost('lokasi')), 'kondisi' => $this->request->getPost('kondisi'),
            'keterangan' => trim((string) $this->request->getPost('keterangan')) ?: null,
        ]);
        simkel_audit('create', 'sarana_umum', (int) $db->insertID(), 'Tambah sarana: ' . $nama);
        return redirect()->to('/sarana')->with('success', 'Sarana umum disimpan.');
    }

    public function update(int $id)
    {
        helper('simkel');
        $db = db_connect(); $row = $db->table('sarana_umum')->where('id', $id)->get()->getRowArray();
        if (! $row || (session()->get('role_slug') === 'admin_kampung' && (int) $row['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Akses ditolak.']));
        }
        $db->table('sarana_umum')->where('id', $id)->update([
            'nama' => trim((string) $this->request->getPost('nama')),
            'jenis' => trim((string) $this->request->getPost('jenis')),
            'lokasi' => trim((string) $this->request->getPost('lokasi')),
            'kondisi' => (string) $this->request->getPost('kondisi'),
            'keterangan' => trim((string) $this->request->getPost('keterangan')) ?: null,
        ]);
        simkel_audit('update', 'sarana_umum', $id, 'Ubah data sarana ID ' . $id);
        return redirect()->to('/sarana')->with('success', 'Data sarana diperbarui.');
    }

    public function updateKondisi(int $id)
    {
        helper('simkel');
        $kondisi = (string) $this->request->getPost('kondisi');
        $db = db_connect(); $row = $db->table('sarana_umum')->where('id', $id)->get()->getRowArray();
        if (! $row || (session()->get('role_slug') === 'admin_kampung' && (int) $row['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Akses ditolak.']));
        }
        $db->table('sarana_umum')->where('id', $id)->update(['kondisi' => $kondisi]);
        simkel_audit('update', 'sarana_umum', $id, 'Ubah kondisi sarana menjadi ' . $kondisi);
        return redirect()->to('/sarana')->with('success', 'Kondisi sarana diperbarui.');
    }
}
