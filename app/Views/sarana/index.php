<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div x-data="{ detailOpen: false, ds: {}, editOpen: false, es: {} }" class="space-y-5">
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="flex justify-between items-center mb-4">
      <div>
        <h2 class="text-base font-bold">Tambah Sarana Umum</h2>
        <p class="text-xs text-slate-500 mt-0.5">Catat fasilitas umum seperti posyandu, balai warga, jalan, atau drainase.</p>
      </div>
      <a href="<?= site_url('laporan/sarana') ?>" target="_blank" class="rounded-xl border px-4 py-1.5 text-xs font-semibold hover:bg-slate-50 transition">Cetak Rekap</a>
    </div>
    <form method="post" action="<?= site_url('sarana') ?>" class="grid grid-cols-1 md:grid-cols-3 gap-3.5 text-sm">
      <?= csrf_field() ?>
      <?php if (session()->get('role_slug') === 'admin_kelurahan'): ?>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kampung</label><select name="kampung_id" required class="w-full rounded-xl border px-3 py-2"><?php foreach ($kampung as $kp): ?><option value="<?= esc($kp['id']) ?>">Kampung <?= esc($kp['nama']) ?></option><?php endforeach; ?></select></div>
      <?php endif; ?>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Sarana</label><input type="text" name="nama" placeholder="Contoh: Posyandu Melati 1" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Fasilitas</label><input type="text" name="jenis" placeholder="Kesehatan / Umum" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label><input type="text" name="lokasi" placeholder="Contoh: RT 001 / RW 001" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kondisi Saat Ini</label><select name="kondisi" class="w-full rounded-xl border px-3 py-2"><option value="baik">Baik</option><option value="rusak_ringan">Rusak Ringan</option><option value="rusak_berat">Rusak Berat</option></select></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan (Opsional)</label><input type="text" name="keterangan" placeholder="Catatan kerusakan/perawatan" class="w-full rounded-xl border px-3 py-2"></div>
      <div class="md:col-span-3 flex justify-end"><button class="rounded-xl bg-indigo-600 text-white px-5 py-2 font-semibold cursor-pointer">Simpan Sarana</button></div>
    </form>
  </div>

  <?php
    $f = $filters ?? ['q' => '', 'kondisi' => '', 'jenis' => '', 'kampung_id' => 0];
    $hasFilter = ($f['q'] !== '' || $f['kondisi'] !== '' || $f['jenis'] !== '' || $f['kampung_id'] > 0);
  ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm space-y-3">
    <div class="flex items-center gap-2">
      <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Cari &amp; Filter Sarana</span>
      <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-50 text-indigo-700 tabular-nums"><?= count($sarana) ?> sarana</span>
    </div>
    <form method="get" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 text-sm">
      <div class="lg:col-span-2 relative">
        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
        <input type="text" name="q" value="<?= esc($f['q']) ?>" placeholder="Cari nama, jenis, lokasi, atau catatan..." class="w-full rounded-xl border pl-9 pr-3 py-2 text-sm">
      </div>
      <select name="kondisi" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Kondisi</option>
        <option value="baik" <?= $f['kondisi'] === 'baik' ? 'selected' : '' ?>>Baik</option>
        <option value="rusak" <?= $f['kondisi'] === 'rusak' ? 'selected' : '' ?>>Semua Rusak (Ringan &amp; Berat)</option>
        <option value="rusak_ringan" <?= $f['kondisi'] === 'rusak_ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
        <option value="rusak_berat" <?= $f['kondisi'] === 'rusak_berat' ? 'selected' : '' ?>>Rusak Berat</option>
      </select>
      <select name="jenis" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Jenis</option>
        <?php foreach (($jenisList ?? []) as $jn): ?>
          <option value="<?= esc($jn) ?>" <?= $f['jenis'] === $jn ? 'selected' : '' ?>><?= esc($jn) ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (session()->get('role_slug') === 'admin_kelurahan'): ?>
      <select name="kampung_id" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Kampung</option>
        <?php foreach (($kampung ?? []) as $kp): ?>
          <option value="<?= esc($kp['id']) ?>" <?= $f['kampung_id'] === (int) $kp['id'] ? 'selected' : '' ?>>Kampung <?= esc($kp['nama']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php endif; ?>
      <div class="flex gap-2 <?= session()->get('role_slug') === 'admin_kelurahan' ? '' : 'lg:col-span-2' ?>">
        <button class="flex-1 rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold cursor-pointer">Filter</button>
        <?php if ($hasFilter): ?>
          <a href="<?= site_url('sarana') ?>" class="rounded-xl border px-3.5 py-2 text-sm font-semibold hover:bg-slate-50 transition inline-flex items-center">Reset</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left">
      <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 uppercase">
        <tr><th>Nama</th><th>Jenis</th><th>Kampung</th><th>Lokasi</th><th>Kondisi</th><th class="text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($sarana as $s):
          $sc = match($s['kondisi']) { 'baik' => 'bg-emerald-50 text-emerald-700', 'rusak_ringan' => 'bg-amber-50 text-amber-700', default => 'bg-rose-50 text-rose-700' };
        ?>
          <tr>
            <td class="font-semibold text-slate-900"><?= esc($s['nama']) ?></td>
            <td><?= esc($s['jenis']) ?></td>
            <td><?= esc($s['kampung_nama']) ?></td>
            <td class="text-slate-600"><?= esc($s['lokasi']) ?></td>
            <td><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize <?= $sc ?>"><?= esc(str_replace('_', ' ', $s['kondisi'])) ?></span></td>
            <td class="text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5">
                <button type="button" title="Lihat Detail Sarana"
                        @click='ds = <?= htmlspecialchars(json_encode([
                          "nama" => $s["nama"],
                          "jenis" => $s["jenis"],
                          "kampung" => "Kampung " . $s["kampung_nama"],
                          "lokasi" => $s["lokasi"],
                          "kondisi" => ucwords(str_replace("_", " ", $s["kondisi"])),
                          "keterangan" => $s["keterangan"] ?: "-",
                        ]), ENT_QUOTES) ?>; detailOpen = true'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg>
                </button>
                <button type="button" title="Edit Sarana"
                        @click='es = <?= htmlspecialchars(json_encode(["id"=>(int)$s["id"],"nama"=>$s["nama"],"jenis"=>$s["jenis"],"lokasi"=>$s["lokasi"],"kondisi"=>$s["kondisi"],"keterangan"=>$s["keterangan"]??""]), ENT_QUOTES) ?>; editOpen = true'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-indigo-600 hover:bg-indigo-50 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.1 2.1 0 012.97 2.97L7.5 18.79 3 20l1.21-4.5L16.862 3.487z"/></svg>
                </button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($sarana)): ?><tr><td colspan="6" class="px-4 py-8 text-center text-slate-400 text-sm">Tidak ada sarana umum yang cocok dengan filter.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal Detail Sarana -->
  <div x-show="detailOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="detailOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <div class="flex items-start justify-between border-b border-slate-100 pb-3">
        <div>
          <h3 class="font-bold text-base text-slate-900" x-text="ds.nama"></h3>
          <p class="text-xs text-slate-500 mt-0.5" x-text="ds.kampung"></p>
        </div>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold" :class="ds.kondisi === 'Baik' ? 'bg-emerald-50 text-emerald-700' : (ds.kondisi === 'Rusak Ringan' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700')" x-text="ds.kondisi"></span>
      </div>
      <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
        <div><dt class="text-slate-500">Jenis Fasilitas</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="ds.jenis"></dd></div>
        <div><dt class="text-slate-500">Lokasi</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="ds.lokasi"></dd></div>
        <div class="col-span-2"><dt class="text-slate-500">Keterangan / Catatan</dt><dd class="font-semibold text-slate-900 mt-0.5 whitespace-pre-wrap" x-text="ds.keterangan"></dd></div>
      </dl>
      <div class="flex justify-end pt-2 border-t border-slate-100">
        <button type="button" @click="detailOpen=false" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Tutup</button>
      </div>
    </div>
  </div>

  <!-- Modal Edit Sarana -->
  <div x-show="editOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="editOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <h3 class="font-bold text-base">Edit Sarana Umum</h3>
      <form method="post" :action="'<?= site_url('sarana/') ?>' + es.id + '/update'" class="space-y-3 text-sm">
        <?= csrf_field() ?>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Sarana</label><input type="text" name="nama" x-model="es.nama" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Jenis</label><input type="text" name="jenis" x-model="es.jenis" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label><input type="text" name="lokasi" x-model="es.lokasi" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kondisi</label><select name="kondisi" x-model="es.kondisi" class="w-full rounded-xl border px-3 py-2"><option value="baik">Baik</option><option value="rusak_ringan">Rusak Ringan</option><option value="rusak_berat">Rusak Berat</option></select></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan</label><input type="text" name="keterangan" x-model="es.keterangan" class="w-full rounded-xl border px-3 py-2"></div>
        <div class="flex justify-end gap-2 pt-2"><button type="button" @click="editOpen=false" class="px-4 py-2 rounded-xl border cursor-pointer hover:bg-slate-50">Batal</button><button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold cursor-pointer">Simpan</button></div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
