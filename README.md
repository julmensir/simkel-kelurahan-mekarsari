<p align="center">
  <img src="docs/assets/simkel_logo.png" alt="Logo SIMKEL Kelurahan Mekarsari" width="120" />
</p>

<h1 align="center">SIMKEL — Sistem Informasi Manajemen Kelurahan Mekarsari</h1>

<p align="center">
  Aplikasi web administrasi kelurahan ringan berbasis <strong>CodeIgniter 4</strong> &amp; <strong>MariaDB</strong> dengan hak akses berlapis (RBAC) 4 peran, Dashboard statistik adaptif, pelindungan privasi NIK, dan pelaporan PDF/CSV siap cetak.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.2.12-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2" />
  <img src="https://img.shields.io/badge/CodeIgniter-4.7.7-EF4223?style=flat-square&logo=codeigniter&logoColor=white" alt="CodeIgniter 4" />
  <img src="https://img.shields.io/badge/MariaDB-simkel__db_(15_Tabel)-003545?style=flat-square&logo=mariadb&logoColor=white" alt="MariaDB" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS" />
  <img src="https://img.shields.io/badge/Alpine.js-Interaktif-8BC0D0?style=flat-square&logo=alpinedotjs&logoColor=white" alt="Alpine.js" />
  <img src="https://img.shields.io/badge/Chart.js-4.4.3-FF6384?style=flat-square&logo=chartdotjs&logoColor=white" alt="Chart.js" />
</p>

> **Catatan Akademik:** Proyek ini dibuat untuk **Final Project Mata Kuliah Rekayasa Perangkat Lunak (RPL)** oleh tim 3 orang (Program Studi Sistem Informasi, Universitas Respati Yogyakarta). Seluruh data Kelurahan Mekarsari (kode wilayah `3200010001`), narasumber, KK, warga, dan angka bersifat **fiktif untuk simulasi kelas** — bukan data resmi Kelurahan Mekarsari, Depok, Jawa Barat.

---

## Ringkasan Fitur Utama

| Modul | Deskripsi |
| :--- | :--- |
| **Dashboard Statistik Adaptif** | Grafik interaktif **Chart.js 4.4.3** (Program Kerja doughnut, Aset per Sumber, Kondisi Sarana Umum dengan `% Layak Pakai`, Musrenbang, dan Sebaran Warga) yang otomatis menyesuaikan susunan dan cakupan data sesuai peran yang login. |
| **Data Warga & Kartu Keluarga (KK)** | Dua tab terpadu (**Data Warga** dan **Kartu Keluarga (KK)**), pencarian, filter status & kampung, pagination bernomor, pilihan `per_page`, dan **penyamaran NIK** (`3200********0001`) dengan tombol lihat khusus Admin Kelurahan yang tercatat di `audit_logs`. |
| **Program Kerja & Status** | CRUD program kerja tingkat kelurahan/kampung dengan validasi alasan wajib jika status diubah menjadi *Tidak Terlaksana* atau *Dibatalkan*. |
| **Usulan Musrenbang Berjenjang** | Alur lengkap dari **Admin RW** (*Ajukan*) → **Admin Kampung** (*Verifikasi*) → **Admin Kelurahan** (*Keputusan Diteruskan / Ditolak*). |
| **Struktur Organisasi** | Manajemen bagan kepengurusan multi-periode (`2019–2024`, `2024–2029`) dengan relasi `atasan_id` (self-referencing FK). |
| **Aset Kelurahan & Sarana Umum** | Pendataan aset beserta sumber perolehan & nilai (Rupiah) serta pemantauan kondisi fasilitas umum (`baik`, `rusak_ringan`, `rusak_berat`). |
| **Laporan PDF & Ekspor CSV** | Halaman cetak resmi A4 dengan kop surat Kelurahan Mekarsari + ekspor CSV terfilter untuk setiap modul. |
| **Audit Log & Mode Terang/Gelap** | Pencatatan jejak aktivitas keamanan (`login`, `login_gagal`, `logout`, `create`, `update`, `status_change`, `deactivate`, buka sensor NIK) serta tema **Deep Slate + Teal** yang mendukung *Dark Mode* & *Light Mode*. |

---

## Hak Akses 4 Peran (RBAC)

| Peran (`roles.slug`) | Cakupan Data | Hak Akses Utama |
| :--- | :--- | :--- |
| `admin_kelurahan` | Seluruh kelurahan | Semua modul termasuk Master Wilayah, Kelola Akun, Aset, Buka Sensor NIK, Audit Log, dan Keputusan Musrenbang. |
| `admin_kampung` | 1 kampung | Data Warga/KK, Program Kerja, Struktur Organisasi, Sarana Umum, Verifikasi Musrenbang, Dashboard, dan Laporan. |
| `admin_rw` | 1 RW | Data Warga/KK wilayah RW, Ajukan Usulan Musrenbang, Dashboard, dan Laporan. |
| `admin_rt` | 1 RT | Data Warga/KK wilayah RT, Dashboard, dan Laporan. |

---

## Teknologi yang Digunakan

