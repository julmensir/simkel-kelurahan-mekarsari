<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
  $role          = session()->get('role_slug');
  $canProgram    = in_array($role, ['admin_kelurahan', 'admin_kampung'], true);
  $canMusrenbang = in_array($role, ['admin_kelurahan', 'admin_kampung', 'admin_rw'], true);
  $canSarana     = in_array($role, ['admin_kelurahan', 'admin_kampung'], true);
  $canKelurahan  = $role === 'admin_kelurahan';

  $totWarga     = (int) ($totalWarga ?? $totalWargaAktif);
  $rataKK       = $totalKK > 0 ? number_format($totWarga / $totalKK, 1, ',', '.') : '0';

  $jkL     = (int) ($wargaJK['L'] ?? 0);
  $jkP     = (int) ($wargaJK['P'] ?? 0);
  $jkTotal = max($jkL + $jkP, 1);
  $pctL    = (int) round(($jkL / $jkTotal) * 100);
  $pctP    = 100 - $pctL;

  $domTetap = (int) ($wargaDomisili['tetap'] ?? 0);
  $domSem   = (int) ($wargaDomisili['sementara'] ?? 0);
  $domTotal = max($domTetap + $domSem, 1);
  $pctTetap = (int) round(($domTetap / $domTotal) * 100);

  $sbLabels = [];
  $sbLaki   = [];
  $sbPrem   = [];
  foreach (($wargaSebaran ?? []) as $wk) {
      $sbLabels[] = $wk['label'];
      $sbLaki[]   = (int) $wk['laki'];
      $sbPrem[]   = (int) $wk['perempuan'];
  }

  $totalProg     = (int) ($totalProgram ?? 0);
  $totalProgSafe = max($totalProg, 1);
  $progLabels    = [];
  $progValues    = [];
  $progColors    = [];
  foreach (($programStatus ?? []) as $pr) {
      $progLabels[] = ucwords(str_replace('_', ' ', $pr['status']));
      $progValues[] = (int) $pr['total'];
      $progColors[] = match ($pr['status']) {
          'terlaksana'       => '#10b981',
          'tidak_terlaksana' => '#f43f5e',
          'dibatalkan'       => '#8b5cf6',
          default            => '#f59e0b',
      };
  }

  $asetLabels      = [];
  $asetValues      = [];
  $asetColorsDark  = [];
  $asetColorsLight = [];
  foreach (($asetSumber ?? []) as $as) {
      $asetLabels[] = ucfirst($as['sumber']);
      $asetValues[] = (float) $as['nilai'];
      [$cDark, $cLight] = match (strtolower($as['sumber'])) {
          'dibeli'  => ['#0d9488', '#0f766e'],
          'hibah'   => ['#38bdf8', '#0284c7'],
          'swadaya' => ['#f59e0b', '#d97706'],
          'lainnya' => ['#a78bfa', '#7c3aed'],
          default   => ['#94a3b8', '#64748b'],
      };
      $asetColorsDark[]  = $cDark;
      $asetColorsLight[] = $cLight;
  }

  $totSarana     = (int) ($totalSarana ?? 0);
  $totSaranaSafe = max($totSarana, 1);
  $skBaik        = (int) ($saranaKondisi['baik'] ?? 0);
  $skRingan      = (int) ($saranaKondisi['rusak_ringan'] ?? 0);
  $skBerat       = (int) ($saranaKondisi['rusak_berat'] ?? 0);
  $pctBaik       = (int) round(($skBaik / $totSaranaSafe) * 100);
  $pctRingan     = (int) round(($skRingan / $totSaranaSafe) * 100);
  $pctBerat      = max(0, 100 - $pctBaik - $pctRingan);

  $totMus     = (int) ($totalMusrenbang ?? 0);
  $totMusSafe = max($totMus, 1);
  $hasAset    = $canKelurahan && ! empty($asetSumber);
  $hasProgram = $canProgram && ! empty($programStatus);
  $hasMus     = $canMusrenbang && ! empty($musrenbangStatus);
?>

