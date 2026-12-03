<?php
require (is_file(__DIR__.'/src/lib.php') ? __DIR__.'/src' : __DIR__.'/../src').'/lib.php';
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SIFAKOM — Sistem Informasi Fasilitas Ilmu Komputer</title>
<meta name="description" content="Satu tempat untuk ruangan, proyektor, dan jadwal Ilmu Komputer. Cek ketersediaan, hindari bentrok jadwal, dan pantau status pengajuan.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="landing">
<div class="bg" aria-hidden="true">
 <span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span>
</div>

<nav class="lnav">
 <a class="brand" href="#"><img src="assets/img/logo.jpeg" alt="SIFAKOM Logo" style="height:24px;vertical-align:middle;margin-right:8px;border-radius:4px">SIFAKOM</a>
 <div class="lnav-links">
  <a class="pill" href="login.php">Masuk</a>
 </div>
</nav>

<header class="lhero-large">
 <div class="hero-badge">
  <span class="badge-dot">🎓</span>
  <span>Dipercaya oleh mahasiswa Ilkom</span>
 </div>
 <h1>Pinjam fasilitas kampus, jadi lebih mudah.</h1>
 <p class="lsub">Cek bentrok jadwal otomatis, status pengajuan yang jelas, dan semua perubahan tercatat — dalam satu tempat.</p>
 <div class="lcta">
  <a class="btn-main" href="login.php">
   Masuk ke SIFAKOM
   <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
  </a>
  <a class="btn-soft" href="login.php">Lihat fitur</a>
 </div>
</header>

<footer class="lfoot">SIFAKOM · Sistem Informasi Fasilitas Ilmu Komputer — Universitas Halu Uleo</footer>

</body>
</html>
