# Panduan Kontribusi Tim (3 Orang)

Dokumen ini menjadi panduan bersama agar perubahan kode **SIMKEL** oleh 3 anggota kelompok tetap rapi dan tidak saling menimpa di GitHub.

## 1. Struktur Branch Sederhana

- `main` — versi stabil yang siap didemokan/dikumpulkan.
- `dev` — cabang integrasi sebelum digabung ke `main`.
- `feat/<nama-fitur>` — cabang kerja per fitur (contoh: `feat/dashboard-statistik`, `feat/tab-kk`, `feat/laporan-pdf`).
- `fix/<nama-bug>` — cabang perbaikan bug (contoh: `fix/hover-sarana-darkmode`).

## 2. Alur Kerja Harian

```bash
# 1. Pastikan branch dev lokal paling baru
git checkout dev
git pull origin dev

# 2. Buat cabang fitur baru
git checkout -b feat/nama-fitur

# 3. Kerjakan perubahan, lalu cek status
git status

# 4. Simpan commit dengan pesan jelas
git add .
git commit -m "feat: deskripsi singkat perubahan"

# 5. Kirim ke GitHub
git push -u origin feat/nama-fitur
```

## 3. Konvensi Pesan Commit

| Awalan | Kapan Dipakai | Contoh |
| :--- | :--- | :--- |
| `feat:` | Fitur baru | `feat: tambah tab kartu keluarga di menu data warga` |
| `fix:` | Perbaikan bug | `fix: perbaiki warna hover kondisi sarana mode gelap` |
| `docs:` | Perubahan dokumentasi | `docs: lengkapi README dan panduan instalasi` |
| `style:` | Perapian tampilan/CSS | `style: sejajarkan kolom form tambah akun admin` |
| `chore:` | Tugas teknis/konfigurasi | `chore: perbarui .gitignore untuk CodeIgniter 4` |

## 4. Aturan Sebelum Push ke GitHub

1. **Jangan pernah meng-upload file `.env`** atau password asli database.
2. **Jangan meng-upload data pribadi warga sungguhan** (gunakan data simulasi fiktif).
3. **Uji fitur di XAMPP (`http://localhost:8080`)** sebelum menggabungkan (*Pull Request*) ke branch `main`.
4. Pastikan file dokumentasi ikut diperbarui jika ada perubahan rute, tabel, atau tampilan.
