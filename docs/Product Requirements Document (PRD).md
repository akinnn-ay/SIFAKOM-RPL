# Product Requirements Document (PRD)

## SIFAKOM — Sistem Informasi Fasilitas Ilmu Komputer

Disusun dari: Laporan Analisis Pengembangan SIFAKOM (Mata Kuliah Rekayasa Perangkat Lunak, Prodi Ilmu Komputer FMIPA Universitas Halu Oleo, 2026) Tim: Ainul Yakin, Nadia Ilmirah, Maya Ulfa Zakiyah, Jayanto, Mawar Putri Rabia Versi: 1.2 (Revisi Lengkap) · Status: Perancangan diselaraskan dengan implementasi

> **Ringkasan Revisi (v1.1 – v1.2):**
> 1. Penggabungan peran Pengelola Fasilitas dan Pengelola Inventaris menjadi satu peran tunggal **Pengelola**.
> 2. Hak pengajuan peminjaman dibatasi hanya untuk **Perwakilan Angkatan**; Mahasiswa hanya membaca fasilitas dan jadwal.
> 3. Manajemen akun oleh Administrator: pembuatan akun baru, pengubahan nama dan tahun angkatan, penetapan dan pencabutan status perwakilan, serta penghapusan akun berproteksi (jejak audit dipertahankan).
> 4. Penambahan atribut angkatan pada jadwal rutin dan validasi bentrok antar-jadwal rutin saat penambahan jadwal.
> 5. Fitur pembersihan riwayat pengajuan (status selesai dan ditolak) oleh Pengelola.
> 6. Penghapusan tombol demo publik pada halaman login dan pengalihan bantuan akun ke kontak WhatsApp Administrator.

## 1. Ringkasan Produk

SIFAKOM adalah aplikasi web terpusat untuk mengelola fasilitas Program Studi Ilmu Komputer: ruangan dan proyektor. Sistem menyatukan informasi fasilitas, jadwal ketersediaan, pengajuan peminjaman, persetujuan, pencatatan penyerahan dan pengembalian proyektor, serta riwayat dan laporan penggunaan.

**Pernyataan nilai:** pengguna dapat melihat ketersediaan dan mengajukan peminjaman tanpa bertanya langsung ke pengelola, sedangkan pengelola dapat memproses pengajuan tanpa bentrok jadwal dan dengan catatan yang dapat ditelusuri.

## 2. Latar Belakang dan Masalah

Informasi jadwal, ketersediaan, persetujuan, dan inventaris saat ini diduga dicatat terpisah (pesan singkat atau catatan manual). Masalah yang diidentifikasi (masih dugaan awal, perlu divalidasi):

| No | Masalah | Dampak |
| --- | --- | --- |
| P1 | Ketersediaan ruangan dan proyektor tidak mudah diketahui | Pengguna harus bertanya langsung ke pengelola |
| P2 | Potensi bentrok jadwal karena tidak ada pemeriksaan terpusat | Dua kegiatan di fasilitas yang sama |
| P3 | Pengajuan tersebar di pesan singkat/catatan manual | Sulit dikelola dan ditelusuri |
| P4 | Status persetujuan tidak jelas | Pengguna tidak tahu pengajuannya diterima atau ditolak |
| P5 | Inventaris proyektor, peminjaman, dan pengembalian tidak terintegrasi | Jumlah, kondisi, dan keberadaan proyektor sulit dipastikan |
| P6 | Jadwal kuliah rutin tidak tercatat bersama jadwal lain | Berbenturan dengan pemesanan |

## 3. Tujuan dan Indikator Keberhasilan

**Tujuan produk**

1. Menyediakan informasi fasilitas dan ketersediaannya.
2. Memfasilitasi pengajuan peminjaman oleh pengguna.
3. Membantu pengelola memeriksa, menyetujui, atau menolak pengajuan.
4. Mengurangi risiko bentrok jadwal dan penggunaan fasilitas.
5. Menyediakan pencatatan peminjaman, pengembalian, dan riwayat penggunaan.
6. Membantu pemantauan stok proyektor.

**Indikator keberhasilan (usulan, belum ada di laporan; perlu disepakati)**

