<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class LaporanController extends Controller
{
    private function getFilter(): array
    {
        $tahun  = trim((string) $this->request->getGet('tahun'));
        $dari   = trim((string) $this->request->getGet('dari'));
        $sampai = trim((string) $this->request->getGet('sampai'));

        if ($tahun !== '' && ! preg_match('/^[0-9]{4}$/', $tahun)) {
            $tahun = '';
        }
        if ($dari !== '' && ! preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $dari)) {
            $dari = '';
        }
        if ($sampai !== '' && ! preg_match('/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/', $sampai)) {
            $sampai = '';
        }

        if ($dari !== '' && $sampai !== '') {
            $label = date('d/m/Y', strtotime($dari)) . ' s/d ' . date('d/m/Y', strtotime($sampai));
        } elseif ($dari !== '') {
            $label = 'Sejak ' . date('d/m/Y', strtotime($dari));
        } elseif ($sampai !== '') {
            $label = 'Sampai ' . date('d/m/Y', strtotime($sampai));
        } elseif ($tahun !== '') {
            $label = 'Tahun ' . $tahun;
        } else {
            $label = 'Semua Periode';
        }

        return [
            'tahun'  => $tahun,
            'dari'   => $dari,
            'sampai' => $sampai,
            'label'  => $label,
        ];
    }

    private function availableYears(): array
    {
        $db = db_connect();
        $years = [(int) date('Y')];
        foreach ([
            "SELECT DISTINCT tahun AS y FROM program_kerja",
            "SELECT DISTINCT tahun AS y FROM musrenbang",
            "SELECT DISTINCT YEAR(tanggal_perolehan) AS y FROM aset",
        ] as $sql) {
            try {
                foreach ($db->query($sql)->getResultArray() as $row) {
                    if (! empty($row['y'])) {
                        $years[] = (int) $row['y'];
                    }
                }
            } catch (\Throwable $e) {
                // Abaikan jika tabel kosong / belum tersedia
            }
        }
        $years = array_values(array_unique($years));
        rsort($years);
        return $years;
    }

    public function index()
    {
        $filter = $this->getFilter();
        $role   = (string) session()->get('role_slug');
        $counts = [];
        foreach (['warga', 'program', 'musrenbang', 'aset', 'sarana'] as $k) {
            $d = $this->fetchData($k, $filter);
            if ($d !== null) {
                $counts[$k] = count($d['rows']);
            }
        }

        return view('laporan/index', [
            'title'  => 'Laporan & Ekspor Data',
            'role'   => $role,
            'years'  => $this->availableYears(),
            'filter' => $filter,
            'counts' => $counts,
        ]);
    }

    private function fetchMeta(array $filter): array
    {
        $db   = db_connect();
        $role = (string) session()->get('role_slug');
        $kel  = $db->table('kelurahan')->orderBy('id', 'ASC')->get()->getRowArray() ?: [
            'nama'      => 'Kelurahan Mekarsari',
            'kecamatan' => 'Kecamatan Mekarjaya',
            'alamat'    => 'Jl. Raya Mekarsari No. 1',
            'kode'      => '3200010001',
        ];

        $lurah = $db->table('struktur_organisasi so')
            ->select('so.nama_pejabat, so.jabatan')
            ->join('periode_kepengurusan p', 'p.id = so.periode_id')
            ->where('so.kampung_id IS NULL', null, false)
            ->like('so.jabatan', 'Lurah')
            ->orderBy('p.tanggal_mulai', 'DESC')
            ->orderBy('so.id', 'ASC')
            ->get()
            ->getRowArray();

        $roleLabelMap = [
            'admin_kelurahan' => 'Seluruh Kelurahan Mekarsari',
            'admin_kampung'   => 'Tingkat Kampung',
            'admin_rw'        => 'Tingkat RW',
            'admin_rt'        => 'Tingkat RT',
        ];

        return [
            'kelurahan'     => $kel,
            'cakupan'       => $roleLabelMap[$role] ?? 'Wilayah Kerja',
            'periode_label' => $filter['label'],
            'pencetak'      => (string) (session()->get('name') ?? 'Administrator'),
            'role_slug'     => $role,
            'lurah_nama'    => $lurah['nama_pejabat'] ?? 'Drs. Bambang Hartono, M.Si.',
            'lurah_jabatan' => $lurah['jabatan'] ?? 'Lurah',
            'dicetak_pada'  => date('d/m/Y H:i'),
            'tanggal_surat' => date('d') . ' ' . [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
            ][(int) date('n')] . ' ' . date('Y'),
        ];
    }

    private function fetchData(string $jenis, array $filter): ?array
    {
        helper('simkel');
        $db   = db_connect();
        $role = session()->get('role_slug');
        $th   = $filter['tahun'];
        $dari = $filter['dari'];
        $samp = $filter['sampai'];

        if ($jenis === 'warga') {
            $b = $db->table('warga w')
                ->select('w.nik, w.nama, w.jenis_kelamin, w.tempat_lahir, w.tanggal_lahir, w.pekerjaan, w.hubungan_keluarga, w.domisili, w.status, k.alamat, rt.nomor AS rt_nomor, rw.nomor AS rw_nomor, kp.nama AS kampung_nama')
                ->join('keluarga k', 'k.id = w.keluarga_id')
                ->join('rt', 'rt.id = k.rt_id')->join('rw', 'rw.id = rt.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id');
            if ($role === 'admin_kampung') $b->where('kp.id', session()->get('kampung_id'));
            elseif ($role === 'admin_rw') $b->where('rw.id', session()->get('rw_id'));
            elseif ($role === 'admin_rt') $b->where('rt.id', session()->get('rt_id'));
            // Warga adalah data induk kependudukan; filter tanggal hanya dipakai jika user mengisi rentang tanggal
            if ($dari !== '') $b->where('DATE(w.created_at) >=', $dari);
            if ($samp !== '') $b->where('DATE(w.created_at) <=', $samp);
            return ['judul' => 'Rekap Data Warga', 'note' => ($th !== '' && $dari === '' && $samp === '') ? 'Data induk kependudukan terkini' : '', 'rows' => $b->orderBy('kp.nama, rw.nomor, rt.nomor, w.nama')->get()->getResultArray()];
        }

        if ($jenis === 'program' && in_array($role, ['admin_kelurahan', 'admin_kampung'], true)) {
            $b = $db->table('program_kerja p')
                ->select('p.*, kp.nama AS kampung_nama')
                ->join('kampung kp', 'kp.id = p.kampung_id', 'left');
            if ($role === 'admin_kampung') $b->where('p.kampung_id', session()->get('kampung_id'));
            if ($dari !== '') $b->where('p.tanggal_mulai >=', $dari);
            if ($samp !== '') $b->where('p.tanggal_selesai <=', $samp);
            if ($th !== '' && $dari === '' && $samp === '') $b->where('p.tahun', (int) $th);
            return ['judul' => 'Rekap Program Kerja', 'note' => '', 'rows' => $b->orderBy('p.tahun DESC, p.id DESC')->get()->getResultArray()];
        }

        if ($jenis === 'musrenbang' && in_array($role, ['admin_kelurahan', 'admin_kampung', 'admin_rw'], true)) {
            $b = $db->table('musrenbang m')
                ->select('m.*, rw.nomor AS rw_nomor, kp.nama AS kampung_nama')
                ->join('rw', 'rw.id = m.rw_id')->join('kampung kp', 'kp.id = rw.kampung_id');
            if ($role === 'admin_kampung') $b->where('kp.id', session()->get('kampung_id'));
            elseif ($role === 'admin_rw') $b->where('rw.id', session()->get('rw_id'));
            if ($dari !== '') $b->where('DATE(m.created_at) >=', $dari);
            if ($samp !== '') $b->where('DATE(m.created_at) <=', $samp);
            if ($th !== '' && $dari === '' && $samp === '') $b->where('m.tahun', (int) $th);
            return ['judul' => 'Rekap Usulan Musrenbang', 'note' => '', 'rows' => $b->orderBy('m.tahun DESC, m.id DESC')->get()->getResultArray()];
        }

        if ($jenis === 'aset' && $role === 'admin_kelurahan') {
            $b = $db->table('aset');
            if ($dari !== '') $b->where('tanggal_perolehan >=', $dari);
            if ($samp !== '') $b->where('tanggal_perolehan <=', $samp);
            if ($th !== '' && $dari === '' && $samp === '') $b->where('YEAR(tanggal_perolehan)', (int) $th);
            return ['judul' => 'Rekap Aset Kelurahan', 'note' => '', 'rows' => $b->orderBy('sumber, kode_aset')->get()->getResultArray()];
        }

        if ($jenis === 'sarana' && in_array($role, ['admin_kelurahan', 'admin_kampung'], true)) {
            $b = $db->table('sarana_umum s')->select('s.*, kp.nama AS kampung_nama')->join('kampung kp', 'kp.id = s.kampung_id');
            if ($role === 'admin_kampung') $b->where('s.kampung_id', session()->get('kampung_id'));
            return ['judul' => 'Rekap Sarana Umum', 'note' => ($th !== '' || $dari !== '' || $samp !== '') ? 'Kondisi sarana umum terkini' : '', 'rows' => $b->orderBy('kp.nama, s.nama')->get()->getResultArray()];
        }

        return null;
    }

    public function show(string $jenis)
    {
        $filter = $this->getFilter();
        $meta   = $this->fetchMeta($filter);

        if ($jenis === 'semua') {
            $sections = [];
            foreach (['warga', 'program', 'musrenbang', 'aset', 'sarana'] as $key) {
                $d = $this->fetchData($key, $filter);
                if ($d !== null) {
                    $sections[] = [
                        'jenis' => $key,
                        'judul' => $d['judul'],
                        'note'  => $d['note'],
                        'rows'  => $d['rows'],
                    ];
                }
            }
            return view('laporan/cetak', [
                'judul'    => 'Laporan Terpadu Kelurahan Mekarsari',
                'jenis'    => 'semua',
                'rows'     => [],
                'sections' => $sections,
                'meta'     => $meta,
                'filter'   => $filter,
            ]);
        }

        $data = $this->fetchData($jenis, $filter);
        if ($data === null) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Laporan tidak tersedia untuk peran Anda.']));
        }
        return view('laporan/cetak', [
            'judul'    => $data['judul'],
            'jenis'    => $jenis,
            'rows'     => $data['rows'],
            'sections' => [[
                'jenis' => $jenis,
                'judul' => $data['judul'],
                'note'  => $data['note'],
                'rows'  => $data['rows'],
            ]],
            'meta'     => $meta,
            'filter'   => $filter,
        ]);
    }

    public function csv(string $jenis)
    {
        helper('simkel');
        $filter = $this->getFilter();
        $data   = $this->fetchData($jenis, $filter);
        if ($data === null) {
            return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403', ['message' => 'Ekspor tidak tersedia untuk peran Anda.']));
        }

        $fp = fopen('php://temp', 'w+');
        fwrite($fp, "\xEF\xBB\xBF");

        if ($jenis === 'warga') {
            fputcsv($fp, ['NIK (Tersamar)', 'Nama', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Pekerjaan', 'Hubungan', 'Domisili', 'Status', 'Kampung', 'RW', 'RT', 'Alamat']);
            foreach ($data['rows'] as $r) {
                fputcsv($fp, [mask_nik($r['nik']), $r['nama'], $r['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan', $r['tempat_lahir'], $r['tanggal_lahir'], $r['pekerjaan'] ?? '', $r['hubungan_keluarga'], $r['domisili'], $r['status'], $r['kampung_nama'], $r['rw_nomor'], $r['rt_nomor'], $r['alamat']]);
            }
        } elseif ($jenis === 'program') {
            fputcsv($fp, ['Tahun', 'Judul Program', 'Unit', 'Mulai', 'Selesai', 'Anggaran (Rp)', 'Status', 'Alasan']);
            foreach ($data['rows'] as $r) {
                fputcsv($fp, [$r['tahun'], $r['judul'], $r['kampung_nama'] ?? 'Kelurahan', $r['tanggal_mulai'], $r['tanggal_selesai'], $r['anggaran'], $r['status'] ?: 'menunggu', $r['alasan_status'] ?? '']);
            }
        } elseif ($jenis === 'musrenbang') {
            fputcsv($fp, ['Tahun', 'Kampung', 'RW', 'Usulan', 'Volume', 'Satuan', 'Perkiraan Biaya (Rp)', 'Status', 'Catatan']);
            foreach ($data['rows'] as $r) {
                fputcsv($fp, [$r['tahun'], $r['kampung_nama'], $r['rw_nomor'], $r['judul'] ?? ($r['usulan'] ?? ''), $r['volume'] ?? '', $r['satuan'] ?? '', $r['perkiraan_biaya'] ?? 0, $r['status'] ?? '', $r['catatan'] ?? '']);
            }
        } elseif ($jenis === 'aset') {
            fputcsv($fp, ['Kode Aset', 'Nama Aset', 'Kategori', 'Sumber', 'Keterangan Sumber', 'Tanggal Perolehan', 'Jumlah', 'Nilai Perolehan (Rp)', 'Kondisi', 'Lokasi']);
            foreach ($data['rows'] as $r) {
                fputcsv($fp, [$r['kode_aset'], $r['nama'], $r['kategori'], $r['sumber'], $r['keterangan_sumber'] ?? '', $r['tanggal_perolehan'], $r['jumlah'], $r['nilai_perolehan'], $r['kondisi'], $r['lokasi'] ?? '']);
            }
        } elseif ($jenis === 'sarana') {
            fputcsv($fp, ['Nama Sarana', 'Jenis', 'Kampung', 'Lokasi', 'Kondisi', 'Keterangan']);
            foreach ($data['rows'] as $r) {
                fputcsv($fp, [$r['nama'], $r['jenis'], $r['kampung_nama'], $r['lokasi'], $r['kondisi'], $r['keterangan'] ?? '']);
            }
        }

        rewind($fp);
        $csv = stream_get_contents($fp);
        fclose($fp);

        simkel_audit('export_csv', $jenis, 0, 'Ekspor CSV ' . $data['judul'] . ' (' . $filter['label'] . ')');
        $suffix = $filter['tahun'] !== '' ? '_' . $filter['tahun'] : '';
        $filename = 'simkel_' . $jenis . $suffix . '_' . date('Ymd_His') . '.csv';

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }
}
