<?php
// Modul   : Pengajuan (ajukan & pengajuan saya)
// Pemilik : Anggota 3 (branch pengajuan)
// Halaman : ?p=ajukan, ?p=saya
// Aksi    : ajukan
if($_SERVER['REQUEST_METHOD']==='POST'&&!$RENDER&&($_POST['aksi']??'')=='ajukan'&&$r=='perwakilan'){$items=[];
 foreach($_POST['f']??[] as $fid=>$on){$j=max(1,(int)($_POST['jml'][$fid]??1));$m=str_replace('T',' ',$_POST['mulai']);$s=str_replace('T',' ',$_POST['selesai']);
  if($e=bentrok($fid,$m,$s,$j)){$msg="Gagal: $e";break;}$items[]=[$fid,$m,$s,$j];}
 if(!$msg&&(!trim($_POST['kegiatan']??'')||!$items))$msg='Isi nama kegiatan dan pilih minimal satu fasilitas.';
 if(!$msg){$db->beginTransaction();q("insert into peminjaman(user_id,kegiatan,tgl) values(?,?,?)",[$u['id'],trim($_POST['kegiatan']),date('Y-m-d H:i')]);$pid=$db->lastInsertId();
  foreach($items as $i)q("insert into detail(peminjaman_id,fasilitas_id,mulai,selesai,jumlah) values(?,?,?,?,?)",[$pid,...$i]);logst($pid,$u['id'],'','menunggu','Pengajuan dibuat');$db->commit();header('Location: app.php?p=saya');exit;}}
?>
<?php if($p=='ajukan'&&$RENDER):?><h1 class="h">Ajukan peminjaman</h1><form method="post" class="card" id="form"><?=fm(0)?><input type="hidden" name="aksi" value="ajukan">
 <label>Nama kegiatan<input name="kegiatan" required></label><div class="row dt-row"><div class="dt-field"><span class="dt-lbl">Mulai <small>(24 jam)</small></span><div class="dt-inputs"><input type="date" id="mulai_tgl" aria-label="Tanggal mulai" required><select id="mulai_jam" aria-label="Jam mulai" required><?php for($i=0;$i<24;$i++){$v=sprintf('%02d',$i);echo '<option value="'.$v.'"'.($v=='08'?' selected':'').'>'.$v.'</option>';}?></select><span class="dt-sep">:</span><select id="mulai_menit" aria-label="Menit mulai" required><?php for($i=0;$i<60;$i+=5){$v=sprintf('%02d',$i);echo '<option value="'.$v.'">'.$v.'</option>';}?></select></div><input type="hidden" name="mulai" id="mulai"></div><div class="dt-field"><span class="dt-lbl">Selesai <small>(24 jam)</small></span><div class="dt-inputs"><input type="date" id="selesai_tgl" aria-label="Tanggal selesai" required><select id="selesai_jam" aria-label="Jam selesai" required><?php for($i=0;$i<24;$i++){$v=sprintf('%02d',$i);echo '<option value="'.$v.'"'.($v=='10'?' selected':'').'>'.$v.'</option>';}?></select><span class="dt-sep">:</span><select id="selesai_menit" aria-label="Menit selesai" required><?php for($i=0;$i<60;$i+=5){$v=sprintf('%02d',$i);echo '<option value="'.$v.'">'.$v.'</option>';}?></select></div><input type="hidden" name="selesai" id="selesai"></div></div>
 <div class="grid"><?php foreach(rows("select * from fasilitas where aktif=1 order by jenis,nama") as $f):?><label class="pick" data-id="<?=$f['id']?>"><input type="checkbox" name="f[<?=$f['id']?>]"><b><?=h($f['nama'])?></b><small class="st">Isi waktu untuk cek ketersediaan</small>
  <?php if($f['jenis']=='Proyektor'):?><input type="number" name="jml[<?=$f['id']?>]" value="1" min="1" max="<?=$f['total']?>"><?php endif;?></label><?php endforeach;?></div><button class="btn">Kirim pengajuan</button></form><script src="assets/app.js"></script>
<?php elseif($p=='saya'&&$RENDER):?><h1 class="h">Pengajuan saya</h1>
 <?php foreach(rows("select * from peminjaman where user_id=? order by id desc",[$u['id']]) as $b):?><div class="card"><div class="row"><h3><?=h($b['kegiatan'])?></h3><?=badge($b['status'])?></div>
 <?php foreach(rows("select d.*,f.nama from detail d join fasilitas f on f.id=d.fasilitas_id where peminjaman_id=?",[$b['id']]) as $d):?><p><?=h($d['nama'])?> ×<?=h($d['jumlah'])?> · <?=h($d['mulai'])?> → <?=h($d['selesai'])?> <?=badge($d['status'])?> <?=h($d['catatan'])?></p><?php endforeach;?>
 <details><summary>Riwayat status</summary><?php foreach(rows("select r.*,coalesce(u.nama,'(akun dihapus)') nama from riwayat r left join users u on u.id=r.user_id where peminjaman_id=? order by r.id",[$b['id']]) as $x):?><p class="log"><?=h($x['waktu'])?> · <?=h($x['lama'])?> → <?=h($x['baru'])?> oleh <?=h($x['nama'])?> <?=h($x['catatan'])?></p><?php endforeach;?></details></div>
 <?php endforeach;?><?php if(!val("select count(*) from peminjaman where user_id=?",[$u['id']])):?><p class="card">Belum ada pengajuan. <a href="?p=ajukan">Buat pengajuan pertama</a>.</p><?php endif;?>
<?php endif;?>
