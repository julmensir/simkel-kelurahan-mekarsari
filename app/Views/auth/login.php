<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — SIMKEL Kelurahan Mekarsari</title>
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
      --bg: #e6eaef;
      --dot: rgba(39, 50, 64, 0.08);
      --card: #f5f7fa;
      --border: #d0d7e2;
      --text: #1e2633;
      --muted: #5a6679;
      --input: #fbfcfd;
      --input-border: #c6cfdc;
      --brand-bg: linear-gradient(160deg, #273240 0%, #1d2632 100%);
      --brand-border: rgba(255, 255, 255, 0.08);
      --brand-pill: rgba(255, 255, 255, 0.07);
      --accent: #0f766e;
      --accent-hover: #0d625b;
      --accent-ring: rgba(15, 118, 110, 0.22);
      --accent-soft: rgba(15, 118, 110, 0.12);
      --accent-text: #0f766e;
    }

    html.dark {
      --bg: #1f242c;
      --dot: rgba(226, 232, 240, 0.055);
      --card: #282f3a;
      --border: #3a4352;
      --text: #e6eaf0;
      --muted: #9aa6b8;
      --input: #222832;
      --input-border: #3d4757;
      --brand-bg: linear-gradient(160deg, #212832 0%, #181d25 100%);
      --brand-border: rgba(255, 255, 255, 0.06);
      --brand-pill: rgba(255, 255, 255, 0.05);
      --accent: #0d9488;
      --accent-hover: #0f766e;
      --accent-ring: rgba(20, 184, 166, 0.24);
      --accent-soft: rgba(20, 184, 166, 0.14);
      --accent-text: #5eead4;
    }

    * { box-sizing: border-box; }

    body {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      background-color: var(--bg);
      background-image: radial-gradient(var(--dot) 1px, transparent 1px);
      background-size: 22px 22px;
      color: var(--text);
      transition: background-color .2s ease, color .2s ease;
    }

    .card {
      background: var(--card);
      border-color: var(--border);
    }

    .brand-panel {
      background: var(--brand-bg);
      border-color: var(--brand-border);
    }

    .brand-pill {
      background: var(--brand-pill);
      border: 1px solid var(--brand-border);
    }

    .inp {
      background: var(--input);
      border-color: var(--input-border);
      color: var(--text);
      transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
    }

    .inp::placeholder {
      color: var(--muted);
      opacity: .72;
    }

    .inp:focus {
      outline: none;
      border-color: var(--accent);
      box-shadow: 0 0 0 3px var(--accent-ring);
    }

    .btn-primary {
      background: var(--accent);
      transition: background-color .15s ease, transform .1s ease, opacity .15s ease;
    }

    .btn-primary:hover {
      background: var(--accent-hover);
    }

    .btn-primary:active {
      transform: translateY(1px);
    }

    .muted { color: var(--muted); }
    .accent-text { color: var(--accent-text); }
    .accent-soft { background: var(--accent-soft); }

    [x-cloak] { display: none !important; }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6 relative" x-data="{
  showPwd: false,
  submitting: false,
  dark: document.documentElement.classList.contains('dark'),
  toggleTheme() {
    this.dark = !this.dark;
    document.documentElement.classList.toggle('dark', this.dark);
    localStorage.setItem('simkel_theme', this.dark ? 'dark' : 'light');
  }
}">

  <!-- Tombol Mode Terang / Gelap -->
  <button type="button" @click="toggleTheme()"
          class="fixed top-4 right-4 z-10 inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border card text-xs font-semibold shadow-sm hover:opacity-85 transition cursor-pointer">
    <svg x-show="!dark" class="w-4 h-4 muted" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
    </svg>
    <svg x-show="dark" x-cloak class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
      <circle cx="12" cy="12" r="4"/>
      <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41"/>
    </svg>
    <span x-text="dark ? 'Mode Terang' : 'Mode Gelap'"></span>
  </button>

  <!-- Kartu Login Utama -->
  <div class="w-full max-w-[920px] grid grid-cols-1 md:grid-cols-12 rounded-[26px] border card shadow-xl shadow-black/15 overflow-hidden">

    <!-- Panel Informasi Kiri (Slate Netral Elegan) -->
    <div class="hidden md:flex md:col-span-6 flex-col justify-between p-10 brand-panel text-slate-100 relative overflow-hidden border-r">
      <!-- Garis aksen halus di bagian atas -->
      <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-teal-500/80 via-emerald-400/70 to-sky-500/60"></div>

      <!-- Brand Header -->
      <div class="flex items-center gap-3.5 relative z-10">
        <img src="<?= base_url('assets/logo.png?v=3') ?>" alt="Logo SIMKEL" class="w-14 h-14 object-contain shrink-0 drop-shadow-md">
        <div>
          <p class="font-bold text-lg leading-tight tracking-tight text-white">SIMKEL</p>
          <p class="text-xs text-slate-300 mt-0.5">Kelurahan Mekarsari</p>
        </div>
      </div>

      <!-- Konten Utama Panel Kiri -->
      <div class="space-y-5 relative z-10 my-6">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full brand-pill text-[11px] font-medium text-teal-200">
          <span class="w-1.5 h-1.5 rounded-full bg-teal-400"></span>
          Portal Administrasi Wilayah
        </div>

        <h2 class="text-[26px] font-bold leading-[1.25] tracking-tight text-white">
          Pengelolaan Data Kelurahan Lebih Rapi dan Terpadu.
        </h2>

        <p class="text-[13px] text-slate-300/90 leading-relaxed">
          Satu ruang kerja untuk pengurus RT, RW, Kampung, dan Kelurahan dalam mengelola administrasi harian wilayah secara cepat dan akurat.
        </p>

        <!-- Daftar Modul Ringkas -->
        <div class="space-y-2.5 pt-2">
          <div class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 brand-pill">
            <div class="w-8 h-8 rounded-lg bg-teal-500/15 text-teal-300 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1m-4 6H3v-2a4 4 0 014-4h6a4 4 0 014 4v2z"/>
                <circle cx="9" cy="7" r="4"/>
              </svg>
            </div>
            <div>
              <p class="text-xs font-semibold text-white">Kependudukan &amp; Keluarga</p>
              <p class="text-[11px] text-slate-400">Data warga aktif serta riwayat mutasi per RT/RW</p>
            </div>
          </div>

          <div class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 brand-pill">
            <div class="w-8 h-8 rounded-lg bg-sky-500/15 text-sky-300 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
              </svg>
            </div>
            <div>
              <p class="text-xs font-semibold text-white">Program Kerja &amp; Musrenbang</p>
              <p class="text-[11px] text-slate-400">Pantau realisasi kegiatan dan verifikasi usulan</p>
            </div>
          </div>

          <div class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 brand-pill">
            <div class="w-8 h-8 rounded-lg bg-emerald-500/15 text-emerald-300 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
              </svg>
            </div>
            <div>
              <p class="text-xs font-semibold text-white">Aset &amp; Sarana Umum</p>
              <p class="text-[11px] text-slate-400">Rekap inventaris, sumber dana, dan kondisi fasilitas</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Footer Panel Kiri -->
      <div class="flex items-center justify-between text-[11px] text-slate-400 pt-2 border-t border-white/10 relative z-10">
        <span>&copy; 2026 SIMKEL Mekarsari</span>
        <span>Melati &middot; Cempaka &middot; Kenanga</span>
      </div>
    </div>

    <!-- Panel Form Login Kanan -->
    <div class="md:col-span-6 p-8 sm:p-11 flex flex-col justify-center">
      <!-- Header Khusus Mobile -->
      <div class="md:hidden flex items-center gap-3 mb-7">
        <img src="<?= base_url('assets/logo.png?v=3') ?>" alt="Logo SIMKEL" class="w-12 h-12 object-contain shrink-0">
        <div>
          <p class="font-bold text-base leading-tight">SIMKEL</p>
          <p class="text-xs muted">Kelurahan Mekarsari</p>
        </div>
      </div>

      <div class="mb-7">
        <h1 class="text-2xl font-bold tracking-tight">Masuk ke Akun</h1>
        <p class="text-[13px] muted mt-1.5 leading-relaxed">
          Silakan masuk menggunakan email dan kata sandi pengurus wilayah Anda.
        </p>
      </div>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-5 flex items-start gap-2.5 rounded-xl bg-rose-500/10 border border-rose-500/25 text-rose-500 px-4 py-3 text-xs font-medium">
          <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
          </svg>
          <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-5 flex items-start gap-2.5 rounded-xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-500 px-4 py-3 text-xs font-medium">
          <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
          </svg>
          <span><?= esc(session()->getFlashdata('success')) ?></span>
        </div>
      <?php endif; ?>

      <form action="<?= site_url('login') ?>" method="post" class="space-y-4" @submit="submitting = true">
        <?= csrf_field() ?>

        <!-- Email -->
        <div>
          <label for="email" class="block text-xs font-semibold mb-1.5">Email Admin</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center muted pointer-events-none">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="5" width="18" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/>
              </svg>
            </span>
            <input id="email" type="email" name="email" value="<?= esc(old('email')) ?>" required autocomplete="email"
                   placeholder="contoh: lurah@mekarsari.test"
                   class="w-full rounded-xl border inp pl-10 pr-4 py-2.5 text-sm">
          </div>
        </div>

        <!-- Kata Sandi + Tombol Mata -->
        <div>
          <label for="password" class="block text-xs font-semibold mb-1.5">Kata Sandi</label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center muted pointer-events-none">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="5" y="11" width="14" height="10" rx="2"/><path stroke-linecap="round" d="M8 11V7a4 4 0 018 0v4"/>
              </svg>
            </span>
            <input id="password" :type="showPwd ? 'text' : 'password'" name="password" required autocomplete="current-password"
                   placeholder="Masukkan kata sandi"
                   class="w-full rounded-xl border inp pl-10 pr-11 py-2.5 text-sm">
            <button type="button" @click="showPwd = !showPwd"
                    :aria-label="showPwd ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                    :title="showPwd ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                    class="absolute inset-y-0 right-0 px-3.5 flex items-center muted hover:text-teal-500 transition cursor-pointer">
              <svg x-show="!showPwd" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              <svg x-show="showPwd" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.223-3.592M6.228 6.228A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.976 9.976 0 01-4.132 5.411M3 3l18 18"/>
              </svg>
            </button>
          </div>
        </div>

        <!-- Tombol Submit -->
        <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-75 cursor-wait' : 'cursor-pointer'"
                class="w-full mt-2 rounded-xl btn-primary text-white font-semibold py-2.5 text-sm shadow-sm flex items-center justify-center gap-2">
          <span x-show="!submitting">Masuk ke Sistem</span>
          <span x-show="submitting" x-cloak>Memverifikasi...</span>
        </button>
      </form>

      <div class="mt-7 pt-5 border-t border-[var(--border)] flex items-center justify-center gap-2 text-[11px] muted">
        <svg class="w-3.5 h-3.5 accent-text shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 5-3.5 8.5-7 9-3.5-.5-7-4-7-9V7l7-4z"/>
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4"/>
        </svg>
        <span>Akses khusus pengurus wilayah terdaftar</span>
      </div>
    </div>

  </div>
</body>
</html>