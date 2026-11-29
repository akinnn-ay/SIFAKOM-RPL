# Pembagian Tugas, Struktur Kode, dan Aturan Kerja Git — SIFAKOM

Dokumen ini menjelaskan pembagian file modul untuk kerja tim paralel (5 orang),
cara kerja router dua-fase, dan aturan Git yang wajib dipatuhi agar pengerjaan
tidak bentrok.

> Komit refactor ini dikerjakan di branch `akun-auth` (dibuat dari `master` lokal).
> Output aplikasi **identik 100%** dengan sebelum refactor (hanya nilai token CSRF
> yang berubah setiap sesi). Pemilik tiap modul tinggal melanjutkan di atasnya.

---

## 1. Struktur kode setelah refactor

```
public/              <- web root (docroot hosting)
  index.php          halaman landing (tidak berubah)
  login.php          halaman masuk (tidak berubah)
  app.php            titik masuk aplikasi (3 baris, tidak berubah)
  api.php            titik masuk endpoint JSON (3 baris, tidak berubah)
src/                 <- logika aplikasi
  lib.php            INTI: koneksi DB, helper, akses peran (JANGAN diubah selain Ketua)
  app.php            ROUTER: dua-fase include, aksi "keluar"
  layout.php         kerangka HTML (shell atas/bawah), navigasi, modal logout, helper badge()/fm()/$hari
  beranda.php        halaman ?p=beranda
  fasilitas.php      halaman ?p=fasilitas & ?p=jadwal + aksinya
  akun.php           halaman ?p=akun (kelola user) + aksinya
  pengajuan.php      halaman ?p=ajukan & ?p=saya + aksinya
  persetujuan.php    halaman ?p=proses + aksinya
  api.php            endpoint JSON cek ketersediaan (dipakai ?p=ajukan)
database/data.sqlite <- database lokal, TIDAK ikut di-commit (.gitignore)
```

### Cara kerja router dua-fase (`src/app.php`)

1. **Fase aksi** (`$RENDER=false`): semua modul di-include satu kali.
   Setiap modul berisi blok aksi POST yang dijaga `!$RENDER`, jadi hanya aksi
   yang berjalan; blok render-nya mati (tidak ada output).
2. Aksi `keluar` ditangani langsung di router.
3. **Fase render** (`$RENDER=true`): `layout.php` di-include (`$BOTTOM=false`
   = shell atas), lalu **hanya** modul untuk `?p=` aktif di-include ulang
   (blok render verbatim berjalan), lalu `layout.php` lagi (`$BOTTOM=true`
   = shell bawah).

Konsekuensi penting:

- Variabel bersama dipakai lewat **`require` dalam satu scope**: `$u`, `$r`,
  `$p`, `$db`, `$msg`, `$T`, `$hari`. Tidak perlu `global` kecuali di dalam
  fungsi helper di `layout.php`.
- **Jangan menambah `function` di modul halaman** — modul di-include dua kali,
  definisi fungsi ganda akan fatal. Helper cukup ditaruh di `layout.php`
  (sudah dijaga `function_exists`).
- **Blok render modul harus verbatim** menyalin HTML dari `app.php` lama
  (termasuk spasi dan karakter khusus seperti `…`), agar output byte-identik.

---

## 2. Pembagian file per anggota

| File | Isi | Pemilik |
|---|---|---|
| `src/lib.php` | Inti: DB, sesi, `need()/chk()/csrf()`, `bentrok()/overlap()`, `sinkron()` | 1 (Ketua) |
| `src/app.php` | Router dua-fase include + aksi `keluar` | 1 (Ketua) |
| `src/akun.php` | Halaman `?p=akun` + aksi `rep/cabutrep/tambahuser/ubahuser/hapususer` | 1 (Ketua) |
| `src/fasilitas.php` | Halaman `?p=fasilitas, ?p=jadwal` + aksi `fas/aktif/stok/rutin/hapusrutin` | 2 |
| `src/pengajuan.php` | Halaman `?p=ajukan, ?p=saya` + aksi `ajukan` | 3 |
| `src/api.php` | Endpoint JSON ketersediaan (dipakai form ajukan) | 3 |
| `src/persetujuan.php` | Halaman `?p=proses` + aksi `putus/serah/kembali/hapusriwayat` | 4 |
| `src/layout.php` | Kerangka shell, navigasi, modal logout, `badge()/fm()/$hari` | 5 |
| `src/beranda.php` | Halaman `?p=beranda` | 5 |