| Indikator | Target usulan |
| --- | --- |
| Kasus dua pengajuan bentrok sama-sama disetujui | 0 |
| Pengajuan yang statusnya dapat dilihat pengguna tanpa bertanya ke pengelola | 100% |
| Perubahan status yang tercatat di riwayat beserta pelaku | 100% |
| Pengembalian proyektor yang tercatat waktu dan kondisinya | 100% |
| Hasil UAT: fitur inti lolos | Semua skenario prioritas Tinggi |

## 4. Ruang Lingkup

Cakupan fasilitas versi ini dibatasi pada dua jenis saja: **Ruangan** dan **Proyektor**. Fasilitas lain tidak dikelola oleh sistem.

**Dalam lingkup (versi awal)**

- Informasi fasilitas (ruangan dan proyektor) dan ketersediaannya
- Pengajuan peminjaman, termasuk satu pengajuan dengan banyak fasilitas
- Persetujuan/penolakan per fasilitas (persetujuan sebagian)
- Pengelolaan jadwal rutin perkuliahan
- Pengelolaan stok, penyerahan, dan pengembalian proyektor
- Riwayat, riwayat perubahan status, dan laporan penggunaan
- Autentikasi dan hak akses berbasis peran; administrasi akun

**Di luar lingkup / ditunda**

- Notifikasi status pengajuan (rencana pengembangan lanjutan)
- Pelacakan proyektor per unit dengan nomor inventaris/kode aset (rencana lanjutan; versi awal berbasis jumlah stok)
- Aplikasi native; sistem hanya berbasis web lewat peramban
- Fasilitas selain ruangan dan proyektor (laboratorium, mikrofon, speaker, dan peralatan lain) serta fasilitas di luar Prodi Ilmu Komputer

## 5. Pengguna dan Peran

| ID | Peran | Tanggung jawab |
| --- | --- | --- |
| AK-01 | Mahasiswa | Melihat fasilitas dan jadwal |
| AK-02 | Perwakilan Angkatan | Melihat fasilitas dan jadwal, mengajukan peminjaman, melihat status dan riwayat pengajuan |
| AK-03 | Pengelola | Mengelola data fasilitas dan jadwal rutin, mengelola stok proyektor, memproses pengajuan, mencatat penyerahan dan pengembalian, membuat laporan |
| AK-04 | Administrator | Mengelola akun, data dasar, dan pengaturan sistem |

Catatan: pada versi 1.1, peran Pengelola Fasilitas dan Pengelola Inventaris digabung menjadi satu peran **Pengelola**. Semua aktor adalah turunan dari aktor umum Pengguna (login/logout); Perwakilan Angkatan adalah turunan Mahasiswa.

## 6. Kebutuhan Fungsional

### 6.1 Autentikasi dan Administrasi

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-01 | Login dan logout | Tinggi |
| FR-02 | Pembatasan akses fitur dan data berdasarkan peran | Tinggi |
| FR-03 | Administrator mengelola akun (menambah, mengubah nama/angkatan, menghapus akun dengan proteksi, menetapkan dan mencabut Perwakilan Angkatan) | Sedang |

### 6.2 Fasilitas dan Jadwal

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-04 | Menampilkan daftar fasilitas beserta lokasi, kapasitas/jumlah, dan status | Tinggi |
| FR-05 | Pengelola menambah, mengubah, dan menonaktifkan data fasilitas | Tinggi |
| FR-06 | Menampilkan jadwal penggunaan dan ketersediaan | Tinggi |
| FR-07 | Pengelola mencatat jadwal kuliah rutin (termasuk angkatan) dengan validasi pencegahan bentrok antar-jadwal rutin | Tinggi |

