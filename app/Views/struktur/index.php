<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
  // Susun hirarki organisasi mengikuti pola bagan resmi pemerintahan:
  // Pucuk Pimpinan (Lurah) -> cabang kanan (Sekretaris / TU) -> jajaran Kepala Seksi / Kepala Kampung -> staf vertikal di bawahnya.
  $nodesById = [];
  foreach ($struktur as $n) {
      $nodesById[(int) $n['id']] = $n;
  }

  $childrenMap = [];
  $roots = [];
  foreach ($struktur as $n) {
      $nid = (int) $n['id'];
      $pid = ! empty($n['atasan_id']) ? (int) $n['atasan_id'] : 0;
      if ($pid > 0 && isset($nodesById[$pid]) && $pid !== $nid) {
          $childrenMap[$pid][] = $n;
      } else {
          $roots[] = $n;
      }
  }

  // Pilih node pucuk pimpinan (prioritaskan jabatan mengandung "lurah", selain itu root pertama)
  $topNode = null;
  $orphanBranches = [];
  foreach ($roots as $r) {
      if ($topNode === null && stripos((string) $r['jabatan'], 'lurah') !== false) {
          $topNode = $r;
      } else {
          $orphanBranches[] = $r;
      }
  }
  if ($topNode === null && ! empty($roots)) {
      $topNode = array_shift($roots);
      $orphanBranches = $roots;
  }

  $hasOrphanTopPeers = ($topNode !== null && ! empty($orphanBranches));

  // Pisahkan anak langsung dari pucuk pimpinan menjadi:
  // 1. Cabang samping kanan (Sekretaris / Tata Usaha / TU / Staf tanpa bawahan)
  // 2. Jajaran bawah utama (Kepala Seksi / Kepala Kampung / lainnya)
  $sideNodes = [];
  $middleNodes = [];
  if ($topNode !== null) {
      $directKids = $childrenMap[(int) $topNode['id']] ?? [];
      foreach ($directKids as $kid) {
          $jab = strtolower((string) $kid['jabatan']);
          $isSideRole = (
              str_contains($jab, 'sekretaris') ||
              str_contains($jab, 'tata usaha') ||
              preg_match('/\btu\b/', $jab)
          );
          if ($isSideRole) {
              $sideNodes[] = $kid;
          } else {
              $middleNodes[] = $kid;
          }
      }
      foreach ($orphanBranches as $ob) {
          $middleNodes[] = $ob;
      }
  }

  // Kumpulkan seluruh bawahan di bawah satu node secara vertikal
  $collectSubordinates = function (int $parentId) use (&$collectSubordinates, $childrenMap): array {
      $list = [];
      foreach ($childrenMap[$parentId] ?? [] as $child) {
          $list[] = $child;
          foreach ($collectSubordinates((int) $child['id']) as $grandChild) {
              $list[] = $grandChild;
          }
      }
      return $list;
  };

  // Helper inisial nama (tanpa gelar depan/belakang pendek)
  $getInitials = static function (string $name): string {
      $clean = preg_replace('/\b(Drs?|Dra|Ir|H|Hj|S\.\w+|M\.\w+|A\.Md\.?(?:Keb)?|SKM|SM)\b\.?/i', '', $name);
      $words = array_values(array_filter(preg_split('/[\s,]+/', trim((string) $clean))));
      if (empty($words)) {
          return '?';
      }
      if (count($words) === 1) {
          return mb_strtoupper(mb_substr($words[0], 0, 2));
      }
      return mb_strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
  };

  // Helper render 1 kartu jabatan gaya resmi
  $renderGovCard = function (array $n, string $tier = 'middle') use ($getInitials): string {
      $unit = $n['kampung_nama'] ? 'Kampung ' . $n['kampung_nama'] : 'Kelurahan Mekarsari';
      $jabatan = (string) $n['jabatan'];
      $pejabat = (string) $n['nama_pejabat'];
      $periode = (string) $n['periode_nama'];
      $initials = $getInitials($pejabat);

      $isStaff = ($tier === 'staff');
      $headerBg = $isStaff ? 'bg-slate-600' : 'bg-teal-700';
      $avatarBg = $isStaff ? 'bg-slate-100 text-slate-600' : 'bg-teal-600/15 text-teal-600';
      $widthCls = $tier === 'top' ? 'w-[300px]' : ($isStaff ? 'w-[244px]' : 'w-[252px]');

      $detailJson = htmlspecialchars(json_encode([
          'id'      => (int) $n['id'],
          'periode' => $periode,
          'unit'    => $unit,
          'jabatan' => $jabatan,
          'pejabat' => $pejabat,
          'atasan'  => $n['atasan_jabatan'] ?? 'Tidak ada (Pucuk Pimpinan)',
      ]), ENT_QUOTES);

      $editJson = htmlspecialchars(json_encode([
          'id'           => (int) $n['id'],
          'jabatan'      => $jabatan,
          'nama_pejabat' => $pejabat,
          'atasan_id'    => (string) ($n['atasan_id'] ?? ''),
      ]), ENT_QUOTES);

      $avatarSize = $tier === 'top' ? 'w-[74px]' : 'w-[60px]';
      $titleSize  = $tier === 'top' ? 'text-[12px]' : 'text-[11px]';
      $nameSize   = $tier === 'top' ? 'text-[13px]' : 'text-[12px]';

      return '
      <div class="gov-card ' . $widthCls . ' bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm flex items-stretch text-left transition-transform duration-150 hover:-translate-y-0.5 cursor-pointer select-none"
           @click=\'if (!didDrag) { ds = ' . $detailJson . '; es = ' . $editJson . '; detailOpen = true; }\'
           title="Klik untuk detail / edit jabatan">
        <div class="' . $avatarSize . ' shrink-0 ' . $avatarBg . ' flex items-center justify-center border-r border-slate-200">
          <span class="font-bold text-base tracking-wide">' . esc($initials) . '</span>
        </div>
        <div class="flex-1 min-w-0 flex flex-col">
          <div class="' . $headerBg . ' text-white px-2.5 py-1.5 ' . $titleSize . ' font-bold uppercase tracking-wide leading-tight text-center flex items-center justify-center min-h-[34px]">
            <span>' . esc($jabatan) . '</span>
          </div>
          <div class="px-2.5 py-2 text-center flex-1 flex flex-col justify-center">
            <p class="' . $nameSize . ' font-bold text-slate-900 leading-snug break-words">' . esc($pejabat) . '</p>
            <p class="text-[10px] text-slate-500 mt-0.5 leading-tight">' . esc($unit) . ' · ' . esc($periode) . '</p>
          </div>
        </div>
      </div>';
  };
