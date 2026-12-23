<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div x-data="{ s1: false, s2: false, s3: false }" class="grid grid-cols-1 lg:grid-cols-2 gap-5">
  <!-- Informasi Akun & Ubah Nama -->
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
    <div class="flex items-center gap-3.5 border-b border-slate-100 pb-4">
      <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 font-bold text-lg flex items-center justify-center shrink-0">
        <?= esc(mb_strtoupper(mb_substr((string) ($user['name'] ?? 'U'), 0, 1))) ?>
      </div>
      <div>
        <h2 class="text-base font-bold text-slate-900"><?= esc($user['name']) ?></h2>
        <p class="text-xs text-slate-500"><?= esc($user['role_nama']) ?> · <?= esc($cakupan) ?></p>
      </div>
    </div>

    <form method="post" action="<?= site_url('profil/update') ?>" class="space-y-4 text-sm">
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
        <input type="text" name="name" value="<?= esc($user['name']) ?>" required class="w-full rounded-xl border px-3.5 py-2.5">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Login (Tetap)</label>
        <input type="email" value="<?= esc($user['email']) ?>" disabled class="w-full rounded-xl border px-3.5 py-2.5 opacity-70 cursor-not-allowed">
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Peran</label>
          <input type="text" value="<?= esc($user['role_nama']) ?>" disabled class="w-full rounded-xl border px-3 py-2 opacity-70 cursor-not-allowed">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Cakupan Wilayah</label>
          <input type="text" value="<?= esc($cakupan) ?>" disabled class="w-full rounded-xl border px-3 py-2 opacity-70 cursor-not-allowed">
        </div>
      </div>
      <div class="flex justify-end">
        <button type="submit" class="rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 text-sm font-semibold cursor-pointer">Simpan Nama</button>
      </div>
    </form>
  </div>

  <!-- Ganti Password Mandiri -->
  <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
    <div class="border-b border-slate-100 pb-4">
      <h2 class="text-base font-bold text-slate-900">Ganti Kata Sandi</h2>
      <p class="text-xs text-slate-500 mt-1">Gunakan minimal 8 karakter agar akun pengurus tetap aman.</p>
    </div>

    <form method="post" action="<?= site_url('profil/password') ?>" autocomplete="off" class="space-y-4 text-sm">
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
        <div class="relative">
          <input :type="s1 ? 'text' : 'password'" name="current_password" required autocomplete="current-password" class="w-full rounded-xl border pl-3.5 pr-10 py-2.5">
          <button type="button" @click="s1=!s1" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-indigo-600 cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
        <div class="relative">
          <input :type="s2 ? 'text' : 'password'" name="new_password" minlength="8" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="w-full rounded-xl border pl-3.5 pr-10 py-2.5">
          <button type="button" @click="s2=!s2" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-indigo-600 cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
        <div class="relative">
          <input :type="s3 ? 'text' : 'password'" name="confirm_password" minlength="8" required autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="w-full rounded-xl border pl-3.5 pr-10 py-2.5">
          <button type="button" @click="s3=!s3" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-indigo-600 cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </div>
      </div>
      <div class="flex justify-end">
        <button type="submit" class="rounded-xl bg-slate-900 hover:opacity-90 text-white px-5 py-2.5 text-sm font-semibold cursor-pointer">Perbarui Kata Sandi</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