### 6.3 Pengajuan dan Persetujuan

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-08 | Perwakilan Angkatan mengisi pengajuan: nama kegiatan, waktu, fasilitas, jumlah | Tinggi |
| FR-09 | Satu pengajuan dapat memuat lebih dari satu fasilitas | Sedang |
| FR-10 | Sistem memeriksa kelengkapan data, bentrok jadwal, dan kekurangan stok saat pengajuan dibuat | Tinggi |
| FR-11 | Pengajuan diteruskan ke Pengelola | Tinggi |
| FR-12 | Pengelola menyetujui/menolak pengajuan dengan catatan | Tinggi |
| FR-13 | Pemeriksaan ulang bentrok dan stok saat pengelola memproses persetujuan | Tinggi |
| FR-14 | Persetujuan sebagian: status berbeda per fasilitas dalam satu pengajuan | Sedang |
| FR-15 | Perwakilan Angkatan melihat status dan hasil pengajuan | Tinggi |

### 6.4 Penyerahan, Pengembalian, dan Inventaris

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-16 | Pengelola mencatat penyerahan proyektor | Sedang |
| FR-17 | Pengelola mencatat waktu dan kondisi pengembalian, status menjadi selesai | Tinggi |
| FR-18 | Pengelola mengelola jumlah, kondisi, dan lokasi proyektor | Tinggi |

### 6.5 Riwayat dan Laporan

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| FR-19 | Menampilkan riwayat pengajuan dan penggunaan; Pengelola dapat membersihkan riwayat pengajuan yang telah selesai/ditolak | Sedang |
| FR-20 | Mencatat riwayat perubahan status beserta pihak yang mengubah | Sedang |
| FR-21 | Menyediakan laporan penggunaan fasilitas | Rendah |

## 7. Kebutuhan Nonfungsional

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| NFR-01 | Autentikasi sebelum mengakses fitur | Tinggi |
| NFR-02 | Hak akses dibedakan per peran | Tinggi |
| NFR-03 | Kata sandi disimpan dalam bentuk hash | Tinggi |
| NFR-04 | Konsistensi data; dua pengajuan bentrok tidak boleh sama-sama disetujui | Tinggi |
| NFR-05 | Antarmuka mudah dipahami | Sedang |
| NFR-06 | Dapat digunakan lewat peramban web | Tinggi |
| NFR-07 | Pencadangan data berkala | Sedang |

## 8. Aturan Bisnis

1. **Definisi bentrok.** Dua rentang waktu bentrok bila `mulai_baru < selesai_lama` DAN `selesai_baru > mulai_lama`. Jadwal rutin dan pemesanan yang sudah disetujui sama-sama menjadi pembanding.
2. **Pemeriksaan dua tahap.** Bentrok dan stok diperiksa saat pengajuan dikirim dan diperiksa ulang saat pengelola memproses persetujuan. Bila ditemukan bentrok (misalnya pengajuan lain disetujui lebih dulu), persetujuan diblokir dan pengelola hanya dapat menolak dengan catatan.
3. **Persetujuan per fasilitas.** Status disimpan pada tingkat detail peminjaman, terpisah dari status umum pengajuan, sehingga satu fasilitas bisa disetujui sementara yang lain ditolak atau menunggu.
4. **Pengembalian hanya untuk proyektor.** Penggunaan ruangan tidak memerlukan proses pengembalian.
5. **Stok.** Proyektor dihitung berdasarkan jumlah total dan jumlah tersedia; pengembalian menambah stok tersedia. Pelacakan per unit ditunda.
6. **Jadwal rutin valid** hanya bila waktu mulai lebih awal dari waktu selesai dan tidak beririsan dengan jadwal rutin lain pada fasilitas dan hari yang sama (memakai rumus bentrok pada aturan 1; jadwal yang bersambung tanpa irisan tetap diterima).
7. **Jejak audit dan pembersihan riwayat.** Setiap perubahan status pengajuan dicatat (status lama, status baru, waktu, catatan, pengguna). Pengguna yang akunnya dihapus tetap tercatat pada riwayat sebagai `(akun dihapus)`. Pengelola dapat membersihkan seluruh riwayat pengajuan yang sudah berstatus *selesai* atau *ditolak*; pengajuan yang sedang berjalan (*menunggu*, *disetujui*, *dipinjam*) tidak ikut terhapus.
8. **Kegiatan angkatan** hanya diajukan oleh Perwakilan Angkatan.
9. **Maksimal satu perwakilan per angkatan.** Setiap angkatan boleh belum memiliki Perwakilan Angkatan, tetapi tidak boleh memiliki lebih dari satu. Perwakilan ditambahkan secara manual oleh Administrator; untuk mengganti perwakilan, Administrator mengalihkan peran dari perwakilan lama ke yang baru, atau mencabut peran perwakilan sehingga angkatan tersebut tidak memiliki perwakilan.
10. **Pengajuan hanya oleh Perwakilan Angkatan.** Semua pengajuan peminjaman (ruangan maupun proyektor) dibuat oleh Perwakilan Angkatan. Mahasiswa hanya dapat melihat fasilitas dan jadwal, tanpa membuat pengajuan atau melihat daftar pengajuan.
11. **Aturan penghapusan akun pengguna:**
    - Administrator tidak dapat menghapus akunnya sendiri.
    - Akun Administrator terakhir tidak dapat dihapus.
    - Akun Pengelola tidak dapat dihapus melalui sistem antarmuka web.
    - Akun pengguna yang masih memiliki pengajuan berjalan (*menunggu*, *disetujui*, atau *dipinjam*) tidak dapat dihapus.
    - Akun yang seluruh pengajuannya sudah berstatus *selesai* atau *ditolak* dapat dihapus; data pengajuan dan riwayat statusnya tetap tersimpan dengan label pemohon `(akun dihapus)`.

