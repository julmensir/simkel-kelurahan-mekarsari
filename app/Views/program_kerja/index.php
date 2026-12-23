<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div x-data="{ openForm: false, detailOpen: false, dp: {}, editOpen: false, ep: {}, statusOpen: false, ps: { id: 0, judul: '', status: '', alasan: '' } }" class="space-y-4">
  <?php
    $f = $filters ?? ['q' => '', 'tahun' => 0, 'status' => '', 'unit' => ''];
    $hasFilter = ($f['q'] !== '' || $f['tahun'] > 0 || $f['status'] !== '' || $f['unit'] !== '');
  ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm space-y-3">
    <div class="flex flex-wrap items-center justify-between gap-2">
      <div class="flex items-center gap-2">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Cari &amp; Filter Program</span>
        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-50 text-indigo-700 tabular-nums"><?= count($programs) ?> program</span>
      </div>
      <button type="button" @click="openForm = !openForm" class="rounded-xl bg-indigo-600 text-white px-4 py-2 text-xs font-semibold cursor-pointer hover:bg-indigo-700 transition">+ Tambah Program</button>
    </div>
    <form method="get" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 text-sm">
      <div class="lg:col-span-2 relative">
        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
        <input type="text" name="q" value="<?= esc($f['q']) ?>" placeholder="Cari judul atau deskripsi program..." class="w-full rounded-xl border pl-9 pr-3 py-2 text-sm">
      </div>
      <select name="status" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        <option value="menunggu" <?= $f['status'] === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
        <option value="terlaksana" <?= $f['status'] === 'terlaksana' ? 'selected' : '' ?>>Terlaksana</option>
        <option value="tidak_terlaksana" <?= $f['status'] === 'tidak_terlaksana' ? 'selected' : '' ?>>Tidak Terlaksana</option>
        <option value="dibatalkan" <?= $f['status'] === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
      </select>
      <select name="tahun" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Tahun</option>
        <?php foreach (($years ?? []) as $y): ?>
          <option value="<?= $y ?>" <?= $f['tahun'] === (int) $y ? 'selected' : '' ?>><?= $y ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (session()->get('role_slug') === 'admin_kelurahan'): ?>
      <select name="unit" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Unit</option>
        <option value="kelurahan" <?= $f['unit'] === 'kelurahan' ? 'selected' : '' ?>>Kelurahan</option>
        <?php foreach (($kampung ?? []) as $kp): ?>
          <option value="<?= esc($kp['id']) ?>" <?= $f['unit'] === (string) $kp['id'] ? 'selected' : '' ?>>Kampung <?= esc($kp['nama']) ?></option>
        <?php endforeach; ?>
      </select>
      <?php endif; ?>
      <div class="flex gap-2 <?= session()->get('role_slug') === 'admin_kelurahan' ? '' : 'lg:col-span-2' ?>">
        <button class="flex-1 rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold cursor-pointer">Filter</button>
        <?php if ($hasFilter): ?>
          <a href="<?= site_url('program-kerja') ?>" class="rounded-xl border px-3.5 py-2 text-sm font-semibold hover:bg-slate-50 transition inline-flex items-center">Reset</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div x-show="openForm" x-cloak class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-bold mb-4">Tambah Program Kerja Baru</h2>
    <form method="post" action="<?= site_url('program-kerja') ?>" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
      <?= csrf_field() ?>
      <div class="md:col-span-2"><label class="block text-xs font-semibold text-slate-700 mb-1">Judul Program</label><input type="text" name="judul" placeholder="Contoh: Perbaikan Drainase RW 001" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tahun</label><input type="number" name="tahun" value="2026" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Mulai</label><input type="date" name="tanggal_mulai" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Selesai</label><input type="date" name="tanggal_selesai" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Anggaran (Rp)</label><input type="number" name="anggaran" min="0" value="0" required class="w-full rounded-xl border px-3 py-2"></div>
      <div class="md:col-span-3 flex justify-end gap-2">
        <button type="button" @click="openForm=false" class="rounded-xl border px-4 py-2 cursor-pointer hover:bg-slate-50">Tutup</button>
        <button class="rounded-xl bg-indigo-600 text-white px-5 py-2 font-semibold cursor-pointer">Simpan Program</button>
      </div>
    </form>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left">
      <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 uppercase">
        <tr><th>Program</th><th>Unit</th><th>Anggaran</th><th>Status</th><th class="text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($programs as $p):
          $stLabel = ! $p['status'] ? 'Menunggu' : ucwords(str_replace('_', ' ', $p['status']));
        ?>
          <tr>
            <td>
              <p class="font-semibold text-slate-900"><?= esc($p['judul']) ?></p>
              <p class="text-[11px] text-slate-500 tabular-nums"><?= esc($p['tahun']) ?> · <?= esc($p['tanggal_mulai']) ?> s/d <?= esc($p['tanggal_selesai']) ?></p>
            </td>
            <td class="text-slate-600 whitespace-nowrap"><?= esc($p['kampung_nama'] ?? 'Kelurahan') ?></td>
            <td class="font-semibold tabular-nums whitespace-nowrap">Rp <?= number_format((float) $p['anggaran'], 0, ',', '.') ?></td>
            <td>
              <?php if (! $p['status']): ?>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Menunggu</span>
              <?php elseif ($p['status'] === 'terlaksana'): ?>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Terlaksana</span>
              <?php elseif ($p['status'] === 'dibatalkan'): ?>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-violet-50 text-violet-700">Dibatalkan</span>
              <?php else: ?>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 capitalize"><?= esc(str_replace('_', ' ', $p['status'])) ?></span>
              <?php endif; ?>
            </td>
            <td class="text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5">
                <button type="button" title="Lihat Detail Program"
                        @click='dp = <?= htmlspecialchars(json_encode([
                          "judul" => $p["judul"],
                          "unit" => $p["kampung_nama"] ? "Kampung " . $p["kampung_nama"] : "Kelurahan Mekarsari",
                          "tahun" => $p["tahun"],
                          "jadwal" => $p["tanggal_mulai"] . " s/d " . $p["tanggal_selesai"],
                          "anggaran" => "Rp " . number_format((float) $p["anggaran"], 0, ",", "."),
                          "status" => $stLabel,
                          "alasan" => $p["alasan_status"] ?: "-",
                        ]), ENT_QUOTES) ?>; detailOpen = true'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg>
                </button>
                <button type="button" title="Edit Detail Program"
                        @click='ep = <?= htmlspecialchars(json_encode(["id"=>(int)$p["id"],"judul"=>$p["judul"],"tahun"=>(int)$p["tahun"],"tanggal_mulai"=>$p["tanggal_mulai"],"tanggal_selesai"=>$p["tanggal_selesai"],"anggaran"=>(float)$p["anggaran"]]), ENT_QUOTES) ?>; editOpen = true'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-indigo-600 hover:bg-indigo-50 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.1 2.1 0 012.97 2.97L7.5 18.79 3 20l1.21-4.5L16.862 3.487z"/></svg>
                </button>
                <?php if (! $p['status'] || session()->get('role_slug') === 'admin_kelurahan'): ?>
                  <button type="button" title="Ubah Status Program"
                          @click='ps = { id: <?= (int) $p["id"] ?>, judul: <?= htmlspecialchars(json_encode($p["judul"]), ENT_QUOTES) ?>, status: "<?= esc($p["status"] ?? "") ?>", alasan: <?= htmlspecialchars(json_encode($p["alasan_status"] ?? ""), ENT_QUOTES) ?> }; statusOpen = true'
                          class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-amber-600 hover:bg-amber-50 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                  </button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($programs)): ?><tr><td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Tidak ada program kerja yang cocok dengan filter.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal Detail Program -->
  <div x-show="detailOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="detailOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <div class="flex items-start justify-between border-b border-slate-100 pb-3">
        <div>
          <h3 class="font-bold text-base text-slate-900" x-text="dp.judul"></h3>
          <p class="text-xs text-slate-500 mt-0.5" x-text="dp.unit"></p>
        </div>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700" x-text="dp.status"></span>
      </div>
      <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
        <div><dt class="text-slate-500">Tahun</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="dp.tahun"></dd></div>
        <div><dt class="text-slate-500">Anggaran</dt><dd class="font-semibold text-slate-900 mt-0.5 tabular-nums" x-text="dp.anggaran"></dd></div>
        <div class="col-span-2"><dt class="text-slate-500">Jadwal Pelaksanaan</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="dp.jadwal"></dd></div>
        <div class="col-span-2"><dt class="text-slate-500">Catatan / Alasan Status</dt><dd class="font-semibold text-slate-900 mt-0.5 whitespace-pre-wrap" x-text="dp.alasan"></dd></div>
      </dl>
      <div class="flex justify-end pt-2 border-t border-slate-100">
        <button type="button" @click="detailOpen=false" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Tutup</button>
      </div>
    </div>
  </div>

  <!-- Modal Edit Program -->
  <div x-show="editOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="editOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <h3 class="font-bold text-base">Edit Program Kerja</h3>
      <form method="post" :action="'<?= site_url('program-kerja/') ?>' + ep.id + '/update'" class="space-y-3 text-sm">
        <?= csrf_field() ?>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Judul Program</label><input type="text" name="judul" x-model="ep.judul" required class="w-full rounded-xl border px-3 py-2"></div>
        <div class="grid grid-cols-2 gap-3">
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tahun</label><input type="number" name="tahun" x-model="ep.tahun" required class="w-full rounded-xl border px-3 py-2"></div>
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Anggaran (Rp)</label><input type="number" name="anggaran" min="0" x-model="ep.anggaran" required class="w-full rounded-xl border px-3 py-2"></div>
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Mulai</label><input type="date" name="tanggal_mulai" x-model="ep.tanggal_mulai" required class="w-full rounded-xl border px-3 py-2"></div>
          <div><label class="block text-xs font-semibold text-slate-700 mb-1">Selesai</label><input type="date" name="tanggal_selesai" x-model="ep.tanggal_selesai" required class="w-full rounded-xl border px-3 py-2"></div>
        </div>
        <div class="flex justify-end gap-2 pt-2"><button type="button" @click="editOpen=false" class="px-4 py-2 rounded-xl border cursor-pointer hover:bg-slate-50">Batal</button><button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold cursor-pointer">Simpan</button></div>
      </form>
    </div>
  </div>

  <!-- Modal Ubah Status Program -->
  <div x-show="statusOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="statusOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <div>
        <h3 class="font-bold text-base">Perbarui Status Program</h3>
        <p class="text-xs text-slate-500 mt-0.5" x-text="ps.judul"></p>
      </div>
      <form method="post" :action="'<?= site_url('program-kerja/') ?>' + ps.id + '/status'" class="space-y-3.5 text-sm">
        <?= csrf_field() ?>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Status Realisasi</label>
          <select name="status" x-model="ps.status" required class="w-full rounded-xl border px-3 py-2.5">
            <option value="">Pilih status...</option>
            <option value="terlaksana">Terlaksana</option>
            <option value="tidak_terlaksana">Tidak Terlaksana</option>
            <option value="dibatalkan">Dibatalkan</option>
          </select>
        </div>
        <div x-show="ps.status === 'tidak_terlaksana' || ps.status === 'dibatalkan'" x-cloak>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan (Wajib diisi)</label>
          <textarea name="alasan_status" x-model="ps.alasan" rows="2" :required="ps.status === 'tidak_terlaksana' || ps.status === 'dibatalkan'" placeholder="Jelaskan alasan program tidak terlaksana atau dibatalkan" class="w-full rounded-xl border px-3 py-2"></textarea>
        </div>
        <div class="flex justify-end gap-2 pt-1"><button type="button" @click="statusOpen=false" class="px-4 py-2 rounded-xl border cursor-pointer hover:bg-slate-50">Batal</button><button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold cursor-pointer">Simpan Status</button></div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
