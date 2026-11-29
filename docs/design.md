# DESIGN.md — SIFAKOM

Sistem Informasi Fasilitas Ilmu Komputer (peminjaman Ruangan dan Proyektor).
Dokumen ini adalah panduan visual yang harus diikuti semua halaman. Bahasa antarmuka: **Indonesia**.

## 1. Referensi dan Karakter

- **Referensi 1 (palet):** gradien biru, lime neon, navy gelap, abu kebiruan terang.
- **Referensi 2 (landing page):** latar biru penuh, kartu putih besar dengan sudut sangat membulat, aksen lime sebagai penekanan, tombol pil, kartu bertumpuk sedikit miring, tipografi sans-serif tebal.

**Karakter:** modern, ramah, segar, tetap profesional. Cocok untuk mahasiswa. Bukan korporat kaku, bukan kekanak-kanakan.

**Prinsip:**
1. Biru adalah identitas, lime hanya untuk **satu aksi utama per layar**.
2. Permukaan putih besar di atas latar biru atau abu terang.
3. Sudut membulat besar, bayangan lembut, ruang kosong lega.
4. Teks gelap (navy) di atas permukaan terang, teks putih di atas biru.
5. Satu gaya, dipakai konsisten. Jangan campur dekorasi.

---

## 2. Warna

### 2.1 Palet inti

| Token | Hex | Pemakaian |
|---|---|---|
| `--blue-600` | `#3A4EFB` | Biru utama (ujung gradien, tombol sekunder, link aktif) |
| `--blue-400` | `#33A4FA` | Biru terang (ujung gradien, ikon, highlight) |
| `--lime-400` | `#E3FF3B` | Aksen / CTA utama, badge status positif |
| `--navy-900` | `#252943` | Teks utama, tombol gelap, sidebar gelap |
| `--gray-100` | `#DEE0ED` | Pemisah, border, latar chip, input nonaktif |

### 2.2 Turunan (untuk kebutuhan UI)

| Token | Hex | Pemakaian |
|---|---|---|
| `--blue-700` | `#2B3BD1` | Hover tombol biru |
| `--blue-50` | `#EEF1FF` | Latar lembut, item aktif di menu |
| `--lime-500` | `#CFEA1F` | Hover tombol lime |
| `--navy-700` | `#3A3F5E` | Teks sekunder gelap |
| `--gray-500` | `#6B7194` | Teks bantu, placeholder, label |
| `--surface` | `#FFFFFF` | Kartu, modal, input |
| `--bg` | `#F5F6FA` | Latar halaman di dalam aplikasi |

### 2.3 Warna status

| Status | Latar | Teks |
|---|---|---|
| Menunggu | `#FFF4D6` | `#8A5A00` |
| Disetujui | `#E3FF3B` | `#252943` |
| Dipinjam | `#DDE6FF` | `#2B3BD1` |
| Selesai | `#DEE0ED` | `#3A3F5E` |
| Ditolak | `#FFE1E1` | `#B42318` |
| Bentrok (peringatan) | `#FFE9D6` | `#B54708` |

Aturan: status **tidak boleh** hanya dibedakan lewat warna. Selalu sertakan teks label (dan ikon bila memungkinkan).

### 2.4 Gradien

```css
--gradient-hero: linear-gradient(135deg, #3A4EFB 0%, #33A4FA 100%);
--gradient-soft: linear-gradient(180deg, #33A4FA 0%, #EAF6FF 100%);
```

- `--gradient-hero` untuk hero landing, halaman login, dan header dashboard.
- Boleh ditambah lingkaran blur transparan putih (opacity 10–18%) sebagai dekorasi latar.

### 2.5 Kontras (wajib)

- Teks navy `#252943` di atas putih atau lime: lolos (rasio sangat tinggi).
- Teks putih di atas `#3A4EFB`: lolos untuk teks normal.
- Teks putih di atas `#33A4FA`: **tidak aman** untuk teks kecil. Pakai hanya untuk teks besar (≥ 24px) atau tambahkan lapisan gelap.
- Teks lime di atas putih: **dilarang** (tidak terbaca).

---

## 3. Tipografi

**Font:** `Plus Jakarta Sans` (Google Fonts), cadangan sistem.

