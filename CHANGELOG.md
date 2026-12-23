# Changelog — SIMKEL Kelurahan Mekarsari

Semua perubahan penting pada proyek **SIMKEL** dicatat di dokumen ini.

## [v1.3.0] — Dashboard Statistik Adaptif & Form Akun Bersih
- **Added:** Grafik doughnut interaktif **Chart.js** pada kartu *Kondisi Sarana Umum* dengan persentase `% Layak Pakai` di tengah serta 3 progress bar ringkas.
- **Fixed:** Bug hover warna putih pada mode gelap (*dark mode*) di kartu *Kondisi Sarana Umum* diganti kelas CSS `.sim-tile-*` yang aman untuk tema terang/gelap.
- **Changed:** Susunan kartu Dashboard dan grafik *Sebaran Warga* otomatis menyesuaikan peran (`admin_kelurahan` → per Kampung, `admin_kampung` → per RW, `admin_rw` → per RT, `admin_rt` → KPI relevan) tanpa ruang kosong.
- **Changed:** Menghapus baris deskripsi peran di bawah kolom `1. Peran / Level Akses` pada halaman `/users` agar ketiga kolom atas sejajar dan rapi.
- **Removed:** Bar *Akses Cepat* pada Dashboard (dihapus permanen agar tampilan bersih dan fokus).

## [v1.2.0] — Tab Kartu Keluarga (KK), Paginasi & Konsistensi Warna
- **Added:** Tab **Kartu Keluarga (KK)** pada halaman `/warga` berdampingan dengan tab **Data Warga**.
- **Added:** Paginasi bernomor dan pilihan jumlah data per halaman (`per_page`).
- **Changed:** Penyeragaman palet warna semantik di seluruh modul (Program Kerja, Musrenbang, Aset, Kondisi Sarana, Status Warga/Akun, Gender, Audit Log).
- **Changed:** Pembaruan logo monogram batik SIMKEL `512×512 px` (`?v=3`).

## [v1.1.0] — Laporan Terpusat & Audit Log
- **Added:** Halaman `/laporan` untuk cetak PDF resmi A4 dengan kop surat Kelurahan Mekarsari serta ekspor CSV terfilter.
- **Added:** Tabel ke-15 **`audit_logs`** untuk mencatat aktivitas login, login gagal, logout, perubahan data/status, penonaktifan akun, dan pembukaan sensor NIK (`reveal-nik`).

## [v1.0.0] — Rilis Awal CodeIgniter 4
- **Added:** Implementasi penuh **CodeIgniter 4 (`v4.7.7`)** + **MariaDB (`simkel_db`, 14 tabel inti)** di **XAMPP** (`http://localhost:8080`).
- **Added:** Autentikasi multi-role (`admin_kelurahan`, `admin_kampung`, `admin_rw`, `admin_rt`) dengan `AuthFilter`, `ActiveUserFilter`, `RoleFilter`, dan proteksi CSRF.
