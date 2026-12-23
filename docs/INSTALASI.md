# Panduan Instalasi SIMKEL di Lokal (Windows + XAMPP)

Panduan ini disusun khusus agar mudah diikuti pada komputer/laptop standar (RAM 4 GB) tanpa Docker maupun Node.js/Vite.

## 1. Kebutuhan Sistem

- **XAMPP** dengan **PHP 8.2+** (telah diuji pada PHP `8.2.12`) & **MariaDB/MySQL**
- **Composer** (hanya jika folder `vendor/` belum tersedia)
- **Browser modern** (Chrome, Edge, atau Firefox)
- **Koneksi internet ringan** saat pertama kali memuat CDN Tailwind CSS, Alpine.js, dan Chart.js
- *(Opsional)* **ADMINLR** atau phpMyAdmin untuk mengelola database lokal

## 2. Langkah Instalasi

### Langkah 1 — Clone Proyek dari GitHub & Pasang Dependensi
Jika Anda mengambil proyek ini dari GitHub (misalnya anggota tim atau dosen penguji), jalankan perintah berikut di **Git Bash / CMD / Terminal VS Code**:

```bash
# 1. Masuk ke folder tempat Anda ingin menyimpan proyek (contoh: Desktop atau htdocs)
cd C:\xampp\htdocs

# 2. Clone repository dari GitHub
git clone https://github.com/USERNAME_ANDA/NAMA_REPO.git

# 3. Masuk ke folder proyek
cd NAMA_REPO

# 4. Unduh folder vendor/ (dependensi CodeIgniter 4)
composer install
```

> **Catatan:** Jika Anda mengunduh proyek dalam bentuk **ZIP** dari GitHub (tombol *Code → Download ZIP*), cukup ekstrak folder tersebut, buka terminal di dalamnya, lalu langsung jalankan `composer install`.
>
> Untuk pengguna yang belum memasang **Git** atau **Composer**, pasang terlebih dahulu:
> - **Git:** `https://git-scm.com/downloads`
> - **Composer:** `https://getcomposer.org/download/`

### Langkah 2 — Jalankan MySQL & Buat Database
1. Buka **XAMPP Control Panel**.
2. Klik **Start** pada **Apache** dan **MySQL**.
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`) atau **ADMINLR**.
4. Buat database baru bernama:
   ```sql
   CREATE DATABASE simkel_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```
5. Impor file SQL lengkap proyek (`simkel_reset_data_lengkap.sql`) ke dalam database `simkel_db`.
6. Pastikan terdapat **15 tabel** (termasuk `audit_logs`) di dalam `simkel_db`.

### Langkah 3 — Atur File `.env`
1. Salin file `.env.example` menjadi `.env` (`copy .env.example .env` di CMD, atau `cp .env.example .env` di Git Bash).
2. Pastikan bagian berikut sesuai dengan konfigurasi XAMPP Anda:
   ```env
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'

   database.default.hostname = localhost
   database.default.database = simkel_db
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

### Langkah 4 — Jalankan Aplikasi
Buka terminal/Command Prompt di dalam folder proyek SIMKEL, lalu jalankan:
```bash
php spark serve --port 8080
```
Buka browser dan akses: **`http://localhost:8080`**

## 3. Cara Mengambil Update Terbaru dari Tim

Jika anggota tim lain sudah melakukan *push* perubahan ke GitHub, jalankan perintah ini agar komputer Anda ikut terbarui:

```bash
cd NAMA_REPO
git pull origin main
```

Jika file `composer.json` ikut berubah, jalankan juga `composer install`.

## 4. Troubleshooting Cepat

| Masalah | Solusi |
| :--- | :--- |
| Error `ext-intl` atau `ext-mysqli` tidak aktif | Buka `C:\xampp\php\php.ini`, hapus tanda `;` di depan `extension=intl` dan `extension=mysqli`, lalu restart Apache/terminal. |
| `Whoops! We seem to have hit a snag.` | Pastikan `CI_ENVIRONMENT = development` di `.env` agar pesan error terlihat, lalu cek kembali nama database `simkel_db` dan apakah MySQL sudah menyala. |
| Grafik Chart.js tidak muncul | Pastikan koneksi internet aktif karena Tailwind CSS, Alpine.js, dan Chart.js dimuat dari CDN. |
| Port `8080` sedang dipakai | Jalankan `php spark serve --port 8081` dan sesuaikan `app.baseURL` di `.env`. |
| Error `vendor/autoload.php not found` | Anda belum menjalankan `composer install` di dalam folder proyek. |