- **Backend:** PHP `8.2.12`, CodeIgniter 4 (`v4.7.7`) — pola MVC, Filter Middleware, Query Builder, CSRF Protection
- **Database:** MariaDB / MySQL (`simkel_db`, **15 tabel**, normalisasi **3NF**, **23 Foreign Key `ON DELETE RESTRICT`**)
- **Frontend:** Tailwind CSS (CDN), Alpine.js, Chart.js `4.4.3` (tanpa Node.js, tanpa Vite, tanpa `node_modules` — ringan untuk laptop RAM 4 GB)
- **Lingkungan Lokal:** XAMPP (`http://localhost:8080`) & **ADMINLR** (panel administrasi SQL lokal)

---

## Arsitektur Sistem

<p align="center">
  <img src="docs/assets/diag_arsitektur_ci4.png" alt="Arsitektur Sistem SIMKEL CodeIgniter 4" width="90%" />
</p>

Lihat diagram lengkap lainnya (ERD 15 tabel, Use Case, dan 3 Sequence Diagram) di folder [`docs/assets/`](docs/assets/).

---

## Cara Clone & Menjalankan di Lokal (Untuk Tim / Pengunjung)

Panduan lengkap beserta solusi error umum tersedia di [`docs/INSTALASI.md`](docs/INSTALASI.md).

### 1. Ambil Proyek dari GitHub (Clone)
```bash
git clone https://github.com/USERNAME_ANDA/NAMA_REPO.git
cd NAMA_REPO
```
> Ganti `USERNAME_ANDA/NAMA_REPO` dengan alamat repository GitHub proyek ini.

### 2. Pasang Dependensi PHP
```bash
composer install
```

### 3. Siapkan Database di XAMPP
1. Buka **XAMPP Control Panel**, lalu klik **Start** pada **Apache** dan **MySQL**.
2. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau **ADMINLR**.
3. Buat database baru bernama **`simkel_db`**.
4. Impor file **`simkel_reset_data_lengkap.sql`** ke dalam `simkel_db`.

### 4. Buat File Konfigurasi `.env`
Salin `.env.example` menjadi `.env`:
- **Windows (CMD):** `copy .env.example .env`
- **Git Bash / Terminal:** `cp .env.example .env`

Pastikan pengaturan database lokal sudah sesuai (`database.default.database = simkel_db`, `username = root`, `password = `).

### 5. Jalankan Aplikasi
```bash
php spark serve --port 8080
```
Buka browser dan akses **`http://localhost:8080`**.

### 6. Mengambil Pembaruan Terbaru dari Tim
Setiap kali ada *push* baru di GitHub, cukup jalankan di dalam folder proyek:
```bash
git pull origin main
```

> **Penting:** Pastikan file `.env` dan folder `writable/logs/` / `writable/session/` tidak ikut ter-upload ke GitHub. Semuanya sudah otomatis diabaikan oleh `.gitignore` bawaan paket ini.

---

## Data Simulasi Awal (`simkel_reset_data_lengkap.sql`)

- **Wilayah:** 1 kelurahan, 3 kampung (**Melati**, **Cempaka**, **Kenanga**), 8 RW, 26 RT
- **Kependudukan:** 27 Kartu Keluarga (KK) & 81 warga
- **Operasional:** 2 periode kepengurusan (`2019–2024`, `2024–2029`), 15 jabatan struktur organisasi, 20 program kerja, 18 aset kelurahan, 18 sarana umum, 12 usulan Musrenbang, 8 `audit_logs`

---

## Daftar Dokumentasi Lengkap

- **[`docs/INSTALASI.md`](docs/INSTALASI.md)** — Instalasi dari nol di Windows + XAMPP + ADMINLR.
- **[`docs/PANDUAN_PENGGUNA.md`](docs/PANDUAN_PENGGUNA.md)** — Panduan pemakaian aplikasi per peran.
- **[`docs/ARSITEKTUR_DAN_DATABASE.md`](docs/ARSITEKTUR_DAN_DATABASE.md)** — Struktur folder CI4, daftar 15 tabel, palet warna semantik, dan diagram lengkap.
- **[`docs/REFERENSI_RUTE.md`](docs/REFERENSI_RUTE.md)** — Daftar lengkap 50+ endpoint `app/Config/Routes.php`.
- **[`CONTRIBUTING.md`](CONTRIBUTING.md)** — Panduan kolaborasi & alur Git tim 3 orang.
- **[`SECURITY.md`](SECURITY.md)** — Kebijakan keamanan & privasi NIK.
- **[`CHANGELOG.md`](CHANGELOG.md)** — Catatan perubahan dan rilis.

---

## Tim Penyusun (Kelompok RPL — 3 Orang)

| Peran | Nama | NIM | Fokus Tanggung Jawab |
| :--- | :--- | :--- | :--- |
| Anggota A | *(Isi nama anggota A)* | *(NIM)* | Backend CI4, Filter RBAC, Database 15 Tabel & Audit Log |
| Anggota B | *(Isi nama anggota B)* | *(NIM)* | Modul Data Warga/KK, Program Kerja, Musrenbang & Laporan |
| Anggota C | *(Isi nama anggota C)* | *(NIM)* | UI Tailwind/Alpine, Dashboard Chart.js, Logo, Testing & Dokumentasi |

---

## Lisensi

Proyek ini dibuat untuk keperluan **pembelajaran dan Tugas Akhir Mata Kuliah Rekayasa Perangkat Lunak (RPL)**.
