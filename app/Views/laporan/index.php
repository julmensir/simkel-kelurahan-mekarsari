<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
  $qParams = [];
  if (! empty($filter['tahun']))  $qParams['tahun']  = $filter['tahun'];
  if (! empty($filter['dari']))   $qParams['dari']   = $filter['dari'];
  if (! empty($filter['sampai'])) $qParams['sampai'] = $filter['sampai'];
  $qs = ! empty($qParams) ? '?' . http_build_query($qParams) : '';
  $hasFilter = ! empty($qParams);
  $totalSemua = array_sum($counts ?? []);
?>

<div class="space-y-5">
  <!-- Hero Banner: Pusat Laporan + Cetak Semua -->
  <div class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
    <div class="flex items-start gap-3.5">
      <div class="w-11 h-11 rounded-2xl bg-teal-600/15 text-teal-600 flex items-center justify-center shrink-0">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M7 3h7l5 5v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1z"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M14 3v5h5M9 13h6M9 17h4"/>
        </svg>
      </div>
      <div>
        <div class="flex items-center gap-2 flex-wrap">
          <h2 class="text-base font-bold text-slate-900">Pusat Laporan &amp; Ekspor Data</h2>
          <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-teal-600/15 text-teal-600 font-bold">
            <?= esc($filter['label']) ?>
          </span>
        </div>
        <p class="text-xs text-slate-500 mt-1">
          Format cetak sudah dilengkapi kop surat resmi, ringkasan KPI, dan tanda tangan Lurah. Total <strong><?= (int) $totalSemua ?></strong> baris siap dicetak.
        </p>
      </div>
    </div>

    <a href="<?= site_url('laporan/semua') . $qs ?>" target="_blank"
       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-sm transition shrink-0 cursor-pointer whitespace-nowrap">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v6H6v-6z"/>
      </svg>
      <span>Cetak Semua Laporan (PDF)</span>
    </a>
  </div>

  <!-- Bar Filter Periode & Rentang Tanggal -->
  <form method="get" action="<?= site_url('laporan') ?>"
        class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col lg:flex-row lg:items-end justify-between gap-3">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 flex-1">
      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Filter Tahun</label>
        <select name="tahun" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-900">
          <option value="">Semua Tahun</option>
          <?php foreach ($years as $y): ?>
            <option value="<?= $y ?>" <?= ((string) $filter['tahun'] === (string) $y) ? 'selected' : '' ?>>Tahun <?= $y ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Dari Tanggal (Opsional)</label>
        <input type="date" name="dari" value="<?= esc($filter['dari']) ?>"
               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-900">
      </div>
      <div>
        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1">Sampai Tanggal (Opsional)</label>
        <input type="date" name="sampai" value="<?= esc($filter['sampai']) ?>"
               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-900">
      </div>
    </div>
    <div class="flex items-center gap-2 shrink-0">
      <button type="submit"
              class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold cursor-pointer transition">
        Terapkan Filter
      </button>
      <?php if ($hasFilter): ?>
        <a href="<?= site_url('laporan') ?>"
           class="px-3.5 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
          Reset
        </a>
      <?php endif; ?>
    </div>
  </form>

  <!-- Grid Kartu Laporan -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <!-- Data Warga -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between gap-4 hover:border-teal-600/40 transition-colors">
      <div>
        <div class="flex items-start justify-between gap-2 mb-3">
          <div class="w-10 h-10 rounded-xl bg-teal-600/15 text-teal-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h4v-2a4 4 0 00-3-3.87M9 20H3v-2a4 4 0 014-4h2a4 4 0 014 4v2z"/><circle cx="9" cy="7" r="3.5"/></svg>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
            <?= (int) ($counts['warga'] ?? 0) ?> data
          </span>
        </div>
        <h3 class="font-bold text-sm text-slate-900">Rekap Data Warga</h3>
        <p class="text-xs text-slate-500 mt-1">Daftar kependudukan per Kampung, RW, dan RT (NIK tersamar).</p>
      </div>
      <div class="flex gap-2">
        <a href="<?= site_url('laporan/warga') . $qs ?>" target="_blank" class="flex-1 text-center rounded-xl bg-teal-600 text-white py-2 text-xs font-semibold hover:bg-teal-700 transition">Cetak / PDF</a>
        <a href="<?= site_url('laporan/warga/csv') . $qs ?>" class="flex-1 text-center rounded-xl border border-slate-200 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">Ekspor CSV</a>
      </div>
    </div>

    <?php if (in_array($role, ['admin_kelurahan', 'admin_kampung'], true)): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between gap-4 hover:border-teal-600/40 transition-colors">
      <div>
        <div class="flex items-start justify-between gap-2 mb-3">
          <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 13l2 2 4-4"/></svg>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
            <?= (int) ($counts['program'] ?? 0) ?> data
          </span>
        </div>
        <h3 class="font-bold text-sm text-slate-900">Rekap Program Kerja</h3>
        <p class="text-xs text-slate-500 mt-1">Jadwal, anggaran, status realisasi, dan catatan program kerja.</p>
      </div>
      <div class="flex gap-2">
        <a href="<?= site_url('laporan/program') . $qs ?>" target="_blank" class="flex-1 text-center rounded-xl bg-teal-600 text-white py-2 text-xs font-semibold hover:bg-teal-700 transition">Cetak / PDF</a>
        <a href="<?= site_url('laporan/program/csv') . $qs ?>" class="flex-1 text-center rounded-xl border border-slate-200 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">Ekspor CSV</a>
      </div>
    </div>
    <?php endif; ?>

    <?php if (in_array($role, ['admin_kelurahan', 'admin_kampung', 'admin_rw'], true)): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between gap-4 hover:border-teal-600/40 transition-colors">
      <div>
        <div class="flex items-start justify-between gap-2 mb-3">
          <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6l2.5-3H19a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v14z"/></svg>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
            <?= (int) ($counts['musrenbang'] ?? 0) ?> data
          </span>
        </div>
        <h3 class="font-bold text-sm text-slate-900">Rekap Musrenbang</h3>
        <p class="text-xs text-slate-500 mt-1">Daftar usulan pembangunan dari tingkat RW hingga keputusan akhir.</p>
      </div>
      <div class="flex gap-2">
        <a href="<?= site_url('laporan/musrenbang') . $qs ?>" target="_blank" class="flex-1 text-center rounded-xl bg-teal-600 text-white py-2 text-xs font-semibold hover:bg-teal-700 transition">Cetak / PDF</a>
        <a href="<?= site_url('laporan/musrenbang/csv') . $qs ?>" class="flex-1 text-center rounded-xl border border-slate-200 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">Ekspor CSV</a>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($role === 'admin_kelurahan'): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between gap-4 hover:border-teal-600/40 transition-colors">
      <div>
        <div class="flex items-start justify-between gap-2 mb-3">
          <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
            <?= (int) ($counts['aset'] ?? 0) ?> data
          </span>
        </div>
        <h3 class="font-bold text-sm text-slate-900">Rekap Aset Kelurahan</h3>
        <p class="text-xs text-slate-500 mt-1">Inventaris barang, sumber dana, nilai perolehan, dan kondisi.</p>
      </div>
      <div class="flex gap-2">
        <a href="<?= site_url('laporan/aset') . $qs ?>" target="_blank" class="flex-1 text-center rounded-xl bg-teal-600 text-white py-2 text-xs font-semibold hover:bg-teal-700 transition">Cetak / PDF</a>
        <a href="<?= site_url('laporan/aset/csv') . $qs ?>" class="flex-1 text-center rounded-xl border border-slate-200 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">Ekspor CSV</a>
      </div>
    </div>
    <?php endif; ?>

    <?php if (in_array($role, ['admin_kelurahan', 'admin_kampung'], true)): ?>
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between gap-4 hover:border-teal-600/40 transition-colors">
      <div>
        <div class="flex items-start justify-between gap-2 mb-3">
          <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-5h6v5"/></svg>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
            <?= (int) ($counts['sarana'] ?? 0) ?> data
          </span>
        </div>
        <h3 class="font-bold text-sm text-slate-900">Rekap Sarana Umum</h3>
        <p class="text-xs text-slate-500 mt-1">Kondisi fasilitas umum (posyandu, jalan, balai) per kampung.</p>
      </div>
      <div class="flex gap-2">
        <a href="<?= site_url('laporan/sarana') . $qs ?>" target="_blank" class="flex-1 text-center rounded-xl bg-teal-600 text-white py-2 text-xs font-semibold hover:bg-teal-700 transition">Cetak / PDF</a>
        <a href="<?= site_url('laporan/sarana/csv') . $qs ?>" class="flex-1 text-center rounded-xl border border-slate-200 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">Ekspor CSV</a>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>
