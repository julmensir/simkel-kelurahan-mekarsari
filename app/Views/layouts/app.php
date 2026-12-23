<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'SIMKEL') ?> — SIMKEL Mekarsari</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/logo.png?v=3') ?>">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script>
    if (localStorage.getItem('simkel_theme') === 'dark') {
      document.documentElement.classList.add('dark');
    }
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    :root {
      --bg-page: #e6eaef;
      --bg-card: #f5f7fa;
      --bg-subtle: #ebeff4;
      --bg-hover: #dde4ee;
      --bg-input: #fbfcfd;
      --border: #d0d7e2;
      --text-main: #1e2633;
      --text-muted: #5a6679;
      --accent: #0f766e;
      --accent-hover: #0d625b;
      --accent-soft: rgba(15, 118, 110, 0.12);
      --accent-text: #0f766e;
    }
    html.dark {
      --bg-page: #1f242c;
      --bg-card: #282f3a;
      --bg-subtle: #313946;
      --bg-hover: #353f4e;
      --bg-input: #222832;
      --border: #3a4352;
      --text-main: #e6eaf0;
      --text-muted: #9aa6b8;
      --accent: #0d9488;
      --accent-hover: #0f766e;
      --accent-soft: rgba(20, 184, 166, 0.16);
      --accent-text: #5eead4;
    }
    body {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      background-color: var(--bg-page) !important;
      color: var(--text-main) !important;
      transition: background-color .18s ease, color .18s ease;
    }
    [x-cloak] { display: none !important; }
    .bg-white, .bg-white\/90 { background-color: var(--bg-card) !important; }
    .bg-slate-50, .bg-slate-100 { background-color: var(--bg-subtle) !important; }
    .border-slate-200, .border-slate-100, .border-slate-300,
    .divide-slate-100 > :not([hidden]) ~ :not([hidden]) {
      border-color: var(--border) !important;
    }
    .text-slate-900, .text-slate-800 { color: var(--text-main) !important; }
    .text-slate-700, .text-slate-600, .text-slate-500, .text-slate-400 { color: var(--text-muted) !important; }

    /* Unified Teal accent overrides so existing classes stay harmonious */
    .bg-indigo-600 { background-color: var(--accent) !important; }
    .bg-indigo-600:hover, .hover\:bg-indigo-700:hover { background-color: var(--accent-hover) !important; }
    .bg-indigo-50 { background-color: var(--accent-soft) !important; }
    .text-indigo-700, .text-indigo-600 { color: var(--accent-text) !important; }
    .border-indigo-200 { border-color: rgba(15, 118, 110, 0.35) !important; }

    input:not([type="checkbox"]):not([type="radio"]), select, textarea {
      background-color: var(--bg-input) !important;
      color: var(--text-main) !important;
      border-color: var(--border) !important;
    }
    input:not([type="checkbox"]):not([type="radio"]):focus, select:focus, textarea:focus {
      outline: none;
      border-color: var(--accent) !important;
      box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.18);
    }
    input::placeholder, textarea::placeholder { color: var(--text-muted) !important; opacity: 0.72; }

    /* Fix Chrome/Edge autofill turning fields stark white in dark mode */
    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus,
    textarea:-webkit-autofill,
    select:-webkit-autofill {
      -webkit-text-fill-color: var(--text-main) !important;
      -webkit-box-shadow: 0 0 0px 1000px var(--bg-input) inset !important;
      transition: background-color 5000s ease-in-out 0s;
    }

    /* Fix all Tailwind hover backgrounds so dark mode never flashes bright white */
    .hover\:bg-slate-50:hover,
    .hover\:bg-slate-100:hover,
    .hover\:bg-white:hover,
    tbody tr:hover {
      background-color: var(--bg-hover) !important;
    }
    .hover\:bg-rose-50:hover {
      background-color: rgba(244, 63, 94, 0.14) !important;
    }
    .hover\:bg-indigo-50:hover {
      background-color: var(--accent-soft) !important;
    }
    .hover\:bg-amber-50:hover {
      background-color: rgba(245, 158, 11, 0.16) !important;
    }
    table { border-collapse: separate; border-spacing: 0; }
    table th { font-size: 11px; letter-spacing: 0.04em; padding: 0.7rem 1rem; white-space: nowrap; }
    table td { font-size: 13px; padding: 0.65rem 1rem; vertical-align: middle; }
    .tabular-nums { font-variant-numeric: tabular-nums; }
    html.dark .bg-emerald-50 { background-color: rgba(16, 185, 129, 0.18) !important; }
    html.dark .text-emerald-700, html.dark .text-emerald-800 { color: #6ee7b7 !important; }
    html.dark .bg-amber-50 { background-color: rgba(245, 158, 11, 0.18) !important; }
    html.dark .text-amber-700, html.dark .text-amber-600 { color: #fcd34d !important; }
    html.dark .bg-rose-50 { background-color: rgba(244, 63, 94, 0.18) !important; }
    html.dark .bg-sky-50 { background-color: rgba(14, 165, 233, 0.18) !important; }
    html.dark .text-sky-700, html.dark .text-sky-600 { color: #7dd3fc !important; }
    html.dark .bg-violet-50 { background-color: rgba(139, 92, 246, 0.18) !important; }
    html.dark .text-violet-700, html.dark .text-violet-600 { color: #c4b5fd !important; }
    html.dark .bg-orange-50 { background-color: rgba(249, 115, 22, 0.18) !important; }
    html.dark .text-orange-700, html.dark .text-orange-600 { color: #fdba74 !important; }

    html.dark .text-rose-700, html.dark .text-rose-600, html.dark .text-rose-800 { color: #fda4af !important; }
    html.dark .bg-slate-900 { background-color: var(--accent) !important; }

    /* Subtle scrollbar for sidebar nav */
    .sidebar-scroll::-webkit-scrollbar { width: 4px; }
    .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.35); border-radius: 999px; }
  </style>
</head>
<body x-data="{
  sidebarOpen: false,
  mini: localStorage.getItem('simkel_sidebar_mini') === '1',
  dark: document.documentElement.classList.contains('dark'),
  toggleTheme() {
    this.dark = !this.dark;
    document.documentElement.classList.toggle('dark', this.dark);
    localStorage.setItem('simkel_theme', this.dark ? 'dark' : 'light');
    window.dispatchEvent(new CustomEvent('simkel-theme-changed', { detail: { dark: this.dark } }));
  },
  toggleMini() {
    this.mini = !this.mini;
    localStorage.setItem('simkel_sidebar_mini', this.mini ? '1' : '0');
  }
}">
  <div class="min-h-screen flex">
    <!-- Backdrop mobile -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-black/45 z-30 lg:hidden"></div>

    <!-- Sidebar Fixed/Sticky -->
    <aside
      :class="[
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
        mini ? 'lg:w-[74px]' : 'lg:w-64'
      ]"
      class="fixed lg:sticky top-0 left-0 z-40 h-screen w-64 bg-white border-r border-slate-200 transition-all duration-200 flex flex-col shrink-0 select-none">

      <!-- Logo Header + Tombol Collapse -->
      <div class="h-16 px-3.5 flex items-center justify-between border-b border-slate-100 shrink-0">
        <a href="<?= site_url('dashboard') ?>" class="flex items-center gap-3 min-w-0" :class="mini ? 'lg:mx-auto' : ''" title="SIMKEL Mekarsari">
          <img src="<?= base_url('assets/logo.png?v=3') ?>" alt="Logo SIMKEL" class="w-11 h-11 object-contain shrink-0 transition-transform duration-200" :class="mini ? 'w-10 h-10' : 'w-11 h-11'">
          <div x-show="!mini" class="truncate">
            <p class="font-bold text-slate-900 leading-tight tracking-tight text-[15px]">SIMKEL</p>
            <p class="text-[11px] text-slate-500 font-medium truncate">Kelurahan Mekarsari</p>
          </div>
        </a>
        <button type="button" @click="toggleMini()" x-show="!mini"
                class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 transition cursor-pointer"
                title="Perkecil Sidebar">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
          </svg>
        </button>
      </div>

      <!-- Tombol Perluas saat Sidebar Mini -->
      <div x-show="mini" x-cloak class="hidden lg:flex justify-center pt-2.5 shrink-0">
        <button type="button" @click="toggleMini()"
                class="inline-flex items-center justify-center w-9 h-8 rounded-lg text-slate-500 hover:bg-slate-100 transition cursor-pointer"
                title="Perluas Sidebar">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
          </svg>
        </button>
      </div>

      <!-- Navigasi Menu dengan Ikon -->
      <nav class="flex-1 p-2.5 space-y-1 text-sm font-medium overflow-y-auto sidebar-scroll">
        <?php
          $seg = service('uri')->getSegment(1);
          $role = session()->get('role_slug');
          $icons = [
            'dashboard'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z"/>',
            'wilayah'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.5-7-11a7 7 0 1114 0c0 6.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
            'users'         => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 4.5-3 8-7 9-4-1-7-4.5-7-9V7l7-4z"/><circle cx="12" cy="11" r="2"/><path stroke-linecap="round" d="M9.5 16a3 3 0 015 0"/>',
            'warga'         => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h4v-2a4 4 0 00-3-3.87M9 20H3v-2a4 4 0 014-4h2a4 4 0 014 4v2z"/><circle cx="9" cy="7" r="3.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 4a3.5 3.5 0 010 7"/>',
            'program-kerja' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 012-2h2a2 2 0 012 2M9 5h6M9 13l2 2 4-4"/>',
            'struktur'      => '<rect x="9" y="3" width="6" height="4" rx="1"/><rect x="3" y="17" width="6" height="4" rx="1"/><rect x="15" y="17" width="6" height="4" rx="1"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5m0 0H6v5m6-5h6v5"/>',
            'musrenbang'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5m-9 6l2.5-3H19a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v14z"/>',
            'aset'          => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
            'sarana'        => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-5h6v5"/>',
            'laporan'       => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>',
            'audit'         => '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>',
          ];
          $navItem = function(string $path, string $label) use ($seg, $icons): string {
            $active = $seg === $path;
            $cls = $active
              ? 'bg-indigo-50 text-indigo-700 font-semibold'
              : 'text-slate-600 hover:bg-slate-50';
            $svg = $icons[$path] ?? '';
            return sprintf(
              '<a href="%s" title="%s" :class="mini ? \'lg:justify-center lg:px-0\' : \'px-3\'" class="flex items-center gap-3 py-2.5 rounded-xl transition %s">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">%s</svg>
                <span x-show="!mini" class="truncate">%s</span>
              </a>',
              site_url($path),
              esc($label),
              $cls,
              $svg,
              esc($label)
            );
          };
        ?>

        <?= $navItem('dashboard', 'Dashboard') ?>

        <?php if ($role === 'admin_kelurahan'): ?>
          <p x-show="!mini" class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Administrasi</p>
          <?= $navItem('wilayah', 'Master Wilayah') ?>
          <?= $navItem('users', 'Kelola Akun') ?>
        <?php endif; ?>

        <p x-show="!mini" class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Data &amp; Kegiatan</p>
        <?= $navItem('warga', 'Data Warga') ?>

        <?php if (in_array($role, ['admin_kelurahan', 'admin_kampung'], true)): ?>
          <?= $navItem('program-kerja', 'Program Kerja') ?>
          <?= $navItem('struktur', 'Struktur Organisasi') ?>
        <?php endif; ?>

        <?php if (in_array($role, ['admin_kelurahan', 'admin_kampung', 'admin_rw'], true)): ?>
          <?= $navItem('musrenbang', 'Musrenbang') ?>
        <?php endif; ?>

        <?php if ($role === 'admin_kelurahan' || in_array($role, ['admin_kelurahan', 'admin_kampung'], true)): ?>
          <p x-show="!mini" class="px-3 pt-3 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Inventaris &amp; Log</p>
        <?php endif; ?>

        <?php if ($role === 'admin_kelurahan'): ?>
          <?= $navItem('aset', 'Aset Kelurahan') ?>
        <?php endif; ?>
        <?php if (in_array($role, ['admin_kelurahan', 'admin_kampung'], true)): ?>
          <?= $navItem('sarana', 'Sarana Umum') ?>
        <?php endif; ?>
        <?= $navItem('laporan', 'Laporan') ?>
        <?php if ($role === 'admin_kelurahan'): ?>
          <?= $navItem('audit', 'Audit Log') ?>
        <?php endif; ?>
      </nav>

      <!-- Profil & Keluar (Selalu Terlihat di Bawah) -->
      <div class="p-3 border-t border-slate-100 shrink-0 space-y-2">
        <a href="<?= site_url('profil') ?>" x-show="!mini" title="Buka Profil & Ganti Password" class="rounded-xl bg-slate-50 hover:bg-slate-100 px-3 py-2.5 flex items-center gap-2.5 transition">
          <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-xs flex items-center justify-center shrink-0">
            <?= esc(mb_strtoupper(mb_substr((string) session()->get('user_name'), 0, 1))) ?>
          </div>
          <div class="min-w-0">
            <p class="text-xs font-semibold text-slate-900 truncate"><?= esc(session()->get('user_name')) ?></p>
            <p class="text-[11px] text-slate-500 truncate"><?= esc(session()->get('role_nama')) ?></p>
          </div>
        </a>
        <form action="<?= site_url('logout') ?>" method="post">
          <?= csrf_field() ?>
          <button type="submit" title="Keluar"
                  :class="mini ? 'lg:justify-center lg:px-0' : 'px-3'"
                  class="w-full flex items-center justify-center gap-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 py-2.5 rounded-xl transition cursor-pointer">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H9m4 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
            </svg>
            <span x-show="!mini">Keluar</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Kolom Konten Kanan -->
    <div class="flex-1 flex flex-col min-w-0">
      <header class="h-16 bg-white/90 border-b border-slate-200 px-4 lg:px-8 flex items-center justify-between sticky top-0 z-20 backdrop-blur">
        <div class="flex items-center gap-3 min-w-0">
          <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Buka Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
          <h1 class="text-lg font-bold text-slate-900 truncate"><?= esc($title ?? 'Dashboard') ?></h1>
        </div>
        <div class="flex items-center gap-2.5 shrink-0">
          <button type="button" @click="toggleTheme()"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-700 hover:opacity-85 transition cursor-pointer"
                  title="Ganti Mode Terang / Gelap">
            <svg x-show="!dark" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/></svg>
            <svg x-show="dark" x-cloak class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/></svg>
            <span x-text="dark ? 'Terang' : 'Gelap'"></span>
          </button>
          <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700"><?= esc(session()->get('role_nama')) ?></span>
        </div>
      </header>

      <main class="flex-1 p-4 lg:p-8 max-w-7xl w-full mx-auto">
        <?php if (session()->getFlashdata('success')): ?>
          <div class="mb-5 flex items-center gap-2.5 rounded-xl bg-emerald-50 border border-emerald-200/70 text-emerald-800 px-4 py-3 text-sm font-medium">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/></svg>
            <span><?= esc(session()->getFlashdata('success')) ?></span>
          </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
          <div class="mb-5 flex items-center gap-2.5 rounded-xl bg-rose-50 border border-rose-200/70 text-rose-800 px-4 py-3 text-sm font-medium">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/></svg>
            <span><?= esc(session()->getFlashdata('error')) ?></span>
          </div>
        <?php endif; ?>
        <?= $this->renderSection('content') ?>
      </main>
    </div>
  </div>
</body>
</html>
