<?php
// Router: aksi POST keluar + muat halaman lewat ?p=
// Pemilik : Ketua (branch akun-auth)
// Modul yang dimuat: lib.php (inti), layout.php (kerangka + helper),
// dan modul halaman (beranda, fasilitas, pengajuan, persetujuan, akun).
// Pendekatan dua fase include:
//   Fase 1 (aksi): $RENDER=false, semua modul halaman di-include sekali
//     agar blok aksi POST tiap modul aktif (dijaga !$RENDER). Blok render
//     di modul dijaga $RENDER, jadi tidak ada output di fase ini.
//   Fase 2 (render): $RENDER=true, layout dibuka ($BOTTOM=false), modul
//     halaman aktif di-include ulang (blok render verbatim berjalan),
//     lalu layout ditutup ($BOTTOM=true).
// Setiap blok render di modul adalah HTML asli dari app.php lama, sehingga
// output byte-nya identik (selisih hanya nilai CSRF token per sesi).
require __DIR__.'/lib.php';$u=need();chk();$r=$u['role'];$p=$_GET['p']??'beranda';$msg='';$T=csrf();$RENDER=false;
$menu=['beranda'=>['Beranda',null],'fasilitas'=>['Fasilitas',['mahasiswa','perwakilan','pengelola']],'jadwal'=>['Jadwal rutin',['pengelola','mahasiswa','perwakilan']],
'ajukan'=>['Ajukan',['perwakilan']],'saya'=>['Pengajuan saya',['perwakilan']],'proses'=>['Proses',['pengelola']],'akun'=>['Akun',['admin']]];
if(isset($menu[$p])&&$menu[$p][1]&&!in_array($r,$menu[$p][1]))need($menu[$p][1]);
// Fase 1: semua modul di-include; blok aksi POST berjalan (dijaga !$RENDER).
require __DIR__.'/beranda.php';
require __DIR__.'/fasilitas.php';
require __DIR__.'/pengajuan.php';
require __DIR__.'/persetujuan.php';
require __DIR__.'/akun.php';
if($_SERVER['REQUEST_METHOD']==='POST'){$a=$_POST['aksi']??'';
 if($a=='keluar'){session_destroy();header('Location: index.php');exit;}
}
// Fase 2: render.
$RENDER=true;
$BOTTOM=false;
require __DIR__.'/layout.php';
if($p=='beranda')require __DIR__.'/beranda.php';
elseif($p=='fasilitas'||$p=='jadwal')require __DIR__.'/fasilitas.php';
elseif($p=='ajukan'||$p=='saya')require __DIR__.'/pengajuan.php';
elseif($p=='proses')require __DIR__.'/persetujuan.php';
elseif($p=='akun')require __DIR__.'/akun.php';
$BOTTOM=true;
require __DIR__.'/layout.php';