Catatan ketergantungan lintas modul:

- `pengajuan.php` (Anggota 3) dan `persetujuan.php` (Anggota 4) sama-sama
  memakai `bentrok()` dan `overlap()` dari `lib.php`. Jika perlu mengubah
  aturan bentrok, koordinasikan **melalui Ketua**, jangan edit `lib.php` sendiri.
- `layout.php` di-include dua kali oleh router; `badge()`, `fm()`, `$hari`
  dipakai semua modul render. Perubahan di sini berdampak ke semua halaman,
  jadi hindari mengubah HTML kerangka di luar lingkup UI Anggota 5.

---

## 3. Aturan kerja Git

1. **Jangan pernah push/merge/rebase/force langsung** ke `main`. Gunakan
   branch fitur + Pull Request.
2. **Satu PR = satu fitur/perubahan.** Satu commit boleh berisi satu file
   modul milikmu saja.
3. **Selalu `git pull` dulu** sebelum mulai kerja dan sebelum membuat PR,
   supaya tidak konflik.
4. **`src/lib.php` hanya boleh diubah Ketua.** Perubahan aturan bersama
   (mis. `bentrok`) lewat satu komit Ketua, lalu anggota lain pull.
5. **Jangan `git add .` / `git add -A`.** Tambahkan file spesifik:
   `git add src/<namamu>.php`.
6. **Jangan commit `database/*.sqlite`** — sudah diatur `.gitignore`.
7. Urutan merge branch (hindari konflik):

   ```
   akun-auth (Ketua) → fasilitas-jadwal (Anggota 2) → pengajuan (Anggota 3)
   → persetujuan-proyektor (Anggota 4) → ui-dokumentasi (Anggota 5)
   ```

8. Alur kerja singkat tiap anggota:
   ```bash
   git checkout -b <branch-cabangmu> dan pull dulu       # contoh: fasilitas-jadwal
   ... edit file modul milikmu ...
   git add src/fasilitas.php                              # file spesifik
   git commit -m "pesan jelas"
   git push -u origin <branch-cabangmu>
   # buka Pull Request ke main di GitHub, minta review Ketua
   ```

---

## 4. Menjalankan aplikasi secara lokal

```bash
php -S localhost:8000 -t public
```

Buka `http://localhost:8000`. Akun bawaan yang dibuat `lib.php` saat database
pertama kali diinisialisasi: `mhs` / `rep` / `fasilitas` / `admin`, sandi
`sifakom123`.

> Database di `database/data.sqlite` berisi data asli (admin, pengelola, dst.)
> dan **tidak dilacak git**. Untuk uji coba, salin proyek ke folder lain dan
> beri data contoh di salinan itu — jangan mengubah database asli.

---

## 5. Verifikasi hasil refactor

Perbandingan otomatis dilakukan terhadap **32 artefak** (7 halaman + 1 API
untuk 4 peran: mahasiswa, perwakilan, pengelola, admin) pada server uji:

- **HTML & JSON per halaman: identik 100%** setelah nilai token CSRF
  (`name="t"`) dinormalisasi (token berubah tiap sesi).
- **Kode HTTP akses**: identik (403 untuk halaman terlarang tiap peran,
  403 untuk api.php selain perwakilan).
- **Alur POST teruji**: `ajukan` → `putus setujui` → `putus tolak` (wajib
  catatan) → `serah` → `kembali` → `hapusriwayat`, plus `fas`, `rutin`,
  `tambahuser`, `keluar`. Pesan toast dan isi database sesuai perilaku lama.