<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        helper('simkel');
        $db   = db_connect();
        $role = session()->get('role_slug');

        $applyWilayah = static function ($b) use ($role): void {
            if ($role === 'admin_kampung') {
                $b->where('kp.id', session()->get('kampung_id'));
            } elseif ($role === 'admin_rw') {
                $b->where('rw.id', session()->get('rw_id'));
            } elseif ($role === 'admin_rt') {
                $b->where('rt.id', session()->get('rt_id'));
            }
        };

        $kkB = $db->table('keluarga k')
            ->join('rt', 'rt.id = k.rt_id')
            ->join('rw', 'rw.id = rt.rw_id')
            ->join('kampung kp', 'kp.id = rw.kampung_id');
        $applyWilayah($kkB);
        $totalKK = (int) $kkB->countAllResults();

        // Statistik Status Warga
        $wsB = $db->table('warga w')
            ->select('w.status, COUNT(*) AS total')
            ->join('keluarga k', 'k.id = w.keluarga_id')
            ->join('rt', 'rt.id = k.rt_id')
            ->join('rw', 'rw.id = rt.rw_id')
            ->join('kampung kp', 'kp.id = rw.kampung_id');
        $applyWilayah($wsB);
        $wargaStatusRows = $wsB->groupBy('w.status')->get()->getResultArray();
        $wargaStatus = ['aktif' => 0, 'pindah' => 0, 'meninggal' => 0];
        foreach ($wargaStatusRows as $r) {
            $k = strtolower((string) $r['status']);
            if (array_key_exists($k, $wargaStatus)) {
                $wargaStatus[$k] = (int) $r['total'];
            }
        }
        $totalWarga      = array_sum($wargaStatus);
        $totalWargaAktif = $wargaStatus['aktif'];

        // Statistik Jenis Kelamin & Domisili
        $jkB = $db->table('warga w')
            ->select('w.jenis_kelamin, COUNT(*) AS total')
            ->join('keluarga k', 'k.id = w.keluarga_id')
            ->join('rt', 'rt.id = k.rt_id')
            ->join('rw', 'rw.id = rt.rw_id')
            ->join('kampung kp', 'kp.id = rw.kampung_id');
        $applyWilayah($jkB);
        $jkRows = $jkB->groupBy('w.jenis_kelamin')->get()->getResultArray();
        $wargaJK = ['L' => 0, 'P' => 0];
        foreach ($jkRows as $r) {
            if ($r['jenis_kelamin'] === 'L') {
                $wargaJK['L'] = (int) $r['total'];
            } elseif ($r['jenis_kelamin'] === 'P') {
                $wargaJK['P'] = (int) $r['total'];
            }
        }

        $domB = $db->table('warga w')
            ->select('w.domisili, COUNT(*) AS total')
            ->join('keluarga k', 'k.id = w.keluarga_id')
            ->join('rt', 'rt.id = k.rt_id')
            ->join('rw', 'rw.id = rt.rw_id')
            ->join('kampung kp', 'kp.id = rw.kampung_id');
        $applyWilayah($domB);
        $domRows = $domB->groupBy('w.domisili')->get()->getResultArray();
        $wargaDomisili = ['tetap' => 0, 'sementara' => 0];
        foreach ($domRows as $r) {
            $k = strtolower((string) $r['domisili']);
            if (array_key_exists($k, $wargaDomisili)) {
                $wargaDomisili[$k] = (int) $r['total'];
            }
        }

        // Sebaran Warga adaptif per tingkat wilayah sesuai hak akses
        $sebaranTitle = 'Sebaran Warga per Kampung';
        $sebaranSub   = 'Perbandingan jumlah Laki-laki dan Perempuan';
        $sebaranType  = 'kampung';
        $wargaSebaran = [];

        if ($role === 'admin_kelurahan') {
            $sbB = $db->table('warga w')
                ->select("kp.id, kp.nama AS label, SUM(CASE WHEN w.jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS laki, SUM(CASE WHEN w.jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS perempuan, COUNT(*) AS total", false)
                ->join('keluarga k', 'k.id = w.keluarga_id')
                ->join('rt', 'rt.id = k.rt_id')
                ->join('rw', 'rw.id = rt.rw_id')
                ->join('kampung kp', 'kp.id = rw.kampung_id')
                ->groupBy('kp.id, kp.nama')
                ->orderBy('kp.nama', 'ASC');
            $wargaSebaran = $sbB->get()->getResultArray();
        } elseif ($role === 'admin_kampung') {
            $sebaranTitle = 'Sebaran Warga per RW';
            $sebaranSub   = 'Perbandingan Laki-laki dan Perempuan di wilayah kampung Anda';
            $sebaranType  = 'rw';
            $sbB = $db->table('warga w')
                ->select("rw.id, CONCAT('RW ', LPAD(rw.nomor, 3, '0')) AS label, SUM(CASE WHEN w.jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS laki, SUM(CASE WHEN w.jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS perempuan, COUNT(*) AS total", false)
                ->join('keluarga k', 'k.id = w.keluarga_id')
                ->join('rt', 'rt.id = k.rt_id')
                ->join('rw', 'rw.id = rt.rw_id')
                ->join('kampung kp', 'kp.id = rw.kampung_id')
                ->where('kp.id', session()->get('kampung_id'))
                ->groupBy('rw.id, rw.nomor')
                ->orderBy('rw.nomor', 'ASC');
            $wargaSebaran = $sbB->get()->getResultArray();
        } elseif ($role === 'admin_rw') {
            $sebaranTitle = 'Sebaran Warga per RT';
            $sebaranSub   = 'Perbandingan Laki-laki dan Perempuan di wilayah RW Anda';
            $sebaranType  = 'rt';
            $sbB = $db->table('warga w')
                ->select("rt.id, CONCAT('RT ', LPAD(rt.nomor, 3, '0')) AS label, SUM(CASE WHEN w.jenis_kelamin = 'L' THEN 1 ELSE 0 END) AS laki, SUM(CASE WHEN w.jenis_kelamin = 'P' THEN 1 ELSE 0 END) AS perempuan, COUNT(*) AS total", false)
                ->join('keluarga k', 'k.id = w.keluarga_id')
                ->join('rt', 'rt.id = k.rt_id')
                ->join('rw', 'rw.id = rt.rw_id')
                ->where('rw.id', session()->get('rw_id'))
                ->groupBy('rt.id, rt.nomor')
                ->orderBy('rt.nomor', 'ASC');
            $wargaSebaran = $sbB->get()->getResultArray();
        }

        // Statistik Program Kerja (urut rapi)
        $totalMenunggu = 0;
        $totalProgram  = 0;
        $totalAnggaran = 0.0;
        $programStatus = [];
        if (in_array($role, ['admin_kelurahan', 'admin_kampung'], true)) {
            $ps = $db->table('program_kerja')->select("COALESCE(status, 'menunggu_realisasi') AS status, COUNT(*) AS total, SUM(anggaran) AS anggaran", false);
            if ($role === 'admin_kampung') {
                $ps->where('kampung_id', session()->get('kampung_id'));
            }
            $rawProg = $ps->groupBy('status')->get()->getResultArray();
            $progMap = [];
            foreach ($rawProg as $pr) {
                $progMap[$pr['status']] = $pr;
                $totalProgram  += (int) $pr['total'];
                $totalAnggaran += (float) ($pr['anggaran'] ?? 0);
                if ($pr['status'] === 'menunggu_realisasi') {
                    $totalMenunggu = (int) $pr['total'];
                }
            }
            foreach (['menunggu_realisasi', 'terlaksana', 'tidak_terlaksana', 'dibatalkan'] as $st) {
                if (isset($progMap[$st]) && (int) $progMap[$st]['total'] > 0) {
                    $programStatus[] = $progMap[$st];
                }
            }
        }

        // Statistik Kondisi Sarana Umum
        $totalSarana      = 0;
        $totalSaranaRusak = 0;
        $saranaKondisi    = ['baik' => 0, 'rusak_ringan' => 0, 'rusak_berat' => 0];
        if (in_array($role, ['admin_kelurahan', 'admin_kampung'], true)) {
            $sr = $db->table('sarana_umum')->select('kondisi, COUNT(*) AS total');
            if ($role === 'admin_kampung') {
                $sr->where('kampung_id', session()->get('kampung_id'));
            }
            foreach ($sr->groupBy('kondisi')->get()->getResultArray() as $r) {
                $k = strtolower((string) $r['kondisi']);
                if (array_key_exists($k, $saranaKondisi)) {
                    $saranaKondisi[$k] = (int) $r['total'];
                }
            }
            $totalSarana      = array_sum($saranaKondisi);
            $totalSaranaRusak = $saranaKondisi['rusak_ringan'] + $saranaKondisi['rusak_berat'];
        }

        // Statistik Musrenbang (selalu tampilkan 4 status berurutan agar rapi & simetris)
        $musrenbangStatus = [];
        $totalMusrenbang  = 0;
        if (in_array($role, ['admin_kelurahan', 'admin_kampung', 'admin_rw'], true)) {
            $ms = $db->table('musrenbang m')
                ->select('m.status, COUNT(*) AS total, SUM(m.perkiraan_biaya) AS biaya', false)
                ->join('rw', 'rw.id = m.rw_id');
            if ($role === 'admin_kampung') {
                $ms->where('rw.kampung_id', session()->get('kampung_id'));
            } elseif ($role === 'admin_rw') {
                $ms->where('m.rw_id', session()->get('rw_id'));
            }
            $rawMus = $ms->groupBy('m.status')->get()->getResultArray();
            $musMap = [];
            foreach ($rawMus as $m) {
                $k = strtolower((string) $m['status']);
                $musMap[$k] = $m;
                $totalMusrenbang += (int) $m['total'];
            }
            foreach (['diajukan', 'diverifikasi', 'diteruskan', 'ditolak'] as $st) {
                $musrenbangStatus[] = $musMap[$st] ?? ['status' => $st, 'total' => 0, 'biaya' => 0];
            }
        }

        // Aset & Audit Log (Admin Kelurahan)
        $asetSumber     = [];
        $totalNilaiAset = 0.0;
        $recentLogs     = [];
        if ($role === 'admin_kelurahan') {
            $asetSumber = $db->table('aset')
                ->select('sumber, COUNT(*) AS total, SUM(nilai_perolehan) AS nilai', false)
                ->groupBy('sumber')->get()->getResultArray();
            foreach ($asetSumber as $a) {
                $totalNilaiAset += (float) ($a['nilai'] ?? 0);
            }
            $recentLogs = $db->table('audit_logs al')
                ->select('al.*, u.name AS user_name')
                ->join('users u', 'u.id = al.user_id', 'left')
                ->orderBy('al.id', 'DESC')->limit(5)->get()->getResultArray();
        }

        return view('dashboard/index', [
            'title'            => 'Dashboard',
            'totalKK'          => $totalKK,
            'totalWarga'       => $totalWarga,
            'totalWargaAktif'  => $totalWargaAktif,
            'wargaStatus'      => $wargaStatus,
            'wargaJK'          => $wargaJK,
            'wargaDomisili'    => $wargaDomisili,
            'wargaSebaran'     => $wargaSebaran,
            'sebaranTitle'     => $sebaranTitle,
            'sebaranSub'       => $sebaranSub,
            'sebaranType'      => $sebaranType,
            'totalProgram'     => $totalProgram,
            'totalAnggaran'    => $totalAnggaran,
            'totalMenunggu'    => $totalMenunggu,
            'programStatus'    => $programStatus,
            'totalSarana'      => $totalSarana,
            'totalSaranaRusak' => $totalSaranaRusak,
            'saranaKondisi'    => $saranaKondisi,
            'musrenbangStatus' => $musrenbangStatus,
            'totalMusrenbang'  => $totalMusrenbang,
            'asetSumber'       => $asetSumber,
            'totalNilaiAset'   => $totalNilaiAset,
            'recentLogs'       => $recentLogs,
        ]);
    }
}
