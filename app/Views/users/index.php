<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div x-data="{
  roleId: '2',
  showNewPwd: false,
  showEditPwd: false,
  detailOpen: false,
  du: {},
  editOpen: false,
  eu: {}
}" class="space-y-5">

  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <div class="mb-5">
      <h2 class="text-base font-bold text-slate-900">Tambah Akun Admin Baru</h2>
      <p class="text-xs text-slate-500 mt-1">Isi semua kolom di bawah untuk membuat akun pengurus baru. Cakupan wilayah otomatis menyesuaikan peran yang dipilih.</p>
    </div>

    <form method="post" action="<?= site_url('users') ?>" autocomplete="off" class="space-y-4 text-sm">
      <?= csrf_field() ?>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div>
          <label for="u_role" class="block text-xs font-semibold text-slate-700 mb-1.5">1. Peran / Level Akses</label>
          <select id="u_role" name="role_id" x-model="roleId" class="w-full rounded-xl border px-3 py-2.5">
            <?php foreach ($roles as $rl): ?><option value="<?= esc($rl['id']) ?>"><?= esc($rl['nama']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div>
          <label for="u_name" class="block text-xs font-semibold text-slate-700 mb-1.5">2. Nama Lengkap Pengurus</label>
          <input id="u_name" type="text" name="name" placeholder="Contoh: Budi Santoso" required autocomplete="off" class="w-full rounded-xl border px-3.5 py-2.5">
        </div>
        <div>
          <label for="u_email" class="block text-xs font-semibold text-slate-700 mb-1.5">3. Email untuk Login</label>
          <input id="u_email" type="email" name="email" placeholder="Contoh: budi@mekarsari.test" required autocomplete="new-email" class="w-full rounded-xl border px-3.5 py-2.5">
        </div>
        <div>
          <label for="u_pass" class="block text-xs font-semibold text-slate-700 mb-1.5">4. Kata Sandi Awal</label>
          <div class="relative">
            <input id="u_pass" :type="showNewPwd ? 'text' : 'password'" name="password" minlength="8" placeholder="Minimal 8 karakter" required autocomplete="new-password" class="w-full rounded-xl border pl-3.5 pr-10 py-2.5">
            <button type="button" @click="showNewPwd = !showNewPwd" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-indigo-600 cursor-pointer" title="Lihat/Sembunyikan Sandi">
              <svg x-show="!showNewPwd" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg x-show="showNewPwd" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.223-3.592M6.228 6.228A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.976 9.976 0 01-4.132 5.411M3 3l18 18"/></svg>
            </button>
          </div>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1.5">5. Cakupan Wilayah Tugas</label>
          <div x-show="roleId === '1'" x-cloak class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs text-slate-600">Otomatis: Seluruh Kelurahan Mekarsari</div>
          <div x-show="roleId === '2'" x-cloak><select name="kampung_id" class="w-full rounded-xl border px-3 py-2.5"><?php foreach ($kampung as $kp): ?><option value="<?= esc($kp['id']) ?>">Kampung <?= esc($kp['nama']) ?></option><?php endforeach; ?></select></div>
          <div x-show="roleId === '3'" x-cloak><select name="rw_id" class="w-full rounded-xl border px-3 py-2.5"><?php foreach ($rwList as $rw): ?><option value="<?= esc($rw['id']) ?>"><?= esc($rw['kampung_nama']) ?> — RW <?= esc($rw['nomor']) ?></option><?php endforeach; ?></select></div>
          <div x-show="roleId === '4'" x-cloak><select name="rt_id" class="w-full rounded-xl border px-3 py-2.5"><?php foreach ($rtList as $rt): ?><option value="<?= esc($rt['id']) ?>"><?= esc($rt['kampung_nama']) ?> — RW <?= esc($rt['rw_nomor']) ?> / RT <?= esc($rt['nomor']) ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="flex items-end">
          <button type="submit" class="w-full md:w-auto rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 font-semibold shadow-sm transition cursor-pointer">Simpan Akun Baru</button>
        </div>
      </div>
    </form>
  </div>

  <?php
    $f = $filters ?? ['q' => '', 'role_id' => 0, 'status' => ''];
    $hasFilter = ($f['q'] !== '' || $f['role_id'] > 0 || $f['status'] !== '');
  ?>
  <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
    <form method="get" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 text-sm">
      <div class="lg:col-span-2 relative">
        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M20 20l-3.5-3.5"/></svg>
        <input type="text" name="q" value="<?= esc($f['q']) ?>" placeholder="Cari nama pengurus atau email..." class="w-full rounded-xl border pl-9 pr-3 py-2 text-sm">
      </div>
      <select name="role_id" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Peran</option>
        <?php foreach ($roles as $rl): ?>
          <option value="<?= esc($rl['id']) ?>" <?= $f['role_id'] === (int) $rl['id'] ? 'selected' : '' ?>><?= esc($rl['nama']) ?></option>
        <?php endforeach; ?>
      </select>
      <select name="status" class="w-full rounded-xl border px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        <option value="aktif" <?= $f['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="nonaktif" <?= $f['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
      </select>
      <div class="flex gap-2">
        <button class="flex-1 rounded-xl bg-slate-900 text-white px-4 py-2 text-sm font-semibold cursor-pointer">Filter</button>
        <?php if ($hasFilter): ?>
          <a href="<?= site_url('users') ?>" class="rounded-xl border px-3.5 py-2 text-sm font-semibold hover:bg-slate-50 transition inline-flex items-center">Reset</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
    <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
      <h3 class="font-bold text-sm text-slate-900">Daftar Akun Pengurus (<?= count($users) ?>)</h3>
      <span class="text-xs text-slate-500">Akun dinonaktifkan agar riwayat audit tetap utuh</span>
    </div>
    <table class="w-full text-left">
      <thead class="bg-slate-50 text-slate-500 border-b border-slate-200 uppercase">
        <tr><th>Nama &amp; Email</th><th>Peran</th><th>Cakupan Wilayah</th><th>Status</th><th class="text-right">Aksi</th></tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($users as $u):
          $cakupan = $u['kelurahan_nama'] ?? ($u['kampung_nama'] ? 'Kampung ' . $u['kampung_nama'] : ($u['rw_nomor'] ? 'RW ' . $u['rw_nomor'] : 'RT ' . $u['rt_nomor']));
        ?>
          <tr>
            <td><p class="font-semibold text-slate-900"><?= esc($u['name']) ?></p><p class="text-[11px] text-slate-500"><?= esc($u['email']) ?></p></td>
            <td><?= esc($u['role_nama']) ?></td>
            <td class="text-slate-600"><?= esc($cakupan) ?></td>
            <td><span class="px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $u['is_active'] ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' ?>"><?= $u['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
            <td class="text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5">
                <button type="button" title="Lihat Detail Akun"
                        @click='du = <?= htmlspecialchars(json_encode(["name"=>$u["name"],"email"=>$u["email"],"role"=>$u["role_nama"],"cakupan"=>$cakupan,"status"=>$u["is_active"]?"Aktif":"Nonaktif"]), ENT_QUOTES) ?>; detailOpen = true'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 11v5m0-8h.01"/></svg>
                </button>
                <button type="button" title="Edit Akun"
                        @click='eu = <?= htmlspecialchars(json_encode(["id"=>(int)$u["id"],"name"=>$u["name"],"email"=>$u["email"],"role_id"=>(string)$u["role_id"],"kampung_id"=>(string)$u["kampung_id"],"rw_id"=>(string)$u["rw_id"],"rt_id"=>(string)$u["rt_id"]]), ENT_QUOTES) ?>; showEditPwd = false; editOpen = true'
                        class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center text-indigo-600 hover:bg-indigo-50 transition cursor-pointer">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 3.487a2.1 2.1 0 012.97 2.97L7.5 18.79 3 20l1.21-4.5L16.862 3.487z"/></svg>
                </button>
                <form method="post" action="<?= site_url('users/' . $u['id'] . '/toggle') ?>" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" title="<?= $u['is_active'] ? 'Nonaktifkan Akun' : 'Aktifkan Akun' ?>"
                          class="w-8 h-8 rounded-lg border border-slate-200 inline-flex items-center justify-center <?= $u['is_active'] ? 'text-rose-600 hover:bg-rose-50' : 'text-emerald-600 hover:bg-emerald-50' ?> transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2v6m6.364-1.636a9 9 0 11-12.728 0"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($users)): ?><tr><td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Tidak ada akun yang cocok dengan filter.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Modal Detail Akun -->
  <div x-show="detailOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="detailOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-sm w-full shadow-xl space-y-4">
      <div class="flex items-start justify-between border-b border-slate-100 pb-3">
        <div>
          <h3 class="font-bold text-base text-slate-900" x-text="du.name"></h3>
          <p class="text-xs text-slate-500 mt-0.5" x-text="du.email"></p>
        </div>
        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold" :class="du.status === 'Aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'" x-text="du.status"></span>
      </div>
      <dl class="space-y-2.5 text-xs">
        <div><dt class="text-slate-500">Peran / Level Akses</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="du.role"></dd></div>
        <div><dt class="text-slate-500">Cakupan Wilayah</dt><dd class="font-semibold text-slate-900 mt-0.5" x-text="du.cakupan"></dd></div>
      </dl>
      <div class="flex justify-end pt-2 border-t border-slate-100">
        <button type="button" @click="detailOpen=false" class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold cursor-pointer">Tutup</button>
      </div>
    </div>
  </div>

  <!-- Modal Edit Akun -->
  <div x-show="editOpen" x-cloak class="fixed inset-0 bg-black/55 z-50 flex items-center justify-center p-4">
    <div @click.away="editOpen=false" class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-xl space-y-4">
      <h3 class="font-bold text-base text-slate-900">Edit Akun Admin</h3>
      <form method="post" :action="'<?= site_url('users/') ?>' + eu.id + '/update'" autocomplete="off" class="space-y-3.5 text-sm">
        <?= csrf_field() ?>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label><input type="text" name="name" x-model="eu.name" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Email Login</label><input type="email" name="email" x-model="eu.email" required class="w-full rounded-xl border px-3 py-2"></div>
        <div><label class="block text-xs font-semibold text-slate-700 mb-1">Peran / Level Akses</label><select name="role_id" x-model="eu.role_id" class="w-full rounded-xl border px-3 py-2"><?php foreach ($roles as $rl): ?><option value="<?= esc($rl['id']) ?>"><?= esc($rl['nama']) ?></option><?php endforeach; ?></select></div>
        <div x-show="eu.role_id === '2'"><label class="block text-xs font-semibold text-slate-700 mb-1">Kampung</label><select name="kampung_id" x-model="eu.kampung_id" class="w-full rounded-xl border px-3 py-2"><?php foreach ($kampung as $kp): ?><option value="<?= esc($kp['id']) ?>">Kampung <?= esc($kp['nama']) ?></option><?php endforeach; ?></select></div>
        <div x-show="eu.role_id === '3'"><label class="block text-xs font-semibold text-slate-700 mb-1">RW</label><select name="rw_id" x-model="eu.rw_id" class="w-full rounded-xl border px-3 py-2"><?php foreach ($rwList as $rw): ?><option value="<?= esc($rw['id']) ?>"><?= esc($rw['kampung_nama']) ?> — RW <?= esc($rw['nomor']) ?></option><?php endforeach; ?></select></div>
        <div x-show="eu.role_id === '4'"><label class="block text-xs font-semibold text-slate-700 mb-1">RT</label><select name="rt_id" x-model="eu.rt_id" class="w-full rounded-xl border px-3 py-2"><?php foreach ($rtList as $rt): ?><option value="<?= esc($rt['id']) ?>"><?= esc($rt['kampung_nama']) ?> — RW <?= esc($rt['rw_nomor']) ?> / RT <?= esc($rt['nomor']) ?></option><?php endforeach; ?></select></div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru (Opsional)</label>
          <div class="relative">
            <input :type="showEditPwd ? 'text' : 'password'" name="password" placeholder="Kosongkan jika tidak ingin mengganti" autocomplete="new-password" class="w-full rounded-xl border pl-3 pr-10 py-2">
            <button type="button" @click="showEditPwd = !showEditPwd" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-indigo-600 cursor-pointer">
              <svg x-show="!showEditPwd" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg x-show="showEditPwd" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.223-3.592M6.228 6.228A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.976 9.976 0 01-4.132 5.411M3 3l18 18"/></svg>
            </button>
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" @click="editOpen=false" class="px-4 py-2 rounded-xl border cursor-pointer hover:bg-slate-50">Batal</button>
          <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold cursor-pointer">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
