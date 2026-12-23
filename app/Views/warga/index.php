<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<?php $isKelurahan = session()->get('role_slug') === 'admin_kelurahan'; ?>
<div x-data="{
  activeTab: '<?= esc($tab) ?>',
  mode: '',
  detailOpen: false, dw: {},
  editOpen: false, ew: {},
  statusOpen: false, es: { id: 0, nama: '', status: 'aktif' },
  kkEditOpen: false, ek: { id: 0, rt_id: '', alamat: '', no_kk: '' },
  kkMembersOpen: false, mkTitle: '', mkMembers: [],
  membersMap: <?= htmlspecialchars(json_encode($membersMap), ENT_QUOTES) ?>,
  csrfName: '<?= csrf_token() ?>',
  csrfHash: '<?= csrf_hash() ?>',
  revealed: {}, loadingId: 0,
  async toggleNik(id) {
    if (this.revealed[id]) { delete this.revealed[id]; this.revealed = { ...this.revealed }; return; }
    this.loadingId = id;
    try {
      const body = new URLSearchParams(); body.append(this.csrfName, this.csrfHash);
      const res = await fetch('<?= site_url('warga/') ?>' + id + '/reveal-nik', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' }, body });
      const data = await res.json();
      if (data.csrf_hash) this.csrfHash = data.csrf_hash;
      if (res.ok && data.nik) this.revealed = { ...this.revealed, [id]: data.nik };
      else alert(data.error || 'Gagal menampilkan NIK.');
    } catch (e) { alert('Terjadi kesalahan saat memuat NIK.'); }
    finally { this.loadingId = 0; }
  },
  openMembers(id, label) {
    this.mkTitle = label;
    this.mkMembers = this.membersMap[id] || [];
    this.kkMembersOpen = true;
  }
}" class="space-y-4">

  <!-- Tab Switcher & Tombol Tambah -->
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div class="inline-flex rounded-xl bg-white border border-slate-200 p-1 shadow-sm">
      <button type="button" @click="activeTab='warga'" :class="activeTab==='warga' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer">
        Daftar Warga (<?= number_format($totalWarga, 0, ',', '.') ?>)
      </button>
      <button type="button" @click="activeTab='kk'" :class="activeTab==='kk' ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-50'" class="px-4 py-1.5 rounded-lg text-xs font-semibold transition cursor-pointer">
        Kartu Keluarga (<?= count($keluargaList) ?>)
      </button>
    </div>
    <div class="flex gap-2">
      <button type="button" @click="mode = mode === 'kk' ? '' : 'kk'" class="rounded-xl border border-indigo-200 bg-indigo-50 text-indigo-700 px-4 py-2 text-xs font-semibold cursor-pointer hover:opacity-85 transition">+ Keluarga (KK)</button>
      <button type="button" @click="mode = mode === 'warga' ? '' : 'warga'" class="rounded-xl bg-indigo-600 text-white px-4 py-2 text-xs font-semibold cursor-pointer hover:bg-indigo-700 transition">+ Warga</button>
    </div>
  </div>

  <!-- Form Tambah KK -->
  <div x-show="mode === 'kk'" x-cloak class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-bold mb-1">Tambah Keluarga Baru (No. KK)</h2>
    <p class="text-xs text-slate-500 mb-4">Daftarkan nomor Kartu Keluarga terlebih dahulu sebelum menambahkan anggota warga.</p>
    <form method="post" action="<?= site_url('warga/keluarga') ?>" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
      <?= csrf_field() ?>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Wilayah RT</label><select name="rt_id" required class="w-full rounded-xl border px-3 py-2"><option value="">Pilih RT...</option><?php foreach ($rtList as $rt): ?><option value="<?= esc($rt['id']) ?>"><?= esc($rt['kampung_nama']) ?> — RW <?= esc($rt['rw_nomor']) ?> / RT <?= esc($rt['rt_nomor']) ?></option><?php endforeach; ?></select></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nomor KK (16 digit)</label><input type="text" name="no_kk" maxlength="16" placeholder="3201xxxxxxxxxxxx" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Rumah</label><input type="text" name="alamat" placeholder="Jl. Melati No. 12" required class="w-full rounded-xl border px-3 py-2"></div>
      <div class="md:col-span-3 flex justify-end gap-2"><button type="button" @click="mode=''" class="rounded-xl border px-4 py-2 cursor-pointer hover:bg-slate-50">Tutup</button><button class="rounded-xl bg-indigo-600 text-white px-5 py-2 font-semibold cursor-pointer">Simpan KK</button></div>
    </form>
  </div>

  <!-- Form Tambah Warga -->
  <div x-show="mode === 'warga'" x-cloak class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
    <h2 class="text-sm font-bold mb-1">Tambah Warga Baru</h2>
    <p class="text-xs text-slate-500 mb-4">NIK disamarkan otomatis di tabel dan setiap pembukaan NIK penuh tercatat di Audit Log.</p>
    <form method="post" action="<?= site_url('warga') ?>" class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
      <?= csrf_field() ?>
      <div class="md:col-span-2"><label class="block text-xs font-semibold text-slate-700 mb-1">Keluarga (No. KK)</label><select name="keluarga_id" required class="w-full rounded-xl border px-3 py-2"><option value="">Pilih Keluarga (No. KK)...</option><?php foreach ($keluargaList as $kk): ?><option value="<?= esc($kk['id']) ?>"><?= esc($kk['no_kk']) ?> — <?= esc($kk['alamat']) ?> (RT <?= esc($kk['rt_nomor']) ?>/RW <?= esc($kk['rw_nomor']) ?> <?= esc($kk['kampung_nama']) ?>)</option><?php endforeach; ?></select></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">NIK (16 digit)</label><input type="text" name="nik" maxlength="16" placeholder="3201xxxxxxxxxxxx" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label><input type="text" name="nama" placeholder="Nama sesuai KTP" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tempat Lahir</label><input type="text" name="tempat_lahir" placeholder="Contoh: Yogyakarta" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label><input type="date" name="tanggal_lahir" required class="w-full rounded-xl border px-3 py-2"></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin</label><select name="jenis_kelamin" required class="w-full rounded-xl border px-3 py-2"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Hubungan Keluarga</label><select name="hubungan_keluarga" required class="w-full rounded-xl border px-3 py-2"><option value="kepala">Kepala Keluarga</option><option value="pasangan">Pasangan</option><option value="anak">Anak</option><option value="lainnya">Lainnya</option></select></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Status Domisili</label><select name="domisili" required class="w-full rounded-xl border px-3 py-2"><option value="tetap">Tetap</option><option value="sementara">Sementara</option></select></div>
      <div><label class="block text-xs font-semibold text-slate-700 mb-1">Pekerjaan (Opsional)</label><input type="text" name="pekerjaan" placeholder="Contoh: Wiraswasta" class="w-full rounded-xl border px-3 py-2"></div>
      <div class="md:col-span-2 flex items-end justify-end gap-2"><button type="button" @click="mode=''" class="rounded-xl border px-4 py-2 cursor-pointer hover:bg-slate-50">Tutup</button><button class="rounded-xl bg-indigo-600 text-white px-5 py-2 font-semibold cursor-pointer">Simpan Warga</button></div>
    </form>
  </div>

  <!-- TAB 1: DAFTAR WARGA -->
  <div x-show="activeTab === 'warga'" class="space-y-4">
    <form method="get" action="<?= site_url('warga') ?>" class="flex flex-wrap gap-2 items-center">
      <input type="text" name="q" value="<?= esc($q) ?>" placeholder="Cari nama atau NIK..." class="rounded-xl border px-3.5 py-2 text-sm w-48">
      <select name="status" class="rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        <option value="aktif" <?= $statusFilter === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="pindah" <?= $statusFilter === 'pindah' ? 'selected' : '' ?>>Pindah</option>
        <option value="meninggal" <?= $statusFilter === 'meninggal' ? 'selected' : '' ?>>Meninggal</option>
      </select>
      <?php if ($isKelurahan && ! empty($kampungList)): ?>
        <select name="kampung_id" class="rounded-xl border px-3 py-2 text-sm">
          <option value="">Semua Kampung</option>
          <?php foreach ($kampungList as $kp): ?><option value="<?= esc($kp['id']) ?>" <?= $kampungFilter === (int) $kp['id'] ? 'selected' : '' ?>>Kampung <?= esc($kp['nama']) ?></option><?php endforeach; ?>
        </select>
      <?php endif; ?>
      <select name="rt_id" class="rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua RT</option>
        <?php foreach ($rtList as $rt): ?><option value="<?= esc($rt['id']) ?>" <?= $rtFilter === (int) $rt['id'] ? 'selected' : '' ?>><?= esc($rt['kampung_nama']) ?> RW <?= esc($rt['rw_nomor']) ?>/RT <?= esc($rt['rt_nomor']) ?></option><?php endforeach; ?>
      </select>
      <?php $ppRaw = (string) ($perPage ?? '10'); ?>
      <select name="per_page" class="rounded-xl border px-3 py-2 text-sm">
        <option value="10" <?= $ppRaw === '10' ? 'selected' : '' ?>>10 / hal</option>
        <option value="25" <?= $ppRaw === '25' ? 'selected' : '' ?>>25 / hal</option>
        <option value="50" <?= $ppRaw === '50' ? 'selected' : '' ?>>50 / hal</option>
        <option value="100" <?= $ppRaw === '100' ? 'selected' : '' ?>>100 / hal</option>
        <option value="all" <?= $ppRaw === 'all' ? 'selected' : '' ?>>Semua Data</option>
      </select>
      <button type="submit" class="rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold cursor-pointer">Filter</button>
      <?php if ($q !== '' || $statusFilter !== '' || $kampungFilter > 0 || $rtFilter > 0): ?>
        <a href="<?= site_url('warga') ?>" class="rounded-xl border px-3 py-2 text-xs font-semibold hover:bg-slate-50">Reset</a>
      <?php endif; ?>
      <a href="<?= site_url('laporan/warga') ?>" target="_blank" class="rounded-xl border bg-white text-slate-700 px-3.5 py-2 text-sm font-semibold hover:bg-slate-50 transition">Cetak</a>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 uppercase">
          <tr>
            <th>NIK <?= $isKelurahan ? '(Klik mata untuk lihat)' : '(Tersamar)' ?></th>
            <th>Nama</th>
            <th>Jenis Kelamin</th>
            <th>Wilayah</th>
            <th>Status</th>
            <th class="text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php if (empty($warga)): ?>
            <tr><td colspan="6" class="text-center py-8 text-slate-500 text-sm">Tidak ada data warga yang sesuai filter.</td></tr>
          <?php endif; ?>
          <?php foreach ($warga as $w): ?>
            <tr>
              <td class="font-mono text-xs whitespace-nowrap">
                <div class="inline-flex items-center gap-2">
                  <span x-text="revealed[<?= (int) $w['id'] ?>] || '<?= esc(mask_nik($w['nik'])) ?>'" class="tabular-nums text-slate-700"></span>
                  <?php if ($isKelurahan): ?>
                    <button type="button" @click="toggleNik(<?= (int) $w['id'] ?>)"
                            :title="revealed[<?= (int) $w['id'] ?>] ? 'Sembunyikan NIK' : 'Lihat NIK penuh (tercatat di Audit Log)'"
                            class="w-7 h-7 rounded-lg inline-flex items-center justify-center text-slate-500 hover:bg-indigo-50 hover:text-indigo-600 transition cursor-pointer">
                      <svg x-show="!revealed[<?= (int) $w['id'] ?>] && loadingId !== <?= (int) $w['id'] ?>" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><circle cx="12" cy="12" r="3"/></svg>
                      <svg x-show="revealed[<?= (int) $w['id'] ?>]" x-cloak class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.223-3.592M6.228 6.228A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.976 9.976 0 01-4.132 5.411M3 3l18 18"/></svg>
                    </button>
                  <?php endif; ?>
                </div>
              </td>
              <td><p class="font-semibold text-slate-900"><?= esc($w['nama']) ?></p><p class="text-[11px] text-slate-500 capitalize"><?= esc($w['hubungan_keluarga']) ?> · <?= esc($w['domisili']) ?></p></td>
              <td class="font-medium whitespace-nowrap"><?= $w['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
              <td class="text-slate-600 whitespace-nowrap"><?= esc($w['kampung_nama']) ?> · RT <?= esc($w['rt_nomor']) ?>/RW <?= esc($w['rw_nomor']) ?></td>
              <td>
                <?php $badge = match($w['status']) { 'aktif' => 'bg-emerald-50 text-emerald-700', 'pindah' => 'bg-amber-50 text-amber-700', default => 'bg-rose-50 text-rose-700' }; ?>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize <?= $badge ?>"><?= esc($w['status']) ?></span>
              </td>
              <td class="text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <button type="button" title="Lihat Detail Warga" @click='dw = <?= htmlspecialchars(json_encode(["id"=>(int)$w["id"],"nama"=>$w["nama"],"nik_mask"=>mask_nik($w["nik"]),"no_kk"=>mask_nik($w["no_kk"]),"tempat_lahir"=>$w["tempat_lahir"],"tanggal_lahir"=>$w["tanggal_lahir"],"jenis_kelamin"=>$w["jenis_kelamin"]==="L"?"Laki-laki":"Perempuan","pekerjaan"=>$w["pekerjaan"]?:"-","hubungan"=>ucfirst($w["hubungan_keluarga"]),"domisili"=>ucfirst($w["domisili"]),"status"=>ucfirst($w["status"]),"alamat"=>$w["alamat"],"wilayah"=>"Kampung ".$w["kampung_nama"]." · RT ".$w["rt_nomor"]." / RW ".$w["rw_nomor"]]), ENT_QUOTES) ?>; detailOpen = true' class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-slate-600 hover:bg-slate-100 transition cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg></button>
                  <button type="button" title="Edit Biodata" @click='ew = <?= htmlspecialchars(json_encode(["id"=>(int)$w["id"],"nama"=>$w["nama"],"tempat_lahir"=>$w["tempat_lahir"],"tanggal_lahir"=>$w["tanggal_lahir"],"jenis_kelamin"=>$w["jenis_kelamin"],"pekerjaan"=>$w["pekerjaan"]??"","hubungan_keluarga"=>$w["hubungan_keluarga"],"domisili"=>$w["domisili"]]), ENT_QUOTES) ?>; editOpen = true' class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-indigo-600 hover:bg-indigo-50 transition cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.1 2.1 0 012.97 2.97L7.5 18.79 3 20l1.21-4.5L16.862 3.487z"/></svg></button>
                  <button type="button" title="Ubah Status Warga" @click='es = { id: <?= (int) $w["id"] ?>, nama: <?= htmlspecialchars(json_encode($w["nama"]), ENT_QUOTES) ?>, status: "<?= esc($w["status"]) ?>" }; statusOpen = true' class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-amber-600 hover:bg-amber-50 transition cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v6h6M20 20v-6h-6M5.636 18.364A9 9 0 0019 14M18.364 5.636A9 9 0 005 10"/></svg></button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <?php
      $ppNum = (int) ($perPageNum ?? 10);
      $startRow = $totalWarga === 0 ? 0 : (($page - 1) * $ppNum) + 1;
      $endRow = min($totalWarga, $page * $ppNum);
      $qp = $_GET; unset($qp['page']);
    ?>
    <?php if ($totalWarga > 0): ?>
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs text-slate-600 pt-1">
        <span class="tabular-nums">Menampilkan <strong><?= $startRow ?>–<?= $endRow ?></strong> dari <strong><?= number_format($totalWarga, 0, ',', '.') ?></strong> warga · Halaman <strong><?= $page ?></strong> / <?= $totalPages ?></span>
        <?php if ($totalPages > 1): ?>
          <div class="flex flex-wrap items-center gap-1.5">
            <?php if ($page > 1): $qp['page'] = $page - 1; ?>
              <a href="<?= site_url('warga?' . http_build_query($qp)) ?>" class="px-3 py-1.5 rounded-lg border bg-white hover:bg-slate-50 font-semibold">&laquo; Sebelumnya</a>
            <?php endif; ?>
            <?php for ($pn = max(1, $page - 2); $pn <= min($totalPages, $page + 2); $pn++): $qp['page'] = $pn; ?>
              <a href="<?= site_url('warga?' . http_build_query($qp)) ?>" class="min-w-[32px] h-8 px-2 rounded-lg inline-flex items-center justify-center font-semibold <?= $pn === $page ? 'bg-indigo-600 text-white' : 'border bg-white hover:bg-slate-50' ?>"><?= $pn ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): $qp['page'] = $page + 1; ?>
              <a href="<?= site_url('warga?' . http_build_query($qp)) ?>" class="px-3 py-1.5 rounded-lg border bg-white hover:bg-slate-50 font-semibold">Berikutnya &raquo;</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- TAB 2: KARTU KELUARGA (KK) -->
  <div x-show="activeTab === 'kk'" x-cloak class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left">
      <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 uppercase">
        <tr><th>No. KK (Tersamar)</th><th>Alamat Rumah</th><th>Wilayah</th><th>Anggota</th><th class="text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($keluargaList as $kk): ?>
          <tr>
            <td class="font-mono text-xs tabular-nums"><?= esc(mask_nik($kk['no_kk'])) ?></td>
            <td class="font-semibold text-slate-900"><?= esc($kk['alamat']) ?></td>
            <td class="text-slate-600 whitespace-nowrap"><?= esc($kk['kampung_nama']) ?> · RT <?= esc($kk['rt_nomor']) ?>/RW <?= esc($kk['rw_nomor']) ?></td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 tabular-nums"><?= esc($kk['total_anggota']) ?> orang</span></td>
            <td class="text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5">
                <button type="button" title="Lihat Anggota KK"
                        @click='openMembers(<?= (int) $kk["id"] ?>, <?= htmlspecialchars(json_encode(mask_nik($kk["no_kk"]) . " — " . $kk["alamat"]), ENT_QUOTES) ?>)'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h4v-2a4 4 0 00-3-3.87M9 20H3v-2a4 4 0 014-4h2a4 4 0 014 4v2z"/><circle cx="9" cy="7" r="3.5"/></svg>
                </button>
                <button type="button" title="Edit Alamat / RT KK"
                        @click='ek = { id: <?= (int) $kk["id"] ?>, rt_id: "<?= (int) $kk["rt_id"] ?>", alamat: <?= htmlspecialchars(json_encode($kk["alamat"]), ENT_QUOTES) ?>, no_kk: "<?= esc(mask_nik($kk["no_kk"])) ?>" }; kkEditOpen = true'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-indigo-600 hover:bg-indigo-50 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.1 2.1 0 012.97 2.97L7.5 18.79 3 20l1.21-4.5L16.862 3.487z"/></svg>
                </button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal Detail Warga -->
  <div x-show="detailOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="detailOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <div class="flex items-start justify-between border-b border-slate-100 pb-3">
        <div><h3 class="font-bold text-base text-slate-900" x-text="dw.nama"></h3><p class="text-xs text-slate-500 mt-0.5" x-text="dw.wilayah"></p></div>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize" :class="dw.status.toLowerCase() === 'aktif' ? 'bg-emerald-50 text-emerald-700' : (dw.status.toLowerCase() === 'pindah' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700')" x-text="dw.status"></span>
      </div>
      <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
        <div><dt class="text-slate-500">NIK</dt><dd class="font-mono font-semibold text-slate-900 mt-0.5" x-text="revealed[dw.id] || dw.nik_mask"></dd></div>
        <div><dt class="text-slate-500">No. KK (Tersamar)</dt><dd class="font-mono font-semibold text-slate-900 mt-0.5" x-text="dw.no_kk"></dd></div>
        <div><dt class="text-slate-500">Tempat, Tgl Lahir</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="dw.tempat_lahir + ', ' + dw.tanggal_lahir"></dd></div>
        <div><dt class="text-slate-500">Jenis Kelamin</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="dw.jenis_kelamin"></dd></div>
        <div><dt class="text-slate-500">Hubungan Keluarga</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="dw.hubungan"></dd></div>
        <div><dt class="text-slate-500">Domisili</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="dw.domisili"></dd></div>
        <div class="col-span-2"><dt class="text-slate-500">Pekerjaan</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="dw.pekerjaan"></dd></div>
        <div class="col-span-2"><dt class="text-slate-500">Alamat Rumah</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="dw.alamat"></dd></div>
      </dl>
      <div class="flex justify-end pt-2 border-t border-slate-100"><button type="button" @click="detailOpen=false" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Tutup</button></div>
    </div>
  </div>

  <!-- Modal Anggota KK -->
  <div x-show="kkMembersOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="kkMembersOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-lg w-full shadow-xl space-y-4">
      <div class="border-b border-slate-100 pb-3">
        <h3 class="font-bold text-base text-slate-900">Anggota Kartu Keluarga</h3>
        <p class="text-xs text-slate-500 mt-0.5" x-text="mkTitle"></p>
      </div>
      <div x-show="mkMembers.length === 0" class="text-xs text-slate-500 py-4 text-center">Belum ada anggota terdaftar di KK ini.</div>
      <div x-show="mkMembers.length > 0" class="divide-y divide-slate-100 max-h-64 overflow-y-auto text-xs">
        <template x-for="(m, idx) in mkMembers" :key="idx">
          <div class="py-2.5 flex items-center justify-between gap-3">
            <div>
              <p class="font-semibold text-slate-900" x-text="m.nama"></p>
              <p class="text-slate-500" x-text="m.nik_mask + ' · ' + m.jk + ' · ' + m.hubungan"></p>
            </div>
            <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-semibold" x-text="m.status"></span>
          </div>
        </template>
      </div>
      <div class="flex justify-end pt-2 border-t border-slate-100"><button type="button" @click="kkMembersOpen=false" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Tutup</button></div>
    </div>
  </div>

  <!-- Modal Edit KK -->
  <div x-show="kkEditOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="kkEditOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <div><h3 class="font-bold text-base">Edit Kartu Keluarga</h3><p class="text-xs font-mono text-slate-500 mt-0.5" x-text="ek.no_kk"></p></div>
      <form method="post" :action="'<?= site_url('warga/keluarga/') ?>' + ek.id + '/update'" class="space-y-3.5 text-sm">
        <?= csrf_field() ?>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Wilayah RT</label><select name="rt_id" x-model="ek.rt_id" required class="w-full rounded-xl border px-3 py-2"><?php foreach ($rtList as $rt): ?><option value="<?= esc($rt['id']) ?>"><?= esc($rt['kampung_nama']) ?> — RW <?= esc($rt['rw_nomor']) ?> / RT <?= esc($rt['rt_nomor']) ?></option><?php endforeach; ?></select></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Rumah</label><input type="text" name="alamat" x-model="ek.alamat" required class="w-full rounded-xl border px-3 py-2"></div>
        <div class="flex justify-end gap-2 pt-2"><button type="button" @click="kkEditOpen=false" class="px-4 py-2 rounded-xl border cursor-pointer hover:bg-slate-50">Batal</button><button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold cursor-pointer">Simpan KK</button></div>
      </form>
    </div>
  </div>

  <!-- Modal Edit Biodata Warga -->
  <div x-show="editOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="editOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-lg w-full shadow-xl space-y-4">
      <h3 class="font-bold text-base">Edit Biodata Warga</h3>
      <form method="post" :action="'<?= site_url('warga/') ?>' + ew.id + '/update'" class="grid grid-cols-2 gap-3 text-sm">
        <?= csrf_field() ?>
        <div class="col-span-2"><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label><input type="text" name="nama" x-model="ew.nama" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tempat Lahir</label><input type="text" name="tempat_lahir" x-model="ew.tempat_lahir" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label><input type="date" name="tanggal_lahir" x-model="ew.tanggal_lahir" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin</label><select name="jenis_kelamin" x-model="ew.jenis_kelamin" class="w-full rounded-xl border px-3 py-2"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Hubungan</label><select name="hubungan_keluarga" x-model="ew.hubungan_keluarga" class="w-full rounded-xl border px-3 py-2"><option value="kepala">Kepala</option><option value="pasangan">Pasangan</option><option value="anak">Anak</option><option value="lainnya">Lainnya</option></select></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Domisili</label><select name="domisili" x-model="ew.domisili" class="w-full rounded-xl border px-3 py-2"><option value="tetap">Tetap</option><option value="sementara">Sementara</option></select></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Pekerjaan</label><input type="text" name="pekerjaan" x-model="ew.pekerjaan" class="w-full rounded-xl border px-3 py-2"></div>
        <div class="col-span-2 flex justify-end gap-2 pt-2"><button type="button" @click="editOpen=false" class="px-4 py-2 rounded-xl border cursor-pointer hover:bg-slate-50">Batal</button><button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold cursor-pointer">Simpan</button></div>
      </form>
    </div>
  </div>

  <!-- Modal Ubah Status Warga -->
  <div x-show="statusOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="statusOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-sm w-full shadow-xl space-y-4">
      <div><h3 class="font-bold text-base">Ubah Status Warga</h3><p class="text-xs text-slate-500 mt-0.5" x-text="es.nama"></p></div>
      <form method="post" :action="'<?= site_url('warga/') ?>' + es.id + '/status'" class="space-y-4 text-sm">
        <?= csrf_field() ?>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Kependudukan</label><select name="status" x-model="es.status" class="w-full rounded-xl border px-3 py-2.5"><option value="aktif">Aktif</option><option value="pindah">Pindah</option><option value="meninggal">Meninggal</option></select></div>
        <div class="flex justify-end gap-2"><button type="button" @click="statusOpen=false" class="px-4 py-2 rounded-xl border cursor-pointer hover:bg-slate-50">Batal</button><button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold cursor-pointer">Perbarui Status</button></div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
