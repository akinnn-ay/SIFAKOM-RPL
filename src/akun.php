<?php
// Modul   : Manajemen akun & perwakilan angkatan
// Pemilik : Anggota 1/Ketua (branch akun-auth)
// Halaman : ?p=akun
// Aksi    : rep, cabutrep, tambahuser, ubahuser, hapususer
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='rep'&&$r=='admin'){$t=row("select * from users where id=?",[$_POST['id']]);if($t&&$t['role']=='mahasiswa'){q("update users set role='mahasiswa' where role='perwakilan' and angkatan=?",[$t['angkatan']]);q("update users set role='perwakilan' where id=?",[$t['id']]);$msg='Perwakilan angkatan '.$t['angkatan'].' dialihkan (maks. satu per angkatan).';}}
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='cabutrep'&&$r=='admin'){$t=row("select * from users where id=?",[$_POST['id']??0]);if($t&&$t['role']=='perwakilan'){q("update users set role='mahasiswa' where id=?",[$t['id']]);$msg="Status perwakilan {$t['nama']} dicabut (kembali menjadi mahasiswa).";}}
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='tambahuser'&&$r=='admin'){$nama=trim($_POST['nama']??'');$un=trim($_POST['username']??'');$pw=$_POST['password']??'';$role=$_POST['role']??'';$ang=trim($_POST['angkatan']??'');
 $roles=['mahasiswa','perwakilan','pengelola','admin'];
 if($nama===''||$un===''||$pw==='')$msg='Nama, username, dan sandi wajib diisi.';
 elseif(strlen($pw)<6)$msg='Sandi minimal 6 karakter.';
 elseif(!preg_match('/^[A-Za-z0-9._-]{3,}$/',$un))$msg='Username minimal 3 karakter: huruf, angka, titik, garis bawah, atau strip.';
 elseif(!in_array($role,$roles,true))$msg='Peran tidak valid.';
 elseif(in_array($role,['mahasiswa','perwakilan'],true)&&$ang==='')$msg='Angkatan wajib diisi untuk mahasiswa atau perwakilan.';
 elseif(val("select count(*) from users where username=?",[$un]))$msg='Username sudah dipakai.';
 else{if($role==='perwakilan')q("update users set role='mahasiswa' where role='perwakilan' and angkatan=?",[$ang]);
  q("insert into users(nama,username,password_hash,role,angkatan) values(?,?,?,?,?)",[$nama,$un,password_hash($pw,PASSWORD_DEFAULT),$role,in_array($role,['mahasiswa','perwakilan'],true)?$ang:'']);$msg="Akun $un ditambahkan.";}}
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='ubahuser'&&$r=='admin'){$t=row("select * from users where id=?",[$_POST['id']??0]);$nama=trim($_POST['nama']??'');$ang=trim($_POST['angkatan']??'');
 $perlu=$t&&in_array($t['role'],['mahasiswa','perwakilan'],true);
 if(!$t)$msg='Akun tidak ditemukan.';
 elseif($nama==='')$msg='Nama wajib diisi.';
 elseif($perlu&&!preg_match('/^[0-9]{4}$/',$ang))$msg='Angkatan harus berupa 4 digit tahun, misalnya 2024.';
 elseif($perlu&&$t['role']=='perwakilan'&&val("select count(*) from users where role='perwakilan' and angkatan=? and id!=?",[$ang,$t['id']]))$msg="Angkatan $ang sudah memiliki perwakilan lain (maks. satu per angkatan).";
 else{q("update users set nama=?,angkatan=? where id=?",[$nama,$perlu?$ang:'',$t['id']]);$msg="Data akun {$t['username']} diperbarui.";}}
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='hapususer'&&$r=='admin'){$t=row("select * from users where id=?",[$_POST['id']??0]);
 if(!$t)$msg='Akun tidak ditemukan.';
 elseif($t['id']==$u['id'])$msg='Anda tidak dapat menghapus akun sendiri.';
 elseif($t['role']=='pengelola')$msg='Akun pengelola tidak dapat dihapus.';
 elseif($t['role']=='admin'&&val("select count(*) from users where role='admin'")<=1)$msg='Administrator terakhir tidak dapat dihapus.';
 elseif(val("select count(*) from peminjaman where cast(user_id as integer)=? and status in('menunggu','disetujui','dipinjam')",[$t['id']]))$msg="Akun {$t['username']} masih memiliki pengajuan yang berjalan (menunggu, disetujui, atau dipinjam), sehingga tidak dapat dihapus.";
 else{$db->exec('begin');
  q("update peminjaman set user_id=0 where cast(user_id as integer)=?",[(int)$t['id']]); // riwayat dipertahankan, pemohon tampil "(akun dihapus)"
  q("update riwayat set user_id=0 where cast(user_id as integer)=?",[(int)$t['id']]);
  q("delete from users where id=?",[$t['id']]);$db->exec('commit');$msg="Akun {$t['username']} dihapus. Riwayatnya tetap tersimpan.";}}
?>
<?php if($p=='akun'&&$RENDER):?><h1 class="h">Akun pengguna</h1>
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
<?php endif;?>