<style>
  .sim-tile { border: 1px solid rgba(148,163,184,0.22); transition: background-color .18s ease, border-color .18s ease, transform .18s ease; }
  .sim-tile:hover { transform: translateY(-1px); }
  .sim-tile-emerald:hover { background-color: rgba(16,185,129,0.09); border-color: rgba(16,185,129,0.45); }
  .sim-tile-amber:hover   { background-color: rgba(245,158,11,0.10); border-color: rgba(245,158,11,0.45); }
  .sim-tile-rose:hover    { background-color: rgba(244,63,94,0.10);  border-color: rgba(244,63,94,0.45); }
  .sim-tile-slate:hover   { background-color: rgba(148,163,184,0.10); border-color: rgba(148,163,184,0.40); }
  html.dark .sim-tile { border-color: rgba(148,163,184,0.18); }
  html.dark .sim-tile-emerald:hover { background-color: rgba(16,185,129,0.14); border-color: rgba(16,185,129,0.55); }
  html.dark .sim-tile-amber:hover   { background-color: rgba(245,158,11,0.15); border-color: rgba(245,158,11,0.55); }
  html.dark .sim-tile-rose:hover    { background-color: rgba(244,63,94,0.15);  border-color: rgba(244,63,94,0.55); }
  html.dark .sim-tile-slate:hover   { background-color: rgba(148,163,184,0.12); border-color: rgba(148,163,184,0.38); }
  .sim-log-row:hover { background-color: rgba(148,163,184,0.08); }
  html.dark .sim-log-row:hover { background-color: rgba(148,163,184,0.09); }
</style>

<!-- BARIS 1: 4 KARTU KPI UTAMA ADAPTIF SESUAI HAK AKSES -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
  <a href="<?= site_url('warga?tab=kk') ?>" class="group bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Kepala Keluarga</p>
        <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums"><?= number_format($totalKK, 0, ',', '.') ?></p>
        <p class="text-[11px] text-slate-500 mt-1 tabular-nums">Rata-rata <?= $rataKK ?> warga / KK</p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z"/></svg>
      </div>
    </div>
    <p class="mt-3 text-xs font-semibold text-indigo-600 flex items-center gap-1 group-hover:translate-x-0.5 transition">Lihat kartu keluarga <span>&rarr;</span></p>
  </a>

  <a href="<?= site_url('warga') ?>" class="group bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Warga</p>
        <p class="text-3xl font-bold text-indigo-600 mt-2 tabular-nums"><?= number_format($totWarga, 0, ',', '.') ?></p>
        <p class="text-[11px] text-slate-500 mt-1 tabular-nums"><?= $totalWargaAktif ?> aktif · <?= (int) ($wargaStatus['pindah'] ?? 0) ?> pindah · <?= (int) ($wargaStatus['meninggal'] ?? 0) ?> meninggal</p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h4v-2a4 4 0 00-3-3.87M9 20H3v-2a4 4 0 014-4h2a4 4 0 014 4v2z"/><circle cx="9" cy="7" r="3.5"/></svg>
      </div>
    </div>
    <p class="mt-3 text-xs font-semibold text-indigo-600 flex items-center gap-1 group-hover:translate-x-0.5 transition">Kelola data warga <span>&rarr;</span></p>
  </a>

  <?php if ($canProgram): ?>
  <a href="<?= site_url('program-kerja?status=menunggu') ?>" class="group bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Program Menunggu</p>
        <p class="text-3xl font-bold text-amber-600 mt-2 tabular-nums"><?= number_format($totalMenunggu, 0, ',', '.') ?></p>
        <p class="text-[11px] text-slate-500 mt-1 tabular-nums">dari <?= $totalProg ?> total program</p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
      </div>
    </div>
    <p class="mt-3 text-xs font-semibold text-amber-600 flex items-center gap-1 group-hover:translate-x-0.5 transition">Lihat program menunggu <span>&rarr;</span></p>
  </a>
  <?php else: ?>
  <a href="<?= site_url('warga?status=aktif') ?>" class="group bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Warga Aktif</p>
        <p class="text-3xl font-bold text-emerald-600 mt-2 tabular-nums"><?= number_format($totalWargaAktif, 0, ',', '.') ?></p>
        <p class="text-[11px] text-slate-500 mt-1 tabular-nums"><?= $totWarga > 0 ? (int) round(($totalWargaAktif / $totWarga) * 100) : 0 ?>% dari total warga</p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
      </div>
    </div>
    <p class="mt-3 text-xs font-semibold text-emerald-600 flex items-center gap-1 group-hover:translate-x-0.5 transition">Lihat warga aktif <span>&rarr;</span></p>
  </a>
  <?php endif; ?>

  <?php if ($canSarana): ?>
  <a href="<?= site_url('sarana?kondisi=rusak') ?>" class="group bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Sarana Rusak</p>
        <p class="text-3xl font-bold text-rose-600 mt-2 tabular-nums"><?= number_format($totalSaranaRusak, 0, ',', '.') ?></p>
        <p class="text-[11px] text-slate-500 mt-1 tabular-nums">dari <?= $totSarana ?> fasilitas umum</p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
      </div>
    </div>
    <p class="mt-3 text-xs font-semibold text-rose-600 flex items-center gap-1 group-hover:translate-x-0.5 transition">Cek sarana rusak <span>&rarr;</span></p>
  </a>
  <?php elseif ($canMusrenbang): ?>
  <a href="<?= site_url('musrenbang') ?>" class="group bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Usulan Musrenbang</p>
        <p class="text-3xl font-bold text-sky-600 mt-2 tabular-nums"><?= number_format($totMus, 0, ',', '.') ?></p>
        <p class="text-[11px] text-slate-500 mt-1 tabular-nums">Total usulan wilayah Anda</p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-7 6l-2 2V5a2 2 0 012-2h14a2 2 0 012 2v11a2 2 0 01-2 2H6z"/></svg>
      </div>
    </div>
    <p class="mt-3 text-xs font-semibold text-sky-600 flex items-center gap-1 group-hover:translate-x-0.5 transition">Lihat usulan <span>&rarr;</span></p>
  </a>
  <?php else: ?>
  <a href="<?= site_url('warga') ?>" class="group bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
    <div class="flex items-start justify-between">
      <div>
        <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Domisili Tetap</p>
        <p class="text-3xl font-bold text-sky-600 mt-2 tabular-nums"><?= number_format($domTetap, 0, ',', '.') ?></p>
        <p class="text-[11px] text-slate-500 mt-1 tabular-nums"><?= $domSem ?> warga sementara</p>
      </div>
      <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/></svg>
      </div>
    </div>
    <p class="mt-3 text-xs font-semibold text-sky-600 flex items-center gap-1 group-hover:translate-x-0.5 transition">Lihat domisili warga <span>&rarr;</span></p>
  </a>
  <?php endif; ?>