## 9. Alur Pengguna Utama

**A. Mengajukan peminjaman (Perwakilan Angkatan):** login → lihat daftar fasilitas dan jadwal → isi pengajuan (kegiatan, waktu, fasilitas, jumlah) → sistem memeriksa kelengkapan, bentrok, dan stok → tersimpan berstatus *menunggu* dan diteruskan ke pengelola → perwakilan memantau status. Jika data tidak lengkap atau bentrok, perwakilan diminta memperbaiki. Mahasiswa tidak memiliki akses ke langkah ini.

**B. Memproses pengajuan:** pengelola membuka daftar pengajuan menunggu → membuka detail → sistem memeriksa ulang bentrok/stok → pengelola menyetujui atau menolak per fasilitas dengan catatan → status detail dan status umum diperbarui, riwayat tercatat.

**C. Penyerahan dan pengembalian proyektor:** pengajuan proyektor disetujui → pengguna mengambil proyektor, pengelola mencatat penyerahan (status *dipinjam*) → setelah kegiatan, pengelola memeriksa kondisi dan jumlah → mencatat waktu dan kondisi (kondisi tidak sesuai dicatat dengan catatan) → stok tersedia diperbarui, status *selesai*.

**D. Mengelola jadwal rutin:** pengelola menambah/mengubah/menghapus jadwal (fasilitas, hari, mulai, selesai, keterangan, angkatan) → sistem memvalidasi kelengkapan dan mencegah bentrok antar-jadwal rutin → jadwal menjadi pemblokir pada pemeriksaan bentrok.

**E. Mengelola akun (Administrator):** administrator membuka menu Akun → menambah akun baru (nama, username, peran, angkatan, sandi hash) → mengubah nama atau angkatan akun yang ada → menetapkan atau mencabut status perwakilan angkatan → menghapus akun pengguna (dilindungi aturan bisnis).

**F. Pembersihan riwayat (Pengelola):** pengelola membuka menu Proses → melihat jumlah pengajuan berstatus *selesai* atau *ditolak* → menekan tombol hapus riwayat dengan konfirmasi peramban → sistem menghapus pengajuan yang telah selesai/ditolak beserta riwayatnya; pengajuan yang masih aktif tetap dipertahankan.

## 10. Matriks Hak Akses

| Fitur | Mahasiswa | Perwakilan Angkatan | Pengelola | Admin |
| --- | --- | --- | --- | --- |
| Login/logout | ✓ | ✓ | ✓ | ✓ |
| Lihat fasilitas dan jadwal | ✓ | ✓ | ✓ |  |
| Ajukan peminjaman |  | ✓ |  |  |
| Ajukan kegiatan angkatan |  | ✓ |  |  |
| Lihat status dan riwayat pengajuan sendiri |  | ✓ |  |  |
| Proses pengajuan |  |  | ✓ |  |
| Kelola data fasilitas (ruangan) |  |  | ✓ |  |
| Kelola jadwal rutin |  |  | ✓ |  |
| Kelola stok proyektor |  |  | ✓ |  |
| Catat penyerahan dan pengembalian proyektor |  |  | ✓ |  |
| Riwayat penggunaan |  |  | ✓ |  |
| Bersihkan riwayat selesai/ditolak |  |  | ✓ |  |
| Laporan penggunaan |  |  | ✓ |  |
| Kelola akun, data dasar, pengaturan |  |  |  | ✓ |

