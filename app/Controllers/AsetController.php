<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class AsetController extends Controller
{
    public function index()
    {
        $db = db_connect();
        $q = trim((string) $this->request->getGet('q'));
        $kondisi = trim((string) $this->request->getGet('kondisi'));
        $sumber = trim((string) $this->request->getGet('sumber'));
        $kategori = trim((string) $this->request->getGet('kategori'));

        $builder = $db->table('aset');
        if ($q !== '') {
            $builder->groupStart()
                ->like('kode_aset', $q)
                ->orLike('nama', $q)
                ->orLike('kategori', $q)
                ->orLike('lokasi', $q)
                ->groupEnd();
        }
        if ($kondisi === 'rusak') {
            $builder->whereIn('kondisi', ['rusak_ringan', 'rusak_berat']);
        } elseif (in_array($kondisi, ['baik', 'rusak_ringan', 'rusak_berat'], true)) {
            $builder->where('kondisi', $kondisi);
        }
        if (in_array($sumber, ['dibeli', 'hibah', 'swadaya', 'lainnya'], true)) {
            $builder->where('sumber', $sumber);
        }
        if ($kategori !== '') {
            $builder->where('kategori', $kategori);
        }

        $katRows = $db->table('aset')->select('DISTINCT kategori', false)->orderBy('kategori', 'ASC')->get()->getResultArray();
        $kategoris = array_values(array_filter(array_map(static fn ($r) => (string) $r['kategori'], $katRows)));

        return view('aset/index', [
            'title'     => 'Aset Kelurahan',
            'aset'      => $builder->orderBy('id', 'DESC')->get()->getResultArray(),
            'kategoris' => $kategoris,
            'filters'   => ['q' => $q, 'kondisi' => $kondisi, 'sumber' => $sumber, 'kategori' => $kategori],
        ]);
    }

    public function store()
    {
        helper('simkel');
        if (! $this->validate(['kode_aset' => 'required|max_length[30]|is_unique[aset.kode_aset]', 'nama' => 'required|max_length[120]', 'kategori' => 'required|max_length[50]', 'sumber' => 'required|in_list[dibeli,hibah,swadaya,lainnya]', 'tanggal_perolehan' => 'required|valid_date', 'jumlah' => 'required|integer|greater_than[0]', 'nilai_perolehan' => 'required|numeric|greater_than_equal_to[0]', 'kondisi' => 'required|in_list[baik,rusak_ringan,rusak_berat]'])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $sumber = (string) $this->request->getPost('sumber'); $ket = trim((string) $this->request->getPost('keterangan_sumber'));
        if ($sumber === 'lainnya' && $ket === '') return redirect()->back()->withInput()->with('error', 'Keterangan wajib diisi untuk sumber Lainnya.');
        $db = db_connect(); $nama = trim((string) $this->request->getPost('nama'));
        $db->table('aset')->insert([
            'kelurahan_id' => session()->get('kelurahan_id'), 'kode_aset' => trim((string) $this->request->getPost('kode_aset')), 'nama' => $nama,
            'kategori' => trim((string) $this->request->getPost('kategori')), 'sumber' => $sumber, 'keterangan_sumber' => $sumber === 'lainnya' ? $ket : null,
            'tanggal_perolehan' => $this->request->getPost('tanggal_perolehan'), 'jumlah' => (int) $this->request->getPost('jumlah'),
            'nilai_perolehan' => (float) $this->request->getPost('nilai_perolehan'), 'kondisi' => $this->request->getPost('kondisi'),
            'lokasi' => trim((string) $this->request->getPost('lokasi')) ?: null,
        ]);
        simkel_audit('create', 'aset', (int) $db->insertID(), 'Tambah aset: ' . $nama);
        return redirect()->to('/aset')->with('success', 'Data aset disimpan.');
    }

    public function update(int $id)
    {
        helper('simkel');
        $sumber = (string) $this->request->getPost('sumber'); $ket = trim((string) $this->request->getPost('keterangan_sumber'));
        if ($sumber === 'lainnya' && $ket === '') return redirect()->back()->with('error', 'Keterangan wajib diisi untuk sumber Lainnya.');
        db_connect()->table('aset')->where('id', $id)->update([
            'nama' => trim((string) $this->request->getPost('nama')),
            'kategori' => trim((string) $this->request->getPost('kategori')),
            'sumber' => $sumber, 'keterangan_sumber' => $sumber === 'lainnya' ? $ket : null,
            'jumlah' => max(1, (int) $this->request->getPost('jumlah')),
            'nilai_perolehan' => max(0, (float) $this->request->getPost('nilai_perolehan')),
            'kondisi' => (string) $this->request->getPost('kondisi'),
            'lokasi' => trim((string) $this->request->getPost('lokasi')) ?: null,
        ]);
        simkel_audit('update', 'aset', $id, 'Ubah data aset ID ' . $id);
        return redirect()->to('/aset')->with('success', 'Data aset diperbarui.');
    }

    public function updateKondisi(int $id)
    {
        helper('simkel');
        $kondisi = (string) $this->request->getPost('kondisi');
        if (! in_array($kondisi, ['baik', 'rusak_ringan', 'rusak_berat'], true)) return redirect()->back()->with('error', 'Kondisi tidak valid.');
        db_connect()->table('aset')->where('id', $id)->update(['kondisi' => $kondisi]);
        simkel_audit('update', 'aset', $id, 'Ubah kondisi aset menjadi ' . $kondisi);
        return redirect()->to('/aset')->with('success', 'Kondisi aset diperbarui.');
    }
}
