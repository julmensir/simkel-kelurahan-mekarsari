<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
  <table class="w-full text-sm text-left">
    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
      <tr><th class="px-4 py-3">Waktu</th><th class="px-4 py-3">Pengguna</th><th class="px-4 py-3">Aksi</th><th class="px-4 py-3">Tabel</th><th class="px-4 py-3">Ringkasan</th><th class="px-4 py-3">IP</th></tr>
    </thead>
    <tbody class="divide-y divide-slate-100">
      <?php foreach ($logs as $l): ?>
        <tr class="text-xs hover:bg-slate-50">
          <td class="px-4 py-3 text-slate-500 whitespace-nowrap"><?= esc($l['created_at']) ?></td>
          <td class="px-4 py-3 font-semibold"><?= esc($l['user_name'] ?? '—') ?></td>
          <?php
            $aksiCls = match($l['aksi']) {
              'create' => 'bg-emerald-50 text-emerald-700',
              'login' => 'bg-sky-50 text-sky-700',
              'update', 'status_change' => 'bg-amber-50 text-amber-700',
              'login_gagal', 'deactivate' => 'bg-rose-50 text-rose-700',
              default => 'bg-slate-100 text-slate-700',
            };
          ?>
          <td class="px-4 py-3"><span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-semibold font-mono <?= $aksiCls ?>"><?= esc($l['aksi']) ?></span></td>
          <td class="px-4 py-3 font-mono text-slate-600"><?= esc($l['tabel']) ?></td>
          <td class="px-4 py-3"><?= esc($l['ringkasan'] ?? '—') ?></td>
          <td class="px-4 py-3 font-mono text-slate-400"><?= esc($l['ip_address'] ?? '—') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?= $this->endSection() ?>
