# SIFAKOM — Sistem Informasi Fasilitas Ilmu Komputer

Aplikasi web pengelolaan peminjaman fasilitas (Ruangan dan Proyektor) di Program Studi Ilmu Komputer FMIPA Universitas Halu Oleo.

## Cara Menjalankan

Kebutuhan: PHP 8.0+ dengan ekstensi `pdo_sqlite`.

```bash
cd SIFAKOM
php -S localhost:8000 -t public
```

Buka peramban di `http://localhost:8000`. Berkas basis data `database/data.sqlite` dibuat otomatis beserta skema dan data awal jika belum ada.

## Akun Bawaan Sistem

Kata sandi awal untuk semua akun bawaan: **`sifakom123`**

| Username | Peran (*Role*) | Hak Akses Utama |
|---|---|---|
| `admin` | Administrator | Mengelola akun (tambah, edit nama/angkatan, hapus berproteksi, tetapkan & cabut perwakilan angkatan). |
| `fasilitas` | Pengelola | Mengelola ruangan, jadwal rutin, stok proyektor, memproses persetujuan, mencatat penyerahan/pengembalian proyektor, dan membersihkan riwayat pengajuan. |
| `rep` | Perwakilan Angkatan | Mengajukan peminjaman ruangan dan proyektor serta memantau status pengajuannya sendiri. |
| `mhs` | Mahasiswa | Melihat daftar fasilitas dan jadwal rutin perkuliahan (hanya baca). |

> **Catatan:** Administrator dapat mendaftarkan akun baru, mengubah nama dan tahun angkatan, serta mengalihkan atau mencabut status perwakilan angkatan melalui menu **Akun**.

## Fitur Utama

1. **Autentikasi & Otorisasi Berbasis Peran:** Akses menu dibatasi ketat menurut peran pengguna (403 jika tidak berwenang).
2. **Pengajuan Terpusat oleh Perwakilan:** Peminjaman fasilitas hanya dapat diajukan oleh Perwakilan Angkatan (maksimal satu perwakilan aktif per angkatan).
3. **Pemeriksaan Bentrok & Stok Dua Tahap:**
   - Tahap 1: Diperiksa saat form pengajuan diisi oleh perwakilan.
   - Tahap 2: Diperiksa ulang saat Pengelola memberikan persetujuan (mencegah bentrok akibat persetujuan bersamaan/race condition).
4. **Jadwal Rutin Perkuliahan:** Mengakomodasi jadwal tetap per ruangan dan angkatan, dilengkapi validasi otomatis agar jadwal rutin tidak saling beririsan pada ruangan dan hari yang sama.
5. **Siklus Proyektor Lengkap:** Persetujuan → Penyerahan (stok berkurang) → Pengembalian dengan verifikasi kondisi fisik (stok bertambah).
6. **Jejak Audit & Pembersihan Riwayat:** Setiap pergantian status dicatat dalam riwayat. Pengelola dapat membersihkan data riwayat untuk pengajuan yang telah selesai atau ditolak tanpa mengganggu pengajuan yang sedang berjalan.
7. **Kontak Bantuan Administrator:** Tombol bantuan di halaman login langsung terhubung ke kontak WhatsApp resmi Administrator.

## Struktur Folder

```text
SIFAKOM/
├── public/          Document root web (index.php, login.php, app.php, api.php, assets/)
├── src/             Logika inti aplikasi (app.php, lib.php, api.php)
├── database/        Berkas basis data SQLite (data.sqlite)
├── docs/            Dokumentasi perancangan (PRD v1.2, design.md)
└── README.md        Petunjuk penggunaan sistem
```

`public/` berfungsi sebagai *document root*. File `app.php` dan `api.php` di dalam `public/` hanya meneruskan ke implementasi di `src/`, sehingga berkas logika inti tidak dapat diakses langsung secara bebas lewat URL.