## 11. Model Data (Konseptual)

| Entitas | Atribut utama | Relasi |
| --- | --- | --- |
| User | id\_user, nama, username, password\_hash, role | Turunan: Mahasiswa, Pengelola, Administrator |
| Mahasiswa | id\_angkatan | Banyak mahasiswa ke 1 Angkatan; PerwakilanAngkatan turunan Mahasiswa; setiap Angkatan memiliki 0..1 PerwakilanAngkatan (ditetapkan manual oleh Administrator) |
| Angkatan | id\_angkatan, nama\_angkatan |  |
| Fasilitas (abstrak) | id\_fasilitas, nama, jenis, lokasi, deskripsi, status | Turunan: Ruangan, Proyektor |
| Ruangan | kapasitas, keterangan |  |
| Proyektor | jumlah\_total, jumlah\_tersedia, kondisi |  |
| JadwalRutin | id\_jadwal, id\_fasilitas, hari, waktu\_mulai, waktu\_selesai, keterangan, angkatan | Fasilitas 1 ke 0..\* |
| Peminjaman | id\_peminjaman, id\_user, nama\_kegiatan, tanggal\_pengajuan, status | User 1 ke 0..*; komposisi 1 ke 1..* DetailPeminjaman |
| DetailPeminjaman | id\_detail, id\_fasilitas, tanggal\_mulai, tanggal\_selesai, jumlah, status\_detail | Fasilitas 1 ke 0..\*; 1 ke 0..1 Pengembalian |
| Pengembalian | id\_pengembalian, id\_detail, waktu\_pengembalian, kondisi\_barang, catatan |  |
| RiwayatStatus | id\_riwayat, id\_peminjaman, id\_user, status\_lama, status\_baru, waktu\_perubahan, catatan | Peminjaman 1 ke 0..\* |

## 12. Teknologi, Asumsi, dan Batasan

- Aplikasi web; teknologi yang dipertimbangkan: HTML, CSS, JavaScript, Bootstrap, PHP, MySQL (rekomendasi awal, bukan kewajiban).
- Metode pengembangan: Waterfall (perencanaan, analisis, perancangan, implementasi, pengujian, penerapan, pemeliharaan).
- Seluruh fitur, aturan persetujuan, struktur basis data, dan hak akses masih rancangan awal yang bergantung pada hasil wawancara, aturan prodi, dan kemampuan tim.
- Pengajuan multi-fasilitas diproses per fasilitas.

## 13. Risiko

| Risiko | Mitigasi |
| --- | --- |
| Kebutuhan belum divalidasi dengan pengguna nyata | Wawancara dan observasi dengan perwakilan angkatan, pengelola, dan prodi sebelum implementasi |
| Dua persetujuan hampir bersamaan lolos (race condition) | Pemeriksaan ulang saat persetujuan, ditambah transaksi/penguncian di basis data (NFR-04) |
| Satu peran Pengelola memegang kewenangan ruangan dan proyektor sekaligus | Jejak audit (`riwayat`) mencatat pengguna setiap perubahan; pemisahan peran dapat dikembalikan bila struktur organisasi menuntut |
| Data stok tidak akurat tanpa pelacakan per unit | Pencatatan kondisi saat pengembalian; pelacakan per unit di fase lanjutan |

## 14. Rencana Rilis

