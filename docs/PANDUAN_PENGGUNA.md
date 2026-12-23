# Panduan Pengguna SIMKEL per Peran

## 1. Login, Tema & Profil

1. Buka `http://localhost:8080` dan masukkan **email** serta **kata sandi** akun pengurus.
2. Setelah masuk, pengguna otomatis diarahkan ke **Dashboard Statistik** sesuai perannya.
3. Gunakan tombol **Terang / Gelap** di pojok kanan atas untuk berpindah tema tampilan.
4. Buka menu **Profil** (`/profil`) untuk memperbarui nama profil atau mengganti kata sandi sendiri.

## 2. Alur Penggunaan per Peran

### A. Admin Kelurahan (Akses Penuh)
- **Master Wilayah (`/wilayah`):** Tambah/ubah data **Kampung**, **RW**, dan **RT**. Penghapusan dilindungi `ON DELETE RESTRICT` jika wilayah masih memiliki data terkait.
- **Kelola Akun (`/users`):** Tambah akun pengurus baru (cakupan wilayah otomatis menyesuaikan peran yang dipilih), ubah data akun, atau nonaktifkan akun agar riwayat audit tetap utuh.
- **Data Warga & KK (`/warga`):** Gunakan tab **Data Warga** untuk mengelola individu dan tab **Kartu Keluarga (KK)** untuk mengelola nomor KK beserta anggotanya. Klik ikon mata pada kolom NIK untuk membuka sensor (otomatis tercatat di `audit_logs`).
- **Aset Kelurahan (`/aset`):** Catat inventaris aset, sumber perolehan (`dibeli`, `hibah`, `swadaya`, `lainnya`), nilai perolehan (Rupiah), dan kondisi aset.
- **Musrenbang (`/musrenbang`):** Berikan keputusan akhir (*Diteruskan* atau *Ditolak* beserta catatan) pada usulan yang sudah diverifikasi Admin Kampung.
- **Audit Log (`/audit`):** Pantau seluruh riwayat aktivitas penting sistem termasuk login, gagal login, perubahan status, dan buka sensor NIK.

### B. Admin Kampung (Cakupan 1 Kampung)
- **Program Kerja (`/program-kerja`):** Tambah/ubah program kerja kampung dan perbarui status (*Terlaksana*, *Menunggu Realisasi*, *Tidak Terlaksana*, *Dibatalkan*). Status *Tidak Terlaksana* dan *Dibatalkan* mewajibkan pengisian alasan.
- **Struktur Organisasi (`/struktur`):** Kelola periode kepengurusan dan susunan jabatan wilayah kampung.
- **Sarana Umum (`/sarana`):** Catat fasilitas umum kampung dan perbarui kondisi (`baik`, `rusak_ringan`, `rusak_berat`).
- **Musrenbang (`/musrenbang`):** Verifikasi usulan yang masuk dari Admin RW di wilayah kampungnya.
- **Data Warga & KK (`/warga`):** Kelola dan pantau warga/KK hanya pada kampung miliknya.

### C. Admin RW (Cakupan 1 RW)
- **Data Warga & KK (`/warga`):** Kelola data warga dan KK di wilayah RW miliknya.
- **Musrenbang (`/musrenbang`):** Ajukan usulan pembangunan RW lengkap dengan prioritas, lokasi, volume, dan perkiraan biaya.

### D. Admin RT (Cakupan 1 RT)
- **Data Warga & KK (`/warga`):** Kelola data warga dan KK khusus pada RT miliknya.
- **Dashboard & Laporan (`/dashboard`, `/laporan`):** Lihat ringkasan statistik dan cetak/ekspor rekap data RT miliknya.

## 3. Mencetak Laporan PDF & Ekspor CSV

1. Buka menu **Laporan** (`/laporan`).
2. Pilih jenis laporan (Warga/KK, Program Kerja, Musrenbang, Aset, Sarana Umum, atau Struktur Organisasi).
3. Terapkan filter yang diinginkan (periode/tahun/status/wilayah).
4. Klik **Cetak PDF** (membuka tampilan resmi A4 dengan kop surat Kelurahan Mekarsari) atau **Unduh CSV** untuk olah data di Excel.