```css
--font-sans: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
```

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
```

### Skala

| Peran | Ukuran | Berat | Line-height | Letter-spacing |
|---|---|---|---|---|
| Display (hero) | `clamp(2.25rem, 5vw, 3.5rem)` | 700 | 1.1 | -0.02em |
| H1 | 2rem (32px) | 700 | 1.2 | -0.02em |
| H2 | 1.5rem (24px) | 700 | 1.25 | -0.01em |
| H3 | 1.125rem (18px) | 600 | 1.3 | 0 |
| Body | 0.9375rem (15px) | 400 | 1.6 | 0 |
| Body kecil | 0.875rem (14px) | 400 | 1.55 | 0 |
| Label / tombol | 0.875rem (14px) | 600 | 1.2 | 0 |
| Caption / badge | 0.75rem (12px) | 600 | 1.2 | 0.02em |

Aturan:
- Judul besar boleh dirapatkan (letter-spacing negatif). **Teks isi tidak**.
- Maksimal 2 berat berbeda dalam satu komponen.
- Lebar baris teks paragraf maksimal ~65 karakter.
- Semua teks rata kiri, kecuali hero dan kartu statistik (boleh tengah).

---

## 4. Spasi, Radius, Bayangan

### Spasi (kelipatan 4px)

`4, 8, 12, 16, 24, 32, 48, 64, 96`

- Jarak antar kartu: 16–24px.
- Padding kartu: 20–28px.
- Padding section landing: 64–96px vertikal.

### Radius

| Token | Nilai | Pemakaian |
|---|---|---|
| `--r-sm` | 10px | Input, chip kecil |
| `--r-md` | 16px | Tombol persegi, dropdown |
| `--r-lg` | 24px | Kartu |
| `--r-xl` | 32px | Panel besar, hero container, modal |
| `--r-full` | 999px | Tombol pil, badge, avatar |

### Bayangan

```css
--shadow-sm: 0 2px 6px rgba(37, 41, 67, 0.06);
--shadow-md: 0 8px 24px rgba(37, 41, 67, 0.08);
--shadow-lg: 0 20px 48px rgba(37, 41, 67, 0.14);
```

Bayangan harus lembut dan berwarna navy transparan, bukan hitam pekat.

---

## 5. Komponen

### 5.1 Tombol

| Varian | Latar | Teks | Dipakai untuk |
|---|---|---|---|
| Utama (lime) | `--lime-400` | `--navy-900` | **Satu** aksi utama per layar (Ajukan Peminjaman, Masuk) |
| Biru | `--blue-600` | Putih | Aksi penting kedua (Simpan, Kirim) |
| Gelap | `--navy-900` | Putih | Aksi di atas permukaan terang yang butuh penekanan |
| Sekunder | Transparan, border `--gray-100` | `--navy-900` | Batal, Kembali, Lihat Detail |
| Hantu | Transparan | `--blue-600` | Link aksi kecil |
| Bahaya | `#FFE1E1` | `#B42318` | Tolak, Hapus |

Spesifikasi:
- Tinggi 44px (besar: 52px). Radius `--r-full`.
- Padding horizontal 20–28px, berat 600.
- Boleh ada ikon panah diagonal ↗ di dalam lingkaran gelap pada sisi kanan tombol lime (gaya referensi).
- Hover: gelapkan ~8% dan naik 1px. Fokus: ring 3px `rgba(58, 78, 251, 0.35)`.
- Nonaktif: latar `--gray-100`, teks `--gray-500`, tanpa bayangan.

### 5.2 Kartu

- Latar putih, radius `--r-lg`, `--shadow-md`, border 1px `rgba(222, 224, 237, 0.6)`.
- Kartu fitur di atas biru: latar putih transparan (`rgba(255,255,255,0.14)`), border putih 20%, blur latar 12px, teks putih.
- Kartu sorotan boleh **miring 2–4°** pada landing page (maksimal 3 kartu, jangan dipakai di halaman kerja seperti tabel).
- Kartu lime hanya satu per layar, dipakai untuk ajakan aksi (mis. "Ajukan sekarang").

### 5.3 Input dan Form

- Tinggi 48px, latar putih, border 1.5px `--gray-100`, radius `--r-sm`.
- Fokus: border `--blue-600` + ring biru 3px transparan.
- Label di atas input, 14px berat 600, warna `--navy-900`.
- Teks bantu 12–13px `--gray-500`. Error: teks `#B42318`, border `#F04438`, disertai pesan jelas dalam Bahasa Indonesia.
- Placeholder `--gray-500`, jangan dipakai menggantikan label.

