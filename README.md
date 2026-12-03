# SIFAKOM — Sistem Informasi Fasilitas Ilmu Komputer

Aplikasi web pengelolaan peminjaman fasilitas (Ruangan dan Proyektor) di Program Studi Ilmu Komputer FMIPA Universitas Halu Oleo.

## Cara Menjalankan

Kebutuhan: PHP 8.0+ dengan ekstensi `pdo_sqlite`.

```bash
cd SIFAKOM
php -S localhost:8000 -t public
```

Buka peramban di `http://localhost:8000`. Berkas basis data `database/data.sqlite` dibuat otomatis beserta skema dan data awal jika belum ada.

### Menjalankan di Windows

Kebutuhan: PHP 8.0+ dengan ekstensi `pdo_sqlite` (aktif secara bawaan pada paket PHP resmi dari [windows.php.net](https://windows.php.net/download/), karena basis data aplikasi ini memakai SQLite via PDO).

**Langkah 1 — Pasang PHP:**

1. Buka [windows.php.net/download](https://windows.php.net/download/) dan unduh paket ZIP terbaru PHP 8.x, misalnya berkas `php-8.x.x-nts-Win32-vsxx-x64.zip`.
2. Ekstrak isinya ke folder, misalnya `C:\php`.
3. (Opsional) Salin `php.ini-development` menjadi `php.ini` di folder yang sama — pengaturan bawaan sudah cukup untuk aplikasi ini.
4. Tambahkan `C:\php` ke **Path** sistem: *Start* → ketik `environment variables` → *Edit the system environment variables* → tombol **Environment Variables…** → pilih `Path` di *User variables* → **New** → isi `C:\php` → **OK**.
5. Buka ulang **Command Prompt/PowerShell** lalu verifikasi dengan:

   ```bat
   php -v
   php -m
   ```

   Pastikan `PDO`, `pdo_sqlite`, dan `sqlite3` ada di daftar `php -m`.

> **Ekstensi basis data:** Di PHP 8 bawaan `pdo_sqlite` sudah aktif, jadi umumnya tidak perlu mengubah `php.ini`. Bila muncul error *"could not find driver"* (mis. karena memakai XAMPP/WAMP atau PHP lama), buka `php.ini`, hapus tanda `;` di depan `extension=pdo_sqlite` dan `extension=sqlite3`, lalu restart PHP.

**Langkah 2 — Jalankan aplikasi:**

1. Buka **Command Prompt atau PowerShell**, lalu jalankan:

   ```bat
   cd SIFAKOM
   php -S localhost:8000 -t public
   ```
2. **Buka peramban** di `http://localhost:8000`.

> **Catatan:** Di PowerShell, perintah di atas sama persis (tanpa `.\` karena ini perintah internal PHP). Jika `php` tidak dikenali, gunakan path lengkap, mis. `C:\php\php -S localhost:8000 -t public`, atau pastikan folder PHP sudah ditambahkan ke `Path` lalu buka ulang terminalnya.

## Akun Bawaan Sistem

Kata sandi awal untuk semua akun bawaan: **`sifakom123`**

| Username | Nama | Peran (*Role*) | Angkatan | Hak Akses Utama |
|---|---|---|---|---|
| `admin` | Admin SIFAKOM | Administrator | — | Mengelola akun (tambah, edit nama/angkatan, hapus berproteksi, tetapkan & cabut perwakilan angkatan). |
| `fasilitas` | Pengelola Fasilitas | Pengelola | — | Mengelola ruangan, jadwal rutin, stok proyektor, memproses persetujuan, mencatat penyerahan/pengembalian proyektor, dan membersihkan riwayat pengajuan. |
| `ay_002` | Ainul Yakin | Perwakilan Angkatan | 2025 | Mengajukan peminjaman ruangan dan proyektor serta memantau status pengajuannya sendiri. |
| `muz_012` | Maya Ulfa Zakiyah | Mahasiswa | 2025 | Melihat daftar fasilitas dan jadwal rutin perkuliahan (hanya baca). |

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

## Hosting di InfinityFree

InfinityFree menerapkan `open_basedir` yang membatasi PHP **hanya di dalam folder `htdocs`**. Karena itu `src/` dan `database/` tidak boleh berada di luar `htdocs`; susun ulang saat mengunggah menjadi:

```text
htdocs/                  ← document root (isi dari public/)
├── index.php
├── login.php
├── app.php
├── api.php
├── assets/
├── src/                 ← isi dari src/ (ikut membawa .htaccess penolak akses)
└── database/            ← isi dari database/ (ikut membawa .htaccess penolak akses)
```

Langkah-langkah:

1. Login ke **Client Area** → pilih akun → **Open Control Panel (vPanel)**.
2. Catat **FTP Details**: host `ftpupload.net`, username hosting, dan password.
3. Hubungkan FileZilla ke `ftpupload.net` (port 21).
4. Hapus berkas bawaan di `htdocs/` (mis. `index.html`/`default.php`).
5. Unggah: isi `public/` → `htdocs/`; folder `src/` → `htdocs/src/`; folder `database/` → `htdocs/database/`. Pastikan `.htaccess` di `src/` dan `database/` ikut terunggah.
6. Pastikan folder `htdocs/database` dapat ditulis (permission `755`). Berkas `data.sqlite` dibuat otomatis pada kunjungan pertama.
7. Di vPanel, pilih **PHP 8.x** dan pastikan ekstensi `pdo_sqlite` aktif.
8. Buka `http://sifakom.rf.gd/` lalu login (mis. `admin` / `sifakom123`).

> **Keamanan:** `.htaccess` di `src/` dan `database/` mencegah berkas logika dan basis data diakses langsung lewat URL. Jangan menaruh `data.sqlite` di lokasi tanpa proteksi karena dapat diunduh siapa saja.

