<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class WargaController extends Controller
{
    public function index()
    {
        helper('simkel');
        $db         = db_connect();
        $role       = session()->get('role_slug');
        $q          = trim((string) $this->request->getGet('q'));
        $st         = trim((string) $this->request->getGet('status'));
        $kampungGet = (int) $this->request->getGet('kampung_id');
        $rtGet      = (int) $this->request->getGet('rt_id');
        $page       = max(1, (int) $this->request->getGet('page'));
        $perPageRaw = (string) $this->request->getGet('per_page');
        $perPage    = match ($perPageRaw) {
            '25' => 25,
            '50' => 50,
            '100' => 100,
            'all' => 10000,
            default => 10,
        };
        if (! in_array($perPageRaw, ['10', '25', '50', '100', 'all'], true)) {
            $perPageRaw = '10';
        }

        $baseFilter = function ($b) use ($role, $q, $st, $kampungGet, $rtGet) {
            if ($role === 'admin_kampung') $b->where('kp.id', session()->get('kampung_id'));
            elseif ($role === 'admin_rw') $b->where('rw.id', session()->get('rw_id'));
            elseif ($role === 'admin_rt') $b->where('rt.id', session()->get('rt_id'));

            if ($kampungGet > 0 && $role === 'admin_kelurahan') $b->where('kp.id', $kampungGet);
            if ($rtGet > 0) $b->where('rt.id', $rtGet);
            if ($q !== '') $b->groupStart()->like('w.nama', $q)->orLike('w.nik', $q)->groupEnd();
            if (in_array($st, ['aktif', 'pindah', 'meninggal'], true)) $b->where('w.status', $st);
        };

        $countB = $db->table('warga w')
            ->join('keluarga k', 'k.id = w.keluarga_id')
            ->join('rt', 'rt.id = k.rt_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id');
        $baseFilter($countB);
        $totalWarga = (int) $countB->countAllResults();
        $totalPages = max(1, (int) ceil($totalWarga / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $offset = ($page - 1) * $perPage;

        $builder = $db->table('warga w')
            ->select('w.*, k.no_kk, k.alamat, rt.nomor AS rt_nomor, rw.nomor AS rw_nomor, kp.nama AS kampung_nama')
            ->join('keluarga k', 'k.id = w.keluarga_id')
            ->join('rt', 'rt.id = k.rt_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id');
        $baseFilter($builder);
        $warga = $builder->orderBy('w.id', 'DESC')->limit($perPage, $offset)->get()->getResultArray();

        $kkB = $db->table('keluarga k')
            ->select('k.id, k.rt_id, k.no_kk, k.alamat, rt.nomor AS rt_nomor, rw.nomor AS rw_nomor, kp.nama AS kampung_nama, (SELECT COUNT(*) FROM warga wx WHERE wx.keluarga_id = k.id) AS total_anggota')
            ->join('rt', 'rt.id = k.rt_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id');
        $rtB = $db->table('rt')->select('rt.id, rt.nomor AS rt_nomor, rw.nomor AS rw_nomor, kp.nama AS kampung_nama')
            ->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id');

        if ($role === 'admin_kampung') { $kkB->where('kp.id', session()->get('kampung_id')); $rtB->where('kp.id', session()->get('kampung_id')); }
        elseif ($role === 'admin_rw') { $kkB->where('rw.id', session()->get('rw_id')); $rtB->where('rw.id', session()->get('rw_id')); }
        elseif ($role === 'admin_rt') { $kkB->where('rt.id', session()->get('rt_id')); $rtB->where('rt.id', session()->get('rt_id')); }

        $keluargaList = $kkB->orderBy('k.id', 'DESC')->get()->getResultArray();

        // Daftar anggota per KK untuk modal "Lihat Anggota"
        $membersMap = [];
        if (! empty($keluargaList)) {
            $kkIds = array_column($keluargaList, 'id');
            $allMembers = $db->table('warga')
                ->select('id, keluarga_id, nama, nik, jenis_kelamin, hubungan_keluarga, status')
                ->whereIn('keluarga_id', $kkIds)
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();
            foreach ($allMembers as $m) {
                $membersMap[(int) $m['keluarga_id']][] = [
                    'nama'     => $m['nama'],
                    'nik_mask' => mask_nik($m['nik']),
                    'jk'       => $m['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan',
                    'hubungan' => ucfirst($m['hubungan_keluarga']),
                    'status'   => ucfirst($m['status']),
                ];
            }
        }

        $kampungList = $role === 'admin_kelurahan'
            ? $db->table('kampung')->orderBy('nama')->get()->getResultArray()
            : [];

        return view('warga/index', [
            'title'         => 'Data Warga & KK',
            'warga'         => $warga,
            'keluargaList'  => $keluargaList,
            'membersMap'    => $membersMap,
            'rtList'        => $rtB->orderBy('kp.nama, rw.nomor, rt.nomor')->get()->getResultArray(),
            'kampungList'   => $kampungList,
            'q'             => $q,
            'statusFilter'  => $st,
            'kampungFilter' => $kampungGet,
            'rtFilter'      => $rtGet,
            'page'          => $page,
            'totalPages'    => $totalPages,
            'perPage'       => $perPageRaw,
            'perPageNum'    => $perPage,
            'totalWarga'    => $totalWarga,
            'tab'           => $this->request->getGet('tab') === 'kk' ? 'kk' : 'warga',
        ]);
    }

    public function storeKeluarga()
    {
        helper('simkel');
        if (! $this->validate(['rt_id' => 'required|is_natural_no_zero', 'no_kk' => 'required|exact_length[16]|numeric|is_unique[keluarga.no_kk]', 'alamat' => 'required|max_length[255]'])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $db = db_connect();
        $rtId = (int) $this->request->getPost('rt_id');
        $rt = $db->table('rt')->select('rt.id, rw.id AS rw_id, kp.id AS kampung_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id')->where('rt.id', $rtId)->get()->getRowArray();
        $role = session()->get('role_slug');
        if (! $rt || ($role === 'admin_rt' && (int) $rt['id'] !== (int) session()->get('rt_id')) || ($role === 'admin_rw' && (int) $rt['rw_id'] !== (int) session()->get('rw_id')) || ($role === 'admin_kampung' && (int) $rt['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Akses lintas wilayah ditolak.']));
        }
        $db->table('keluarga')->insert(['rt_id' => $rtId, 'no_kk' => $this->request->getPost('no_kk'), 'alamat' => trim((string) $this->request->getPost('alamat'))]);
        simkel_audit('create', 'keluarga', (int) $db->insertID(), 'Tambah keluarga baru (No. KK tersamar)');
        return redirect()->to('/warga?tab=kk')->with('success', 'Data keluarga berhasil ditambahkan.');
    }

    public function updateKeluarga(int $id)
    {
        helper('simkel');
        if (! $this->validate(['rt_id' => 'required|is_natural_no_zero', 'alamat' => 'required|max_length[255]'])) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $db = db_connect();
        $kk = $db->table('keluarga k')->select('k.id, rt.id AS rt_id, rw.id AS rw_id, kp.id AS kampung_id')
            ->join('rt', 'rt.id = k.rt_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id')
            ->where('k.id', $id)->get()->getRowArray();
        $role = session()->get('role_slug');
        if (! $kk || ($role === 'admin_rt' && (int) $kk['rt_id'] !== (int) session()->get('rt_id')) || ($role === 'admin_rw' && (int) $kk['rw_id'] !== (int) session()->get('rw_id')) || ($role === 'admin_kampung' && (int) $kk['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Akses lintas wilayah ditolak.']));
        }
        $newRtId = (int) $this->request->getPost('rt_id');
        $newRt = $db->table('rt')->select('rt.id, rw.id AS rw_id, kp.id AS kampung_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id')->where('rt.id', $newRtId)->get()->getRowArray();
        if (! $newRt || ($role === 'admin_rt' && (int) $newRt['id'] !== (int) session()->get('rt_id')) || ($role === 'admin_rw' && (int) $newRt['rw_id'] !== (int) session()->get('rw_id')) || ($role === 'admin_kampung' && (int) $newRt['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Akses lintas wilayah tujuan ditolak.']));
        }
        $db->table('keluarga')->where('id', $id)->update([
            'rt_id'  => $newRtId,
            'alamat' => trim((string) $this->request->getPost('alamat')),
        ]);
        simkel_audit('update', 'keluarga', $id, 'Ubah data KK ID ' . $id);
        return redirect()->to('/warga?tab=kk')->with('success', 'Data Kartu Keluarga berhasil diperbarui.');
    }

    public function store()
    {
        helper('simkel');
        if (! $this->validate([
            'keluarga_id' => 'required|is_natural_no_zero', 'nik' => 'required|exact_length[16]|numeric|is_unique[warga.nik]',
            'nama' => 'required|max_length[100]', 'tempat_lahir' => 'required|max_length[60]', 'tanggal_lahir' => 'required|valid_date',
            'jenis_kelamin' => 'required|in_list[L,P]', 'hubungan_keluarga' => 'required|in_list[kepala,pasangan,anak,lainnya]', 'domisili' => 'required|in_list[tetap,sementara]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $tglLahir = (string) $this->request->getPost('tanggal_lahir');
        if ($tglLahir < '1900-01-01' || $tglLahir > date('Y-m-d')) return redirect()->back()->withInput()->with('error', 'Tanggal lahir tidak valid.');

        $db = db_connect();
        $keluargaId = (int) $this->request->getPost('keluarga_id');
        $hubungan = (string) $this->request->getPost('hubungan_keluarga');
        $scope = $db->table('keluarga k')->select('k.id, rt.id AS rt_id, rw.id AS rw_id, kp.id AS kampung_id')->join('rt', 'rt.id = k.rt_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id')->where('k.id', $keluargaId)->get()->getRowArray();
        $role = session()->get('role_slug');
        if (! $scope || ($role === 'admin_rt' && (int) $scope['rt_id'] !== (int) session()->get('rt_id')) || ($role === 'admin_rw' && (int) $scope['rw_id'] !== (int) session()->get('rw_id')) || ($role === 'admin_kampung' && (int) $scope['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Akses lintas wilayah ditolak.']));
        }
        if ($hubungan === 'kepala' && $db->table('warga')->where(['keluarga_id' => $keluargaId, 'hubungan_keluarga' => 'kepala', 'status' => 'aktif'])->countAllResults() > 0) {
            return redirect()->back()->withInput()->with('error', 'Keluarga ini sudah memiliki Kepala Keluarga aktif.');
        }

        $db->table('warga')->insert([
            'keluarga_id' => $keluargaId, 'nik' => $this->request->getPost('nik'), 'nama' => trim((string) $this->request->getPost('nama')),
            'tempat_lahir' => trim((string) $this->request->getPost('tempat_lahir')), 'tanggal_lahir' => $tglLahir,
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'), 'pekerjaan' => trim((string) $this->request->getPost('pekerjaan')) ?: null,
            'hubungan_keluarga' => $hubungan, 'domisili' => $this->request->getPost('domisili'), 'status' => 'aktif',
        ]);
        simkel_audit('create', 'warga', (int) $db->insertID(), 'Tambah warga baru (NIK tersamar)');
        return redirect()->to('/warga')->with('success', 'Data warga berhasil disimpan.');
    }

    public function update(int $id)
    {
        helper('simkel');
        $db = db_connect();
        $row = $db->table('warga w')->select('w.*, rt.id AS rt_id, rw.id AS rw_id, kp.id AS kampung_id')
            ->join('keluarga k', 'k.id = w.keluarga_id')->join('rt', 'rt.id = k.rt_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id')
            ->where('w.id', $id)->get()->getRowArray();

        $role = session()->get('role_slug');
        if (! $row || ($role === 'admin_rt' && (int) $row['rt_id'] !== (int) session()->get('rt_id')) || ($role === 'admin_rw' && (int) $row['rw_id'] !== (int) session()->get('rw_id')) || ($role === 'admin_kampung' && (int) $row['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Akses lintas wilayah ditolak.']));
        }

        if (! $this->validate([
            'nama' => 'required|max_length[100]', 'tempat_lahir' => 'required|max_length[60]', 'tanggal_lahir' => 'required|valid_date',
            'jenis_kelamin' => 'required|in_list[L,P]', 'hubungan_keluarga' => 'required|in_list[kepala,pasangan,anak,lainnya]', 'domisili' => 'required|in_list[tetap,sementara]',
        ])) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $hubungan = (string) $this->request->getPost('hubungan_keluarga');
        if ($hubungan === 'kepala' && $db->table('warga')->where(['keluarga_id' => $row['keluarga_id'], 'hubungan_keluarga' => 'kepala', 'status' => 'aktif'])->where('id !=', $id)->countAllResults() > 0) {
            return redirect()->back()->with('error', 'Keluarga ini sudah memiliki Kepala Keluarga aktif lain.');
        }

        $db->table('warga')->where('id', $id)->update([
            'nama' => trim((string) $this->request->getPost('nama')),
            'tempat_lahir' => trim((string) $this->request->getPost('tempat_lahir')),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'pekerjaan' => trim((string) $this->request->getPost('pekerjaan')) ?: null,
            'hubungan_keluarga' => $hubungan,
            'domisili' => $this->request->getPost('domisili'),
        ]);
        simkel_audit('update', 'warga', $id, 'Ubah biodata warga ID ' . $id);
        return redirect()->to('/warga')->with('success', 'Biodata warga berhasil diperbarui.');
    }

    public function updateStatus(int $id)
    {
        helper('simkel');
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['aktif', 'pindah', 'meninggal'], true)) return redirect()->back()->with('error', 'Status warga tidak valid.');
        $db = db_connect();
        $row = $db->table('warga w')->select('w.id, rt.id AS rt_id, rw.id AS rw_id, kp.id AS kampung_id')->join('keluarga k', 'k.id = w.keluarga_id')->join('rt', 'rt.id = k.rt_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id')->where('w.id', $id)->get()->getRowArray();
        $role = session()->get('role_slug');
        if (! $row || ($role === 'admin_rt' && (int) $row['rt_id'] !== (int) session()->get('rt_id')) || ($role === 'admin_rw' && (int) $row['rw_id'] !== (int) session()->get('rw_id')) || ($role === 'admin_kampung' && (int) $row['kampung_id'] !== (int) session()->get('kampung_id'))) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Akses lintas wilayah ditolak.']));
        }
        $db->table('warga')->where('id', $id)->update(['status' => $status]);
        simkel_audit('status_change', 'warga', $id, 'Ubah status warga menjadi ' . $status);
        return redirect()->to('/warga')->with('success', 'Status warga diperbarui.');
    }

    public function revealNik(int $id)
    {
        helper('simkel');
        if (session()->get('role_slug') !== 'admin_kelurahan') {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Akses ditolak.']);
        }
        $db = db_connect();
        $row = $db->table('warga')->select('id, nik, nama')->where('id', $id)->get()->getRowArray();
        if (! $row) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Data warga tidak ditemukan.']);
        }
        simkel_audit('view_nik', 'warga', $id, 'Melihat NIK penuh warga: ' . $row['nama']);
        return $this->response->setJSON([
            'nik'        => $row['nik'],
            'csrf_token' => csrf_token(),
            'csrf_hash'  => csrf_hash(),
        ]);
    }
}
