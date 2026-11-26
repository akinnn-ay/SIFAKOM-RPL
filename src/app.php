<?php
require __DIR__.'/lib.php';$u=need();chk();$r=$u['role'];$p=$_GET['p']??'beranda';$msg='';$T=csrf();
$menu=['beranda'=>['Beranda',null],'fasilitas'=>['Fasilitas',['mahasiswa','perwakilan','pengelola_fasilitas','pengelola_inventaris']],'jadwal'=>['Jadwal rutin',['pengelola_fasilitas','mahasiswa','perwakilan','pengelola_inventaris']],
'ajukan'=>['Ajukan',['mahasiswa','perwakilan']],'saya'=>['Pengajuan saya',['mahasiswa','perwakilan']],'proses'=>['Proses',['pengelola_fasilitas','pengelola_inventaris']],'akun'=>['Akun',['admin']]];
$jenisKu=$r=='pengelola_fasilitas'?'Ruangan':($r=='pengelola_inventaris'?'Proyektor':'');
if(isset($menu[$p])&&$menu[$p][1]&&!in_array($r,$menu[$p][1]))need([]);
if($_SERVER['REQUEST_METHOD']==='POST'){$a=$_POST['aksi']??'';
 if($a=='keluar'){session_destroy();header('Location: index.php');exit;}
 if($a=='ajukan'&&in_array($r,['mahasiswa','perwakilan'])){$items=[];
  foreach($_POST['f']??[] as $fid=>$on){$j=max(1,(int)($_POST['jml'][$fid]??1));$m=str_replace('T',' ',$_POST['mulai']);$s=str_replace('T',' ',$_POST['selesai']);
   if($e=bentrok($fid,$m,$s,$j)){$msg="Gagal: $e";break;}$items[]=[$fid,$m,$s,$j];}
  if(!$msg&&(!trim($_POST['kegiatan']??'')||!$items))$msg='Isi nama kegiatan dan pilih minimal satu fasilitas.';
  if(!$msg){$db->beginTransaction();q("insert into peminjaman(user_id,kegiatan,tgl) values(?,?,?)",[$u['id'],trim($_POST['kegiatan']),date('Y-m-d H:i')]);$pid=$db->lastInsertId();
   foreach($items as $i)q("insert into detail(peminjaman_id,fasilitas_id,mulai,selesai,jumlah) values(?,?,?,?,?)",[$pid,...$i]);logst($pid,$u['id'],'','menunggu','Pengajuan dibuat');$db->commit();header('Location: app.php?p=saya');exit;}}
 if($a=='putus'&&$jenisKu){$d=row("select d.*,f.jenis from detail d join fasilitas f on f.id=d.fasilitas_id where d.id=?",[$_POST['id']]);
  if($d&&$d['jenis']==$jenisKu&&$d['status']=='menunggu'){$cat=trim($_POST['cat']??'');$baru=$_POST['hasil']=='setuju'?'disetujui':'ditolak';
   $db->exec('begin immediate'); // kunci tulis: cegah dua persetujuan bentrok bersamaan (NFR-04)
   $e=$baru=='disetujui'?bentrok($d['fasilitas_id'],$d['mulai'],$d['selesai'],$d['jumlah'],$d['id']):null;
   if($e){$db->exec('rollback');$msg="Persetujuan diblokir: $e Anda hanya dapat menolak dengan catatan.";}
   elseif($baru=='ditolak'&&!$cat){$db->exec('rollback');$msg='Penolakan wajib disertai catatan.';}
   else{q("update detail set status=?,catatan=? where id=?",[$baru,$cat,$d['id']]);logst($d['peminjaman_id'],$u['id'],'detail #'.$d['id'].' menunggu',"detail #{$d['id']} $baru",$cat);sinkron($d['peminjaman_id'],$u['id']);$db->exec('commit');$msg="Detail #{$d['id']} $baru.";}}}
 if($a=='serah'&&$r=='pengelola_inventaris'){$d=row("select d.*,f.tersedia from detail d join fasilitas f on f.id=d.fasilitas_id where d.id=?",[$_POST['id']]);
  if($d&&$d['status']=='disetujui'&&$d['tersedia']>=$d['jumlah']){q("update detail set status='dipinjam' where id=?",[$d['id']]);q("update fasilitas set tersedia=tersedia-? where id=?",[$d['jumlah'],$d['fasilitas_id']]);sinkron($d['peminjaman_id'],$u['id']);$msg='Penyerahan dicatat.';}else $msg='Stok tersedia tidak cukup untuk diserahkan.';}
 if($a=='kembali'&&$r=='pengelola_inventaris'){$d=row("select * from detail where id=?",[$_POST['id']]);
  if($d&&$d['status']=='dipinjam'){$k=$_POST['kondisi'];$c=trim($_POST['cat']??'');if($k!='baik'&&!$c)$msg='Kondisi tidak sesuai wajib diberi catatan.';else{
   q("insert into pengembalian(detail_id,waktu,kondisi,catatan) values(?,?,?,?)",[$d['id'],date('Y-m-d H:i'),$k,$c]);q("update detail set status='selesai' where id=?",[$d['id']]);q("update fasilitas set tersedia=tersedia+? where id=?",[$d['jumlah'],$d['fasilitas_id']]);sinkron($d['peminjaman_id'],$u['id']);$msg='Pengembalian dicatat, stok diperbarui.';}}}
 if($a=='fas'&&$r=='pengelola_fasilitas'){q("insert into fasilitas(nama,jenis,lokasi,kapasitas) values(?,'Ruangan',?,?)",[$_POST['nama'],$_POST['lokasi'],(int)$_POST['kap']]);$msg='Ruangan ditambahkan.';}
 if($a=='aktif'&&$r=='pengelola_fasilitas'){q("update fasilitas set aktif=1-aktif where id=? and jenis='Ruangan'",[$_POST['id']]);}
 if($a=='stok'&&$r=='pengelola_inventaris'){$t=max(0,(int)$_POST['total']);$f=row("select * from fasilitas where id=? and jenis='Proyektor'",[$_POST['id']]);if($f){$dipinjam=$f['total']-$f['tersedia'];q("update fasilitas set total=?,tersedia=max(0,?-?),kondisi=? where id=?",[$t,$t,$dipinjam,$_POST['kondisi'],$f['id']]);$msg='Stok diperbarui.';}}
 if($a=='rutin'&&$r=='pengelola_fasilitas'){if($_POST['mulai']>=$_POST['selesai'])$msg='Jam mulai harus lebih awal dari jam selesai.';else{q("insert into jadwal_rutin(fasilitas_id,hari,mulai,selesai,ket) values(?,?,?,?,?)",[$_POST['fid'],$_POST['hari'],$_POST['mulai'],$_POST['selesai'],$_POST['ket']]);$msg='Jadwal rutin ditambahkan.';}}
 if($a=='hapusrutin'&&$r=='pengelola_fasilitas'){q("delete from jadwal_rutin where id=?",[$_POST['id']]);}
 if($a=='rep'&&$r=='admin'){$t=row("select * from users where id=?",[$_POST['id']]);if($t&&$t['role']=='mahasiswa'){q("update users set role='mahasiswa' where role='perwakilan' and angkatan=?",[$t['angkatan']]);q("update users set role='perwakilan' where id=?",[$t['id']]);$msg='Perwakilan angkatan '.$t['angkatan'].' dialihkan (maks. satu per angkatan).';}}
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
  <?php if($r=='pengelola_fasilitas'&&$f['jenis']=='Ruangan'):?><form method="post"><?=fm(0)?><input type="hidden" name="aksi" value="aktif"><input type="hidden" name="id" value="<?=$f['id']?>"><button class="btn ghost"><?=$f['aktif']?'Nonaktifkan':'Aktifkan'?></button></form><?php endif;?>
  <?php if($r=='pengelola_inventaris'&&$f['jenis']=='Proyektor'):?><form method="post" class="row"><?=fm(0)?><input type="hidden" name="aksi" value="stok"><input type="hidden" name="id" value="<?=$f['id']?>"><input type="number" name="total" value="<?=$f['total']?>" min="0"><select name="kondisi"><?php foreach(['baik','rusak ringan','rusak'] as $k)echo '<option'.($k==$f['kondisi']?' selected':'').'>'.$k.'</option>';?></select><button class="btn">Simpan</button></form><?php endif;?></div><?php endforeach;?></div>
 <?php if($r=='pengelola_fasilitas'):?><form method="post" class="card row"><?=fm(0)?><input type="hidden" name="aksi" value="fas"><input name="nama" placeholder="Nama ruangan" required><input name="lokasi" placeholder="Lokasi" required><input type="number" name="kap" placeholder="Kapasitas" required><button class="btn">Tambah ruangan</button></form><?php endif;?>
<?php elseif($p=='jadwal'):?><h1 class="h">Jadwal rutin perkuliahan</h1><p class="sub2">Jadwal ini memblokir pemesanan pada hari dan jam yang sama.</p>
 <?php foreach(rows("select j.*,f.nama from jadwal_rutin j join fasilitas f on f.id=j.fasilitas_id order by hari,mulai") as $j):?><div class="card row"><b><?=h($hari[$j['hari']])?> <?=h($j['mulai'])?>–<?=h($j['selesai'])?></b><span><?=h($j['nama'])?> · <?=h($j['ket'])?></span>
 <?php if($r=='pengelola_fasilitas'):?><form method="post"><?=fm(0)?><input type="hidden" name="aksi" value="hapusrutin"><input type="hidden" name="id" value="<?=$j['id']?>"><button class="btn ghost">Hapus</button></form><?php endif;?></div><?php endforeach;?>
 <?php if($r=='pengelola_fasilitas'):?><form method="post" class="card row"><?=fm(0)?><input type="hidden" name="aksi" value="rutin"><select name="fid"><?php foreach(rows("select id,nama from fasilitas where jenis='Ruangan'") as $f)echo '<option value="'.$f['id'].'">'.h($f['nama']).'</option>';?></select>
  <select name="hari"><?php foreach($hari as $i=>$n)echo "<option value=$i>$n</option>";?></select><input type="time" name="mulai" required><input type="time" name="selesai" required><input name="ket" placeholder="Mata kuliah" required><button class="btn">Tambah jadwal</button></form><?php endif;?>
<?php elseif($p=='ajukan'):?><h1 class="h">Ajukan peminjaman</h1><form method="post" class="card" id="form"><?=fm(0)?><input type="hidden" name="aksi" value="ajukan">
 <label>Nama kegiatan<input name="kegiatan" required></label><div class="row"><label>Mulai<input type="datetime-local" name="mulai" id="mulai" required></label><label>Selesai<input type="datetime-local" name="selesai" id="selesai" required></label></div>
 <div class="grid"><?php foreach(rows("select * from fasilitas where aktif=1 order by jenis,nama") as $f):?><label class="pick" data-id="<?=$f['id']?>"><input type="checkbox" name="f[<?=$f['id']?>]"><b><?=h($f['nama'])?></b><small class="st">Isi waktu untuk cek ketersediaan</small>
  <?php if($f['jenis']=='Proyektor'):?><input type="number" name="jml[<?=$f['id']?>]" value="1" min="1" max="<?=$f['total']?>"><?php endif;?></label><?php endforeach;?></div><button class="btn">Kirim pengajuan</button></form><script src="assets/app.js"></script>
<?php elseif($p=='saya'):?><h1 class="h">Pengajuan saya</h1>
 <?php foreach(rows("select * from peminjaman where user_id=? order by id desc",[$u['id']]) as $b):?><div class="card"><div class="row"><h3><?=h($b['kegiatan'])?></h3><?=badge($b['status'])?></div>
 <?php foreach(rows("select d.*,f.nama from detail d join fasilitas f on f.id=d.fasilitas_id where peminjaman_id=?",[$b['id']]) as $d):?><p><?=h($d['nama'])?> ×<?=h($d['jumlah'])?> · <?=h($d['mulai'])?> → <?=h($d['selesai'])?> <?=badge($d['status'])?> <?=h($d['catatan'])?></p><?php endforeach;?>
 <details><summary>Riwayat status</summary><?php foreach(rows("select r.*,u.nama from riwayat r join users u on u.id=r.user_id where peminjaman_id=? order by r.id",[$b['id']]) as $x):?><p class="log"><?=h($x['waktu'])?> · <?=h($x['lama'])?> → <?=h($x['baru'])?> oleh <?=h($x['nama'])?> <?=h($x['catatan'])?></p><?php endforeach;?></details></div>
 <?php endforeach;?><?php if(!val("select count(*) from peminjaman where user_id=?",[$u['id']])):?><p class="card">Belum ada pengajuan. <a href="?p=ajukan">Buat pengajuan pertama</a>.</p><?php endif;?>
<?php elseif($p=='proses'):?><h1 class="h">Proses pengajuan (<?=h(strtolower($jenisKu))?>)</h1>
 <?php foreach(rows("select d.*,f.nama,p.kegiatan,u.nama pemohon from detail d join fasilitas f on f.id=d.fasilitas_id join peminjaman p on p.id=d.peminjaman_id join users u on u.id=p.user_id where f.jenis=? and d.status in('menunggu','disetujui','dipinjam') order by d.status='menunggu' desc,d.id",[$jenisKu]) as $d):?>
 <div class="card"><div class="row"><h3><?=h($d['kegiatan'])?> <small>oleh <?=h($d['pemohon'])?></small></h3><?=badge($d['status'])?></div><p><?=h($d['nama'])?> ×<?=h($d['jumlah'])?> · <?=h($d['mulai'])?> → <?=h($d['selesai'])?></p>
 <form method="post" class="row"><?=fm(0)?><input type="hidden" name="id" value="<?=$d['id']?>">
 <?php if($d['status']=='menunggu'):?><input name="cat" placeholder="Catatan (wajib bila menolak)"><button class="btn" name="aksi" value="putus" onclick="this.form.hasil.value='setuju'">Setujui</button><button class="btn ghost" name="aksi" value="putus" onclick="this.form.hasil.value='tolak'">Tolak</button><input type="hidden" name="hasil">
 <?php elseif($d['status']=='disetujui'&&$r=='pengelola_inventaris'):?><button class="btn" name="aksi" value="serah">Catat penyerahan</button>
 <?php elseif($d['status']=='dipinjam'&&$r=='pengelola_inventaris'):?><select name="kondisi"><option>baik</option><option>rusak ringan</option><option>rusak</option></select><input name="cat" placeholder="Catatan kondisi"><button class="btn" name="aksi" value="kembali">Catat pengembalian</button><?php endif;?></form></div>
 <?php endforeach;?>
<?php elseif($p=='akun'):?><h1 class="h">Akun pengguna</h1>
 <?php foreach(rows("select * from users order by id") as $x):?><div class="card row"><b><?=h($x['nama'])?></b><span><?=h($x['username'])?> · <?=badge($x['role'])?> <?=$x['angkatan']?'angkatan '.h($x['angkatan']):''?></span>
 <?php if($x['role']=='mahasiswa'):?><form method="post"><?=fm(0)?><input type="hidden" name="aksi" value="rep"><input type="hidden" name="id" value="<?=$x['id']?>"><button class="btn ghost">Jadikan perwakilan</button></form><?php endif;?></div><?php endforeach;?>
<?php endif;?></main><script src="assets/app.js"></script></body></html>
