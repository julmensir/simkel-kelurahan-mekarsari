<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($judul) ?></title>
  <style id="page-style">
    @page {
      size: A4 portrait;
      margin: 12mm 14mm 14mm;
      @top-left { content: ""; }
      @top-center { content: ""; }
      @top-right { content: ""; }
      @bottom-left {
        content: "SIMKEL · Kelurahan Mekarsari";
        font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        font-size: 8.5px;
        color: #64748b;
      }
      @bottom-center { content: ""; }
      @bottom-right {
        content: "Halaman " counter(page) " dari " counter(pages);
        font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
        font-size: 8.5px;
        color: #64748b;
      }
    }
  </style>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
      color: #1e293b;
      background: #e2e8f0;
      margin: 0;
      padding: 0 0 40px;
      font-size: 11px;
      line-height: 1.45;
    }

    /* Toolbar Atas (hilang saat cetak) */
    .toolbar {
      position: sticky;
      top: 0;
      z-index: 50;
      background: #1f2937;
      color: #f8fafc;
      padding: 10px 20px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.18);
      flex-wrap: wrap;
    }
    .toolbar-left, .toolbar-right { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .toolbar-title { font-size: 13px; font-weight: 700; margin-left: 6px; }
    .toolbar-hint { font-size: 11px; color: #94a3b8; margin-right: 4px; }
    .tbtn {
      border: 1px solid #475569;
      background: #334155;
      color: #f8fafc;
      padding: 7px 13px;
      border-radius: 8px;
      font-size: 11.5px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .tbtn:hover { background: #475569; }
    .tbtn-primary { background: #0f766e; border-color: #0f766e; }
    .tbtn-primary:hover { background: #0d9488; }
    .tbtn-active { background: #0f766e; border-color: #14b8a6; }

    /* Lembar Kertas A4 */
    .sheet {
      background: #ffffff;
      max-width: 980px;
      margin: 22px auto;
      padding: 28px 34px 36px;
      border-radius: 10px;
      box-shadow: 0 6px 24px rgba(15, 23, 42, 0.12);
    }
    .page-break {
      page-break-before: always;
      break-before: page;
    }

    /* Kop Surat Resmi (3 kolom simetris agar teks benar-benar di tengah) */
    .kop {
      display: grid;
      grid-template-columns: 68px 1fr 68px;
      align-items: center;
      gap: 12px;
      padding-bottom: 12px;
      border-bottom: 3px double #0f172a;
      margin-bottom: 16px;
    }
    .kop-logo {
      width: 64px;
      height: 64px;
      object-fit: contain;
      display: block;
    }
    .kop-text { text-align: center; }
    .kop-spacer { width: 68px; }
    .kop-gov {
      font-size: 11.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.7px;
      color: #334155;
      margin: 0;
    }
    .kop-kel {
      font-size: 20px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 1.1px;
      color: #0f172a;
      margin: 2px 0;
    }
    .kop-addr { font-size: 10px; color: #475569; margin: 0; }

    /* Judul Bagian Laporan */
    .doc-title { text-align: center; margin: 14px 0 14px; }
    .doc-title h1 {
      font-size: 14.5px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      margin: 0;
      color: #0f172a;
    }
    .doc-title .accent { width: 64px; height: 3px; background: #0f766e; margin: 6px auto 0; border-radius: 2px; }

    /* Metadata Dokumen */
    .meta-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 10px;
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      padding: 9px 12px;
      margin-bottom: 14px;
      font-size: 10.5px;
      align-items: start;
    }
    .meta-item span {
      display: block;
      color: #64748b;
      font-size: 9px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      margin-bottom: 2px;
    }
    .meta-item strong { color: #0f172a; font-weight: 700; display: block; line-height: 1.3; }
    .meta-item small { display: block; color: #64748b; font-size: 9px; margin-top: 1px; }

    /* Kartu Ringkasan KPI */
    .kpi-row {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(135px, 1fr));
      gap: 8px;
      margin-bottom: 14px;
    }
    .kpi-card {
      border: 1px solid #cbd5e1;
      border-left: 4px solid #0f766e;
      border-radius: 6px;
      padding: 8px 10px;
      background: #ffffff;
    }
    .kpi-card .k-label { font-size: 9.5px; text-transform: uppercase; color: #64748b; letter-spacing: 0.3px; }
    .kpi-card .k-val { font-size: 14px; font-weight: 800; color: #0f172a; margin-top: 2px; }

    /* Ringkasan Eksekutif (3x2 simetris) */
    .exec-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      margin: 14px 0 10px;
    }
    .exec-card {
      border: 1px solid #cbd5e1;
      border-top: 3px solid #0f766e;
      border-radius: 8px;
      padding: 12px 14px;
      background: #f8fafc;
    }
    .exec-card-total {
      background: #f0fdfa;
      border-color: #99f6e4;
      border-top-color: #0d9488;
    }
    .exec-card .e-title { font-size: 10.5px; font-weight: 700; color: #0f766e; text-transform: uppercase; margin: 0 0 6px; }
    .exec-card .e-num { font-size: 20px; font-weight: 800; color: #0f172a; margin: 0; }
    .exec-card .e-sub { font-size: 10px; color: #475569; margin: 4px 0 0; }

    /* Tabel Laporan */
    table { width: 100%; border-collapse: collapse; margin-top: 6px; font-size: 10.5px; }
    thead { display: table-header-group; }
    tr { break-inside: avoid; page-break-inside: avoid; }
    th {
      background: #0f766e;
      color: #ffffff;
      border: 1px solid #0d625b;
      padding: 7px 8px;
      font-size: 9.5px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.3px;
      text-align: left;
    }
    td {
      border: 1px solid #cbd5e1;
      padding: 6px 8px;
      vertical-align: top;
      color: #1e293b;
    }
    tbody tr:nth-child(even) { background: #f8fafc; }
    tfoot td {
      background: #f1f5f9;
      font-weight: 800;
      border-top: 2px solid #0f766e;
      color: #0f172a;
    }
    .num { text-align: right; white-space: nowrap; }
    .ctr { text-align: center; }
    .mono { font-family: 'Consolas', 'Courier New', monospace; font-size: 10px; }

    /* Status Badge */
    .badge {
      display: inline-block;
      padding: 2px 7px;
      border-radius: 999px;
      font-size: 9.5px;
      font-weight: 700;
      text-transform: capitalize;
      white-space: nowrap;
      border: 1px solid transparent;
    }
    .b-ok    { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
    .b-warn  { background: #fef3c7; color: #92400e; border-color: #fde68a; }
    .b-err   { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
    .b-info  { background: #e0f2fe; color: #075985; border-color: #bae6fd; }
    .b-violet { background: #ede9fe; color: #5b21b6; border-color: #ddd6fe; }
    .b-teal  { background: #ccfbf1; color: #115e59; border-color: #99f6e4; }
    .b-slate { background: #f1f5f9; color: #475569; border-color: #e2e8f0; }

    /* Blok Tanda Tangan */
    .sign-wrap {
      display: flex;
      justify-content: flex-end;
      margin-top: 26px;
      break-inside: avoid;
      page-break-inside: avoid;
    }
    .sign-box {
      width: 245px;
      text-align: center;
      font-size: 11px;
    }
    .sign-box p { margin: 2px 0; }
    .sign-space { height: 58px; }
    .sign-name { font-weight: 800; text-decoration: underline; color: #0f172a; }

    .empty-row { text-align: center; color: #64748b; padding: 18px; font-style: italic; }

    @media print {
      body { background: #ffffff; padding: 0; }
      .no-print { display: none !important; }
      .sheet {
        max-width: none;
        margin: 0;
        padding: 0;
        border-radius: 0;
        box-shadow: none;
      }
      th, .badge, .kpi-card, .meta-grid, .exec-card, tbody tr:nth-child(even), tfoot td {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }
    }
  </style>
</head>
<body>
<?php
  $kel = $meta['kelurahan'];
  $badgeClass = static function (string $val): string {
      $v = strtolower(trim($val));
      return match (true) {
          in_array($v, ['aktif', 'terlaksana', 'baik', 'diteruskan'], true) => 'b-ok',
          in_array($v, ['dibeli'], true) => 'b-teal',
          in_array($v, ['diajukan', 'hibah'], true) => 'b-info',
          in_array($v, ['menunggu', 'diverifikasi', 'rusak_ringan', 'sementara', 'pindah', 'swadaya'], true) => 'b-warn',
          in_array($v, ['dibatalkan', 'lainnya'], true) => 'b-violet',
          in_array($v, ['tidak_terlaksana', 'rusak_berat', 'ditolak', 'meninggal'], true) => 'b-err',
          default => 'b-slate',
      };
  };

  $renderKop = static function () use ($kel): void {
      ?>
      <header class="kop">
        <img src="<?= base_url('assets/logo.png?v=3') ?>" alt="Logo SIMKEL" class="kop-logo" onerror="this.style.visibility='hidden'">
        <div class="kop-text">
          <p class="kop-gov">Pemerintah <?= esc($kel['kecamatan']) ?></p>
          <p class="kop-kel"><?= esc($kel['nama']) ?></p>
          <p class="kop-addr"><?= esc($kel['alamat']) ?> · Kode Wilayah <?= esc($kel['kode']) ?> · SIMKEL</p>
        </div>
        <div class="kop-spacer" aria-hidden="true"></div>
      </header>
      <?php
  };

  $renderSection = static function (array $sec, int $numPrefix = 0) use ($badgeClass, $meta): void {
      $sJenis = $sec['jenis'];
      $sJudul = $sec['judul'];
      $sRows  = $sec['rows'];
      $total  = count($sRows);
      ?>
      <div class="doc-title">
        <h1><?= $numPrefix > 0 ? $numPrefix . '. ' : '' ?><?= esc($sJudul) ?></h1>
        <div class="accent"></div>
      </div>

      <div class="meta-grid">
        <div class="meta-item"><span>Periode Laporan</span><strong><?= esc($meta['periode_label']) ?></strong></div>
        <div class="meta-item"><span>Cakupan Wilayah</span><strong><?= esc($meta['cakupan']) ?></strong></div>
        <div class="meta-item"><span>Total Data</span><strong><?= $total ?> baris</strong></div>
        <div class="meta-item"><span>Tanggal Cetak</span><strong><?= esc($meta['dicetak_pada']) ?></strong></div>
      </div>
      <?php if (! empty($sec['note'])): ?>
        <p style="font-size:10px; color:#64748b; margin:-6px 0 10px;"><em>Catatan: <?= esc($sec['note']) ?>.</em></p>
      <?php endif; ?>

      <?php if ($sJenis === 'warga'):
        $l = 0; $p = 0; $aktif = 0; $tetap = 0;
        foreach ($sRows as $r) {
            if ($r['jenis_kelamin'] === 'L') $l++; else $p++;
            if ($r['status'] === 'aktif') $aktif++;
            if ($r['domisili'] === 'tetap') $tetap++;
        }
      ?>
        <div class="kpi-row">
          <div class="kpi-card"><div class="k-label">Total Warga</div><div class="k-val"><?= $total ?></div></div>
          <div class="kpi-card"><div class="k-label">Laki-laki</div><div class="k-val"><?= $l ?></div></div>
          <div class="kpi-card"><div class="k-label">Perempuan</div><div class="k-val"><?= $p ?></div></div>
          <div class="kpi-card"><div class="k-label">Status Aktif</div><div class="k-val"><?= $aktif ?></div></div>
          <div class="kpi-card"><div class="k-label">Domisili Tetap</div><div class="k-val"><?= $tetap ?></div></div>
        </div>
        <table>
          <thead>
            <tr><th class="ctr" style="width:36px">No</th><th>NIK (Tersamar)</th><th>Nama Lengkap</th><th>Jenis Kelamin</th><th>Wilayah</th><th>Pekerjaan</th><th class="ctr">Domisili</th><th class="ctr">Status</th></tr>
          </thead>
          <tbody>
            <?php if (empty($sRows)): ?>
              <tr><td colspan="8" class="empty-row">Tidak ada data warga.</td></tr>
            <?php endif; ?>
            <?php foreach ($sRows as $i => $r): ?>
              <tr>
                <td class="ctr"><?= $i + 1 ?></td>
                <td class="mono"><?= esc(mask_nik($r['nik'])) ?></td>
                <td><strong><?= esc($r['nama']) ?></strong></td>
                <td><?= $r['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                <td><?= esc($r['kampung_nama']) ?> · RT <?= esc($r['rt_nomor']) ?>/RW <?= esc($r['rw_nomor']) ?></td>
                <td><?= esc($r['pekerjaan'] ?: '-') ?></td>
                <td class="ctr" style="text-transform:capitalize"><?= esc($r['domisili']) ?></td>
                <td class="ctr"><span class="badge <?= $badgeClass($r['status']) ?>"><?= esc($r['status']) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

      <?php elseif ($sJenis === 'program'):
        $sumAng = 0.0; $selesai = 0; $tunggu = 0;
        foreach ($sRows as $r) {
            $sumAng += (float) $r['anggaran'];
            if ($r['status'] === 'terlaksana') $selesai++;
            if (empty($r['status'])) $tunggu++;
        }
      ?>
        <div class="kpi-row">
          <div class="kpi-card"><div class="k-label">Total Program</div><div class="k-val"><?= $total ?></div></div>
          <div class="kpi-card"><div class="k-label">Terlaksana</div><div class="k-val"><?= $selesai ?></div></div>
          <div class="kpi-card"><div class="k-label">Menunggu</div><div class="k-val"><?= $tunggu ?></div></div>
          <div class="kpi-card"><div class="k-label">Total Anggaran</div><div class="k-val">Rp <?= number_format($sumAng, 0, ',', '.') ?></div></div>
        </div>
        <table>
          <thead>
            <tr><th class="ctr" style="width:36px">No</th><th class="ctr" style="width:52px">Tahun</th><th>Program Kerja</th><th>Unit</th><th>Jadwal</th><th class="num">Anggaran</th><th class="ctr">Status</th><th>Catatan</th></tr>
          </thead>
          <tbody>
            <?php if (empty($sRows)): ?>
              <tr><td colspan="8" class="empty-row">Tidak ada data program kerja.</td></tr>
            <?php endif; ?>
            <?php foreach ($sRows as $i => $r):
              $stLabel = $r['status'] ? str_replace('_', ' ', $r['status']) : 'menunggu';
            ?>
              <tr>
                <td class="ctr"><?= $i + 1 ?></td>
                <td class="ctr"><?= esc($r['tahun']) ?></td>
                <td><strong><?= esc($r['judul']) ?></strong></td>
                <td><?= esc($r['kampung_nama'] ?? 'Kelurahan') ?></td>
                <td style="white-space:nowrap"><?= esc($r['tanggal_mulai']) ?> s/d <?= esc($r['tanggal_selesai']) ?></td>
                <td class="num">Rp <?= number_format((float) $r['anggaran'], 0, ',', '.') ?></td>
                <td class="ctr"><span class="badge <?= $badgeClass($r['status'] ?: 'menunggu') ?>"><?= esc($stLabel) ?></span></td>
                <td><?= esc($r['alasan_status'] ?: '-') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <?php if (! empty($sRows)): ?>
            <tfoot>
              <tr><td colspan="5" class="num">TOTAL ANGGARAN</td><td class="num">Rp <?= number_format($sumAng, 0, ',', '.') ?></td><td colspan="2"></td></tr>
            </tfoot>
          <?php endif; ?>
        </table>

      <?php elseif ($sJenis === 'musrenbang'):
        $sumBiaya = 0.0; $diteruskan = 0; $ditolak = 0;
        foreach ($sRows as $r) {
            $sumBiaya += (float) ($r['perkiraan_biaya'] ?? 0);
            if (($r['status'] ?? '') === 'diteruskan') $diteruskan++;
            if (($r['status'] ?? '') === 'ditolak') $ditolak++;
        }
      ?>
        <div class="kpi-row">
          <div class="kpi-card"><div class="k-label">Total Usulan</div><div class="k-val"><?= $total ?></div></div>
          <div class="kpi-card"><div class="k-label">Diteruskan</div><div class="k-val"><?= $diteruskan ?></div></div>
          <div class="kpi-card"><div class="k-label">Ditolak</div><div class="k-val"><?= $ditolak ?></div></div>
          <div class="kpi-card"><div class="k-label">Total Estimasi Biaya</div><div class="k-val">Rp <?= number_format($sumBiaya, 0, ',', '.') ?></div></div>
        </div>
        <table>
          <thead>
            <tr><th class="ctr" style="width:36px">No</th><th class="ctr" style="width:52px">Tahun</th><th>Kampung / RW</th><th>Usulan Kegiatan</th><th class="ctr">Volume</th><th class="num">Perkiraan Biaya</th><th class="ctr">Status</th><th>Catatan</th></tr>
          </thead>
          <tbody>
            <?php if (empty($sRows)): ?>
              <tr><td colspan="8" class="empty-row">Tidak ada data usulan musrenbang.</td></tr>
            <?php endif; ?>
            <?php foreach ($sRows as $i => $r): ?>
              <tr>
                <td class="ctr"><?= $i + 1 ?></td>
                <td class="ctr"><?= esc($r['tahun']) ?></td>
                <td><?= esc($r['kampung_nama']) ?> / RW <?= esc($r['rw_nomor']) ?></td>
                <td><strong><?= esc($r['judul'] ?? ($r['usulan'] ?? '-')) ?></strong></td>
                <td class="ctr" style="white-space:nowrap"><?= esc($r['volume'] ?? '-') ?> <?= esc($r['satuan'] ?? '') ?></td>
                <td class="num">Rp <?= number_format((float) ($r['perkiraan_biaya'] ?? 0), 0, ',', '.') ?></td>
                <td class="ctr"><span class="badge <?= $badgeClass($r['status'] ?? '') ?>"><?= esc($r['status'] ?? '-') ?></span></td>
                <td><?= esc($r['catatan'] ?: '-') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <?php if (! empty($sRows)): ?>
            <tfoot>
              <tr><td colspan="5" class="num">TOTAL ESTIMASI BIAYA</td><td class="num">Rp <?= number_format($sumBiaya, 0, ',', '.') ?></td><td colspan="2"></td></tr>
            </tfoot>
          <?php endif; ?>
        </table>

      <?php elseif ($sJenis === 'aset'):
        $sumNilai = 0.0; $sumUnit = 0; $baik = 0;
        foreach ($sRows as $r) {
            $sumNilai += (float) $r['nilai_perolehan'];
            $sumUnit  += (int) $r['jumlah'];
            if ($r['kondisi'] === 'baik') $baik++;
        }
      ?>
        <div class="kpi-row">
          <div class="kpi-card"><div class="k-label">Jenis Aset</div><div class="k-val"><?= $total ?></div></div>
          <div class="kpi-card"><div class="k-label">Total Unit</div><div class="k-val"><?= $sumUnit ?></div></div>
          <div class="kpi-card"><div class="k-label">Kondisi Baik</div><div class="k-val"><?= $baik ?></div></div>
          <div class="kpi-card"><div class="k-label">Total Nilai Aset</div><div class="k-val">Rp <?= number_format($sumNilai, 0, ',', '.') ?></div></div>
        </div>
        <table>
          <thead>
            <tr><th class="ctr" style="width:36px">No</th><th style="width:74px">Kode</th><th>Nama Aset</th><th>Kategori</th><th class="ctr">Sumber</th><th class="ctr">Qty</th><th class="num">Nilai Perolehan</th><th class="ctr">Kondisi</th></tr>
          </thead>
          <tbody>
            <?php if (empty($sRows)): ?>
              <tr><td colspan="8" class="empty-row">Tidak ada data aset.</td></tr>
            <?php endif; ?>
            <?php foreach ($sRows as $i => $r): ?>
              <tr>
                <td class="ctr"><?= $i + 1 ?></td>
                <td class="mono"><?= esc($r['kode_aset']) ?></td>
                <td><strong><?= esc($r['nama']) ?></strong></td>
                <td><?= esc($r['kategori']) ?></td>
                <td class="ctr"><span class="badge <?= $badgeClass($r['sumber']) ?>"><?= esc($r['sumber']) ?></span></td>
                <td class="ctr"><?= (int) $r['jumlah'] ?></td>
                <td class="num">Rp <?= number_format((float) $r['nilai_perolehan'], 0, ',', '.') ?></td>
                <td class="ctr"><span class="badge <?= $badgeClass($r['kondisi']) ?>"><?= esc(str_replace('_', ' ', $r['kondisi'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <?php if (! empty($sRows)): ?>
            <tfoot>
              <tr><td colspan="5" class="num">TOTAL</td><td class="ctr"><?= $sumUnit ?></td><td class="num">Rp <?= number_format($sumNilai, 0, ',', '.') ?></td><td></td></tr>
            </tfoot>
          <?php endif; ?>
        </table>

      <?php elseif ($sJenis === 'sarana'):
        $sBaik = 0; $sRusak = 0;
        foreach ($sRows as $r) {
            if ($r['kondisi'] === 'baik') $sBaik++; else $sRusak++;
        }
      ?>
        <div class="kpi-row">
          <div class="kpi-card"><div class="k-label">Total Sarana</div><div class="k-val"><?= $total ?></div></div>
          <div class="kpi-card"><div class="k-label">Kondisi Baik</div><div class="k-val"><?= $sBaik ?></div></div>
          <div class="kpi-card"><div class="k-label">Perlu Perbaikan</div><div class="k-val"><?= $sRusak ?></div></div>
        </div>
        <table>
          <thead>
            <tr><th class="ctr" style="width:36px">No</th><th>Nama Sarana</th><th>Jenis</th><th>Kampung</th><th>Lokasi</th><th class="ctr">Kondisi</th><th>Keterangan</th></tr>
          </thead>
          <tbody>
            <?php if (empty($sRows)): ?>
              <tr><td colspan="7" class="empty-row">Tidak ada data sarana umum.</td></tr>
            <?php endif; ?>
            <?php foreach ($sRows as $i => $r): ?>
              <tr>
                <td class="ctr"><?= $i + 1 ?></td>
                <td><strong><?= esc($r['nama']) ?></strong></td>
                <td><?= esc($r['jenis']) ?></td>
                <td><?= esc($r['kampung_nama']) ?></td>
                <td><?= esc($r['lokasi']) ?></td>
                <td class="ctr"><span class="badge <?= $badgeClass($r['kondisi']) ?>"><?= esc(str_replace('_', ' ', $r['kondisi'])) ?></span></td>
                <td><?= esc($r['keterangan'] ?: '-') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif;
  };
?>

  <!-- Toolbar Pratinjau Cetak -->
  <div class="toolbar no-print">
    <div class="toolbar-left">
      <a href="<?= site_url('laporan') ?>" class="tbtn">← Kembali</a>
      <span class="toolbar-title"><?= esc($judul) ?></span>
    </div>
    <div class="toolbar-right">
      <span class="toolbar-hint">Tips: matikan "Headers and footers" bila browser lama masih menampilkannya</span>
      <button type="button" id="btn-port" class="tbtn tbtn-active" onclick="setOrient('portrait')">A4 Portrait</button>
      <button type="button" id="btn-land" class="tbtn" onclick="setOrient('landscape')">A4 Landscape</button>
      <button type="button" class="tbtn tbtn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
  </div>

  <?php if ($jenis === 'semua'):
    $grandTotal = 0;
    foreach ($sections as $s) {
        $grandTotal += count($s['rows']);
    }
  ?>
    <!-- HALAMAN 1: RINGKASAN EKSEKUTIF LAPORAN TERPADU -->
    <div class="sheet">
      <?php $renderKop(); ?>
      <div class="doc-title">
        <h1>Laporan Terpadu — Ringkasan Eksekutif</h1>
        <div class="accent"></div>
      </div>

      <div class="meta-grid">
        <div class="meta-item"><span>Periode Laporan</span><strong><?= esc($meta['periode_label']) ?></strong></div>
        <div class="meta-item"><span>Cakupan Wilayah</span><strong><?= esc($meta['cakupan']) ?></strong></div>
        <div class="meta-item"><span>Jumlah Lampiran</span><strong><?= count($sections) ?> Laporan</strong></div>
        <div class="meta-item">
          <span>Dicetak Oleh</span>
          <strong><?= esc($meta['pencetak']) ?></strong>
          <small><?= esc($meta['dicetak_pada']) ?></small>
        </div>
      </div>

      <div class="exec-grid">
        <?php foreach ($sections as $idx => $sec):
          $subText = 'Tercatat di sistem SIMKEL';
          if ($sec['jenis'] === 'program') {
              $tot = array_sum(array_map(static fn ($x) => (float) $x['anggaran'], $sec['rows']));
              $subText = 'Anggaran: Rp ' . number_format($tot, 0, ',', '.');
          } elseif ($sec['jenis'] === 'musrenbang') {
              $tot = array_sum(array_map(static fn ($x) => (float) ($x['perkiraan_biaya'] ?? 0), $sec['rows']));
              $subText = 'Estimasi: Rp ' . number_format($tot, 0, ',', '.');
          } elseif ($sec['jenis'] === 'aset') {
              $tot = array_sum(array_map(static fn ($x) => (float) $x['nilai_perolehan'], $sec['rows']));
              $subText = 'Nilai: Rp ' . number_format($tot, 0, ',', '.');
          } elseif ($sec['jenis'] === 'warga') {
              $aktif = count(array_filter($sec['rows'], static fn ($x) => $x['status'] === 'aktif'));
              $subText = $aktif . ' berstatus aktif';
          } elseif ($sec['jenis'] === 'sarana') {
              $baik = count(array_filter($sec['rows'], static fn ($x) => $x['kondisi'] === 'baik'));
              $subText = $baik . ' kondisi baik';
          }
        ?>
          <div class="exec-card">
            <p class="e-title"><?= ($idx + 1) ?>. <?= esc($sec['judul']) ?></p>
            <p class="e-num"><?= count($sec['rows']) ?> data</p>
            <p class="e-sub"><?= esc($subText) ?></p>
          </div>
        <?php endforeach; ?>
        <?php if (count($sections) % 3 === 2): ?>
          <div class="exec-card exec-card-total">
            <p class="e-title">Total Keseluruhan</p>
            <p class="e-num"><?= $grandTotal ?> data</p>
            <p class="e-sub">Gabungan dari <?= count($sections) ?> lampiran resmi</p>
          </div>
        <?php endif; ?>
      </div>

      <p style="font-size:10.5px; color:#475569; margin-top:16px; line-height:1.55;">
        Dokumen ini menghimpun seluruh rekapitulasi data resmi yang dapat diakses oleh peran akun Anda dalam Sistem Informasi Manajemen Kelurahan (SIMKEL) <?= esc($kel['nama']) ?>. Nomor Induk Kependudukan (NIK) ditampilkan secara tersamar untuk menjaga privasi data warga.
      </p>

      <div class="sign-wrap">
        <div class="sign-box">
          <p><?= esc($kel['nama']) ?>, <?= esc($meta['tanggal_surat']) ?></p>
          <p>Mengetahui,</p>
          <p><strong><?= esc($meta['lurah_jabatan']) ?> <?= esc($kel['nama']) ?></strong></p>
          <div class="sign-space"></div>
          <p class="sign-name"><?= esc($meta['lurah_nama']) ?></p>
        </div>
      </div>
    </div>

    <!-- HALAMAN 2..N: MASING-MASING LAMPIRAN LAPORAN -->
    <?php foreach ($sections as $idx => $sec): ?>
      <div class="sheet page-break">
        <?php $renderKop(); ?>
        <?php $renderSection($sec, $idx + 1); ?>
        <?php if ($idx === count($sections) - 1): ?>
          <div class="sign-wrap">
            <div class="sign-box">
              <p><?= esc($kel['nama']) ?>, <?= esc($meta['tanggal_surat']) ?></p>
              <p><strong><?= esc($meta['lurah_jabatan']) ?> <?= esc($kel['nama']) ?></strong></p>
              <div class="sign-space"></div>
              <p class="sign-name"><?= esc($meta['lurah_nama']) ?></p>
            </div>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>

  <?php else: ?>
    <!-- CETAK 1 LAPORAN SATUAN -->
    <div class="sheet">
      <?php $renderKop(); ?>
      <?php $renderSection($sections[0], 0); ?>
      <div class="sign-wrap">
        <div class="sign-box">
          <p><?= esc($kel['nama']) ?>, <?= esc($meta['tanggal_surat']) ?></p>
          <p>Mengetahui,</p>
          <p><strong><?= esc($meta['lurah_jabatan']) ?> <?= esc($kel['nama']) ?></strong></p>
          <div class="sign-space"></div>
          <p class="sign-name"><?= esc($meta['lurah_nama']) ?></p>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <script>
    function setOrient(mode) {
      document.getElementById('page-style').textContent =
        '@page {' +
        '  size: A4 ' + mode + ';' +
        '  margin: 12mm 14mm 14mm;' +
        '  @top-left { content: ""; }' +
        '  @top-center { content: ""; }' +
        '  @top-right { content: ""; }' +
        '  @bottom-left { content: "SIMKEL · Kelurahan Mekarsari"; font-family: "Segoe UI", Arial, Helvetica, sans-serif; font-size: 8.5px; color: #64748b; }' +
        '  @bottom-center { content: ""; }' +
        '  @bottom-right { content: "Halaman " counter(page) " dari " counter(pages); font-family: "Segoe UI", Arial, Helvetica, sans-serif; font-size: 8.5px; color: #64748b; }' +
        '}';
      document.getElementById('btn-port').classList.toggle('tbtn-active', mode === 'portrait');
      document.getElementById('btn-land').classList.toggle('tbtn-active', mode === 'landscape');
    }
  </script>
</body>
</html>