<?php
require __DIR__.'/lib.php';$u=need();chk();$r=$u['role'];$p=$_GET['p']??'beranda';$msg='';$T=csrf();
$menu=['beranda'=>['Beranda',null],'fasilitas'=>['Fasilitas',['mahasiswa','perwakilan','pengelola']],'jadwal'=>['Jadwal rutin',['pengelola','mahasiswa','perwakilan']],
'ajukan'=>['Ajukan',['perwakilan']],'saya'=>['Pengajuan saya',['perwakilan']],'proses'=>['Proses',['pengelola']],'akun'=>['Akun',['admin']]];
if(isset($menu[$p])&&$menu[$p][1]&&!in_array($r,$menu[$p][1]))need($menu[$p][1]);
if($_SERVER['REQUEST_METHOD']==='POST'){$a=$_POST['aksi']??'';
 if($a=='keluar'){session_destroy();header('Location: index.php');exit;}
 if($a=='ajukan'&&$r=='perwakilan'){$items=[];
  foreach($_POST['f']??[] as $fid=>$on){$j=max(1,(int)($_POST['jml'][$fid]??1));$m=str_replace('T',' ',$_POST['mulai']);$s=str_replace('T',' ',$_POST['selesai']);
   if($e=bentrok($fid,$m,$s,$j)){$msg="Gagal: $e";break;}$items[]=[$fid,$m,$s,$j];}
  if(!$msg&&(!trim($_POST['kegiatan']??'')||!$items))$msg='Isi nama kegiatan dan pilih minimal satu fasilitas.';
  if(!$msg){$db->beginTransaction();q("insert into peminjaman(user_id,kegiatan,tgl) values(?,?,?)",[$u['id'],trim($_POST['kegiatan']),date('Y-m-d H:i')]);$pid=$db->lastInsertId();
   foreach($items as $i)q("insert into detail(peminjaman_id,fasilitas_id,mulai,selesai,jumlah) values(?,?,?,?,?)",[$pid,...$i]);logst($pid,$u['id'],'','menunggu','Pengajuan dibuat');$db->commit();header('Location: app.php?p=saya');exit;}}
 if($a=='putus'&&$r=='pengelola'){$d=row("select d.*,f.jenis from detail d join fasilitas f on f.id=d.fasilitas_id where d.id=?",[$_POST['id']]);
  if($d&&$d['status']=='menunggu'){$cat=trim($_POST['cat']??'');$baru=$_POST['hasil']=='setuju'?'disetujui':'ditolak';
   $db->exec('begin immediate'); // kunci tulis: cegah dua persetujuan bentrok bersamaan (NFR-04)
   $e=$baru=='disetujui'?bentrok($d['fasilitas_id'],$d['mulai'],$d['selesai'],$d['jumlah'],$d['id']):null;
   if($e){$db->exec('rollback');$msg="Persetujuan diblokir: $e Anda hanya dapat menolak dengan catatan.";}
   elseif($baru=='ditolak'&&!$cat){$db->exec('rollback');$msg='Penolakan wajib disertai catatan.';}
   else{q("update detail set status=?,catatan=? where id=?",[$baru,$cat,$d['id']]);logst($d['peminjaman_id'],$u['id'],'detail #'.$d['id'].' menunggu',"detail #{$d['id']} $baru",$cat);sinkron($d['peminjaman_id'],$u['id']);$db->exec('commit');$msg="Detail #{$d['id']} $baru.";}}}
 if($a=='serah'&&$r=='pengelola'){$d=row("select d.*,f.tersedia,f.jenis from detail d join fasilitas f on f.id=d.fasilitas_id where d.id=?",[$_POST['id']]);
  if(!$d||$d['jenis']!='Proyektor'||$d['status']!='disetujui')$msg='Data penyerahan tidak valid.';
  elseif($d['tersedia']<$d['jumlah'])$msg='Stok tersedia tidak cukup untuk diserahkan.';
  else{q("update detail set status='dipinjam' where id=?",[$d['id']]);q("update fasilitas set tersedia=tersedia-? where id=?",[$d['jumlah'],$d['fasilitas_id']]);sinkron($d['peminjaman_id'],$u['id']);$msg='Penyerahan dicatat.';}}
 if($a=='kembali'&&$r=='pengelola'){$d=row("select d.*,f.jenis from detail d join fasilitas f on f.id=d.fasilitas_id where d.id=?",[$_POST['id']]);
  if(!$d||$d['jenis']!='Proyektor'||$d['status']!='dipinjam')$msg='Data pengembalian tidak valid.';
  else{$k=$_POST['kondisi'];$c=trim($_POST['cat']??'');if($k!='baik'&&!$c)$msg='Kondisi tidak sesuai wajib diberi catatan.';else{
   q("insert into pengembalian(detail_id,waktu,kondisi,catatan) values(?,?,?,?)",[$d['id'],date('Y-m-d H:i'),$k,$c]);q("update detail set status='selesai' where id=?",[$d['id']]);q("update fasilitas set tersedia=tersedia+? where id=?",[$d['jumlah'],$d['fasilitas_id']]);sinkron($d['peminjaman_id'],$u['id']);$msg='Pengembalian dicatat, stok diperbarui.';}}}
 if($a=='fas'&&$r=='pengelola'){q("insert into fasilitas(nama,jenis,lokasi,kapasitas) values(?,'Ruangan',?,?)",[$_POST['nama'],$_POST['lokasi'],(int)$_POST['kap']]);$msg='Ruangan ditambahkan.';}
 if($a=='aktif'&&$r=='pengelola'){q("update fasilitas set aktif=1-aktif where id=? and jenis='Ruangan'",[$_POST['id']]);}
 if($a=='stok'&&$r=='pengelola'){$t=max(0,(int)$_POST['total']);$f=row("select * from fasilitas where id=? and jenis='Proyektor'",[$_POST['id']]);if($f){$dipinjam=$f['total']-$f['tersedia'];q("update fasilitas set total=?,tersedia=max(0,?-?),kondisi=? where id=?",[$t,$t,$dipinjam,$_POST['kondisi'],$f['id']]);$msg='Stok diperbarui.';}}
 if($a=='rutin'&&$r=='pengelola'){$ang=trim($_POST['angkatan']??'');if($_POST['mulai']>=$_POST['selesai'])$msg='Jam mulai harus lebih awal dari jam selesai.';elseif(!preg_match('/^[0-9]{4}$/',$ang))$msg='Angkatan harus berupa 4 digit tahun, misalnya 2024.';
  elseif($b=row("select ket,mulai,selesai from jadwal_rutin where fasilitas_id=? and hari=? and ?<selesai and ?>mulai",[$_POST['fid'],$_POST['hari'],$_POST['mulai'],$_POST['selesai']]))$msg="Bentrok dengan jadwal rutin: {$b['ket']} ({$b['mulai']}–{$b['selesai']}). Jadwal tidak disimpan.";
  else{q("insert into jadwal_rutin(fasilitas_id,hari,mulai,selesai,ket,angkatan) values(?,?,?,?,?,?)",[$_POST['fid'],$_POST['hari'],$_POST['mulai'],$_POST['selesai'],$_POST['ket'],$ang]);$msg='Jadwal rutin ditambahkan.';}}
 if($a=='hapusrutin'&&$r=='pengelola'){q("delete from jadwal_rutin where id=?",[$_POST['id']]);}
 if($a=='rep'&&$r=='admin'){$t=row("select * from users where id=?",[$_POST['id']]);if($t&&$t['role']=='mahasiswa'){q("update users set role='mahasiswa' where role='perwakilan' and angkatan=?",[$t['angkatan']]);q("update users set role='perwakilan' where id=?",[$t['id']]);$msg='Perwakilan angkatan '.$t['angkatan'].' dialihkan (maks. satu per angkatan).';}}
 if($a=='cabutrep'&&$r=='admin'){$t=row("select * from users where id=?",[$_POST['id']??0]);if($t&&$t['role']=='perwakilan'){q("update users set role='mahasiswa' where id=?",[$t['id']]);$msg="Status perwakilan {$t['nama']} dicabut (kembali menjadi mahasiswa).";}}
 if($a=='tambahuser'&&$r=='admin'){$nama=trim($_POST['nama']??'');$un=trim($_POST['username']??'');$pw=$_POST['password']??'';$role=$_POST['role']??'';$ang=trim($_POST['angkatan']??'');
  $roles=['mahasiswa','perwakilan','pengelola','admin'];
  if($nama===''||$un===''||$pw==='')$msg='Nama, username, dan sandi wajib diisi.';
  elseif(strlen($pw)<6)$msg='Sandi minimal 6 karakter.';
  elseif(!preg_match('/^[A-Za-z0-9._-]{3,}$/',$un))$msg='Username minimal 3 karakter: huruf, angka, titik, garis bawah, atau strip.';
  elseif(!in_array($role,$roles,true))$msg='Peran tidak valid.';
  elseif(in_array($role,['mahasiswa','perwakilan'],true)&&$ang==='')$msg='Angkatan wajib diisi untuk mahasiswa atau perwakilan.';
  elseif(val("select count(*) from users where username=?",[$un]))$msg='Username sudah dipakai.';
  else{if($role==='perwakilan')q("update users set role='mahasiswa' where role='perwakilan' and angkatan=?",[$ang]);
   q("insert into users(nama,username,password_hash,role,angkatan) values(?,?,?,?,?)",[$nama,$un,password_hash($pw,PASSWORD_DEFAULT),$role,in_array($role,['mahasiswa','perwakilan'],true)?$ang:'']);$msg="Akun $un ditambahkan.";}}
 if($a=='ubahuser'&&$r=='admin'){$t=row("select * from users where id=?",[$_POST['id']??0]);$nama=trim($_POST['nama']??'');$ang=trim($_POST['angkatan']??'');
  $perlu=$t&&in_array($t['role'],['mahasiswa','perwakilan'],true);
  if(!$t)$msg='Akun tidak ditemukan.';
  elseif($nama==='')$msg='Nama wajib diisi.';
  elseif($perlu&&!preg_match('/^[0-9]{4}$/',$ang))$msg='Angkatan harus berupa 4 digit tahun, misalnya 2024.';
  elseif($perlu&&$t['role']=='perwakilan'&&val("select count(*) from users where role='perwakilan' and angkatan=? and id!=?",[$ang,$t['id']]))$msg="Angkatan $ang sudah memiliki perwakilan lain (maks. satu per angkatan).";
  else{q("update users set nama=?,angkatan=? where id=?",[$nama,$perlu?$ang:'',$t['id']]);$msg="Data akun {$t['username']} diperbarui.";}}
 if($a=='hapususer'&&$r=='admin'){$t=row("select * from users where id=?",[$_POST['id']??0]);
  if(!$t)$msg='Akun tidak ditemukan.';
  elseif($t['id']==$u['id'])$msg='Anda tidak dapat menghapus akun sendiri.';
  elseif($t['role']=='pengelola')$msg='Akun pengelola tidak dapat dihapus.';
  elseif($t['role']=='admin'&&val("select count(*) from users where role='admin'")<=1)$msg='Administrator terakhir tidak dapat dihapus.';
  elseif(val("select count(*) from peminjaman where cast(user_id as integer)=? and status in('menunggu','disetujui','dipinjam')",[$t['id']]))$msg="Akun {$t['username']} masih memiliki pengajuan yang berjalan (menunggu, disetujui, atau dipinjam), sehingga tidak dapat dihapus.";
  else{$db->exec('begin');
   q("update peminjaman set user_id=0 where cast(user_id as integer)=?",[(int)$t['id']]); // riwayat dipertahankan, pemohon tampil "(akun dihapus)"
   q("update riwayat set user_id=0 where cast(user_id as integer)=?",[(int)$t['id']]);
   q("delete from users where id=?",[$t['id']]);$db->exec('commit');$msg="Akun {$t['username']} dihapus. Riwayatnya tetap tersimpan.";}}
 if($a=='hapusriwayat'&&$r=='pengelola'){$db->exec('begin');
  $ids="select id from peminjaman where status in('selesai','ditolak')";
  $n=val("select count(*) from peminjaman where status in('selesai','ditolak')");
  $db->exec("delete from pengembalian where detail_id in(select id from detail where peminjaman_id in($ids))");
  $db->exec("delete from riwayat where peminjaman_id in($ids)");
  $db->exec("delete from detail where peminjaman_id in($ids)");
  $db->exec("delete from peminjaman where status in('selesai','ditolak')");
  $db->exec('commit');$msg=$n?"Riwayat dihapus: $n pengajuan selesai/ditolak. Pengajuan yang masih berjalan tidak ikut dihapus.":'Tidak ada riwayat yang bisa dihapus.';}
}
$hari=[1=>'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
function badge($s){return '<span class="bd '.h($s).'">'.h($s).'</span>';}
function fm($f){return '<input type="hidden" name="t" value="'.csrf().'">';}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>SIFAKOM</title>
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
<?php if($p=='beranda'):?><h1 class="h">Halo, <?=h(explode(' ',$u['nama'])[0])?>.</h1><div class="grid">
 <?php foreach(rows("select jenis,count(*) n from fasilitas where aktif=1 group by jenis") as $x):?><div class="card"><small><?=h($x['jenis'])?> aktif</small><strong><?=h($x['n'])?></strong></div><?php endforeach;?>
 <div class="card dark"><small>Pengajuan menunggu</small><strong><?=h(val("select count(*) from peminjaman where status='menunggu'"))?></strong></div></div>
<?php elseif($p=='fasilitas'):?><h1 class="h">Fasilitas</h1><input id="cari" class="search" placeholder="Cari ruangan atau proyektor…"><div class="grid" id="daftar">
 <?php foreach(rows("select * from fasilitas order by jenis,nama") as $f):?><div class="card item"><?=badge($f['jenis'])?><h3><?=h($f['nama'])?></h3><p><?=h($f['lokasi'])?></p>
  <p><?=$f['jenis']=='Ruangan'?'Kapasitas '.h($f['kapasitas']):'Tersedia '.h($f['tersedia']).' dari '.h($f['total']).' · kondisi '.h($f['kondisi'])?></p><?=$f['aktif']?'':badge('nonaktif')?>
  <?php if($r=='pengelola'&&$f['jenis']=='Ruangan'):?><form method="post"><?=fm(0)?><input type="hidden" name="aksi" value="aktif"><input type="hidden" name="id" value="<?=$f['id']?>"><button class="btn ghost"><?=$f['aktif']?'Nonaktifkan':'Aktifkan'?></button></form><?php endif;?>
  <?php if($r=='pengelola'&&$f['jenis']=='Proyektor'):?><form method="post" class="row"><?=fm(0)?><input type="hidden" name="aksi" value="stok"><input type="hidden" name="id" value="<?=$f['id']?>"><input type="number" name="total" value="<?=$f['total']?>" min="0"><select name="kondisi"><?php foreach(['baik','rusak ringan','rusak'] as $k)echo '<option'.($k==$f['kondisi']?' selected':'').'>'.$k.'</option>';?></select><button class="btn">Simpan</button></form><?php endif;?></div><?php endforeach;?></div>
 <?php if($r=='pengelola'):?><form method="post" class="card row"><?=fm(0)?><input type="hidden" name="aksi" value="fas"><input name="nama" placeholder="Nama ruangan" required><input name="lokasi" placeholder="Lokasi" required><input type="number" name="kap" placeholder="Kapasitas" required><button class="btn">Tambah ruangan</button></form><?php endif;?>
<?php elseif($p=='jadwal'):?><h1 class="h">Jadwal rutin perkuliahan</h1><p class="sub2">Jadwal ini memblokir pemesanan pada hari dan jam yang sama.</p>
 <?php foreach(rows("select j.*,f.nama from jadwal_rutin j join fasilitas f on f.id=j.fasilitas_id order by hari,mulai") as $j):?><div class="card row"><b><?=h($hari[$j['hari']])?> <?=h($j['mulai'])?>–<?=h($j['selesai'])?></b><span><?=h($j['nama'])?> · <?=h($j['ket'])?><?=$j['angkatan']?' · angkatan '.h($j['angkatan']):''?></span>
 <?php if($r=='pengelola'):?><form method="post"><?=fm(0)?><input type="hidden" name="aksi" value="hapusrutin"><input type="hidden" name="id" value="<?=$j['id']?>"><button class="btn ghost">Hapus</button></form><?php endif;?></div><?php endforeach;?>
 <?php if($r=='pengelola'):?><form method="post" class="card row"><?=fm(0)?><input type="hidden" name="aksi" value="rutin"><select name="fid"><?php foreach(rows("select id,nama from fasilitas where jenis='Ruangan'") as $f)echo '<option value="'.$f['id'].'">'.h($f['nama']).'</option>';?></select>
  <select name="hari"><?php foreach($hari as $i=>$n)echo "<option value=$i>$n</option>";?></select><input type="time" name="mulai" required><input type="time" name="selesai" required><input name="ket" placeholder="Mata kuliah" required><input name="angkatan" placeholder="Angkatan, mis. 2024" required pattern="[0-9]{4}" title="4 digit tahun, mis. 2024"><button class="btn">Tambah jadwal</button></form><?php endif;?>
<?php elseif($p=='ajukan'):?><h1 class="h">Ajukan peminjaman</h1><form method="post" class="card" id="form"><?=fm(0)?><input type="hidden" name="aksi" value="ajukan">
 <label>Nama kegiatan<input name="kegiatan" required></label><div class="row"><label>Mulai<input type="datetime-local" name="mulai" id="mulai" required></label><label>Selesai<input type="datetime-local" name="selesai" id="selesai" required></label></div>
 <div class="grid"><?php foreach(rows("select * from fasilitas where aktif=1 order by jenis,nama") as $f):?><label class="pick" data-id="<?=$f['id']?>"><input type="checkbox" name="f[<?=$f['id']?>]"><b><?=h($f['nama'])?></b><small class="st">Isi waktu untuk cek ketersediaan</small>
  <?php if($f['jenis']=='Proyektor'):?><input type="number" name="jml[<?=$f['id']?>]" value="1" min="1" max="<?=$f['total']?>"><?php endif;?></label><?php endforeach;?></div><button class="btn">Kirim pengajuan</button></form><script src="assets/app.js"></script>
<?php elseif($p=='saya'):?><h1 class="h">Pengajuan saya</h1>
 <?php foreach(rows("select * from peminjaman where user_id=? order by id desc",[$u['id']]) as $b):?><div class="card"><div class="row"><h3><?=h($b['kegiatan'])?></h3><?=badge($b['status'])?></div>
 <?php foreach(rows("select d.*,f.nama from detail d join fasilitas f on f.id=d.fasilitas_id where peminjaman_id=?",[$b['id']]) as $d):?><p><?=h($d['nama'])?> ×<?=h($d['jumlah'])?> · <?=h($d['mulai'])?> → <?=h($d['selesai'])?> <?=badge($d['status'])?> <?=h($d['catatan'])?></p><?php endforeach;?>
 <details><summary>Riwayat status</summary><?php foreach(rows("select r.*,coalesce(u.nama,'(akun dihapus)') nama from riwayat r left join users u on u.id=r.user_id where peminjaman_id=? order by r.id",[$b['id']]) as $x):?><p class="log"><?=h($x['waktu'])?> · <?=h($x['lama'])?> → <?=h($x['baru'])?> oleh <?=h($x['nama'])?> <?=h($x['catatan'])?></p><?php endforeach;?></details></div>
 <?php endforeach;?><?php if(!val("select count(*) from peminjaman where user_id=?",[$u['id']])):?><p class="card">Belum ada pengajuan. <a href="?p=ajukan">Buat pengajuan pertama</a>.</p><?php endif;?>
<?php elseif($p=='proses'):?><h1 class="h">Proses pengajuan</h1>
 <?php $nr=val("select count(*) from peminjaman where status in('selesai','ditolak')");?><form method="post" class="card row" onsubmit="return confirm('Hapus semua riwayat (<?=$nr?> pengajuan selesai/ditolak)? Tindakan ini tidak dapat dibatalkan.')"><?=fm(0)?><input type="hidden" name="aksi" value="hapusriwayat"><span><b>Riwayat pengajuan</b> · <?=$nr?> pengajuan selesai/ditolak</span><button class="btn ghost"<?=$nr?'':' disabled'?>>Hapus riwayat semua</button></form>
 <?php foreach(rows("select d.*,f.nama,f.jenis,p.kegiatan,coalesce(u.nama,'(akun dihapus)') pemohon from detail d join fasilitas f on f.id=d.fasilitas_id join peminjaman p on p.id=d.peminjaman_id left join users u on u.id=p.user_id where d.status in('menunggu','disetujui','dipinjam') order by d.status='menunggu' desc,d.id") as $d):?>
 <div class="card"><div class="row"><h3><?=h($d['kegiatan'])?> <small>oleh <?=h($d['pemohon'])?></small></h3><span><?=badge($d['jenis'])?> <?=badge($d['status'])?></span></div><p><?=h($d['nama'])?> ×<?=h($d['jumlah'])?> · <?=h($d['mulai'])?> → <?=h($d['selesai'])?></p>
 <form method="post" class="row"><?=fm(0)?><input type="hidden" name="id" value="<?=$d['id']?>">
 <?php if($d['status']=='menunggu'):?><input name="cat" placeholder="Catatan (wajib bila menolak)"><button class="btn" name="aksi" value="putus" onclick="this.form.hasil.value='setuju'">Setujui</button><button class="btn ghost" name="aksi" value="putus" onclick="this.form.hasil.value='tolak'">Tolak</button><input type="hidden" name="hasil">
 <?php elseif($d['status']=='disetujui'&&$d['jenis']=='Proyektor'):?><button class="btn" name="aksi" value="serah">Catat penyerahan</button>
 <?php elseif($d['status']=='dipinjam'&&$d['jenis']=='Proyektor'):?><select name="kondisi"><option>baik</option><option>rusak ringan</option><option>rusak</option></select><input name="cat" placeholder="Catatan kondisi"><button class="btn" name="aksi" value="kembali">Catat pengembalian</button><?php endif;?></form></div>
 <?php endforeach;?>
<?php elseif($p=='akun'):?><h1 class="h">Akun pengguna</h1>
 <?php foreach(rows("select * from users order by id") as $x):?><div class="card row"><b><?=h($x['nama'])?></b><span><?=badge($x['role'])?> <?=$x['angkatan']?'angkatan '.h($x['angkatan']):''?></span>
 <?php if($x['role']=='mahasiswa'):?><form method="post"><?=fm(0)?><input type="hidden" name="aksi" value="rep"><input type="hidden" name="id" value="<?=$x['id']?>"><button class="btn ghost">Jadikan perwakilan</button></form><?php endif;?>
 <?php if($x['role']=='perwakilan'):?><form method="post" onsubmit="return confirm('Cabut status perwakilan <?=h($x['nama'])?>?')"><?=fm(0)?><input type="hidden" name="aksi" value="cabutrep"><input type="hidden" name="id" value="<?=$x['id']?>"><button class="btn ghost">Cabut perwakilan</button></form><?php endif;?>
 <?php if($x['id']!=$u['id']&&$x['role']!='pengelola'):?><form method="post" onsubmit="return confirm('Hapus akun <?=h($x['username'])?>? Tindakan ini tidak dapat dibatalkan.')"><?=fm(0)?><input type="hidden" name="aksi" value="hapususer"><input type="hidden" name="id" value="<?=$x['id']?>"><button class="btn ghost">Hapus</button></form><?php endif;?>
 <details style="width:100%"><summary style="cursor:pointer;font-weight:600">Ubah data</summary>
  <form method="post" class="row" style="margin-top:10px"><?=fm(0)?><input type="hidden" name="aksi" value="ubahuser"><input type="hidden" name="id" value="<?=$x['id']?>">
   <label>Nama<input name="nama" value="<?=h($x['nama'])?>" required></label>
   <?php if(in_array($x['role'],['mahasiswa','perwakilan'],true)):?><label>Angkatan<input name="angkatan" value="<?=h($x['angkatan'])?>" required pattern="[0-9]{4}" title="4 digit tahun, mis. 2024"></label><?php endif;?>
   <button class="btn">Simpan</button></form></details></div><?php endforeach;?>
 <form method="post" class="card">
  <h3>Tambah akun</h3>
  <?=fm(0)?><input type="hidden" name="aksi" value="tambahuser">
  <div class="row">
   <label>Nama<input name="nama" required></label>
   <label>Username<input name="username" required minlength="3" pattern="[A-Za-z0-9._-]+" title="Huruf, angka, titik, garis bawah, atau strip"></label>
   <label>Sandi<input type="password" name="password" required minlength="6" autocomplete="new-password"></label>
  </div>
  <div class="row">
   <label>Peran<select name="role" required>
    <option value="mahasiswa">Mahasiswa</option>
    <option value="perwakilan">Perwakilan Angkatan</option>
    <option value="pengelola">Pengelola</option>
    <option value="admin">Administrator</option>
   </select></label>
   <label>Angkatan<input name="angkatan" placeholder="mis. 2024"></label>
   <button class="btn">Tambah akun</button>
  </div>
  <p><small>Angkatan wajib untuk mahasiswa dan perwakilan. Sandi minimal 6 karakter.</small></p>
 </form>
<?php endif;?></main><script src="assets/app.js"></script></body></html>
