<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class WilayahController extends Controller
{
    public function index()
    {
        $db = db_connect();
        $kampung = $db->table('kampung kp')
            ->select('kp.id, kp.nama, COUNT(DISTINCT rw.id) AS total_rw, COUNT(DISTINCT rt.id) AS total_rt, COUNT(DISTINCT k.id) AS total_kk')
            ->join('rw', 'rw.kampung_id = kp.id', 'left')
            ->join('rt', 'rt.rw_id = rw.id', 'left')
            ->join('keluarga k', 'k.rt_id = rt.id', 'left')
            ->groupBy('kp.id')->orderBy('kp.nama')->get()->getResultArray();

        $rwList = $db->table('rw')
            ->select('rw.*, kp.nama AS kampung_nama, COUNT(DISTINCT rt.id) AS total_rt')
            ->join('kampung kp', 'kp.id = rw.kampung_id')
            ->join('rt', 'rt.rw_id = rw.id', 'left')
            ->groupBy('rw.id')->orderBy('kp.nama, rw.nomor')->get()->getResultArray();

        $rtList = $db->table('rt')
            ->select('rt.id, rt.rw_id, rt.nomor AS rt_nomor, rw.nomor AS rw_nomor, rw.kampung_id, kp.nama AS kampung_nama, COUNT(DISTINCT k.id) AS total_kk')
            ->join('rw', 'rw.id = rt.rw_id')
            ->join('kampung kp', 'kp.id = rw.kampung_id')
            ->join('keluarga k', 'k.rt_id = rt.id', 'left')
            ->groupBy('rt.id')->orderBy('kp.nama, rw.nomor, rt.nomor')->get()->getResultArray();

        return view('wilayah/index', [
            'title'   => 'Master Wilayah',
            'kampung' => $kampung,
            'rwList'  => $rwList,
            'rtList'  => $rtList,
        ]);
    }

    public function storeKampung()
    {
        helper('simkel');
        $nama = trim((string) $this->request->getPost('nama'));
        if ($nama === '') return redirect()->back()->with('error', 'Nama kampung wajib diisi.');
        $db = db_connect();
        try {
            $db->table('kampung')->insert(['kelurahan_id' => session()->get('kelurahan_id'), 'nama' => $nama]);
            simkel_audit('create', 'kampung', (int) $db->insertID(), 'Tambah kampung: ' . $nama);
            return redirect()->to('/wilayah')->with('success', 'Kampung berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Nama kampung sudah ada atau tidak valid.');
        }
    }

    public function updateKampung(int $id)
    {
        helper('simkel');
        $nama = trim((string) $this->request->getPost('nama'));
        if ($nama === '') return redirect()->back()->with('error', 'Nama kampung wajib diisi.');
        try {
            db_connect()->table('kampung')->where('id', $id)->update(['nama' => $nama]);
            simkel_audit('update', 'kampung', $id, 'Ubah nama kampung menjadi: ' . $nama);
            return redirect()->to('/wilayah')->with('success', 'Data kampung berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui: nama kampung mungkin sudah dipakai.');
        }
    }

    public function storeRw()
    {
        helper('simkel');
        $kampungId = (int) $this->request->getPost('kampung_id');
        $nomor     = str_pad(trim((string) $this->request->getPost('nomor')), 3, '0', STR_PAD_LEFT);
        if (! preg_match('/^[0-9]{3}$/', $nomor)) return redirect()->back()->with('error', 'Nomor RW harus 3 digit angka.');
        $db = db_connect();
        try {
            $db->table('rw')->insert(['kampung_id' => $kampungId, 'nomor' => $nomor]);
            simkel_audit('create', 'rw', (int) $db->insertID(), 'Tambah RW ' . $nomor);
            return redirect()->to('/wilayah')->with('success', 'RW berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Nomor RW sudah ada di kampung tersebut.');
        }
    }

    public function updateRw(int $id)
    {
        helper('simkel');
        $kampungId = (int) $this->request->getPost('kampung_id');
        $nomor     = str_pad(trim((string) $this->request->getPost('nomor')), 3, '0', STR_PAD_LEFT);
        if (! preg_match('/^[0-9]{3}$/', $nomor)) return redirect()->back()->with('error', 'Nomor RW harus 3 digit angka.');
        try {
            db_connect()->table('rw')->where('id', $id)->update(['kampung_id' => $kampungId, 'nomor' => $nomor]);
            simkel_audit('update', 'rw', $id, 'Ubah RW menjadi ' . $nomor);
            return redirect()->to('/wilayah')->with('success', 'Data RW berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui: nomor RW mungkin sudah ada di kampung itu.');
        }
    }

    public function storeRt()
    {
        helper('simkel');
        $rwId  = (int) $this->request->getPost('rw_id');
        $nomor = str_pad(trim((string) $this->request->getPost('nomor')), 3, '0', STR_PAD_LEFT);
        if (! preg_match('/^[0-9]{3}$/', $nomor)) return redirect()->back()->with('error', 'Nomor RT harus 3 digit angka.');
        $db = db_connect();
        try {
            $db->table('rt')->insert(['rw_id' => $rwId, 'nomor' => $nomor]);
            simkel_audit('create', 'rt', (int) $db->insertID(), 'Tambah RT ' . $nomor);
            return redirect()->to('/wilayah')->with('success', 'RT berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Nomor RT sudah ada di RW tersebut.');
        }
    }

    public function updateRt(int $id)
    {
        helper('simkel');
        $rwId  = (int) $this->request->getPost('rw_id');
        $nomor = str_pad(trim((string) $this->request->getPost('nomor')), 3, '0', STR_PAD_LEFT);
        if (! preg_match('/^[0-9]{3}$/', $nomor)) return redirect()->back()->with('error', 'Nomor RT harus 3 digit angka.');
        try {
            db_connect()->table('rt')->where('id', $id)->update(['rw_id' => $rwId, 'nomor' => $nomor]);
            simkel_audit('update', 'rt', $id, 'Ubah RT menjadi ' . $nomor);
            return redirect()->to('/wilayah')->with('success', 'Data RT berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui: nomor RT mungkin sudah ada di RW itu.');
        }
    }

    public function delete(string $tipe, int $id)
    {
        helper('simkel');
        if (! in_array($tipe, ['kampung', 'rw', 'rt'], true)) return redirect()->back()->with('error', 'Tipe wilayah tidak valid.');
        try {
            db_connect()->table($tipe)->where('id', $id)->delete();
            simkel_audit('update', $tipe, $id, 'Hapus ' . $tipe . ' ID ' . $id);
            return redirect()->to('/wilayah')->with('success', 'Data wilayah berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Data induk tidak dapat dihapus karena masih memiliki data terkait.');
        }
    }
}
