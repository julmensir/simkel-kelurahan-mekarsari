<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="space-y-5">
  <?php if (session()->get('role_slug') === 'admin_rw'): ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <h2 class="text-base font-bold mb-4">Ajukan Usulan Musrenbang (RW)</h2>
    <form method="post" action="<?= site_url('musrenbang') ?>" class="grid grid-cols-1 md:grid-cols-4 gap-3 text-sm">
      <?= csrf_field() ?>
      <input type="number" name="tahun" value="2027" required class="rounded-xl border border-slate-300 px-3 py-2" placeholder="Tahun">
      <input type="number" name="prioritas" min="1" placeholder="Prioritas (1,2,3...)" required class="rounded-xl border border-slate-300 px-3 py-2">
      <input type="text" name="judul" placeholder="Judul usulan" required class="md:col-span-2 rounded-xl border border-slate-300 px-3 py-2">
      <input type="text" name="lokasi" placeholder="Lokasi kegiatan" required class="rounded-xl border border-slate-300 px-3 py-2">
      <input type="number" step="0.01" min="0.01" name="volume" placeholder="Volume" required class="rounded-xl border border-slate-300 px-3 py-2">
      <input type="text" name="satuan" placeholder="Satuan (meter/unit)" required class="rounded-xl border border-slate-300 px-3 py-2">
      <input type="number" min="0" name="perkiraan_biaya" placeholder="Perkiraan biaya (Rp)" required class="rounded-xl border border-slate-300 px-3 py-2">
      <textarea name="uraian" placeholder="Uraian singkat usulan" required class="md:col-span-3 rounded-xl border border-slate-300 px-3 py-2"></textarea>
      <button class="rounded-xl bg-indigo-600 text-white px-4 py-2 font-semibold">Ajukan Usulan</button>
    </form>
  </div>
  <?php endif; ?>

  <?php
    $f = $filters ?? ['q' => '', 'tahun' => 0, 'status' => '', 'kampung_id' => 0];
    $hasFilter = ($f['q'] !== '' || $f['tahun'] > 0 || $f['status'] !== '' || $f['kampung_id'] > 0);
  ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm space-y-3">
    <div class="flex items-center gap-2">
      <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Cari &amp; Filter Musrenbang</span>
      <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-indigo-50 text-indigo-700 tabular-nums"><?= count($usulan) ?> usulan</span>
    </div>
    <form method="get" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 text-sm">
      <div class="lg:col-span-2 relative">
        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
        <input type="text" name="q" value="<?= esc($f['q']) ?>" placeholder="Cari usulan, lokasi, atau catatan..." class="w-full rounded-xl border pl-9 pr-3 py-2 text-sm">
      </div>
      <select name="status" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        <option value="diajukan" <?= $f['status'] === 'diajukan' ? 'selected' : '' ?>>Diajukan</option>
        <option value="diverifikasi" <?= $f['status'] === 'diverifikasi' ? 'selected' : '' ?>>Diverifikasi</option>
        <option value="diteruskan" <?= $f['status'] === 'diteruskan' ? 'selected' : '' ?>>Diteruskan</option>
        <option value="ditolak" <?= $f['status'] === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
      </select>
      <select name="tahun" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Tahun</option>
        <?php foreach (($years ?? []) as $y): ?>
          <option value="<?= $y ?>" <?= $f['tahun'] === (int) $y ? 'selected' : '' ?>><?= $y ?></option>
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
          <a href="<?= site_url('musrenbang') ?>" class="rounded-xl border px-3.5 py-2 text-sm font-semibold hover:bg-slate-50 transition inline-flex items-center">Reset</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
      <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
        <tr><th class="px-4 py-3">Prioritas</th><th class="px-4 py-3">Usulan</th><th class="px-4 py-3">Wilayah</th><th class="px-4 py-3">Perkiraan Biaya</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($usulan as $u): ?>
          <tr>
            <td class="px-4 py-3 font-bold">#<?= esc($u['prioritas']) ?> <span class="text-xs font-normal text-slate-400">(<?= esc($u['tahun']) ?>)</span></td>
            <td class="px-4 py-3"><p class="font-semibold"><?= esc($u['judul']) ?></p><p class="text-xs text-slate-500"><?= esc($u['lokasi']) ?> · <?= esc($u['volume']) ?> <?= esc($u['satuan']) ?></p></td>
            <td class="px-4 py-3 text-slate-600"><?= esc($u['kampung_nama']) ?> · RW <?= esc($u['rw_nomor']) ?></td>
            <td class="px-4 py-3 font-medium">Rp <?= number_format((float) $u['perkiraan_biaya'], 0, ',', '.') ?></td>
            <td class="px-4 py-3">
              <?php
                $mBadge = match($u['status']) {
                  'diajukan' => 'bg-sky-50 text-sky-700',
                  'diverifikasi' => 'bg-amber-50 text-amber-700',
                  'diteruskan' => 'bg-emerald-50 text-emerald-700',
                  'ditolak' => 'bg-rose-50 text-rose-700',
                  default => 'bg-slate-100 text-slate-700',
                };
              ?>
              <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize <?= $mBadge ?>"><?= esc($u['status']) ?></span>
              <?php if ($u['catatan']): ?><p class="text-[11px] text-slate-500 mt-1"><?= esc($u['catatan']) ?></p><?php endif; ?>
            </td>
            <td class="px-4 py-3">
              <?php $r = session()->get('role_slug'); ?>
              <?php if ($u['status'] === 'diajukan' && in_array($r, ['admin_kampung', 'admin_kelurahan'], true)): ?>
                <form method="post" action="<?= site_url('musrenbang/' . $u['id'] . '/verifikasi') ?>"><?= csrf_field() ?>
                  <button class="rounded-lg bg-emerald-600 text-white px-3 py-1 text-xs font-semibold">Verifikasi</button>
                </form>
              <?php elseif ($u['status'] === 'diverifikasi' && $r === 'admin_kelurahan'): ?>
                <form method="post" action="<?= site_url('musrenbang/' . $u['id'] . '/keputusan') ?>" x-data="{ st: 'diteruskan' }" class="flex flex-wrap gap-1.5">
                  <?= csrf_field() ?>
                  <select name="status" x-model="st" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                    <option value="diteruskan">Teruskan</option><option value="ditolak">Tolak</option>
                  </select>
                  <input type="text" name="catatan" placeholder="Alasan wajib" x-show="st === 'ditolak'" :required="st === 'ditolak'" class="rounded-lg border border-slate-300 px-2 py-1 text-xs w-32">
                  <button class="rounded-lg bg-slate-900 text-white px-2.5 py-1 text-xs font-semibold">Simpan</button>
                </form>
              <?php else: ?><span class="text-xs text-slate-400">—</span><?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($usulan)): ?>
          <tr><td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada usulan Musrenbang.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