### 5.4 Badge dan Chip

- Radius `--r-full`, tinggi 26–28px, teks 12px berat 600.
- Badge status mengikuti tabel 2.3.
- Chip filter: latar `--blue-50`, teks `--blue-600`. Aktif: latar `--blue-600`, teks putih.
- Badge kecil "pil" di atas hero: latar putih transparan 16%, border putih 30%, teks putih huruf kapital 12px dengan titik lime di kiri.

### 5.5 Navigasi

**Navbar landing:** kapsul putih melayang di atas hero, radius `--r-full`, logo di kiri, tautan di tengah, tombol biru "Masuk" di kanan.

**Aplikasi (setelah login):**
- Sidebar kiri lebar 260px, latar `--navy-900`, teks putih 80%.
- Item aktif: latar `rgba(255,255,255,0.10)`, penanda lime 3px di kiri, teks putih penuh.
- Topbar putih tinggi 72px: judul halaman, pencarian, avatar pengguna.
- Konten di atas `--bg` dengan lebar maksimal 1200px.

### 5.6 Tabel dan Daftar

- Header: latar `--bg`, teks 12px huruf kapital `--gray-500`, berat 600.
- Baris: tinggi 56px, pemisah 1px `--gray-100`, hover latar `--blue-50`.
- Kolom status memakai badge.
- Aksi per baris: tombol ikon 36px atau tombol sekunder kecil.
- Di layar sempit, tabel berubah menjadi daftar kartu.

### 5.7 Kartu Statistik

- Putih, radius `--r-lg`, angka 32px berat 700, label 13px `--gray-500`.
- Ikon di lingkaran 40px berlatar `--blue-50`, ikon `--blue-600`.
- Maksimal satu kartu bernuansa gradien biru sebagai penekanan.

### 5.8 Modal dan Notifikasi

- Modal: putih, radius `--r-xl`, `--shadow-lg`, overlay `rgba(37, 41, 67, 0.5)`.
- Toast: kapsul navy dengan teks putih, ikon centang lime untuk sukses.
- Peringatan bentrok jadwal: kartu `#FFE9D6` dengan ikon peringatan, tampil **sebelum** pengajuan dikirim.

### 5.9 Kartu Fasilitas (Ruangan dan Proyektor)

- Gambar atau ilustrasi di atas (rasio 16:9, radius `--r-lg` bagian atas).
- Nama (H3), lokasi atau kode, kapasitas atau spesifikasi dalam chip.
- Badge ketersediaan di pojok kanan atas gambar.
- Tombol "Ajukan" bergaya lime di bawah kartu, tombol "Detail" sekunder.

---

## 6. Layout

- **Desktop utama:** 1440 × 900, grid 12 kolom, gutter 24px, margin 80px (landing) atau 32px (aplikasi).
- **Tablet:** 768px, 8 kolom. **Mobile:** 390px, 4 kolom, margin 20px.
- Hero landing: kontainer biru dengan radius `--r-xl`, berada di dalam bingkai putih bermargin 16–24px (seperti referensi).
- Section bergantian: hero biru, section putih, panel biru berisi kartu, section putih berisi daftar.
- Breakpoint: `640px`, `960px`, `1280px`.

---

## 7. Ikon, Ilustrasi, Gambar

- Ikon: gaya garis (outline) 1.75px, sudut membulat, ukuran 20 atau 24px. Disarankan Lucide.
- Ikon di atas kartu putih: dalam lingkaran/persegi radius `--r-md` berlatar `--blue-50`.
- Ilustrasi dekoratif (referensi memakai objek 3D): opsional. Jika dipakai, tema harus relevan (proyektor, ruang kelas, jadwal, kalender), maksimal 1 ilustrasi per section.
- Foto: hanya bila benar-benar relevan (ruang lab, kelas). Hindari foto stok generik.
- Bentuk dekoratif: lingkaran blur putih transparan dan lengkung lime tipis di belakang hero.

---

## 8. Gerak (Motion)

- Durasi 150–250ms, easing `cubic-bezier(0.2, 0.8, 0.2, 1)`.
- Muncul: fade + naik 12px, bertahap 60ms antar elemen.
- Hover kartu: naik 2–4px + bayangan membesar.
- Wajib hormati `prefers-reduced-motion: reduce` (matikan animasi non-esensial).
- Dilarang: animasi berulang tanpa henti pada elemen yang sedang dibaca.

