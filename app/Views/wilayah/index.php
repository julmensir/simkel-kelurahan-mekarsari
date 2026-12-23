<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php
// Kelompokkan data hierarki Kampung -> RW -> RT di sisi tampilan
$rwByKampung = [];
foreach ($rwList as $rw) {
    $rwByKampung[(int) $rw['kampung_id']][] = $rw;
}
$rtByRw = [];
foreach ($rtList as $r) {
    $rtByRw[(int) $r['rw_id']][] = $r;
}
$allKampungIds = array_map(static fn ($kp) => (int) $kp['id'], $kampung);
$firstKampungId = ! empty($kampung) ? (int) $kampung[0]['id'] : 0;
?>

<style>
  .wil-tree ul { position: relative; padding-left: 1.5rem; margin-top: 0.75rem; }
  .wil-tree ul::before {
    content: ""; position: absolute; left: 0.65rem; top: 0; bottom: 1rem;
    border-left: 2px solid var(--border, #cbd5e1);
  }
  .wil-tree li { position: relative; padding-top: 0.5rem; }
  .wil-tree li::before {
    content: ""; position: absolute; left: -0.85rem; top: 1.6rem; width: 0.85rem;
    border-top: 2px solid var(--border, #cbd5e1);
  }
</style>

<div x-data="{
  mode: localStorage.getItem('simkel_wilayah_mode') || 'kartu',
  setMode(m) {
    this.mode = m;
    localStorage.setItem('simkel_wilayah_mode', m);
  },
  showAddForm: false,
  editType: '',
  editId: 0,
  editNama: '',
  editNomor: '',
  editParent: '',
  openIds: <?= htmlspecialchars(json_encode($allKampungIds), ENT_QUOTES) ?>,
  activeTab: <?= $firstKampungId ?>,
  search: '',
  toggle(id) {
    if (this.openIds.includes(id)) {
      this.openIds = this.openIds.filter(i => i !== id);
    } else {
      this.openIds.push(id);
    }
  },
  expandAll() { this.openIds = <?= htmlspecialchars(json_encode($allKampungIds), ENT_QUOTES) ?>; },
  collapseAll() { this.openIds = []; },
  match(text) {
    const q = this.search.trim().toLowerCase();
    return q === '' || text.toLowerCase().includes(q);
  }
}" class="space-y-5">

  <!-- Toolbar Utama: Ringkasan + Switcher 3 Mode + Tambah Wilayah -->
  <div class="bg-white rounded-2xl border border-slate-200 px-4 py-3 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <div class="flex items-center gap-2.5 flex-wrap">
      <h2 class="font-bold text-sm text-slate-900">Struktur Wilayah</h2>
      <span class="text-xs px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 font-medium">
        <?= count($kampung) ?> Kampung · <?= count($rwList) ?> RW · <?= count($rtList) ?> RT
      </span>
    </div>

    <div class="flex items-center gap-2 flex-wrap">
      <!-- Switcher 3 Mode -->
      <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200 gap-1">
        <button type="button" @click="setMode('kartu')"
                :class="mode === 'kartu' ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-colors cursor-pointer">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="6" rx="1.5"/><rect x="3" y="14" width="18" height="6" rx="1.5"/>
          </svg>
          <span>Kartu</span>
        </button>
        <button type="button" @click="setMode('tab')"
                :class="mode === 'tab' ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-colors cursor-pointer">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h6l2 2h10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/>
          </svg>
          <span>Tab</span>
        </button>
        <button type="button" @click="setMode('tree')"
                :class="mode === 'tree' ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-bold flex items-center gap-1.5 transition-colors cursor-pointer">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v5m0 0H6v4m6-4h6v4M6 12v4m12-4v4"/>
            <rect x="9" y="2" width="6" height="4" rx="1"/><rect x="3" y="16" width="6" height="4" rx="1"/><rect x="15" y="16" width="6" height="4" rx="1"/>
          </svg>
          <span>Bagan Pohon</span>
        </button>
      </div>

      <!-- Tombol Tambah Wilayah -->
      <button type="button" @click="showAddForm = !showAddForm"
              class="px-3.5 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold cursor-pointer shrink-0 transition-colors">
        <span x-text="showAddForm ? 'Tutup Form' : '+ Tambah Wilayah'"></span>
      </button>
    </div>
  </div>

  <!-- Form Tambah Wilayah Cepat (Collapsible, dipakai bersama di semua mode) -->
  <div x-show="showAddForm" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-4 text-sm">
    <form method="post" action="<?= site_url('wilayah/kampung') ?>" class="bg-white rounded-2xl border border-slate-200 p-4 space-y-2.5 shadow-sm">
      <?= csrf_field() ?>
      <label class="block text-xs font-bold text-slate-700">Tambah Kampung Baru</label>
      <div class="flex gap-2">
        <input type="text" name="nama" placeholder="Nama kampung" required class="flex-1 min-w-0 rounded-xl border border-slate-200 px-3 py-2 text-sm">
        <button class="rounded-xl bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 font-semibold shrink-0 cursor-pointer">+ Tambah</button>
      </div>
    </form>

    <form method="post" action="<?= site_url('wilayah/rw') ?>" class="bg-white rounded-2xl border border-slate-200 p-4 space-y-2.5 shadow-sm">
      <?= csrf_field() ?>
      <label class="block text-xs font-bold text-slate-700">Tambah RW Baru</label>
      <div class="flex gap-2">
        <select name="kampung_id" required class="flex-1 min-w-0 rounded-xl border border-slate-200 px-2.5 py-2 text-sm">
          <?php foreach ($kampung as $kp): ?><option value="<?= esc($kp['id']) ?>"><?= esc($kp['nama']) ?></option><?php endforeach; ?>
        </select>
        <input type="text" name="nomor" maxlength="3" placeholder="004" required class="w-20 rounded-xl border border-slate-200 px-3 py-2 text-sm">
        <button class="rounded-xl bg-teal-600 hover:bg-teal-700 text-white px-3.5 py-2 font-semibold shrink-0 cursor-pointer">+ RW</button>
      </div>
    </form>

    <form method="post" action="<?= site_url('wilayah/rt') ?>" class="bg-white rounded-2xl border border-slate-200 p-4 space-y-2.5 shadow-sm">
      <?= csrf_field() ?>
      <label class="block text-xs font-bold text-slate-700">Tambah RT Baru</label>
      <div class="flex gap-2">
        <select name="rw_id" required class="flex-1 min-w-0 rounded-xl border border-slate-200 px-2.5 py-2 text-sm">
          <?php foreach ($rwList as $rw): ?><option value="<?= esc($rw['id']) ?>"><?= esc($rw['kampung_nama']) ?> RW <?= esc($rw['nomor']) ?></option><?php endforeach; ?>
        </select>
        <input type="text" name="nomor" maxlength="3" placeholder="003" required class="w-20 rounded-xl border border-slate-200 px-3 py-2 text-sm">
        <button class="rounded-xl bg-teal-600 hover:bg-teal-700 text-white px-3.5 py-2 font-semibold shrink-0 cursor-pointer">+ RT</button>
      </div>
    </form>
  </div>

  <!-- =========================================================
       MODE 1: KARTU HIERARKI (ACCORDION)
       ========================================================= -->
  <div x-show="mode === 'kartu'" class="space-y-4">
    <!-- Filter & Buka/Tutup Semua (Sejajar Penuh dengan Kartu Kampung) -->
    <div class="bg-white rounded-2xl border border-slate-200 px-4 py-3 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div class="relative flex-1 max-w-md">
        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
        </svg>
        <input type="text" x-model="search" placeholder="Cari kampung, RW, atau RT..."
               class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-8 py-2 text-xs text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-teal-600 transition-colors">
        <button type="button" x-show="search.length > 0" @click="search = ''" title="Bersihkan pencarian"
                class="absolute right-2.5 top-1/2 -translate-y-1/2 w-5 h-5 rounded-full text-slate-400 hover:bg-slate-200 hover:text-slate-700 flex items-center justify-center cursor-pointer">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
      <div class="inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200 gap-1 shrink-0 self-start sm:self-auto">
        <button type="button" @click="expandAll()"
                :class="openIds.length === <?= count($kampung) ?> && <?= count($kampung) ?> > 0 ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer whitespace-nowrap">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="m7 11 5-5 5 5M7 18l5-5 5 5"/>
          </svg>
          <span>Buka Semua</span>
        </button>
        <button type="button" @click="collapseAll()"
                :class="openIds.length === 0 ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-200'"
                class="px-3 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer whitespace-nowrap">
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="m7 6 5 5 5-5M7 13l5 5 5-5"/>
          </svg>
          <span>Tutup Semua</span>
        </button>
      </div>
    </div>

    <?php foreach ($kampung as $kp): ?>
      <?php
        $kpId = (int) $kp['id'];
        $rws = $rwByKampung[$kpId] ?? [];
        $isKosong = ((int) $kp['total_rw'] === 0 && (int) $kp['total_rt'] === 0 && (int) $kp['total_kk'] === 0);

        $searchBlob = $kp['nama'];
        foreach ($rws as $rwItem) {
            $searchBlob .= ' rw ' . $rwItem['nomor'] . ' rw' . $rwItem['nomor'];
            foreach ($rtByRw[(int) $rwItem['id']] ?? [] as $rtItem) {
                $searchBlob .= ' rt ' . $rtItem['rt_nomor'] . ' rt' . $rtItem['rt_nomor'];
            }
        }
      ?>
      <section x-show="match(<?= htmlspecialchars(json_encode($searchBlob), ENT_QUOTES) ?>)"
               class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Header Kampung -->
        <div class="px-5 py-4 flex items-center justify-between gap-3 cursor-pointer hover:bg-slate-50 transition-colors"
             @click="toggle(<?= $kpId ?>)">
          <div class="flex items-center gap-3.5 min-w-0">
            <div class="w-10 h-10 rounded-xl bg-teal-600/15 text-teal-600 flex items-center justify-center shrink-0">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11z"/>
                <circle cx="12" cy="10" r="2.5"/>
              </svg>
            </div>
            <div class="min-w-0">
              <div class="flex items-center gap-2 flex-wrap">
                <p class="text-[10px] font-bold uppercase tracking-wider text-teal-600">Kampung</p>
                <span class="text-[11px] px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-medium">
                  <?= (int) $kp['total_rw'] ?> RW · <?= (int) $kp['total_rt'] ?> RT · <?= (int) $kp['total_kk'] ?> KK
                </span>
              </div>
              <h3 class="text-lg font-bold text-slate-900 truncate mt-0.5"><?= esc($kp['nama']) ?></h3>
            </div>
          </div>

          <div class="flex items-center gap-1.5 shrink-0" @click.stop>
            <button type="button" title="Edit Kampung"
                    @click="editType='kampung'; editId=<?= $kpId ?>; editNama=<?= htmlspecialchars(json_encode($kp['nama']), ENT_QUOTES) ?>;"
                    class="w-8 h-8 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 flex items-center justify-center cursor-pointer transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L7.5 19.79 3 21l1.21-4.5L16.862 4.487z"/>
              </svg>
            </button>
            <?php if ($isKosong): ?>
              <form method="post" action="<?= site_url('wilayah/kampung/' . $kpId . '/delete') ?>"
                    onsubmit="return confirm('Hapus kampung kosong <?= esc($kp['nama'], 'js') ?>?')">
                <?= csrf_field() ?>
                <button type="submit" title="Hapus Kampung Kosong"
                        class="w-8 h-8 rounded-lg border border-slate-200 text-rose-500 hover:bg-rose-50 flex items-center justify-center cursor-pointer transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/>
                  </svg>
                </button>
              </form>
            <?php endif; ?>
            <button type="button" @click="toggle(<?= $kpId ?>)" title="Tampilkan / Sembunyikan RW & RT"
                    class="w-8 h-8 rounded-lg text-slate-400 hover:bg-slate-100 flex items-center justify-center cursor-pointer transition-transform duration-200"
                    :class="openIds.includes(<?= $kpId ?>) ? 'rotate-180' : ''">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- Isi: Grid Kartu RW + Chip RT -->
        <div x-show="openIds.includes(<?= $kpId ?>)" class="px-5 pb-5 pt-2 border-t border-slate-200 bg-slate-50">
          <?php if (empty($rws)): ?>
            <p class="text-xs text-slate-500 py-3">Belum ada RW di kampung ini. Klik <strong>+ Tambah Wilayah</strong> di atas.</p>
          <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3.5 pt-2">
              <?php foreach ($rws as $rw): ?>
                <?php
                  $rwId = (int) $rw['id'];
                  $rts = $rtByRw[$rwId] ?? [];
                  $rwKosong = ((int) $rw['total_rt'] === 0);
                ?>
                <div class="bg-white rounded-xl border border-slate-200 p-3.5 flex flex-col gap-3">
                  <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                      <span class="px-2.5 py-1 rounded-lg bg-teal-600/15 text-teal-600 font-bold text-xs tracking-wide shrink-0">RW <?= esc($rw['nomor']) ?></span>
                      <span class="text-xs text-slate-500 truncate"><?= (int) $rw['total_rt'] ?> RT</span>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                      <button type="button" title="Edit RW <?= esc($rw['nomor']) ?>"
                              @click="editType='rw'; editId=<?= $rwId ?>; editNomor='<?= esc($rw['nomor']) ?>'; editParent='<?= $kpId ?>'"
                              class="w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-teal-600 flex items-center justify-center cursor-pointer transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L7.5 19.79 3 21l1.21-4.5L16.862 4.487z"/>
                        </svg>
                      </button>
                      <?php if ($rwKosong): ?>
                        <form method="post" action="<?= site_url('wilayah/rw/' . $rwId . '/delete') ?>"
                              onsubmit="return confirm('Hapus RW <?= esc($rw['nomor'], 'js') ?> di Kampung <?= esc($kp['nama'], 'js') ?>?')">
                          <?= csrf_field() ?>
                          <button type="submit" title="Hapus RW Kosong"
                                  class="w-7 h-7 rounded-lg text-rose-500 hover:bg-rose-50 flex items-center justify-center cursor-pointer transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/>
                            </svg>
                          </button>
                        </form>
                      <?php endif; ?>
                    </div>
                  </div>

                  <?php if (empty($rts)): ?>
                    <div class="rounded-lg border border-dashed border-slate-200 px-3 py-2 text-[11px] text-slate-400">Belum ada RT terdaftar</div>
                  <?php else: ?>
                    <div class="space-y-1.5">
                      <?php foreach ($rts as $r): ?>
                        <?php $rtId = (int) $r['id']; $rtKosong = ((int) $r['total_kk'] === 0); ?>
                        <div class="flex items-center justify-between gap-2 rounded-lg bg-slate-50 border border-slate-200 px-2.5 py-1.5 text-xs">
                          <div class="flex items-center gap-2 min-w-0">
                            <span class="w-1.5 h-1.5 rounded-full <?= $rtKosong ? 'bg-slate-400' : 'bg-teal-500' ?> shrink-0"></span>
                            <span class="font-semibold text-slate-900">RT <?= esc($r['rt_nomor']) ?></span>
                            <span class="text-[11px] text-slate-500"><?= (int) $r['total_kk'] ?> KK</span>
                          </div>
                          <div class="flex items-center gap-0.5 shrink-0">
                            <button type="button" title="Edit RT <?= esc($r['rt_nomor']) ?>"
                                    @click="editType='rt'; editId=<?= $rtId ?>; editNomor='<?= esc($r['rt_nomor']) ?>'; editParent='<?= $rwId ?>'"
                                    class="w-6 h-6 rounded-md text-slate-500 hover:bg-slate-100 hover:text-teal-600 flex items-center justify-center cursor-pointer transition-colors">
                              <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L7.5 19.79 3 21l1.21-4.5L16.862 4.487z"/>
                              </svg>
                            </button>
                            <?php if ($rtKosong): ?>
                              <form method="post" action="<?= site_url('wilayah/rt/' . $rtId . '/delete') ?>"
                                    onsubmit="return confirm('Hapus RT <?= esc($r['rt_nomor'], 'js') ?> di RW <?= esc($rw['nomor'], 'js') ?>?')">
                                <?= csrf_field() ?>
                                <button type="submit" title="Hapus RT Kosong"
                                        class="w-6 h-6 rounded-md text-rose-500 hover:bg-rose-50 flex items-center justify-center cursor-pointer transition-colors">
                                  <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/>
                                  </svg>
                                </button>
                              </form>
                            <?php endif; ?>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>

  <!-- =========================================================
       MODE 2: TAB PER KAMPUNG
       ========================================================= -->
  <div x-show="mode === 'tab'" x-cloak class="space-y-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-3 shadow-sm flex items-center gap-2 flex-wrap">
      <?php foreach ($kampung as $kp): ?>
        <?php $kpId = (int) $kp['id']; ?>
        <button type="button" @click="activeTab = <?= $kpId ?>"
                :class="activeTab === <?= $kpId ?> ? 'bg-teal-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                class="px-4 py-2 rounded-xl text-xs font-bold flex items-center gap-2 transition-colors cursor-pointer">
          <span><?= esc($kp['nama']) ?></span>
          <span :class="activeTab === <?= $kpId ?> ? 'bg-white/20 text-white' : 'bg-white text-slate-500'"
                class="px-1.5 py-0.5 rounded-md text-[10px]"><?= (int) $kp['total_rw'] ?> RW</span>
        </button>
      <?php endforeach; ?>
    </div>

    <?php foreach ($kampung as $kp): ?>
      <?php
        $kpId = (int) $kp['id'];
        $rws = $rwByKampung[$kpId] ?? [];
        $isKosong = ((int) $kp['total_rw'] === 0 && (int) $kp['total_rt'] === 0 && (int) $kp['total_kk'] === 0);
      ?>
      <section x-show="activeTab === <?= $kpId ?>" class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-teal-600">Kampung Aktif</p>
            <h2 class="text-2xl font-bold text-slate-900 mt-0.5"><?= esc($kp['nama']) ?></h2>
            <p class="text-xs text-slate-500 mt-1"><?= (int) $kp['total_rw'] ?> RW · <?= (int) $kp['total_rt'] ?> RT · <?= (int) $kp['total_kk'] ?> KK</p>
          </div>
          <div class="flex items-center gap-2 shrink-0">
            <button type="button"
                    @click="editType='kampung'; editId=<?= $kpId ?>; editNama=<?= htmlspecialchars(json_encode($kp['nama']), ENT_QUOTES) ?>;"
                    class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">Edit Nama</button>
            <?php if ($isKosong): ?>
              <form method="post" action="<?= site_url('wilayah/kampung/' . $kpId . '/delete') ?>"
                    onsubmit="return confirm('Hapus kampung kosong <?= esc($kp['nama'], 'js') ?>?')">
                <?= csrf_field() ?>
                <button type="submit" class="px-3.5 py-2 rounded-xl border border-rose-200 text-xs font-semibold text-rose-500 hover:bg-rose-50 cursor-pointer">Hapus Kampung</button>
              </form>
            <?php endif; ?>
          </div>
        </div>

        <?php if (empty($rws)): ?>
          <div class="bg-white rounded-2xl border border-dashed border-slate-200 p-10 text-center text-sm text-slate-400">
            Belum ada RW di kampung <?= esc($kp['nama']) ?>. Klik <strong>+ Tambah Wilayah</strong> di atas untuk menambah.
          </div>
        <?php else: ?>
          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
            <?php foreach ($rws as $rw): ?>
              <?php
                $rwId = (int) $rw['id'];
                $rts = $rtByRw[$rwId] ?? [];
                $rwKosong = ((int) $rw['total_rt'] === 0);
              ?>
              <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                  <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg bg-teal-600/15 text-teal-600 font-bold text-xs">RW <?= esc($rw['nomor']) ?></span>
                    <span class="text-xs text-slate-500"><?= (int) $rw['total_rt'] ?> RT</span>
                  </div>
                  <div class="flex items-center gap-1">
                    <button type="button" title="Edit RW"
                            @click="editType='rw'; editId=<?= $rwId ?>; editNomor='<?= esc($rw['nomor']) ?>'; editParent='<?= $kpId ?>'"
                            class="w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-teal-600 flex items-center justify-center cursor-pointer">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L7.5 19.79 3 21l1.21-4.5L16.862 4.487z"/></svg>
                    </button>
                    <?php if ($rwKosong): ?>
                      <form method="post" action="<?= site_url('wilayah/rw/' . $rwId . '/delete') ?>"
                            onsubmit="return confirm('Hapus RW <?= esc($rw['nomor'], 'js') ?>?')">
                        <?= csrf_field() ?>
                        <button type="submit" title="Hapus RW Kosong"
                                class="w-7 h-7 rounded-lg text-rose-500 hover:bg-rose-50 flex items-center justify-center cursor-pointer">
                          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
                        </button>
                      </form>
                    <?php endif; ?>
                  </div>
                </div>

                <?php if (empty($rts)): ?>
                  <p class="text-xs text-slate-400 italic py-2">Belum ada RT terdaftar.</p>
                <?php else: ?>
                  <div class="grid grid-cols-1 gap-2">
                    <?php foreach ($rts as $r): ?>
                      <?php $rtId = (int) $r['id']; $rtKosong = ((int) $r['total_kk'] === 0); ?>
                      <div class="flex items-center justify-between gap-2 rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-xs">
                        <div class="flex items-center gap-2">
                          <span class="w-2 h-2 rounded-full <?= $rtKosong ? 'bg-slate-400' : 'bg-teal-500' ?>"></span>
                          <span class="font-bold text-slate-900">RT <?= esc($r['rt_nomor']) ?></span>
                          <span class="text-slate-500">· <?= (int) $r['total_kk'] ?> KK</span>
                        </div>
                        <div class="flex items-center gap-0.5">
                          <button type="button" title="Edit RT"
                                  @click="editType='rt'; editId=<?= $rtId ?>; editNomor='<?= esc($r['rt_nomor']) ?>'; editParent='<?= $rwId ?>'"
                                  class="w-6 h-6 rounded-md text-slate-500 hover:bg-slate-100 hover:text-teal-600 flex items-center justify-center cursor-pointer">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L7.5 19.79 3 21l1.21-4.5L16.862 4.487z"/></svg>
                          </button>
                          <?php if ($rtKosong): ?>
                            <form method="post" action="<?= site_url('wilayah/rt/' . $rtId . '/delete') ?>"
                                  onsubmit="return confirm('Hapus RT <?= esc($r['rt_nomor'], 'js') ?>?')">
                              <?= csrf_field() ?>
                              <button type="submit" title="Hapus RT Kosong"
                                      class="w-6 h-6 rounded-md text-rose-500 hover:bg-rose-50 flex items-center justify-center cursor-pointer">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
                              </button>
                            </form>
                          <?php endif; ?>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    <?php endforeach; ?>
  </div>

  <!-- =========================================================
       MODE 3: BAGAN POHON VISUAL (TREE)
       ========================================================= -->
  <div x-show="mode === 'tree'" x-cloak class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm overflow-x-auto wil-tree">
    <div class="inline-flex items-center gap-3 px-4 py-3 rounded-2xl bg-teal-600 text-white shadow-sm">
      <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
        </svg>
      </div>
      <div>
        <p class="text-[10px] font-bold uppercase tracking-wider text-white/80">Kelurahan</p>
        <p class="text-sm font-bold leading-tight">Kelurahan Mekarsari</p>
        <p class="text-[11px] text-white/80"><?= count($kampung) ?> Kampung · <?= count($rwList) ?> RW · <?= count($rtList) ?> RT</p>
      </div>
    </div>

    <ul>
      <?php foreach ($kampung as $kp): ?>
        <?php
          $kpId = (int) $kp['id'];
          $rws = $rwByKampung[$kpId] ?? [];
          $isKosong = ((int) $kp['total_rw'] === 0 && (int) $kp['total_rt'] === 0 && (int) $kp['total_kk'] === 0);
        ?>
        <li>
          <div class="inline-flex items-center justify-between gap-4 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 min-w-[260px]">
            <div>
              <p class="text-[10px] font-bold uppercase tracking-wider text-teal-600">Kampung</p>
              <p class="text-sm font-bold text-slate-900"><?= esc($kp['nama']) ?></p>
              <p class="text-[11px] text-slate-500"><?= (int) $kp['total_rw'] ?> RW · <?= (int) $kp['total_rt'] ?> RT · <?= (int) $kp['total_kk'] ?> KK</p>
            </div>
            <div class="flex items-center gap-1 shrink-0">
              <button type="button" title="Edit Kampung"
                      @click="editType='kampung'; editId=<?= $kpId ?>; editNama=<?= htmlspecialchars(json_encode($kp['nama']), ENT_QUOTES) ?>;"
                      class="w-7 h-7 rounded-lg border border-slate-200 text-slate-500 hover:bg-slate-100 hover:text-teal-600 flex items-center justify-center cursor-pointer">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L7.5 19.79 3 21l1.21-4.5L16.862 4.487z"/></svg>
              </button>
              <?php if ($isKosong): ?>
                <form method="post" action="<?= site_url('wilayah/kampung/' . $kpId . '/delete') ?>"
                      onsubmit="return confirm('Hapus kampung kosong <?= esc($kp['nama'], 'js') ?>?')">
                  <?= csrf_field() ?>
                  <button type="submit" title="Hapus Kampung Kosong"
                          class="w-7 h-7 rounded-lg border border-slate-200 text-rose-500 hover:bg-rose-50 flex items-center justify-center cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
                  </button>
                </form>
              <?php endif; ?>
            </div>
          </div>

          <?php if (! empty($rws)): ?>
            <ul>
              <?php foreach ($rws as $rw): ?>
                <?php
                  $rwId = (int) $rw['id'];
                  $rts = $rtByRw[$rwId] ?? [];
                  $rwKosong = ((int) $rw['total_rt'] === 0);
                ?>
                <li>
                  <div class="inline-flex items-center justify-between gap-3 px-3.5 py-2 rounded-xl bg-white border border-slate-200 shadow-sm min-w-[210px]">
                    <div class="flex items-center gap-2">
                      <span class="px-2 py-0.5 rounded-md bg-teal-600/15 text-teal-600 font-bold text-xs">RW <?= esc($rw['nomor']) ?></span>
                      <span class="text-[11px] text-slate-500"><?= (int) $rw['total_rt'] ?> RT</span>
                    </div>
                    <div class="flex items-center gap-1">
                      <button type="button" title="Edit RW"
                              @click="editType='rw'; editId=<?= $rwId ?>; editNomor='<?= esc($rw['nomor']) ?>'; editParent='<?= $kpId ?>'"
                              class="w-6 h-6 rounded-md text-slate-500 hover:bg-slate-100 hover:text-teal-600 flex items-center justify-center cursor-pointer">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L7.5 19.79 3 21l1.21-4.5L16.862 4.487z"/></svg>
                      </button>
                      <?php if ($rwKosong): ?>
                        <form method="post" action="<?= site_url('wilayah/rw/' . $rwId . '/delete') ?>"
                              onsubmit="return confirm('Hapus RW <?= esc($rw['nomor'], 'js') ?>?')">
                          <?= csrf_field() ?>
                          <button type="submit" title="Hapus RW Kosong"
                                  class="w-6 h-6 rounded-md text-rose-500 hover:bg-rose-50 flex items-center justify-center cursor-pointer">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
                          </button>
                        </form>
                      <?php endif; ?>
                    </div>
                  </div>

                  <?php if (! empty($rts)): ?>
                    <ul>
                      <?php foreach ($rts as $r): ?>
                        <?php $rtId = (int) $r['id']; $rtKosong = ((int) $r['total_kk'] === 0); ?>
                        <li>
                          <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-xs">
                            <span class="w-1.5 h-1.5 rounded-full <?= $rtKosong ? 'bg-slate-400' : 'bg-teal-500' ?>"></span>
                            <span class="font-semibold text-slate-900">RT <?= esc($r['rt_nomor']) ?></span>
                            <span class="text-[11px] text-slate-500"><?= (int) $r['total_kk'] ?> KK</span>
                            <div class="flex items-center gap-0.5 pl-1">
                              <button type="button" title="Edit RT"
                                      @click="editType='rt'; editId=<?= $rtId ?>; editNomor='<?= esc($r['rt_nomor']) ?>'; editParent='<?= $rwId ?>'"
                                      class="w-5 h-5 rounded text-slate-500 hover:bg-slate-100 hover:text-teal-600 flex items-center justify-center cursor-pointer">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487a2.1 2.1 0 1 1 2.97 2.97L7.5 19.79 3 21l1.21-4.5L16.862 4.487z"/></svg>
                              </button>
                              <?php if ($rtKosong): ?>
                                <form method="post" action="<?= site_url('wilayah/rt/' . $rtId . '/delete') ?>"
                                      onsubmit="return confirm('Hapus RT <?= esc($r['rt_nomor'], 'js') ?>?')">
                                  <?= csrf_field() ?>
                                  <button type="submit" title="Hapus RT Kosong"
                                          class="w-5 h-5 rounded text-rose-500 hover:bg-rose-50 flex items-center justify-center cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
                                  </button>
                                </form>
                              <?php endif; ?>
                            </div>
                          </div>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>

  <!-- Modal Edit Wilayah (Dipakai bersama di semua 3 mode) -->
  <div x-show="editType !== ''" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
    <div @click.away="editType = ''" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <h3 class="font-bold text-base text-slate-900" x-text="'Edit ' + editType.toUpperCase()"></h3>
      <form x-show="editType === 'kampung'" method="post" :action="'<?= site_url('wilayah/kampung/') ?>' + editId + '/update'" class="space-y-3 text-sm">
        <?= csrf_field() ?>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kampung</label><input type="text" name="nama" x-model="editNama" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
        <div class="flex justify-end gap-2"><button type="button" @click="editType=''" class="px-4 py-2 rounded-xl border border-slate-200 cursor-pointer">Batal</button><button class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold cursor-pointer">Simpan</button></div>
      </form>
      <form x-show="editType === 'rw'" method="post" :action="'<?= site_url('wilayah/rw/') ?>' + editId + '/update'" class="space-y-3 text-sm">
        <?= csrf_field() ?>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kampung</label><select name="kampung_id" x-model="editParent" class="w-full rounded-xl border border-slate-200 px-3 py-2"><?php foreach ($kampung as $kp): ?><option value="<?= esc($kp['id']) ?>"><?= esc($kp['nama']) ?></option><?php endforeach; ?></select></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nomor RW (3 digit)</label><input type="text" name="nomor" maxlength="3" x-model="editNomor" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
        <div class="flex justify-end gap-2"><button type="button" @click="editType=''" class="px-4 py-2 rounded-xl border border-slate-200 cursor-pointer">Batal</button><button class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold cursor-pointer">Simpan</button></div>
      </form>
      <form x-show="editType === 'rt'" method="post" :action="'<?= site_url('wilayah/rt/') ?>' + editId + '/update'" class="space-y-3 text-sm">
        <?= csrf_field() ?>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kampung &amp; RW</label><select name="rw_id" x-model="editParent" class="w-full rounded-xl border border-slate-200 px-3 py-2"><?php foreach ($rwList as $rw): ?><option value="<?= esc($rw['id']) ?>"><?= esc($rw['kampung_nama']) ?> — RW <?= esc($rw['nomor']) ?></option><?php endforeach; ?></select></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nomor RT (3 digit)</label><input type="text" name="nomor" maxlength="3" x-model="editNomor" required class="w-full rounded-xl border border-slate-200 px-3 py-2"></div>
        <div class="flex justify-end gap-2"><button type="button" @click="editType=''" class="px-4 py-2 rounded-xl border border-slate-200 cursor-pointer">Batal</button><button class="px-4 py-2 rounded-xl bg-teal-600 hover:bg-teal-700 text-white font-semibold cursor-pointer">Simpan</button></div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>