| Fase | Isi |
| --- | --- |
| Validasi | Wawancara dan observasi, penyesuaian PRD |
| MVP (prioritas Tinggi) | FR-01, 02, 04–08, 10–13, 15, 17, 18; NFR-01–04, 06 |
| Rilis 1.1 (prioritas Sedang) | FR-03, 09, 14, 16, 19, 20; NFR-05, 07 |
| Rilis 1.2 | FR-21 (laporan) |
| Lanjutan | Notifikasi status, pelacakan proyektor per unit |
| Penerapan | Pasang di server, isi data terverifikasi, panduan pengguna, pencadangan dan evaluasi berkala |

## 15. Pengujian dan Kriteria Penerimaan

Pengujian: black-box, integration, dan User Acceptance Testing pada login, pengajuan, persetujuan, pemeriksaan bentrok, inventaris, dan pengembalian. Contoh kriteria:

- Pengajuan yang berimpitan waktu dengan jadwal rutin ditolak sistem dengan pesan jelas.
- Dua pengajuan bentrok yang dikirim bersamaan: hanya satu yang dapat disetujui.
- Pada pengajuan satu ruangan dan satu proyektor, salah satunya dapat disetujui dan yang lain ditolak; status umum dan status detail benar.
- Pengembalian menambah jumlah tersedia dan mengubah status menjadi selesai.
- Pengguna tanpa peran yang sesuai tidak dapat membuka fitur peran lain (misalnya Mahasiswa membuka halaman Ajukan, atau non-Administrator membuka halaman Akun, mendapat 403).
- Pengelola tunggal dapat memproses pengajuan ruangan maupun proyektor, tetapi penyerahan/pengembalian hanya berlaku untuk detail bertipe proyektor.
- Kata sandi di basis data tersimpan sebagai hash.
- Satu angkatan tidak dapat memiliki dua Perwakilan Angkatan; perwakilan hanya dapat ditetapkan atau dicabut oleh Administrator.
- Jadwal rutin baru yang beririsan dengan jadwal rutin yang sudah ada pada ruangan dan hari yang sama ditolak sistem dengan pesan bentrok.
- Administrator dapat mengubah nama pengguna dan tahun angkatan (untuk mahasiswa/perwakilan).
- Akun Pengelola dan akun Administrator sendiri tidak dapat dihapus melalui antarmuka web.
- Akun dengan peminjaman yang sedang berjalan tidak dapat dihapus; akun yang pengajuannya sudah selesai dapat dihapus dengan riwayat audit tetap tersimpan.
- Pengelola dapat membersihkan seluruh riwayat pengajuan yang berstatus selesai atau ditolak tanpa menghapus pengajuan yang sedang berjalan.

## 16. Pertanyaan Terbuka dan Catatan Konsistensi Dokumen

Hal-hal berikut terlihat dari laporan dan sebaiknya diputuskan sebelum implementasi:

1. **Jadwal rutin vs rentang tanggal.** JadwalRutin menyimpan *hari* dan jam, sedangkan aturan bentrok memakai rentang waktu tanggal lengkap. Perlu aturan pemetaan hari rutin ke tanggal nyata (dan periode semester).
2. **Siklus status belum lengkap.** Laporan menyebut menunggu, disetujui/ditolak, dipinjam, dan selesai, tetapi nilai status resmi untuk Peminjaman dan DetailPeminjaman serta aturan penurunan status umum dari status detail belum didefinisikan.
3. **Kewenangan Pengelola atas fasilitas.** Pada versi 1.1, satu peran Pengelola berwenang atas semua fasilitas (ruangan dan proyektor). Bila kelak ada pengelola per jenis atau per fasilitas, perlu relasi pengelola ke fasilitas.
4. **Bentrok stok proyektor.** Pemeriksaan stok perlu memperhitungkan jumlah yang sudah dipesan pada rentang waktu yang sama, bukan hanya jumlah tersedia saat ini.
5. **Pembatalan dan keterlambatan.** Pembatalan pengajuan oleh pengguna, keterlambatan pengembalian, serta kerusakan/kehilangan proyektor belum dibahas.
6. **Aturan pengajuan per peran.** Batas waktu pengajuan dan batas durasi/jumlah belum ditetapkan.
7. **Pemetaan FR-18.** FR-18 dipetakan ke UC-11 dan UC-16; sebaiknya dipertegas agar pelacakan kebutuhan konsisten.
