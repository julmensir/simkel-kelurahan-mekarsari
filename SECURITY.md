# Kebijakan Keamanan & Privasi Data

## Mekanisme Keamanan pada SIMKEL

1. **Autentikasi & Status Akun:** Password disimpan menggunakan `password_hash()` (bcrypt) dan diverifikasi dengan `password_verify()`. Setiap permintaan melewati `AuthFilter` dan `ActiveUserFilter` sehingga akun yang dinonaktifkan otomatis terputus.
2. **Otorisasi Berlapis (RBAC):** `RoleFilter` membatasi akses berdasarkan peran (`admin_kelurahan`, `admin_kampung`, `admin_rw`, `admin_rt`), diikuti pembatasan wilayah (`kampung_id`, `rw_id`, `rt_id`) langsung pada query controller.
3. **Proteksi Form & Input:** Seluruh form `POST` dilindungi token **CSRF** bawaan CodeIgniter 4 dan validasi server-side.
4. **Privasi NIK Warga:** Nomor Induk Kependudukan (NIK) ditampilkan tersamarkan secara default (`3200********0001`). Hanya **Admin Kelurahan** yang dapat membuka sensor melalui tombol mata (`POST /warga/{id}/reveal-nik`), dan setiap pembukaan otomatis dicatat ke tabel `audit_logs`.
5. **Integritas Data & Jejak Audit:** Seluruh 23 Foreign Key menggunakan `ON DELETE RESTRICT`. Akun pengurus dinonaktifkan (bukan dihapus permanen) agar riwayat audit tetap utuh.

## Larangan untuk Repository Publik

- Jangan menyimpan kredensial asli atau file `.env` di repository Git.
- Jangan mengunggah berkas CSV/SQL yang berisi **NIK, No. KK, atau data kependudukan asli**.
- Seluruh data dalam repositori ini adalah data **simulasi fiktif** untuk kebutuhan akademik.

## Persiapan Sebelum Produksi

Jika aplikasi suatu saat digunakan di lingkungan kantor kelurahan sungguhan:
- Aktifkan `CI_ENVIRONMENT = production` di file `.env`.
- Wajibkan **HTTPS/SSL**, ubah kredensial default database, dan jadwalkan backup otomatis.
- Lakukan penilaian kepatuhan pelindungan data pribadi sesuai **UU No. 27 Tahun 2022**.
