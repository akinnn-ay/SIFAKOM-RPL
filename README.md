# SIFAKOM (PHP + SQLite)

Jalankan (PHP 8.0+ dengan ekstensi pdo_sqlite):

    cd sifakom
    php -S localhost:8000

Buka http://localhost:8000. Database `data.sqlite` dibuat otomatis beserta data contoh.

Akun demo (kata sandi `sifakom123`): `mhs`, `rep`, `fasilitas`, `inventaris`, `admin`.

Cakupan: MVP PRD (login & peran, fasilitas, jadwal rutin, pengajuan multi-fasilitas,
cek bentrok & stok dua tahap, persetujuan per fasilitas, penyerahan/pengembalian proyektor,
riwayat status, akun & perwakilan angkatan).
Belum ada: laporan (FR-21), notifikasi, pelacakan per unit.
Untuk MySQL, ganti DSN PDO di `lib.php` dan sesuaikan sintaks skema.
