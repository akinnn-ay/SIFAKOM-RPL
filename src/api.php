<?php
require __DIR__.'/lib.php';need(['mahasiswa','perwakilan']);header('Content-Type: application/json');
$m=str_replace('T',' ',$_GET['mulai']??'');$s=str_replace('T',' ',$_GET['selesai']??'');
$out=[];foreach(rows("select id,nama,jenis,total from fasilitas where aktif=1") as $f){$e=bentrok($f['id'],$m,$s,1);$out[$f['id']]=$e;}
echo json_encode($out);
