<?php
// Modul   : Kerangka HTML, navigasi, modal logout, helper tampilan
// Pemilik : Anggota 5 (branch ui-dokumentasi)
// Halaman : berlaku untuk semua halaman (kerangka)
// Aksi    : (tidak menangani aksi POST; hanya render)
// Catatan : Dipakai lintas modul: badge(), fm(), $hari. Di-include dua kali
//           oleh app.php: sekali $RENDER=false (definisi fungsi, tanpa output),
//           sekali $RENDER=true di fase render ($BOTTOM=false = shell atas,
//           $BOTTOM=true = shell bawah). Definisi fungsi dijaga agar tidak
//           terdefinisi ulang.
$hari=[1=>'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
if(!function_exists('badge')){function badge($s){return '<span class="bd '.h($s).'">'.h($s).'</span>';}}
if(!function_exists('fm')){function fm($f){return '<input type="hidden" name="t" value="'.csrf().'">';}}
if($RENDER){
 if(!$BOTTOM){?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SIFAKOM</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/style.css"></head><body class="sky">
<nav class="glass"><b><img src="assets/img/logo.jpeg" alt="SIFAKOM Logo" style="height:28px;vertical-align:middle;margin-right:8px;border-radius:4px">SIFAKOM</b><span class="links"><?php foreach($menu as $k=>$m)if(!$m[1]||in_array($r,$m[1]))echo '<a href="?p='.$k.'" class="'.($p==$k?'on':'').'">'.$m[0].'</a>';?></span>
<form method="post" style="display:inline-flex;align-items:center;gap:12px;margin:0" id="logoutForm"><?=fm(0)?><span style="color:#fff;opacity:.85;font-size:.9rem"><?=h($u['nama'])?></span><button type="button" class="pill-s" style="border:1px solid rgba(255,255,255,.3);font-weight:600" onclick="showLogoutModal()">Keluar</button></form></nav>

<!-- Custom Logout Modal -->
<div id="logoutModal" class="modal-overlay" style="display:none">
 <div class="modal-box">
  <div class="modal-icon">🚪</div>
  <h3 class="modal-title">Konfirmasi Keluar</h3>
  <p class="modal-desc">Anda yakin ingin keluar dari SIFAKOM?<br>Sesi Anda akan berakhir dan Anda perlu login kembali untuk mengakses sistem.</p>
  <div class="modal-actions">
   <button type="button" class="btn-cancel" onclick="hideLogoutModal()">Batal</button>
   <button type="button" class="btn-confirm" onclick="confirmLogout()">Ya, Keluar</button>
  </div>
 </div>
</div>

<script>
function showLogoutModal(){document.getElementById('logoutModal').style.display='flex'}
function hideLogoutModal(){document.getElementById('logoutModal').style.display='none'}
function confirmLogout(){
 const form=document.getElementById('logoutForm');
 const btn=document.createElement('button');
 btn.type='submit';btn.name='aksi';btn.value='keluar';btn.style.display='none';
 form.appendChild(btn);btn.click();
}
document.getElementById('logoutModal').addEventListener('click',function(e){
 if(e.target===this)hideLogoutModal();
});
</script>
<main class="wrap"><?php if($msg):?><p class="toast"><?=h($msg)?></p><?php endif;?>
<?php } else { ?></main><script src="assets/app.js"></script></body></html>
<?php } }
