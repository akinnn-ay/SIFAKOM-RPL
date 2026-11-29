<?php
// Modul   : Beranda
// Pemilik : Anggota 5 (branch ui-dokumentasi)
// Halaman : ?p=beranda
// Aksi    : (tidak ada aksi POST)
?>
<?php if($p=='beranda'&&$RENDER):?><h1 class="h">Halo, <?=h(explode(' ',$u['nama'])[0])?>.</h1><div class="grid">
 <?php foreach(rows("select jenis,count(*) n from fasilitas where aktif=1 group by jenis") as $x):?><div class="card"><small><?=h($x['jenis'])?> aktif</small><strong><?=h($x['n'])?></strong></div><?php endforeach;?>
 <div class="card dark"><small>Pengajuan menunggu</small><strong><?=h(val("select count(*) from peminjaman where status='menunggu'"))?></strong></div></div>
<?php endif;?>
