# SIFAKOM (PHP + SQLite)

Jalankan (PHP 8.0+ dengan ekstensi pdo_sqlite):

    cd SIFAKOM
    php -S localhost:8000 -t public

Buka http://localhost:8000. Database `database/data.sqlite` dibuat otomatis beserta data contoh.

Akun demo (kata sandi `sifakom123`): `mhs`, `rep`, `fasilitas`, `inventaris`, `admin`.

## Struktur folder

    public/    titik masuk web (index.php, login.php, app.php, api.php) + assets/
    src/       logika aplikasi (app.php, lib.php, api.php)
    database/  file SQLite
    docs/      PRD dan catatan desain
    backup/    file cadangan lama

`public/` adalah document root. `app.php` dan `api.php` di `public/` hanya
meneruskan ke implementasinya di `src/`, sehingga kode inti tidak dapat diakses
langsung lewat URL.

Cakupan: MVP PRD (login & peran, fasilitas, jadwal rutin, pengajuan multi-fasilitas,
cek bentrok & stok dua tahap, persetujuan per fasilitas, penyerahan/pengembalian proyektor,
riwayat status, akun & perwakilan angkatan).
Belum ada: laporan (FR-21), notifikasi, pelacakan per unit.
Untuk MySQL, ganti DSN PDO di `src/lib.php` dan sesuaikan sintaks skema.
