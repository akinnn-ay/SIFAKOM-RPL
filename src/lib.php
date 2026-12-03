<?php
session_start();
$db=new PDO('sqlite:'.__DIR__.'/../database/data.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES);}
function q($s,$a=[]){global $db;$t=$db->prepare($s);$t->execute($a);return $t;}
function rows($s,$a=[]){return q($s,$a)->fetchAll();}
function row($s,$a=[]){return q($s,$a)->fetch();}
function val($s,$a=[]){return q($s,$a)->fetchColumn();}
if(!val("select name from sqlite_master where name='users'")){
 $db->exec("create table users(id integer primary key,nama,username unique,password_hash,role,angkatan);
 create table fasilitas(id integer primary key,nama,jenis,lokasi,kapasitas,total,tersedia,kondisi default 'baik',aktif default 1);
 create table jadwal_rutin(id integer primary key,fasilitas_id,hari,mulai,selesai,ket,angkatan);
 create table peminjaman(id integer primary key,user_id,kegiatan,tgl,status default 'menunggu');
 create table detail(id integer primary key,peminjaman_id,fasilitas_id,mulai,selesai,jumlah default 1,status default 'menunggu',catatan);
 create table pengembalian(id integer primary key,detail_id,waktu,kondisi,catatan);
 create table riwayat(id integer primary key,peminjaman_id,user_id,lama,baru,waktu,catatan);");
 $p=password_hash('sifakom123',PASSWORD_DEFAULT);
 foreach([['Pengelola Fasilitas','fasilitas','pengelola',''],['Admin SIFAKOM','admin','admin',''],['Ainul Yakin','ay_002','perwakilan','2025'],['Maya Ulfa Zakiyah','muz_012','mahasiswa','2025']] as $u)
  q("insert into users(nama,username,password_hash,role,angkatan) values(?,?,?,?,?)",[$u[0],$u[1],$p,$u[2],$u[3]]);
 q("insert into fasilitas(nama,jenis,lokasi,kapasitas) values('Ruang Kuliah 1','Ruangan','Gedung FMIPA Lt.1',40),('Ruang Kuliah 2','Ruangan','Gedung FMIPA Lt.1',40),('Ruang Seminar','Ruangan','Gedung FMIPA Lt.2',80)");
 q("insert into fasilitas(nama,jenis,lokasi,total,tersedia) values('Proyektor Epson','Proyektor','Ruang Inventaris',4,4)");
 q("insert into jadwal_rutin(fasilitas_id,hari,mulai,selesai,ket,angkatan) values(1,1,'08:00','10:30','Algoritma & Pemrograman','2023'),(2,3,'13:00','15:30','Basis Data','2023')");
}
if(!in_array('angkatan',array_column(rows("pragma table_info(jadwal_rutin)"),'name')))$db->exec("alter table jadwal_rutin add column angkatan"); // migrasi untuk database lama
function me(){return isset($_SESSION['u'])?row("select * from users where id=?",[$_SESSION['u']]):null;}
function need($roles=null){$u=me();if(!$u){header('Location: index.php');exit;}if($roles&&!in_array($u['role'],$roles)){http_response_code(403);exit('Akses ditolak untuk peran Anda.');}return $u;}
function csrf(){return $_SESSION['t']??=bin2hex(random_bytes(16));}
function chk(){if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals(csrf(),$_POST['t']??'')){http_response_code(400);exit('Token tidak valid.');}}
function overlap($a1,$a2,$b1,$b2){return $a1<$b2&&$a2>$b1;} // aturan bentrok PRD 8.1
function bentrok($fid,$mulai,$selesai,$jml,$except=0){
 $f=row("select * from fasilitas where id=?",[$fid]);if(!$f||!$f['aktif'])return 'Fasilitas tidak tersedia.';
 if(!$mulai||!$selesai||$mulai>=$selesai)return 'Waktu mulai harus lebih awal dari waktu selesai.';
 for($d=strtotime(substr($mulai,0,10));$d<=strtotime(substr($selesai,0,10));$d+=86400){
  foreach(rows("select * from jadwal_rutin where fasilitas_id=? and hari=?",[$fid,date('N',$d)]) as $j)
   if(overlap($mulai,$selesai,date('Y-m-d',$d).' '.$j['mulai'],date('Y-m-d',$d).' '.$j['selesai']))return "Bentrok dengan jadwal kuliah rutin: {$j['ket']} ({$j['mulai']}–{$j['selesai']}).";}
 $o=rows("select jumlah from detail where fasilitas_id=? and id!=? and status in('disetujui','dipinjam') and ?<selesai and ?>mulai",[$fid,$except,$mulai,$selesai]);
 if($f['jenis']=='Ruangan')return $o?'Ruangan sudah dipesan pada rentang waktu tersebut.':null;
 $pakai=array_sum(array_column($o,'jumlah'));
 return $pakai+$jml>$f['total']?'Stok proyektor kurang: tersisa '.max(0,$f['total']-$pakai).' unit pada waktu itu.':null;}
function logst($pid,$uid,$lama,$baru,$cat=''){q("insert into riwayat(peminjaman_id,user_id,lama,baru,waktu,catatan) values(?,?,?,?,?,?)",[$pid,$uid,$lama,$baru,date('Y-m-d H:i'),$cat]);}
function sinkron($pid,$uid){ // status umum diturunkan dari status detail
 $s=array_column(rows("select status from detail where peminjaman_id=?",[$pid]),'status');
 $n=in_array('menunggu',$s)?'menunggu':(in_array('dipinjam',$s)?'dipinjam':(in_array('disetujui',$s)?'disetujui':(in_array('selesai',$s)?'selesai':'ditolak')));
 $lama=val("select status from peminjaman where id=?",[$pid]);
 if($lama!=$n){q("update peminjaman set status=? where id=?",[$n,$pid]);logst($pid,$uid,$lama,$n);}}
