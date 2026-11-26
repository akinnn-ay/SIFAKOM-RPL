<?php
require __DIR__.'/../src/lib.php';
// Redirect ke app.php jika sudah login
if(me()){header('Location: app.php');exit;}
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $u=row("select * from users where username=?",[$_POST['username']??'']);
 if($u&&password_verify($_POST['password']??'',$u['password_hash'])){
  session_regenerate_id(true);$_SESSION['u']=$u['id'];header('Location: app.php');exit;
 }
 $err='Username atau kata sandi salah.';
}
?><!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk ke SIFAKOM</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="landing login-page">
<div class="bg" aria-hidden="true">
 <span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span>
 <div class="particles">
  <span class="particle"></span><span class="particle"></span><span class="particle"></span><span class="particle"></span><span class="particle"></span>
 </div>
</div>

<div class="split-container">
 <!-- Left Panel: Hero Carousel -->
 <div class="split-left">
  <div class="split-left-inner">
   <div class="split-nav">
    <a class="brand" href="index.php"><img src="assets/img/logo.jpeg" alt="SIFAKOM Logo" style="height:26px;vertical-align:middle;margin-right:8px;border-radius:4px">SIFAKOM</a>
    <a href="index.php" class="btn-outline-white">Kembali ke Portal →</a>
   </div>
   
   <div class="hero-carousel">
    <div class="hero-slide active" data-slide="0">
     <span class="hero-eyebrow">🎯 SISTEM INFORMASI FASILITAS</span>
     <h1>Masuk, lalu pinjam fasilitas kampus.</h1>
     <p>Ajukan peminjaman ruangan dan proyektor Ilmu Komputer dalam satu tempat.</p>
    </div>
    
    <div class="hero-slide" data-slide="1">
     <span class="hero-eyebrow">✅ CEK BENTROK OTOMATIS</span>
     <h1>Jadwal aman, tanpa bentrok.</h1>
     <p>Sistem langsung memeriksa jadwal kuliah sebelum pengajuan Anda dikirim.</p>
    </div>
    
    <div class="hero-slide" data-slide="2">
     <span class="hero-eyebrow">👁️ STATUS TERPANTAU</span>
     <h1>Pantau pengajuan kapan saja.</h1>
     <p>Dari menunggu hingga selesai, setiap perubahan status tercatat lengkap.</p>
    </div>
   </div>
   
   <div class="carousel-dots">
    <button class="dot active" data-dot="0"></button>
    <button class="dot" data-dot="1"></button>
    <button class="dot" data-dot="2"></button>
   </div>
  </div>
 </div>
 
 <!-- Right Panel: Login Form -->
 <div class="split-right">
  <div class="login-form-wrap">
   <span class="form-eyebrow">🔐 MASUK</span>
   <h2>Selamat datang kembali</h2>
   <p class="form-desc">Masuk untuk mengajukan dan memantau peminjaman fasilitas Ilmu Komputer.</p>
   
   <?php if($err):?><div class="form-error"><?=h($err)?></div><?php endif;?>
   
   <form method="post" class="login-form">
    <div class="form-group">
     <label for="username">NAMA LENGKAP / EMAIL</label>
     <input type="text" id="username" name="username" placeholder="Nama lengkap atau email" required autofocus autocomplete="username">
     <span class="form-hint">Gunakan nama lengkap sesuai data akun Anda atau email yang terdaftar.</span>
    </div>
    
    <div class="form-group">
     <label for="password">KATA SANDI</label>
     <div class="input-with-icon">
      <input type="password" id="password" name="password" placeholder="Kata sandi" required autocomplete="current-password">
      <button type="button" class="toggle-password" aria-label="Tampilkan kata sandi">
       <svg class="eye-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
      </button>
     </div>
    </div>
    
    <div class="form-check">
     <input type="checkbox" id="remember" name="remember">
     <label for="remember">Ingat saya</label>
    </div>
    
    <button type="submit" class="btn-submit">
     Masuk
     <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
    </button>
   </form>
   
   <div class="quick-accounts">
    <p class="quick-title">Belum punya akun? <a href="#">Hubungi Administrator</a>.</p>
   </div>
   
   <div class="demo-accounts">
    <p class="demo-label">Coba dengan akun demo:</p>
    <div class="demo-chips">
     <button class="demo-chip" data-user="mhs" data-pass="sifakom123">Mahasiswa</button>
     <button class="demo-chip" data-user="rep" data-pass="sifakom123">Perwakilan</button>
     <button class="demo-chip" data-user="fasilitas" data-pass="sifakom123">Fasilitas</button>
     <button class="demo-chip" data-user="inventaris" data-pass="sifakom123">Inventaris</button>
     <button class="demo-chip" data-user="admin" data-pass="sifakom123">Admin</button>
    </div>
   </div>
  </div>
  
  <footer class="split-footer">© 2026 SIFAKOM</footer>
 </div>
</div>

<script>
(function(){
 // Hero Carousel
 let currentSlide=0;
 const slides=document.querySelectorAll('.hero-slide');
 const dots=document.querySelectorAll('.dot');
 
 function showSlide(n){
  slides.forEach(s=>s.classList.remove('active'));
  dots.forEach(d=>d.classList.remove('active'));
  slides[n].classList.add('active');
  dots[n].classList.add('active');
  currentSlide=n;
 }
 
 dots.forEach(dot=>{
  dot.addEventListener('click',()=>{
   showSlide(parseInt(dot.dataset.dot));
  });
 });
 
 // Auto-rotate every 5 seconds
 setInterval(()=>{
  currentSlide=(currentSlide+1)%slides.length;
  showSlide(currentSlide);
 },5000);
 
 // Demo account quick fill
 document.querySelectorAll('.demo-chip').forEach(chip=>{
  chip.addEventListener('click',()=>{
   const u=document.getElementById('username');
   const p=document.getElementById('password');
   if(u)u.value=chip.dataset.user;
   if(p)p.value=chip.dataset.pass;
  });
 });
 
 // Toggle password visibility
 const toggleBtn=document.querySelector('.toggle-password');
 const pwInput=document.getElementById('password');
 if(toggleBtn&&pwInput){
  toggleBtn.addEventListener('click',()=>{
   const type=pwInput.type==='password'?'text':'password';
   pwInput.type=type;
  });
 }
})();
</script>
</body>
</html>
