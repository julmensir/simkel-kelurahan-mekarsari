# Arsitektur Sistem & Basis Data SIMKEL

## 1. Struktur Folder Utama (CodeIgniter 4)

```text
simkel/
├── app/
│   ├── Config/
│   │   ├── Routes.php              # Pemetaan 50+ endpoint & grup role
│   │   └── Filters.php             # Registrasi Auth, ActiveUser, RoleFilter
│   ├── Controllers/                # 14 Controller fungsional + BaseController
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── ProfilController.php
│   │   ├── WilayahController.php
│   │   ├── UserController.php
│   │   ├── WargaController.php
│   │   ├── ProgramKerjaController.php
│   │   ├── StrukturController.php
│   │   ├── MusrenbangController.php
│   │   ├── AsetController.php
│   │   ├── SaranaController.php
│   │   ├── AuditController.php
│   │   ├── LaporanController.php
│   │   └── Home.php
│   ├── Filters/
│   │   ├── AuthFilter.php
│   │   ├── ActiveUserFilter.php
│   │   └── RoleFilter.php
│   ├── Helpers/
│   │   └── simkel_helper.php       # Rupiah, Mask NIK, Audit Log helper
│   └── Views/                      # Template Tailwind + Alpine.js + Chart.js
├── docs/                           # Dokumentasi & diagram
├── public/
│   └── assets/logo.png             # Logo monogram batik SIMKEL (512x512)
├── writable/                       # Cache, log, session (diabaikan Git)
├── .env.example
└── .gitignore
```

## 2. Diagram Arsitektur

![Arsitektur Sistem SIMKEL](assets/diag_arsitektur_ci4.png)

## 3. Skema Basis Data (`simkel_db` — 15 Tabel, 3NF, 23 FK `ON DELETE RESTRICT`)

![ERD Lengkap 15 Tabel SIMKEL](assets/diag_erd_15tabel.png)

| No | Nama Tabel | Domain | Keterangan Singkat |
| :-: | :--- | :--- | :--- |
| 1 | `roles` | Autentikasi | Daftar 4 peran admin (`slug` unik) |
| 2 | `users` | Autentikasi | Akun pengurus + FK cakupan wilayah (`kelurahan_id`/`kampung_id`/`rw_id`/`rt_id`) |
| 3 | `audit_logs` | Keamanan | Jejak aktivitas (`login`, `login_gagal`, `logout`, `create`, `update`, `status_change`, `deactivate`, buka sensor NIK) |
| 4 | `kelurahan` | Wilayah | Data profil kelurahan (`kode` unik: `3200010001`) |
| 5 | `kampung` | Wilayah | Data kampung (`Melati`, `Cempaka`, `Kenanga`) |
| 6 | `rw` | Wilayah | Data RW (`nomor CHAR(3)`) |
| 7 | `rt` | Wilayah | Data RT (`nomor CHAR(3)`) |
| 8 | `keluarga` | Kependudukan | Data Kartu Keluarga (`no_kk` 16 digit unik) |
| 9 | `warga` | Kependudukan | Data individu warga (`nik` 16 digit unik, FK ke `keluarga_id`) |
| 10 | `periode_kepengurusan` | Organisasi | Periode jabatan (`2019–2024`, `2024–2029`) |
| 11 | `struktur_organisasi` | Organisasi | Bagan jabatan dengan self-FK `atasan_id` |
| 12 | `program_kerja` | Operasional | Program kerja (`status` = `NULL` berarti *Menunggu Realisasi*) |
| 13 | `musrenbang` | Operasional | Usulan RW (`diajukan` → `diverifikasi` → `diteruskan` / `ditolak`) |
| 14 | `aset` | Inventaris | Inventaris aset kelurahan (`sumber`, `jumlah`, `nilai_perolehan`, `kondisi`) |
| 15 | `sarana_umum` | Inventaris | Fasilitas umum per kampung (`baik`, `rusak_ringan`, `rusak_berat`) |

## 4. Sistem Warna Semantik

| Modul | Status / Kategori | Warna |
| :--- | :--- | :--- |
| Program Kerja | `terlaksana` / `menunggu` / `tidak_terlaksana` / `dibatalkan` | `emerald` / `amber` / `rose` / `violet` |
| Musrenbang | `diajukan` / `diverifikasi` / `diteruskan` / `ditolak` | `sky` / `amber` / `emerald` / `rose` |
| Sumber Aset | `dibeli` / `hibah` / `swadaya` / `lainnya` | `teal` / `sky` / `amber` / `violet` |
| Kondisi Aset & Sarana | `baik` / `rusak_ringan` / `rusak_berat` | `emerald` / `amber` / `rose` |
| Warga & Akun | `aktif` / `pindah` / `meninggal` or `nonaktif` | `emerald` / `amber` / `rose` |
| Gender (Dashboard) | Laki-laki (`L`) / Perempuan (`P`) | `#38bdf8` / `#f472b6` |
| Audit Log | `create` / `login` / `update`/`status_change` / `login_gagal`/`deactivate` / `logout` | `emerald` / `sky` / `amber` / `rose` / `slate` |

## 5. Diagram UML Pendukung

### Use Case Diagram (4 Peran, 16 Use Case)
![Use Case Diagram SIMKEL](assets/diag_usecase_ci4.png)

### Sequence Diagram — Login Multi-Role
![Sequence Diagram Login](assets/diag_seq_login.png)

### Sequence Diagram — Program Kerja
![Sequence Diagram Program Kerja](assets/diag_seq_program.png)

### Sequence Diagram — Musrenbang
![Sequence Diagram Musrenbang](assets/diag_seq_musrenbang.png)
