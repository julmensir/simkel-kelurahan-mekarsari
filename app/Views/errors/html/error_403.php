<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>403 Akses Ditolak — SIMKEL</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">
  <div class="bg-white border border-slate-200 rounded-2xl shadow-sm max-w-md w-full p-8 text-center">
    <div class="w-12 h-12 mx-auto rounded-full bg-rose-50 text-rose-600 flex items-center justify-center text-xl font-bold mb-4">403</div>
    <h1 class="text-xl font-bold text-slate-900 mb-2">Akses Ditolak</h1>
    <p class="text-sm text-slate-600 mb-6"><?= esc($message ?? 'Anda tidak memiliki izin mengakses halaman ini.') ?></p>
    <a href="<?= site_url('dashboard') ?>" class="inline-flex rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">Kembali ke Dashboard</a>
  </div>
</body>
</html>
