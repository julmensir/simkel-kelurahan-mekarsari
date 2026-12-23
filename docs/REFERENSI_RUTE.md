# Referensi Lengkap Rute (`app/Config/Routes.php`)

Seluruh endpoint di bawah ini disalin langsung dari kode aktif SIMKEL (`CodeIgniter 4`).

## 1. Rute Publik (Tanpa Login)

| Method | Path | Controller::Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `AuthController::login` | Halaman login |
| `GET` | `/login` | `AuthController::login` | Halaman login |
| `POST` | `/login` | `AuthController::attemptLogin` | Proses autentikasi + catat `audit_logs` |
| `POST` | `/logout` | `AuthController::logout` | Hapus sesi + catat `audit_logs` |

## 2. Rute Semua Peran Terautentikasi (`filter: auth, active`)

| Method | Path | Controller::Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/dashboard` | `DashboardController::index` | Dashboard statistik adaptif per role |
| `GET` | `/profil` | `ProfilController::index` | Halaman profil pengguna |
| `POST` | `/profil/update` | `ProfilController::updateProfil` | Perbarui data profil sendiri |
| `POST` | `/profil/password` | `ProfilController::updatePassword` | Ganti kata sandi sendiri |
| `GET` | `/warga` | `WargaController::index` | Tab Data Warga & Tab Kartu Keluarga (KK) |
| `POST` | `/warga/keluarga` | `WargaController::storeKeluarga` | Tambah KK baru |
| `POST` | `/warga/keluarga/{id}/update` | `WargaController::updateKeluarga/$1` | Perbarui KK |
| `POST` | `/warga` | `WargaController::store` | Tambah data warga baru |
| `POST` | `/warga/{id}/update` | `WargaController::update/$1` | Perbarui data warga |
| `POST` | `/warga/{id}/status` | `WargaController::updateStatus/$1` | Ubah status warga (`aktif`/`pindah`/`meninggal`) |
| `GET` | `/laporan` | `LaporanController::index` | Pusat laporan & filter |
| `GET` | `/laporan/{jenis}/csv` | `LaporanController::csv/$1` | Unduh laporan CSV terfilter |
| `GET` | `/laporan/{jenis}` | `LaporanController::show/$1` | Pratinjau & cetak PDF kop surat A4 |

## 3. Khusus Admin Kelurahan (`filter: role:admin_kelurahan`)

| Method | Path | Controller::Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/wilayah` | `WilayahController::index` | Master wilayah (Kampung/RW/RT) |
| `POST` | `/wilayah/kampung` | `WilayahController::storeKampung` | Tambah kampung |
| `POST` | `/wilayah/kampung/{id}/update` | `WilayahController::updateKampung/$1` | Ubah kampung |
| `POST` | `/wilayah/rw` | `WilayahController::storeRw` | Tambah RW |
| `POST` | `/wilayah/rw/{id}/update` | `WilayahController::updateRw/$1` | Ubah RW |
| `POST` | `/wilayah/rt` | `WilayahController::storeRt` | Tambah RT |
| `POST` | `/wilayah/rt/{id}/update` | `WilayahController::updateRt/$1` | Ubah RT |
| `POST` | `/wilayah/{tipe}/{id}/delete` | `WilayahController::delete/$1/$2` | Hapus wilayah (jika tanpa relasi) |
| `GET` | `/users` | `UserController::index` | Daftar & form akun pengurus |
| `POST` | `/users` | `UserController::store` | Tambah akun pengurus baru |
| `POST` | `/users/{id}/update` | `UserController::update/$1` | Ubah akun pengurus |
| `POST` | `/users/{id}/toggle` | `UserController::toggle/$1` | Aktifkan/nonaktifkan akun |
| `GET` | `/aset` | `AsetController::index` | Daftar aset kelurahan |
| `POST` | `/aset` | `AsetController::store` | Tambah aset baru |
| `POST` | `/aset/{id}/update` | `AsetController::update/$1` | Ubah data aset |
| `POST` | `/aset/{id}/kondisi` | `AsetController::updateKondisi/$1` | Perbarui kondisi aset |
| `POST` | `/warga/{id}/reveal-nik` | `WargaController::revealNik/$1` | Buka sensor NIK + catat `audit_logs` |
| `GET` | `/audit` | `AuditController::index` | Riwayat Audit Log sistem |

## 4. Admin Kelurahan & Admin Kampung (`filter: role:admin_kelurahan,admin_kampung`)

| Method | Path | Controller::Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/program-kerja` | `ProgramKerjaController::index` | Daftar program kerja |
| `POST` | `/program-kerja` | `ProgramKerjaController::store` | Tambah program kerja |
| `POST` | `/program-kerja/{id}/update` | `ProgramKerjaController::update/$1` | Ubah program kerja |
| `POST` | `/program-kerja/{id}/status` | `ProgramKerjaController::updateStatus/$1` | Ubah status + alasan wajib |
| `GET` | `/struktur` | `StrukturController::index` | Bagan struktur organisasi |
| `POST` | `/struktur/periode` | `StrukturController::storePeriode` | Tambah periode kepengurusan |
| `POST` | `/struktur` | `StrukturController::store` | Tambah jabatan |
| `POST` | `/struktur/{id}/update` | `StrukturController::update/$1` | Ubah jabatan |
| `GET` | `/sarana` | `SaranaController::index` | Daftar sarana umum |
| `POST` | `/sarana` | `SaranaController::store` | Tambah sarana umum |
| `POST` | `/sarana/{id}/update` | `SaranaController::update/$1` | Ubah sarana umum |
| `POST` | `/sarana/{id}/kondisi` | `SaranaController::updateKondisi/$1` | Perbarui kondisi sarana |

## 5. Musrenbang (`filter: role:admin_kelurahan,admin_kampung,admin_rw`)

| Method | Path | Controller::Method | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/musrenbang` | `MusrenbangController::index` | Daftar usulan Musrenbang |
| `POST` | `/musrenbang` | `MusrenbangController::store` | Ajukan usulan baru (Admin RW) |
| `POST` | `/musrenbang/{id}/verifikasi` | `MusrenbangController::verifikasi/$1` | Verifikasi usulan (Admin Kampung) |
| `POST` | `/musrenbang/{id}/keputusan` | `MusrenbangController::keputusan/$1` | Keputusan akhir (Admin Kelurahan) |