</div>

<!-- BARIS 2: DEMOGRAFI WARGA & SEBARAN WILAYAH (ADAPTIF PER KAMPUNG / RW / RT) -->
<div class="grid grid-cols-1 <?= ! empty($wargaSebaran) ? 'lg:grid-cols-2' : '' ?> gap-5 mb-5">
  <!-- Demografi Warga -->
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between h-full">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-base font-bold text-slate-900">Demografi Data Warga</h2>
        <p class="text-xs text-slate-500 mt-0.5">Komposisi jenis kelamin, status, dan domisili</p>
      </div>
      <a href="<?= site_url('warga') ?>" class="text-xs font-semibold text-indigo-600 hover:underline">Buka semua &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center my-auto">
      <div class="h-44 relative flex items-center justify-center">
        <canvas id="chartGender"></canvas>
        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
          <span class="text-2xl font-extrabold text-slate-900 tabular-nums leading-none"><?= $totWarga ?></span>
          <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 mt-1">Total Warga</span>
        </div>
      </div>

      <div class="space-y-2.5 text-xs">
        <div class="flex items-center justify-between rounded-xl px-3 py-2 sim-tile">
          <span class="flex items-center gap-2 font-semibold text-slate-800"><span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span>Laki-laki</span>
          <span class="tabular-nums font-bold text-slate-900"><?= $jkL ?> <span class="text-slate-500 font-normal">(<?= $pctL ?>%)</span></span>
        </div>
        <div class="flex items-center justify-between rounded-xl px-3 py-2 sim-tile">
          <span class="flex items-center gap-2 font-semibold text-slate-800"><span class="w-2.5 h-2.5 rounded-full bg-pink-400"></span>Perempuan</span>
          <span class="tabular-nums font-bold text-slate-900"><?= $jkP ?> <span class="text-slate-500 font-normal">(<?= $pctP ?>%)</span></span>
        </div>
        <div class="pt-1">
          <div class="flex justify-between text-[11px] mb-1">
            <span class="text-slate-500 font-medium">Domisili Tetap (<?= $domTetap ?>)</span>
            <span class="text-slate-500 font-medium">Sementara (<?= $domSem ?>)</span>
          </div>
          <div class="h-2 rounded-full bg-slate-100 overflow-hidden flex">
            <div class="bg-teal-500 h-full" style="width: <?= $pctTetap ?>%"></div>
            <div class="bg-amber-400 h-full" style="width: <?= 100 - $pctTetap ?>%"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-3 gap-2.5 mt-4 pt-3.5 border-t border-slate-200/70 text-center">
      <a href="<?= site_url('warga?status=aktif') ?>" class="rounded-xl py-2 px-2 bg-emerald-50 text-emerald-700 sim-tile-emerald transition">
        <p class="text-base font-bold tabular-nums leading-tight"><?= $wargaStatus['aktif'] ?></p>
        <p class="text-[10px] font-semibold uppercase tracking-wide mt-0.5">Aktif</p>
      </a>
      <a href="<?= site_url('warga?status=pindah') ?>" class="rounded-xl py-2 px-2 bg-amber-50 text-amber-700 sim-tile-amber transition">
        <p class="text-base font-bold tabular-nums leading-tight"><?= $wargaStatus['pindah'] ?></p>
        <p class="text-[10px] font-semibold uppercase tracking-wide mt-0.5">Pindah</p>
      </a>
      <a href="<?= site_url('warga?status=meninggal') ?>" class="rounded-xl py-2 px-2 bg-rose-50 text-rose-700 sim-tile-rose transition">
        <p class="text-base font-bold tabular-nums leading-tight"><?= $wargaStatus['meninggal'] ?></p>
        <p class="text-[10px] font-semibold uppercase tracking-wide mt-0.5">Meninggal</p>
      </a>
    </div>
  </div>

  <?php if (! empty($wargaSebaran)): ?>
  <!-- Sebaran Warga per Wilayah -->
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between h-full">
    <div class="flex items-center justify-between gap-3 mb-4">
      <div>
        <h2 class="text-base font-bold text-slate-900"><?= esc($sebaranTitle) ?></h2>
        <p class="text-xs text-slate-500 mt-0.5"><?= esc($sebaranSub) ?></p>
      </div>
      <div class="flex items-center gap-3 text-[11px] font-semibold text-slate-500 shrink-0">
        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-sky-400"></span>L</span>
        <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-sm bg-pink-400"></span>P</span>
      </div>
    </div>

    <div class="h-48 my-auto">
      <canvas id="chartSebaran"></canvas>
    </div>

    <div class="mt-3 pt-3 border-t border-slate-200/70 flex flex-wrap gap-x-5 gap-y-1.5 text-xs">
      <?php foreach ($wargaSebaran as $wk):
        $linkUrl = match ($sebaranType) {
            'kampung' => site_url('warga?kampung_id=' . (int) $wk['id']),
            'rt'      => site_url('warga?rt_id=' . (int) $wk['id']),
            default   => site_url('warga'),
        };
      ?>
        <a href="<?= $linkUrl ?>" class="inline-flex items-center gap-1.5 hover:text-indigo-600 transition">
          <span class="font-semibold text-slate-900"><?= esc($wk['label']) ?>:</span>
          <span class="text-slate-500 tabular-nums"><?= (int) $wk['total'] ?> warga</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php
  // Helper partial renderers agar susunan baris SELALU simetris & tanpa ruang kosong di semua role!
  $renderProgramCard = static function () use ($programStatus, $totalProg, $totalProgSafe, $totalAnggaran, $canProgram): void { ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between h-full">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-base font-bold text-slate-900">Statistik Program Kerja</h2>
        <p class="text-xs text-slate-500 mt-0.5 tabular-nums">Total anggaran <?= esc(rupiah($totalAnggaran ?? 0)) ?></p>
      </div>
      <?php if ($canProgram): ?>
        <a href="<?= site_url('program-kerja') ?>" class="text-xs font-semibold text-indigo-600 hover:underline">Buka semua &rarr;</a>
      <?php endif; ?>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center my-auto">
      <div class="h-44 relative flex items-center justify-center">
        <canvas id="chartProgram"></canvas>
        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
          <span class="text-2xl font-extrabold text-slate-900 tabular-nums leading-none"><?= $totalProg ?></span>
          <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 mt-1">Program</span>
        </div>
      </div>
      <div class="space-y-2 text-sm">
        <?php foreach ($programStatus as $r):
          $pct = (int) round(((int) $r['total'] / $totalProgSafe) * 100);
          $stQuery = match ($r['status']) {
              'terlaksana'       => 'terlaksana',
              'tidak_terlaksana' => 'tidak_terlaksana',
              'dibatalkan'       => 'dibatalkan',
              default            => 'menunggu',
          };
          [$dotColor, $hoverCls] = match ($r['status']) {
              'terlaksana'       => ['bg-emerald-500', 'sim-tile-emerald'],
              'tidak_terlaksana' => ['bg-rose-500', 'sim-tile-rose'],
              'dibatalkan'       => ['bg-violet-500', 'sim-tile-slate'],
              default            => ['bg-amber-500', 'sim-tile-amber'],
          };
        ?>
          <a href="<?= $canProgram ? site_url('program-kerja?status=' . $stQuery) : '#' ?>" class="flex items-center justify-between rounded-xl px-3 py-2 sim-tile <?= $hoverCls ?>">
            <span class="flex items-center gap-2 font-medium text-slate-800 text-xs">
              <span class="w-2.5 h-2.5 rounded-full <?= $dotColor ?> shrink-0"></span>
              <?= esc(ucwords(str_replace('_', ' ', $r['status']))) ?>
            </span>
            <span class="tabular-nums text-xs font-bold text-slate-900"><?= esc($r['total']) ?> <span class="text-slate-500 font-normal">(<?= $pct ?>%)</span></span>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php };

  $renderAsetCard = static function () use ($asetSumber, $totalNilaiAset, $canKelurahan): void { ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between h-full">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-base font-bold text-slate-900">Nilai Aset per Sumber</h2>
        <p class="text-xs text-slate-500 mt-0.5 tabular-nums">Total nilai aset <?= esc(rupiah($totalNilaiAset ?? 0)) ?></p>
      </div>
      <?php if ($canKelurahan): ?>
        <a href="<?= site_url('aset') ?>" class="text-xs font-semibold text-indigo-600 hover:underline">Kelola aset &rarr;</a>
      <?php endif; ?>
    </div>
    <div class="h-44 my-auto">
      <canvas id="chartAset"></canvas>
    </div>
    <div class="mt-3 pt-3 border-t border-slate-200/70 flex flex-wrap gap-x-5 gap-y-1.5 text-xs">
      <?php foreach ($asetSumber as $r):
        $aDot = match (strtolower($r['sumber'])) {
            'dibeli'  => 'bg-teal-500',
            'hibah'   => 'bg-sky-400',
            'swadaya' => 'bg-amber-500',
            'lainnya' => 'bg-violet-400',
            default   => 'bg-slate-400',
        };
      ?>
        <a href="<?= $canKelurahan ? site_url('aset?sumber=' . urlencode($r['sumber'])) : '#' ?>" class="inline-flex items-center gap-1.5 hover:text-indigo-600 transition">
          <span class="w-2.5 h-2.5 rounded-full <?= $aDot ?> shrink-0"></span>
          <span class="capitalize font-semibold text-slate-900"><?= esc($r['sumber']) ?>:</span>
          <span class="text-slate-500 tabular-nums"><?= esc($r['total']) ?> unit · <?= esc(rupiah($r['nilai'])) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
<?php };

  $renderSaranaCard = static function () use ($totSarana, $skBaik, $skRingan, $skBerat, $pctBaik, $pctRingan, $pctBerat): void {
    $saranaItems = [
      ['label' => 'Baik', 'val' => $skBaik, 'pct' => $pctBaik, 'dot' => 'bg-emerald-500', 'bar' => 'bg-emerald-500', 'hover' => 'sim-tile-emerald', 'query' => 'baik'],
      ['label' => 'Rusak Ringan', 'val' => $skRingan, 'pct' => $pctRingan, 'dot' => 'bg-amber-500', 'bar' => 'bg-amber-500', 'hover' => 'sim-tile-amber', 'query' => 'rusak_ringan'],
      ['label' => 'Rusak Berat', 'val' => $skBerat, 'pct' => $pctBerat, 'dot' => 'bg-rose-500', 'bar' => 'bg-rose-500', 'hover' => 'sim-tile-rose', 'query' => 'rusak_berat'],
    ];
  ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between h-full">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-base font-bold text-slate-900">Kondisi Sarana Umum</h2>
        <p class="text-xs text-slate-500 mt-0.5 tabular-nums">Total <?= $totSarana ?> fasilitas tercatat</p>
      </div>
      <a href="<?= site_url('sarana') ?>" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat semua &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center my-auto">
      <div class="h-44 relative flex items-center justify-center">
        <canvas id="chartSarana"></canvas>
        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
          <span class="text-2xl font-extrabold text-emerald-500 tabular-nums leading-none"><?= $pctBaik ?>%</span>
          <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 mt-1">Layak Pakai</span>
        </div>
      </div>

      <div class="space-y-2.5 text-xs">
        <?php foreach ($saranaItems as $si): ?>
          <a href="<?= site_url('sarana?kondisi=' . $si['query']) ?>" class="block rounded-xl px-3 py-2.5 sim-tile <?= $si['hover'] ?>">
            <div class="flex items-center justify-between mb-1.5">
              <span class="flex items-center gap-2 font-semibold text-slate-800">
                <span class="w-2.5 h-2.5 rounded-full <?= $si['dot'] ?> shrink-0"></span>
                <?= $si['label'] ?>
              </span>
              <span class="tabular-nums font-bold text-slate-900"><?= $si['val'] ?> <span class="text-slate-500 font-normal">(<?= $si['pct'] ?>%)</span></span>
            </div>
            <div class="h-1.5 rounded-full bg-slate-100 overflow-hidden">
              <div class="<?= $si['bar'] ?> h-full rounded-full" style="width: <?= $si['val'] > 0 ? max(4, $si['pct']) : 0 ?>%"></div>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php };

  $renderMusrenbangCard = static function (bool $isFullWidth = false) use ($musrenbangStatus, $totMus, $totMusSafe, $canMusrenbang): void { ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between h-full">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-base font-bold text-slate-900">Status Usulan Musrenbang</h2>
        <p class="text-xs text-slate-500 mt-0.5 tabular-nums">Total <?= $totMus ?> usulan tercatat</p>
      </div>
      <?php if ($canMusrenbang): ?>
        <a href="<?= site_url('musrenbang') ?>" class="text-xs font-semibold text-indigo-600 hover:underline">Buka semua &rarr;</a>
      <?php endif; ?>
    </div>
    <div class="<?= $isFullWidth ? 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5' : 'space-y-3' ?> text-xs my-auto">
      <?php foreach ($musrenbangStatus as $r):
        $mCount = (int) $r['total'];
        $mPct   = (int) round(($mCount / $totMusSafe) * 100);
        [$mBar, $mBadge, $mHover] = match (strtolower($r['status'])) {
            'diajukan'     => ['bg-sky-500', 'bg-sky-50 text-sky-700', 'sim-tile-slate'],
            'diverifikasi' => ['bg-amber-500', 'bg-amber-50 text-amber-700', 'sim-tile-amber'],
            'diteruskan'   => ['bg-emerald-500', 'bg-emerald-50 text-emerald-700', 'sim-tile-emerald'],
            'ditolak'      => ['bg-rose-500', 'bg-rose-50 text-rose-700', 'sim-tile-rose'],
            default        => ['bg-slate-400', 'bg-slate-100 text-slate-700', 'sim-tile-slate'],
        };
      ?>
        <a href="<?= $canMusrenbang ? site_url('musrenbang?status=' . urlencode($r['status'])) : '#' ?>" class="block <?= $isFullWidth ? 'rounded-xl p-3.5 sim-tile ' . $mHover : 'group' ?>">
          <div class="flex justify-between items-center mb-1.5">
            <span class="capitalize font-semibold text-slate-800 <?= $isFullWidth ? '' : 'group-hover:text-indigo-600 transition' ?>"><?= esc($r['status']) ?></span>
            <span class="inline-flex items-center gap-1.5">
              <span class="text-slate-500 tabular-nums"><?= $mPct ?>%</span>
              <span class="px-2 py-0.5 rounded-full font-bold <?= $mBadge ?> tabular-nums"><?= $mCount ?></span>
            </span>
          </div>
          <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
            <div class="<?= $mBar ?> h-full rounded-full transition-all" style="width: <?= $mCount > 0 ? max(5, $mPct) : 0 ?>%"></div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
<?php };
?>

