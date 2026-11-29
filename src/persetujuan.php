<?php
// Modul   : Persetujuan, penyerahan, pengembalian, pembersihan riwayat
// Pemilik : Anggota 4 (branch persetujuan-proyektor)
// Halaman : ?p=proses
// Aksi    : putus, serah, kembali, hapusriwayat
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='putus'&&$r=='pengelola'){$d=row("select d.*,f.jenis from detail d join fasilitas f on f.id=d.fasilitas_id where d.id=?",[$_POST['id']]);
 if($d&&$d['status']=='menunggu'){$cat=trim($_POST['cat']??'');$baru=$_POST['hasil']=='setuju'?'disetujui':'ditolak';
  $db->exec('begin immediate'); // kunci tulis: cegah dua persetujuan bentrok bersamaan (NFR-04)
  $e=$baru=='disetujui'?bentrok($d['fasilitas_id'],$d['mulai'],$d['selesai'],$d['jumlah'],$d['id']):null;
  if($e){$db->exec('rollback');$msg="Persetujuan diblokir: $e Anda hanya dapat menolak dengan catatan.";}
  elseif($baru=='ditolak'&&!$cat){$db->exec('rollback');$msg='Penolakan wajib disertai catatan.';}
  else{q("update detail set status=?,catatan=? where id=?",[$baru,$cat,$d['id']]);logst($d['peminjaman_id'],$u['id'],'detail #'.$d['id'].' menunggu',"detail #{$d['id']} $baru",$cat);sinkron($d['peminjaman_id'],$u['id']);$db->exec('commit');$msg="Detail #{$d['id']} $baru.";}}}
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='serah'&&$r=='pengelola'){$d=row("select d.*,f.tersedia,f.jenis from detail d join fasilitas f on f.id=d.fasilitas_id where d.id=?",[$_POST['id']]);
 if(!$d||$d['jenis']!='Proyektor'||$d['status']!='disetujui')$msg='Data penyerahan tidak valid.';
 elseif($d['tersedia']<$d['jumlah'])$msg='Stok tersedia tidak cukup untuk diserahkan.';
 else{q("update detail set status='dipinjam' where id=?",[$d['id']]);q("update fasilitas set tersedia=tersedia-? where id=?",[$d['jumlah'],$d['fasilitas_id']]);sinkron($d['peminjaman_id'],$u['id']);$msg='Penyerahan dicatat.';}}
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='kembali'&&$r=='pengelola'){$d=row("select d.*,f.jenis from detail d join fasilitas f on f.id=d.fasilitas_id where d.id=?",[$_POST['id']]);
 if(!$d||$d['jenis']!='Proyektor'||$d['status']!='dipinjam')$msg='Data pengembalian tidak valid.';
 else{$k=$_POST['kondisi'];$c=trim($_POST['cat']??'');if($k!='baik'&&!$c)$msg='Kondisi tidak sesuai wajib diberi catatan.';else{
  q("insert into pengembalian(detail_id,waktu,kondisi,catatan) values(?,?,?,?)",[$d['id'],date('Y-m-d H:i'),$k,$c]);q("update detail set status='selesai' where id=?",[$d['id']]);q("update fasilitas set tersedia=tersedia+? where id=?",[$d['jumlah'],$d['fasilitas_id']]);sinkron($d['peminjaman_id'],$u['id']);$msg='Pengembalian dicatat, stok diperbarui.';}}}
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='hapusriwayat'&&$r=='pengelola'){$db->exec('begin');
 $ids="select id from peminjaman where status in('selesai','ditolak')";
 $n=val("select count(*) from peminjaman where status in('selesai','ditolak')");
 $db->exec("delete from pengembalian where detail_id in(select id from detail where peminjaman_id in($ids))");
 $db->exec("delete from riwayat where peminjaman_id in($ids)");
 $db->exec("delete from detail where peminjaman_id in($ids)");
 $db->exec("delete from peminjaman where status in('selesai','ditolak')");
 $db->exec('commit');$msg=$n?"Riwayat dihapus: $n pengajuan selesai/ditolak. Pengajuan yang masih berjalan tidak ikut dihapus.":'Tidak ada riwayat yang bisa dihapus.';}
?>
<?php if($p=='proses'&&$RENDER):?><h1 class="h">Proses pengajuan</h1>
 <?php $nr=val("select count(*) from peminjaman where status in('selesai','ditolak')");?><form method="post" class="card row" onsubmit="return confirm('Hapus semua riwayat (<?=$nr?> pengajuan selesai/ditolak)? Tindakan ini tidak dapat dibatalkan.')"><?=fm(0)?><input type="hidden" name="aksi" value="hapusriwayat"><span><b>Riwayat pengajuan</b> · <?=$nr?> pengajuan selesai/ditolak</span><button class="btn ghost"<?=$nr?'':' disabled'?>>Hapus riwayat semua</button></form>
 <?php foreach(rows("select d.*,f.nama,f.jenis,p.kegiatan,coalesce(u.nama,'(akun dihapus)') pemohon from detail d join fasilitas f on f.id=d.fasilitas_id join peminjaman p on p.id=d.peminjaman_id left join users u on u.id=p.user_id where d.status in('menunggu','disetujui','dipinjam') order by d.status='menunggu' desc,d.id") as $d):?>
 <div class="card"><div class="row"><h3><?=h($d['kegiatan'])?> <small>oleh <?=h($d['pemohon'])?></small></h3><span><?=badge($d['jenis'])?> <?=badge($d['status'])?></span></div><p><?=h($d['nama'])?> ×<?=h($d['jumlah'])?> · <?=h($d['mulai'])?> → <?=h($d['selesai'])?></p>
 <form method="post" class="row"><?=fm(0)?><input type="hidden" name="id" value="<?=$d['id']?>">
 <?php if($d['status']=='menunggu'):?><input name="cat" placeholder="Catatan (wajib bila menolak)"><button class="btn" name="aksi" value="putus" onclick="this.form.hasil.value='setuju'">Setujui</button><button class="btn ghost" name="aksi" value="putus" onclick="this.form.hasil.value='tolak'">Tolak</button><input type="hidden" name="hasil">
 <?php elseif($d['status']=='disetujui'&&$d['jenis']=='Proyektor'):?><button class="btn" name="aksi" value="serah">Catat penyerahan</button>
 <?php elseif($d['status']=='dipinjam'&&$d['jenis']=='Proyektor'):?><select name="kondisi"><option>baik</option><option>rusak ringan</option><option>rusak</option></select><input name="cat" placeholder="Catatan kondisi"><button class="btn" name="aksi" value="kembali">Catat pengembalian</button><?php endif;?></form></div>
 <?php endforeach;?>
<?php endif;?>