?>

<style>
  .gov-line { background-color: var(--border, #94a3b8); }
  .gov-arrow-down {
    width: 0; height: 0;
    border-left: 5px solid transparent;
    border-right: 5px solid transparent;
    border-top: 7px solid var(--border, #94a3b8);
  }
  .gov-arrow-right {
    width: 0; height: 0;
    border-top: 5px solid transparent;
    border-bottom: 5px solid transparent;
    border-left: 7px solid var(--border, #94a3b8);
  }
  @media print {
    aside, header, .no-print { display: none !important; }
    body, main { background: #fff !important; padding: 0 !important; }
    .print-bagan { border: 1px solid #334155 !important; box-shadow: none !important; overflow: visible !important; }
    .org-stage { transform: none !important; width: auto !important; }
    .org-viewport { height: auto !important; overflow: visible !important; }
  }
</style>

<div x-data="{
  tab: 'bagan',
  detailOpen: false,
  ds: {},
  editOpen: false,
  es: {},
  scale: 1,
  panX: 0,
  panY: 0,
  dragging: false,
  didDrag: false,
  startX: 0,
  startY: 0,
  originX: 0,
  originY: 0,
  clampScale(s) {
    return Math.min(1.8, Math.max(0.35, Math.round(s * 100) / 100));
  },
  zoomIn() {
    this.scale = this.clampScale(this.scale + 0.12);
  },
  zoomOut() {
    this.scale = this.clampScale(this.scale - 0.12);
  },
  resetZoom() {
    this.scale = 1;
    this.panX = 0;
    this.panY = 0;
  },
  fitToScreen() {
    this.$nextTick(() => {
      const vp = this.$refs.orgViewport;
      const st = this.$refs.orgStage;
      if (!vp || !st) return;
      const vw = vp.clientWidth - 32;
      const vh = vp.clientHeight - 32;
      const sw = st.scrollWidth;
      const sh = st.scrollHeight;
      if (!sw || !sh) return;
      const fit = Math.min(vw / sw, vh / sh, 1);
      this.scale = this.clampScale(fit);
      this.panX = 0;
      this.panY = 0;
    });
  },
  onWheel(e) {
    const delta = e.deltaY < 0 ? 0.1 : -0.1;
    this.scale = this.clampScale(this.scale + delta);
  },
  startDrag(e) {
    if (e.button !== 0) return;
    this.dragging = true;
    this.didDrag = false;
    this.startX = e.clientX;
    this.startY = e.clientY;
    this.originX = this.panX;
    this.originY = this.panY;
  },
  onDrag(e) {
    if (!this.dragging) return;
    const dx = e.clientX - this.startX;
    const dy = e.clientY - this.startY;
    if (Math.abs(dx) > 4 || Math.abs(dy) > 4) this.didDrag = true;
    this.panX = this.originX + dx;
    this.panY = this.originY + dy;
  },
  endDrag() {
    this.dragging = false;
    setTimeout(() => { this.didDrag = false; }, 50);
  }
}"
x-init="fitToScreen(); window.addEventListener('resize', () => { if (tab === 'bagan') fitToScreen(); })"
@mousemove.window="onDrag($event)"
@mouseup.window="endDrag()"
class="space-y-5">

  <!-- Toolbar Tab + Zoom + Cetak -->
  <div class="no-print flex flex-wrap items-center justify-between gap-3">
    <div class="inline-flex rounded-xl bg-white border border-slate-200 p-1 shadow-sm gap-1">
      <button type="button" @click="tab='bagan'; fitToScreen();"
              :class="tab==='bagan' ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
              class="px-4 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer">Bagan Visual</button>
      <button type="button" @click="tab='tabel'"
              :class="tab==='tabel' ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'"
              class="px-4 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer">Tabel Jabatan (<?= count($struktur) ?>)</button>
    </div>

    <div x-show="tab === 'bagan'" class="flex items-center gap-2 flex-wrap">
      <!-- Kontrol Zoom -->
      <div class="inline-flex items-center p-1 rounded-xl bg-white border border-slate-200 shadow-sm gap-1">
        <button type="button" @click="zoomOut()" title="Zoom Out (perkecil)"
                class="w-7 h-7 rounded-lg text-slate-600 hover:bg-slate-100 flex items-center justify-center font-bold text-sm cursor-pointer">−</button>
        <span class="px-2 text-xs font-bold text-slate-700 min-w-[46px] text-center select-none" x-text="Math.round(scale * 100) + '%'"></span>
        <button type="button" @click="zoomIn()" title="Zoom In (perbesar)"
                class="w-7 h-7 rounded-lg text-slate-600 hover:bg-slate-100 flex items-center justify-center font-bold text-sm cursor-pointer">+</button>
        <button type="button" @click="fitToScreen()" title="Pas ke layar (lihat semua)"
                class="px-2.5 h-7 rounded-lg text-[11px] font-semibold text-teal-600 hover:bg-slate-100 cursor-pointer">Fit</button>
        <button type="button" @click="resetZoom()" title="Ukuran normal 100%"
                class="px-2 h-7 rounded-lg text-[11px] font-semibold text-slate-500 hover:bg-slate-100 cursor-pointer">100%</button>
      </div>

      <button type="button" onclick="window.print()"
              class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2M6 14h12v6H6v-6z"/>
        </svg>
        <span>Cetak Bagan</span>
      </button>
    </div>
  </div>

  <!-- TAB 1: BAGAN VISUAL RESMI DENGAN ZOOM & PAN -->
  <div x-show="tab === 'bagan'" class="print-bagan bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm flex flex-col gap-3">
    <!-- Viewport Interaktif (Scroll wheel = zoom, drag = geser) -->
    <div x-ref="orgViewport"
         @wheel.prevent="onWheel($event)"
         @mousedown="startDrag($event)"
         :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
         class="org-viewport relative w-full h-[68vh] min-h-[460px] rounded-xl bg-slate-50 border border-slate-200 overflow-hidden flex items-center justify-center">

      <!-- Hint Mini -->
      <div class="no-print absolute top-3 left-3 z-20 px-2.5 py-1 rounded-lg bg-white/90 border border-slate-200 text-[11px] text-slate-500 shadow-sm pointer-events-none select-none">
        Scroll mouse untuk zoom · Seret untuk geser · Klik kartu untuk detail
      </div>

      <?php if (empty($struktur) || $topNode === null): ?>
        <p class="text-sm text-slate-500 text-center py-10">Belum ada data struktur organisasi.</p>
      <?php else: ?>
        <div x-ref="orgStage"
             class="org-stage inline-flex flex-col items-center px-10 py-8 origin-center select-none"
             :style="`transform: translate(${panX}px, ${panY}px) scale(${scale}); transition: ${dragging ? 'none' : 'transform 0.12s ease-out'};`">

          <!-- Judul Bagan Resmi -->
          <div class="text-center mb-8">
            <h2 class="text-xl font-extrabold uppercase tracking-wide text-slate-900">
              Struktur Organisasi Kelurahan Mekarsari
            </h2>
            <p class="text-xs text-slate-500 mt-1">Pemerintah Kelurahan Mekarsari — Periode <?= esc($topNode['periode_nama']) ?></p>
            <div class="w-24 h-1 rounded-full bg-teal-600 mx-auto mt-3"></div>
          </div>

          <!-- LEVEL 1: PUCUK PIMPINAN (LURAH) -->
          <div class="flex justify-center">
            <?= $renderGovCard($topNode, 'top') ?>
          </div>

          <!-- TRUNK VERTIKAL + CABANG KANAN (SEKRETARIS / STAF TATA USAHA) -->
          <?php if (! empty($sideNodes) || ! empty($middleNodes)): ?>
            <div class="flex flex-col items-center w-full">
              <?php if (! empty($sideNodes)): ?>
                <!-- Grid 3 kolom: spacer kiri | trunk tengah | cabang kanan (tidak akan kebablasan ke kiri!) -->
                <div class="grid grid-cols-[1fr_2px_1fr] items-stretch w-full">
                  <div></div>
                  <div class="gov-line w-[2px] min-h-[36px]"></div>
                  <div class="flex flex-col justify-center gap-4 py-5">
                    <?php foreach ($sideNodes as $sn): ?>
                      <?php
                        $snJab = strtolower((string) $sn['jabatan']);
                        $snTier = (str_contains($snJab, 'staf') || str_contains($snJab, 'petugas')) ? 'staff' : 'middle';
                        $snSubs = $collectSubordinates((int) $sn['id']);
                      ?>
                      <div class="flex items-start">
                        <div class="flex items-center mt-[34px]">
                          <div class="gov-line h-[2px] w-12 shrink-0"></div>
                          <div class="gov-arrow-right -ml-[1px] shrink-0"></div>
                        </div>
                        <div class="ml-1 flex flex-col items-center">
                          <?= $renderGovCard($sn, $snTier) ?>
                          <?php if (! empty($snSubs)): ?>
                            <?php foreach ($snSubs as $sSub): ?>
                              <div class="flex flex-col items-center">
                                <div class="gov-line w-[2px] h-5"></div>
                                <div class="gov-arrow-down -mt-[1px] mb-1"></div>
                              </div>
                              <?= $renderGovCard($sSub, 'staff') ?>
                            <?php endforeach; ?>
                          <?php endif; ?>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php else: ?>
                <div class="gov-line w-[2px] h-8"></div>
              <?php endif; ?>

              <!-- LEVEL 2: JAJARAN KEPALA SEKSI / KEPALA KAMPUNG -->
              <?php if (! empty($middleNodes)): ?>
                <?php $midCount = count($middleNodes); ?>
                <div class="flex items-start justify-center">
                  <?php foreach ($middleNodes as $idx => $mn): ?>
                    <?php
                      $isFirst = ($idx === 0);
                      $isLast  = ($idx === $midCount - 1);
                      $subs = $collectSubordinates((int) $mn['id']);
                    ?>
                    <div class="relative flex flex-col items-center px-3">
                      <?php if ($midCount > 1): ?>
                        <?php if ($isFirst): ?>
                          <div class="gov-line h-[2px] absolute top-0 left-1/2 right-0"></div>
                        <?php elseif ($isLast): ?>
                          <div class="gov-line h-[2px] absolute top-0 left-0 right-1/2"></div>
                        <?php else: ?>
                          <div class="gov-line h-[2px] absolute top-0 left-0 right-0"></div>
                        <?php endif; ?>
                      <?php endif; ?>

                      <!-- Panah vertikal turun ke kartu level 2 -->
                      <div class="flex flex-col items-center">
                        <div class="gov-line w-[2px] h-6"></div>
                        <div class="gov-arrow-down -mt-[1px] mb-1"></div>
                      </div>

                      <!-- Kartu Kepala Seksi / Kepala Kampung -->
                      <?= $renderGovCard($mn, 'middle') ?>

                      <!-- LEVEL 3: STAF / BAWAHAN (Tersusun Vertikal Rapi) -->
                      <?php if (! empty($subs)): ?>
                        <div class="flex flex-col items-center w-full">
                          <?php foreach ($subs as $sub): ?>
                            <div class="flex flex-col items-center">
                              <div class="gov-line w-[2px] h-5"></div>
                              <div class="gov-arrow-down -mt-[1px] mb-1"></div>
                            </div>
                            <?= $renderGovCard($sub, 'staff') ?>
                          <?php endforeach; ?>
                        </div>
                      <?php endif; ?>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Legenda Warna & Catatan Hirarki -->
    <div class="no-print flex flex-wrap items-center justify-between gap-3 px-1 text-[11px] text-slate-500">
      <div class="flex items-center gap-4 flex-wrap">
        <span class="inline-flex items-center gap-1.5">
          <span class="w-3 h-3 rounded bg-teal-700"></span> Pimpinan &amp; Kepala Unit
        </span>
        <span class="inline-flex items-center gap-1.5">
          <span class="w-3 h-3 rounded bg-slate-600"></span> Staf &amp; Pelaksana
        </span>
      </div>
      <?php if ($hasOrphanTopPeers): ?>
        <span>Tip: sebagian jabatan belum diisi <strong>Atasan Langsung</strong> — otomatis disusun di bawah <?= esc($topNode['jabatan']) ?>.</span>
      <?php endif; ?>
    </div>
  </div>

  <!-- TAB 2: TABEL & FORM -->
  <div x-show="tab === 'tabel'" x-cloak class="space-y-5">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 text-sm">
      <?php if (session()->get('role_slug') === 'admin_kelurahan'): ?>
      <form method="post" action="<?= site_url('struktur/periode') ?>" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 shadow-sm">
        <?= csrf_field() ?><h2 class="font-bold text-slate-900">Tambah Periode Kepengurusan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Periode</label><input type="text" name="nama" placeholder="2029-2034" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Mulai</label><input type="date" name="tanggal_mulai" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Selesai</label><input type="date" name="tanggal_selesai" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
        </div>
        <button class="rounded-xl bg-slate-900 text-white px-4 py-2 font-semibold cursor-pointer">Simpan Periode</button>
      </form>
      <?php endif; ?>

      <form method="post" action="<?= site_url('struktur') ?>" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 shadow-sm">
        <?= csrf_field() ?><h2 class="font-bold text-slate-900">Tambah Jabatan</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Periode</label><select name="periode_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2"><?php foreach ($periode as $p): ?><option value="<?= esc($p['id']) ?>"><?= esc($p['nama']) ?></option><?php endforeach; ?></select></div>
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Atasan Langsung</label><select name="atasan_id" class="w-full rounded-xl border border-slate-200 px-3 py-2"><option value="">Tanpa atasan</option><?php foreach ($struktur as $s): ?><option value="<?= esc($s['id']) ?>"><?= esc($s['jabatan']) ?> (<?= esc($s['nama_pejabat']) ?>)</option><?php endforeach; ?></select></div>
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Jabatan</label><input type="text" name="jabatan" placeholder="Contoh: Sekretaris" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pejabat</label><input type="text" name="nama_pejabat" placeholder="Nama lengkap" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
        </div>
        <button class="rounded-xl bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 font-semibold cursor-pointer">Simpan Jabatan</button>
      </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 uppercase">
          <tr><th>Periode</th><th>Unit</th><th>Jabatan</th><th>Pejabat</th><th>Atasan</th><th class="text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($struktur as $s): $unit = $s['kampung_nama'] ? 'Kampung ' . $s['kampung_nama'] : 'Kelurahan'; ?>
            <tr>
              <td><?= esc($s['periode_nama']) ?></td>
              <td class="text-slate-600"><?= esc($unit) ?></td>
              <td class="font-semibold text-slate-900"><?= esc($s['jabatan']) ?></td>
              <td><?= esc($s['nama_pejabat']) ?></td>
              <td class="text-slate-500"><?= esc($s['atasan_jabatan'] ?? '—') ?></td>
              <td class="text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <button type="button" title="Lihat Detail"
                          @click='ds = <?= htmlspecialchars(json_encode(["id"=>(int)$s["id"],"periode"=>$s["periode_nama"],"unit"=>$unit,"jabatan"=>$s["jabatan"],"pejabat"=>$s["nama_pejabat"],"atasan"=>$s["atasan_jabatan"]??"Tidak ada (Pucuk Pimpinan)"]), ENT_QUOTES) ?>; es = <?= htmlspecialchars(json_encode(["id"=>(int)$s["id"],"jabatan"=>$s["jabatan"],"nama_pejabat"=>$s["nama_pejabat"],"atasan_id"=>(string)($s["atasan_id"]??"")]), ENT_QUOTES) ?>; detailOpen = true'
                          class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg>
                  </button>
                  <button type="button" title="Edit Jabatan"
                          @click='es = <?= htmlspecialchars(json_encode(["id"=>(int)$s["id"],"jabatan"=>$s["jabatan"],"nama_pejabat"=>$s["nama_pejabat"],"atasan_id"=>(string)($s["atasan_id"]??"")]), ENT_QUOTES) ?>; editOpen = true'
                          class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-teal-600 hover:bg-slate-100 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.1 2.1 0 012.97 2.97L7.5 18.79 3 20l1.21-4.5L16.862 3.487z"/></svg>
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Detail -->
  <div x-show="detailOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="detailOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-sm w-full shadow-xl space-y-4">
      <div class="border-b border-slate-100 pb-3">
        <h3 class="font-bold text-base text-slate-900" x-text="ds.jabatan"></h3>
        <p class="text-xs text-slate-500 mt-0.5" x-text="ds.unit"></p>
      </div>
      <dl class="space-y-2.5 text-xs">
        <div><dt class="text-slate-500">Nama Pejabat</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="ds.pejabat"></dd></div>
        <div><dt class="text-slate-500">Periode</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="ds.periode"></dd></div>
        <div><dt class="text-slate-500">Atasan Langsung</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="ds.atasan"></dd></div>
      </dl>
      <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
        <button type="button" @click="detailOpen=false; editOpen=true" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">Edit</button>
        <button type="button" @click="detailOpen=false" class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold cursor-pointer">Tutup</button>
      </div>
    </div>
  </div>

  <!-- Modal Edit -->
  <div x-show="editOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="editOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <h3 class="font-bold text-base text-slate-900">Edit Jabatan</h3>
      <form method="post" :action="'<?= site_url('struktur/') ?>' + es.id + '/update'" class="space-y-3 text-sm">
        <?= csrf_field() ?>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Jabatan</label><input type="text" name="jabatan" x-model="es.jabatan" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pejabat</label><input type="text" name="nama_pejabat" x-model="es.nama_pejabat" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Atasan Langsung</label><select name="atasan_id" x-model="es.atasan_id" class="w-full rounded-xl border border-slate-200 px-3 py-2"><option value="">Tanpa atasan</option><?php foreach ($struktur as $opt): ?><option value="<?= esc($opt['id']) ?>"><?= esc($opt['jabatan']) ?> (<?= esc($opt['nama_pejabat']) ?>)</option><?php endforeach; ?></select></div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="editOpen=false" class="px-4 py-2 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">Batal</button>
          <button class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold cursor-pointer">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>