<!-- BARIS 3 & 4: TATA LETAK OTOMATIS RAPI & SEIMBANG UNTUK SETIAP HAK AKSES ADMIN -->
<?php if ($hasAset && $hasProgram): ?>
  <!-- Admin Kelurahan: 2 x 2 seimbang penuh -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    <?php $renderProgramCard(); ?>
    <?php $renderAsetCard(); ?>
  </div>
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    <?php $renderSaranaCard(); ?>
    <?php $renderMusrenbangCard(false); ?>
  </div>
<?php elseif ($hasProgram && $canSarana): ?>
  <!-- Admin Kampung: Program Kerja + Kondisi Sarana sejajar rapi, Musrenbang lebar penuh 4 kolom -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-5">
    <?php $renderProgramCard(); ?>
    <?php $renderSaranaCard(); ?>
  </div>
  <?php if ($hasMus): ?>
  <div class="mb-5">
    <?php $renderMusrenbangCard(true); ?>
  </div>
  <?php endif; ?>
<?php elseif ($hasMus): ?>
  <!-- Admin RW: Musrenbang lebar penuh 4 kolom rapi -->
  <div class="mb-5">
    <?php $renderMusrenbangCard(true); ?>
  </div>
<?php endif; ?>

<!-- BARIS 5: AKTIVITAS TERBARU (Admin Kelurahan) -->
<?php if (! empty($recentLogs)): ?>
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
  <div class="flex justify-between items-center mb-3">
    <h2 class="text-base font-bold text-slate-900">Aktivitas Terbaru</h2>
    <a href="<?= site_url('audit') ?>" class="text-xs font-semibold text-indigo-600 hover:underline">Lihat semua &rarr;</a>
  </div>
  <div class="divide-y divide-slate-100 text-xs">
    <?php foreach ($recentLogs as $l):
      $aBadge = match ($l['aksi']) {
          'create'                    => 'bg-emerald-50 text-emerald-700',
          'login'                     => 'bg-sky-50 text-sky-700',
          'update', 'status_change'   => 'bg-amber-50 text-amber-700',
          'login_gagal', 'deactivate' => 'bg-rose-50 text-rose-700',
          default                     => 'bg-slate-100 text-slate-700',
      };
    ?>
      <a href="<?= site_url('audit') ?>" class="sim-log-row flex justify-between items-center gap-3 py-2.5 px-2.5 -mx-2.5 rounded-xl transition">
        <div class="flex items-center gap-2.5 min-w-0 truncate">
          <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold font-mono shrink-0 <?= $aBadge ?>"><?= esc($l['aksi']) ?></span>
          <span class="font-semibold text-slate-900 shrink-0"><?= esc($l['user_name'] ?? 'Sistem') ?></span>
          <span class="text-slate-600 truncate">— <?= esc($l['ringkasan'] ?? $l['aksi']) ?></span>
        </div>
        <span class="text-slate-400 shrink-0 tabular-nums"><?= esc(date('d/m H:i', strtotime($l['created_at']))) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  (function () {
    let genderChart = null, sebaranChart = null, progChart = null, asetChart = null, saranaChart = null;
    const isDark = () => document.documentElement.classList.contains('dark');
    const txtColor = () => isDark() ? '#9aa6b8' : '#475569';
    const gridColor = () => isDark() ? 'rgba(148,163,184,0.12)' : 'rgba(100,116,139,0.15)';
    const cardBg = () => isDark() ? '#282f3a' : '#f5f7fa';

    function renderCharts() {
      const gEl = document.getElementById('chartGender');
      if (gEl) {
        if (genderChart) genderChart.destroy();
        genderChart = new Chart(gEl, {
          type: 'doughnut',
          data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
              data: [<?= $jkL ?>, <?= $jkP ?>],
              backgroundColor: ['#38bdf8', '#f472b6'],
              borderWidth: 2,
              borderColor: cardBg(),
              hoverOffset: 4
            }]
          },
          options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false } } }
        });
      }

      const kEl = document.getElementById('chartSebaran');
      if (kEl) {
        if (sebaranChart) sebaranChart.destroy();
        sebaranChart = new Chart(kEl, {
          type: 'bar',
          data: {
            labels: <?= json_encode($sbLabels) ?>,
            datasets: [
              { label: 'Laki-laki', data: <?= json_encode($sbLaki) ?>, backgroundColor: '#38bdf8', borderRadius: 6, barPercentage: 0.72, categoryPercentage: 0.62 },
              { label: 'Perempuan', data: <?= json_encode($sbPrem) ?>, backgroundColor: '#f472b6', borderRadius: 6, barPercentage: 0.72, categoryPercentage: 0.62 }
            ]
          },
          options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
              x: { grid: { display: false }, ticks: { color: txtColor(), font: { size: 11, weight: '600' } } },
              y: { beginAtZero: true, grid: { color: gridColor() }, ticks: { color: txtColor(), precision: 0, font: { size: 10 } } }
            }
          }
        });
      }

      const pEl = document.getElementById('chartProgram');
      if (pEl) {
        if (progChart) progChart.destroy();
        progChart = new Chart(pEl, {
          type: 'doughnut',
          data: {
            labels: <?= json_encode($progLabels) ?>,
            datasets: [{
              data: <?= json_encode($progValues) ?>,
              backgroundColor: <?= json_encode($progColors) ?>,
              borderWidth: 2,
              borderColor: cardBg(),
              hoverOffset: 4
            }]
          },
          options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false } } }
        });
      }

      const sEl = document.getElementById('chartSarana');
      if (sEl) {
        if (saranaChart) saranaChart.destroy();
        saranaChart = new Chart(sEl, {
          type: 'doughnut',
          data: {
            labels: ['Baik', 'Rusak Ringan', 'Rusak Berat'],
            datasets: [{
              data: [<?= $skBaik ?>, <?= $skRingan ?>, <?= $skBerat ?>],
              backgroundColor: ['#10b981', '#f59e0b', '#f43f5e'],
              borderWidth: 2,
              borderColor: cardBg(),
              hoverOffset: 4
            }]
          },
          options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { display: false } } }
        });
      }

      const aEl = document.getElementById('chartAset');
      if (aEl) {
        if (asetChart) asetChart.destroy();
        asetChart = new Chart(aEl, {
          type: 'bar',
          data: {
            labels: <?= json_encode($asetLabels) ?>,
            datasets: [{
              data: <?= json_encode($asetValues) ?>,
              backgroundColor: isDark() ? <?= json_encode($asetColorsDark) ?> : <?= json_encode($asetColorsLight) ?>,
              borderRadius: 8,
              barThickness: 22
            }]
          },
          options: {
            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
            plugins: {
              legend: { display: false },
              tooltip: { callbacks: { label: (ctx) => 'Rp ' + Number(ctx.raw).toLocaleString('id-ID') } }
            },
            scales: {
              x: { grid: { color: gridColor() }, ticks: { color: txtColor(), font: { size: 10 }, callback: (v) => 'Rp ' + (v / 1000000) + 'jt' } },
              y: { grid: { display: false }, ticks: { color: txtColor(), font: { size: 11, weight: '600' } } }
            }
          }
        });
      }
    }

    renderCharts();
    new MutationObserver(renderCharts).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
  })();
</script>
<?= $this->endSection() ?>