---

## 9. Aksesibilitas

- Kontras teks minimal 4.5:1 (teks besar 3:1).
- Target sentuh minimal 44 × 44px.
- Fokus keyboard selalu terlihat (ring biru).
- Status tidak boleh hanya mengandalkan warna.
- Semua gambar bermakna punya teks alternatif Bahasa Indonesia.
- Form: label terhubung ke input, pesan error spesifik dan membantu.

---

## 10. Nada Bahasa (Microcopy)

- Bahasa Indonesia yang jelas, sopan, tidak kaku. Gunakan "Anda" atau kalimat tanpa subjek.
- Tombol berupa kata kerja: **Ajukan Peminjaman**, **Lihat Jadwal**, **Setujui**, **Tolak**.
- Hindari singkatan yang tidak umum. Hindari campuran Inggris tanpa alasan.
- Pesan kosong ramah: "Belum ada pengajuan. Mulai dengan memilih ruangan."
- Pesan error menjelaskan masalah dan solusinya: "Jadwal bentrok dengan kuliah Algoritma pukul 08.00. Pilih waktu lain."

---

## 11. Token CSS (salin ke `:root`)

```css
:root {
  /* Warna */
  --blue-700: #2B3BD1;
  --blue-600: #3A4EFB;
  --blue-400: #33A4FA;
  --blue-50:  #EEF1FF;
  --lime-500: #CFEA1F;
  --lime-400: #E3FF3B;
  --navy-900: #252943;
  --navy-700: #3A3F5E;
  --gray-500: #6B7194;
  --gray-100: #DEE0ED;
  --bg:       #F5F6FA;
  --surface:  #FFFFFF;

  /* Status */
  --warn-bg: #FFF4D6;  --warn-fg: #8A5A00;
  --info-bg: #DDE6FF;  --info-fg: #2B3BD1;
  --err-bg:  #FFE1E1;  --err-fg:  #B42318;

  /* Gradien */
  --gradient-hero: linear-gradient(135deg, #3A4EFB 0%, #33A4FA 100%);

  /* Tipografi */
  --font-sans: "Plus Jakarta Sans", system-ui, -apple-system, "Segoe UI", sans-serif;

  /* Radius */
  --r-sm: 10px; --r-md: 16px; --r-lg: 24px; --r-xl: 32px; --r-full: 999px;

  /* Bayangan */
  --shadow-sm: 0 2px 6px rgba(37, 41, 67, 0.06);
  --shadow-md: 0 8px 24px rgba(37, 41, 67, 0.08);
  --shadow-lg: 0 20px 48px rgba(37, 41, 67, 0.14);

  /* Gerak */
  --ease: cubic-bezier(0.2, 0.8, 0.2, 1);
}
```

---

## 12. Penerapan per Halaman

| Halaman | Penekanan visual |
|---|---|
| **Landing** | Hero gradien biru, headline besar, badge pil, tombol lime "Masuk ke SIFAKOM", 3 kartu statistik transparan, kartu fitur miring ringan |
| **Login** | Panel dua kolom: kiri gradien biru dengan tagline, kanan kartu putih berisi form. Tombol "Masuk" lime |
| **Dashboard** | Sidebar navy, 3–4 kartu statistik, daftar pengajuan terbaru dengan badge status, kartu lime "Ajukan Peminjaman" |
| **Daftar Fasilitas** | Filter chip (Ruangan / Proyektor), grid kartu fasilitas 3 kolom |
| **Pengajuan Peminjaman** | Form kartu putih, pemilih tanggal dan jam, peringatan bentrok otomatis, tombol lime "Kirim Pengajuan" |
| **Manajemen Pengajuan** | Tabel dengan filter status, aksi Setujui / Tolak, badge status, riwayat perubahan |

---

## 13. Yang Dilarang

- Lebih dari satu tombol lime per layar.
- Teks lime di atas latar terang.
- Gradien selain `--gradient-hero` dan `--gradient-soft`.
- Radius tajam (di bawah 8px) pada kartu atau tombol.
- Bayangan hitam pekat.
- Lebih dari satu keluarga font.
- Kartu miring di halaman kerja (tabel, form).
- Menambah warna baru di luar token tanpa memperbarui dokumen ini.
