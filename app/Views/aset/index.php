<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div x-data="{ sumber: 'dibeli', detailOpen: false, da: {}, editOpen: false, ea: {} }" class="space-y-5">
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="flex justify-between items-center mb-4">
      <div>
        <h2 class="text-base font-bold">Tambah Aset Kelurahan</h2>
        <p class="text-xs text-slate-500 mt-0.5">Catat inventaris barang beserta sumber dana dan kondisinya.</p>
      </div>
      <a href="<?= site_url('laporan/aset') ?>" target="_blank" class="rounded-xl border px-4 py-1.5 text-xs font-semibold hover:bg-slate-50 transition">Cetak Rekap</a>
    </div>
    <form method="post" action="<?= site_url('aset') ?>" class="grid grid-cols-1 md:grid-cols-4 gap-3.5 text-sm">
      <?= csrf_field() ?>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kode Aset</label><input type="text" name="kode_aset" placeholder="AST-004" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Aset</label><input type="text" name="nama" placeholder="Contoh: Laptop Admin" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label><input type="text" name="kategori" placeholder="Elektronik / Mebel" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Sumber Perolehan</label><select name="sumber" x-model="sumber" class="w-full rounded-xl border px-3 py-2"><option value="dibeli">Dibeli</option><option value="hibah">Hibah</option><option value="swadaya">Swadaya</option><option value="lainnya">Lainnya</option></select></div>
      <div x-show="sumber === 'lainnya'" x-cloak class="md:col-span-2"><label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Sumber (Wajib)</label><input type="text" name="keterangan_sumber" placeholder="Jelaskan asal aset" :required="sumber === 'lainnya'" class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Perolehan</label><input type="date" name="tanggal_perolehan" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Unit</label><input type="number" name="jumlah" min="1" value="1" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Perolehan (Rp)</label><input type="number" name="nilai_perolehan" min="0" value="0" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kondisi</label><select name="kondisi" class="w-full rounded-xl border px-3 py-2"><option value="baik">Baik</option><option value="rusak_ringan">Rusak Ringan</option><option value="rusak_berat">Rusak Berat</option></select></div>
      <div class="md:col-span-3"><label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Penyimpanan</label><input type="text" name="lokasi" placeholder="Contoh: Ruang Sekretariat" class="w-full rounded-xl border px-3 py-2"></div>
      <div class="flex items-end"><button class="w-full rounded-xl bg-indigo-600 text-white px-4 py-2 font-semibold cursor-pointer">Simpan Aset</button></div>
    </form>
  </div>

  <?php
    $f = $filters ?? ['q' => '', 'kondisi' => '', 'sumber' => '', 'kategori' => ''];
    $hasFilter = ($f['q'] !== '' || $f['kondisi'] !== '' || $f['sumber'] !== '' || $f['kategori'] !== '');
  ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm space-y-3">
    <div class="flex items-center gap-2">
      <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Cari &amp; Filter Aset</span>
      <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-50 text-indigo-700 tabular-nums"><?= count($aset) ?> aset</span>
    </div>
    <form method="get" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 text-sm">
      <div class="lg:col-span-2 relative">
        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
        <input type="text" name="q" value="<?= esc($f['q']) ?>" placeholder="Cari kode, nama, atau lokasi aset..." class="w-full rounded-xl border pl-9 pr-3 py-2 text-sm">
      </div>
      <select name="kondisi" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Kondisi</option>
        <option value="baik" <?= $f['kondisi'] === 'baik' ? 'selected' : '' ?>>Baik</option>
        <option value="rusak" <?= $f['kondisi'] === 'rusak' ? 'selected' : '' ?>>Perlu Perbaikan (Semua Rusak)</option>
        <option value="rusak_ringan" <?= $f['kondisi'] === 'rusak_ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
        <option value="rusak_berat" <?= $f['kondisi'] === 'rusak_berat' ? 'selected' : '' ?>>Rusak Berat</option>
      </select>
      <select name="sumber" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Sumber</option>
        <option value="dibeli" <?= $f['sumber'] === 'dibeli' ? 'selected' : '' ?>>Dibeli</option>
        <option value="hibah" <?= $f['sumber'] === 'hibah' ? 'selected' : '' ?>>Hibah</option>
        <option value="swadaya" <?= $f['sumber'] === 'swadaya' ? 'selected' : '' ?>>Swadaya</option>
        <option value="lainnya" <?= $f['sumber'] === 'lainnya' ? 'selected' : '' ?>>Lainnya</option>
      </select>
      <select name="kategori" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Kategori</option>
        <?php foreach (($kategoris ?? []) as $kat): ?>
          <option value="<?= esc($kat) ?>" <?= $f['kategori'] === $kat ? 'selected' : '' ?>><?= esc($kat) ?></option>
        <?php endforeach; ?>
      </select>
      <div class="flex gap-2">
        <button class="flex-1 rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold cursor-pointer">Filter</button>
        <?php if ($hasFilter): ?>
          <a href="<?= site_url('aset') ?>" class="rounded-xl border px-3.5 py-2 text-sm font-semibold hover:bg-slate-50 transition inline-flex items-center">Reset</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left">
      <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 uppercase">
        <tr><th>Kode</th><th>Nama</th><th>Sumber</th><th>Jumlah</th><th>Nilai</th><th>Kondisi</th><th class="text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($aset as $a):
          $ac = match($a['kondisi']) { 'baik' => 'bg-emerald-50 text-emerald-700', 'rusak_ringan' => 'bg-amber-50 text-amber-700', default => 'bg-rose-50 text-rose-700' };
          $sb = match(strtolower($a['sumber'])) { 'dibeli' => 'bg-indigo-50 text-indigo-700', 'hibah' => 'bg-sky-50 text-sky-700', 'swadaya' => 'bg-amber-50 text-amber-700', 'lainnya' => 'bg-violet-50 text-violet-700', default => 'bg-slate-100 text-slate-700' };
        ?>
          <tr>
            <td class="font-mono text-xs"><?= esc($a['kode_aset']) ?></td>
            <td><p class="font-semibold text-slate-900"><?= esc($a['nama']) ?></p><p class="text-[11px] text-slate-500"><?= esc($a['kategori']) ?></p></td>
            <td><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize <?= $sb ?>"><?= esc($a['sumber']) ?></span></td>
            <td class="tabular-nums"><?= esc($a['jumlah']) ?> unit</td>
            <td class="font-semibold tabular-nums whitespace-nowrap">Rp <?= number_format((float) $a['nilai_perolehan'], 0, ',', '.') ?></td>
            <td><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize <?= $ac ?>"><?= esc(str_replace('_', ' ', $a['kondisi'])) ?></span></td>
            <td class="text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5">
                <button type="button" title="Lihat Detail Aset"
                        @click='da = <?= htmlspecialchars(json_encode([
                          "kode" => $a["kode_aset"],
                          "nama" => $a["nama"],
                          "kategori" => $a["kategori"],
                          "sumber" => ucfirst($a["sumber"]),
                          "keterangan_sumber" => $a["keterangan_sumber"] ?: "-",
                          "tanggal" => $a["tanggal_perolehan"],
                          "jumlah" => $a["jumlah"] . " unit",
                          "nilai" => "Rp " . number_format((float) $a["nilai_perolehan"], 0, ",", "."),
                          "kondisi" => ucwords(str_replace("_", " ", $a["kondisi"])),
                          "lokasi" => $a["lokasi"] ?: "-",
                        ]), ENT_QUOTES) ?>; detailOpen = true'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg>
                </button>
                <button type="button" title="Edit Aset"
                        @click='ea = <?= htmlspecialchars(json_encode(["id"=>(int)$a["id"],"nama"=>$a["nama"],"kategori"=>$a["kategori"],"sumber"=>$a["sumber"],"keterangan_sumber"=>$a["keterangan_sumber"]??"","jumlah"=>(int)$a["jumlah"],"nilai_perolehan"=>(float)$a["nilai_perolehan"],"kondisi"=>$a["kondisi"],"lokasi"=>$a["lokasi"]??""]), ENT_QUOTES) ?>; editOpen = true'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-indigo-600 hover:bg-indigo-50 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.1 2.1 0 012.97 2.97L7.5 18.79 3 20l1.21-4.5L16.862 3.487z"/></svg>
                </button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($aset)): ?><tr><td colspan="7" class="px-4 py-8 text-center text-slate-400 text-sm">Tidak ada aset yang cocok dengan filter.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal Detail Aset -->
  <div x-show="detailOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="detailOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <div class="flex items-start justify-between border-b border-slate-100 pb-3">
        <div>
          <p class="font-mono text-xs text-slate-500" x-text="da.kode"></p>
          <h3 class="font-bold text-base text-slate-900 mt-0.5" x-text="da.nama"></h3>
        </div>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold" :class="da.kondisi === 'Baik' ? 'bg-emerald-50 text-emerald-700' : (da.kondisi === 'Rusak Ringan' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700')" x-text="da.kondisi"></span>
      </div>
      <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
        <div><dt class="text-slate-500">Kategori</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="da.kategori"></dd></div>
        <div><dt class="text-slate-500">Tanggal Perolehan</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="da.tanggal"></dd></div>
        <div><dt class="text-slate-500">Jumlah Unit</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="da.jumlah"></dd></div>
        <div><dt class="text-slate-500">Nilai Perolehan</dt><dd class="font-semibold text-slate-900 mt-0.5 tabular-nums" x-text="da.nilai"></dd></div>
        <div><dt class="text-slate-500">Sumber</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="da.sumber"></dd></div>
        <div><dt class="text-slate-500">Keterangan Sumber</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="da.keterangan_sumber"></dd></div>
        <div class="col-span-2"><dt class="text-slate-500">Lokasi Penyimpanan</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="da.lokasi"></dd></div>
      </dl>
      <div class="flex justify-end pt-2 border-t border-slate-100">
        <button type="button" @click="detailOpen=false" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Tutup</button>
      </div>
    </div>
  </div>

  <!-- Modal Edit Aset -->
  <div x-show="editOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="editOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-lg w-full shadow-xl space-y-4">
      <h3 class="font-bold text-base">Edit Aset Kelurahan</h3>
      <form method="post" :action="'<?= site_url('aset/') ?>' + ea.id + '/update'" class="grid grid-cols-2 gap-3 text-sm">
        <?= csrf_field() ?>
        <div class="col-span-2"><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Aset</label><input type="text" name="nama" x-model="ea.nama" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label><input type="text" name="kategori" x-model="ea.kategori" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Sumber</label><select name="sumber" x-model="ea.sumber" class="w-full rounded-xl border px-3 py-2"><option value="dibeli">Dibeli</option><option value="hibah">Hibah</option><option value="swadaya">Swadaya</option><option value="lainnya">Lainnya</option></select></div>
        <div x-show="ea.sumber === 'lainnya'" class="col-span-2"><label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Sumber</label><input type="text" name="keterangan_sumber" x-model="ea.keterangan_sumber" class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah</label><input type="number" name="jumlah" min="1" x-model="ea.jumlah" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nilai (Rp)</label><input type="number" name="nilai_perolehan" min="0" x-model="ea.nilai_perolehan" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Kondisi</label><select name="kondisi" x-model="ea.kondisi" class="w-full rounded-xl border px-3 py-2"><option value="baik">Baik</option><option value="rusak_ringan">Rusak Ringan</option><option value="rusak_berat">Rusak Berat</option></select></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label><input type="text" name="lokasi" x-model="ea.lokasi" class="w-full rounded-xl border px-3 py-2"></div>
        <div class="col-span-2 flex justify-end gap-2 pt-2"><button type="button" @click="editOpen=false" class="px-4 py-2 rounded-xl border cursor-pointer hover:bg-slate-50">Batal</button><button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold cursor-pointer">Simpan</button></div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
