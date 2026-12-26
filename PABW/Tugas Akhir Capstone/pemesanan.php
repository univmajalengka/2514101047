<?php
require __DIR__.'/koneksi.php';session_start();
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rp($v){return 'Rp'.number_format((float)$v,0,',','.');}
function go($u){header('Location: '.$u);exit;}
if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));
$flash=$_SESSION['flash']??'';unset($_SESSION['flash']);
$services=$pdo->query('SELECT * FROM layanan WHERE aktif=1 ORDER BY urutan,id')->fetchAll();
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf'],(string)($_POST['csrf']??''))){http_response_code(419);exit('Sesi habis. Muat ulang halaman.');}
 $id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);
 if(($_POST['aksi']??'')==='hapus'){
  $q=$pdo->prepare('DELETE FROM pesanan WHERE id=?');$q->execute([$id]);$_SESSION['flash']=$q->rowCount()?'Pesanan berhasil dihapus.':'Pesanan tidak ditemukan.';go('pesanan.php');
 }
 $nama=trim((string)($_POST['nama']??''));$hp=preg_replace('/\D+/','',(string)($_POST['hp']??''));$tgl=(string)($_POST['tgl']??'');$hari=filter_var($_POST['hari']??null,FILTER_VALIDATE_INT);$orang=filter_var($_POST['orang']??null,FILTER_VALIDATE_INT);
 $ids=is_array($_POST['layanan']??null)?array_values(array_unique(array_filter(array_map('intval',$_POST['layanan']),fn($x)=>$x>0))):[];
 $dt=DateTime::createFromFormat('Y-m-d',$tgl);
 if($nama===''||mb_strlen($nama)>120||strlen($hp)<8||strlen($hp)>15||!$dt||$dt->format('Y-m-d')!==$tgl||$tgl<date('Y-m-d')||!$hari||$hari>30||!$orang||$orang>1000||!$ids){$_SESSION['flash']='Isi semua data dengan benar dan pilih layanan.';go($id?"pemesanan.php?id=$id":'pemesanan.php');}
 $marks=implode(',',array_fill(0,count($ids),'?'));$q=$pdo->prepare("SELECT id,harga FROM layanan WHERE aktif=1 AND id IN ($marks)");$q->execute($ids);$rows=$q->fetchAll();
 if(count($rows)!==count($ids)){$_SESSION['flash']='Layanan tidak tersedia.';go('pemesanan.php');}
 $total=array_sum(array_column($rows,'harga'))*$hari*$orang;
 try{$pdo->beginTransaction();if($id){$q=$pdo->prepare('UPDATE pesanan SET nama_pemesan=?,no_hp=?,tanggal_kunjungan=?,durasi_hari=?,jumlah_orang=?,total_harga=? WHERE id=?');$q->execute([$nama,$hp,$tgl,$hari,$orang,$total,$id]);$pdo->prepare('DELETE FROM detail_pesanan WHERE pesanan_id=?')->execute([$id]);$oid=$id;}else{$q=$pdo->prepare('INSERT INTO pesanan(nama_pemesan,no_hp,tanggal_kunjungan,durasi_hari,jumlah_orang,total_harga) VALUES(?,?,?,?,?,?)');$q->execute([$nama,$hp,$tgl,$hari,$orang,$total]);$oid=$pdo->lastInsertId();}$q=$pdo->prepare('INSERT INTO detail_pesanan VALUES(?,?,?)');foreach($rows as $r)$q->execute([$oid,$r['id'],$r['harga']]);$pdo->commit();$_SESSION['flash']=$id?'Perubahan pesanan tersimpan.':'Pesanan berhasil disimpan.';go('pesanan.php');}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$_SESSION['flash']='Pesanan gagal disimpan.';go('pemesanan.php');}
}
$aksi=$_GET['aksi']??'';$order=null;$chosen=[];
if(isset($_GET['id'])){$q=$pdo->prepare('SELECT * FROM pesanan WHERE id=?');$q->execute([(int)$_GET['id']]);$order=$q->fetch();if(!$order){http_response_code(404);exit('Pesanan tidak ditemukan.');}$q=$pdo->prepare('SELECT layanan_id FROM detail_pesanan WHERE pesanan_id=?');$q->execute([$order['id']]);$chosen=array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN));}
elseif(isset($_GET['layanan']))foreach($services as $s)if($s['slug']===$_GET['layanan'])$chosen[]=(int)$s['id'];
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= $aksi==='daftar'?'Daftar Pesanan':($order?'Edit Pesanan':'Form Pemesanan')?> | Curug Muara Jaya</title><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"></head><body>
<header class="header"><nav class="navbar container"><a class="logo" href="index.php#beranda"><span class="logo-icon">🌿</span> Curug<span class="logo-accent">Muara Jaya</span></a><ul class="nav-links booking-nav"><li><a href="index.php#beranda">Beranda</a></li><li><a href="index.php#paket">Paket Wisata</a></li><li><a href="index.php#video">Video</a></li><li><a href="pesanan.php">Daftar Pesanan</a></li></ul></nav></header><main>
<?php if($aksi==='daftar'){$orders=$pdo->query('SELECT p.*,GROUP_CONCAT(l.nama ORDER BY l.urutan SEPARATOR ", ") layanan FROM pesanan p JOIN detail_pesanan d ON d.pesanan_id=p.id JOIN layanan l ON l.id=d.layanan_id GROUP BY p.id ORDER BY p.created_at DESC')->fetchAll();?>
<section class="section booking-section"><div class="container"><div class="section-heading"><span class="eyebrow">KELOLA PEMESANAN</span><h2>Daftar <span>Pesanan</span></h2><p>Periksa rincian, ubah, atau hapus pesanan wisata.</p></div><?php if($flash):?><div class="notice"><?=h($flash)?></div><?php endif;?><div class="orders-toolbar"><a class="btn btn-primary" href="pemesanan.php">+ Buat Pesanan</a></div>
<?php if(!$orders):?><div class="notice">Belum ada pesanan yang tersimpan.</div><?php else:?><div class="orders-table-wrap"><table class="orders-table"><thead><tr><th>Pemesan</th><th>Kunjungan</th><th>Layanan</th><th>Durasi / peserta</th><th>Total</th><th>Aksi</th></tr></thead><tbody><?php foreach($orders as $o):?><tr><td><strong><?=h($o['nama_pemesan'])?></strong><small><?=h($o['no_hp'])?></small></td><td><?=h(date('d-m-Y',strtotime($o['tanggal_kunjungan'])))?></td><td><?=h($o['layanan'])?></td><td><?=$o['durasi_hari']?> hari / <?=$o['jumlah_orang']?> orang</td><td><strong><?=rp($o['total_harga'])?></strong></td><td class="order-actions"><a class="btn btn-small btn-primary" href="pemesanan.php?id=<?=$o['id']?>">Edit</a><form class="delete-order-form" action="pemesanan.php?aksi=daftar" method="post"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?=$o['id']?>"><button type="button" class="btn btn-small btn-danger delete-trigger" data-order-name="<?=h($o['nama_pemesan'])?>">Hapus</button></form></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></div></section>

<div class="delete-modal" id="delete-modal" aria-hidden="true">
<div class="delete-modal__backdrop" data-delete-dismiss></div>
<section class="delete-modal__card" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title" aria-describedby="delete-modal-message">
<div class="delete-modal__icon" aria-hidden="true">!</div>
<span class="eyebrow">KONFIRMASI HAPUS</span>
<h2 id="delete-modal-title">Hapus pesanan?</h2>
<p id="delete-modal-message">Pesanan ini akan dihapus secara permanen.</p>
<div class="delete-modal__actions">
<button type="button" class="btn delete-cancel" data-delete-dismiss>Batalkan</button>
<button type="button" class="btn btn-danger" id="delete-confirm">Ya, hapus</button>
</div>
</section>
</div>
<script>
(() => {
    const modal = document.getElementById('delete-modal');
    const message = document.getElementById('delete-modal-message');
    const confirmButton = document.getElementById('delete-confirm');
    let activeForm = null;
    let lastTrigger = null;

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('delete-modal-open');
        activeForm = null;
        if (lastTrigger) lastTrigger.focus();
    }

    document.querySelectorAll('.delete-trigger').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            activeForm = trigger.closest('form');
            lastTrigger = trigger;
            message.textContent = 'Pesanan atas nama ' + trigger.dataset.orderName + ' akan dihapus secara permanen.';
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('delete-modal-open');
            confirmButton.focus();
        });
    });

    modal.querySelectorAll('[data-delete-dismiss]').forEach((button) => {
        button.addEventListener('click', closeModal);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
    });
    confirmButton.addEventListener('click', () => {
        if (activeForm) activeForm.submit();
    });
})();
</script>
<?php }else{?><section class="section booking-section"><div class="container"><div class="section-heading"><span class="eyebrow"><?=$order?'UBAH PESANAN':'FORM PEMESANAN'?></span><h2><?=$order?'Edit Pesanan':'Pesan Paket'?> <span>Wisata</span></h2><p>Pilih layanan, lama kunjungan, dan jumlah peserta.</p></div><?php if($flash):?><div class="notice"><?=h($flash)?></div><?php endif;?>
<form class="booking-form booking-form-wide" method="post"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><?php if($order):?><input type="hidden" name="id" value="<?=$order['id']?>"><?php endif;?>
<div class="booking-fields"><label>Nama lengkap</label><input name="nama" maxlength="120" required value="<?=h($order['nama_pemesan']??'')?>"><label>Nomor WhatsApp</label><input name="hp" type="tel" maxlength="20" required value="<?=h($order['no_hp']??'')?>"><label>Tanggal kunjungan</label><input name="tgl" type="date" min="<?=date('Y-m-d')?>" required value="<?=h($order['tanggal_kunjungan']??'')?>"><label>Durasi perjalanan (hari)</label><input id="hari" name="hari" type="number" min="1" max="30" value="<?=h($order['durasi_hari']??1)?>" required><label>Jumlah peserta</label><input id="orang" name="orang" type="number" min="1" max="1000" value="<?=h($order['jumlah_orang']??1)?>" required></div>
<fieldset class="service-picker"><legend>Pilih layanan wisata</legend><div class="service-options"><?php foreach($services as $s):?><label class="service-option"><input type="checkbox" name="layanan[]" value="<?=$s['id']?>" data-price="<?=$s['harga']?>" <?=in_array((int)$s['id'],$chosen,true)?'checked':''?>><span class="service-option-copy"><strong><?=h($s['nama'])?></strong><small><?=h($s['deskripsi'])?></small></span><strong class="service-option-price"><?=rp($s['harga'])?><small> / orang / hari</small></strong></label><?php endforeach;?></div></fieldset>
<div class="total-box booking-total" aria-live="polite"><span>Estimasi total biaya</span><strong id="total">Rp0</strong><small id="detail"></small></div><p id="err" class="booking-error" role="alert"></p><button class="btn btn-primary" type="submit"><?=$order?'Simpan Perubahan':'Kirim Pemesanan'?></button><a class="back-link" href="pesanan.php">Lihat daftar pesanan</a></form></div></section>
<script>(()=>{const f=document.querySelector('.booking-form'),t=document.getElementById('total'),d=document.getElementById('detail'),money=new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0});function calc(){let a=[...f.querySelectorAll('[name="layanan[]"]:checked')],n=a.reduce((x,y)=>x+ +y.dataset.price,0),h=+f.hari.value||0,o=+f.orang.value||0;t.textContent=money.format(n*h*o);d.textContent=a.length?h+' hari × '+o+' peserta × '+money.format(n)+' per orang per hari':'Pilih minimal satu layanan.'}f.addEventListener('input',calc);f.addEventListener('submit',e=>{if(!f.querySelector('[name="layanan[]"]:checked')){e.preventDefault();document.getElementById('err').textContent='Pilih minimal satu layanan wisata.'}});calc()})();</script><?php }?>
</main><footer class="footer"><div class="container footer-content"><a class="logo footer-logo" href="index.php#beranda">🌿 Curug<span class="logo-accent">Muara Jaya</span></a><p>Menikmati alam, menjaga keindahannya.</p><div class="footer-line"></div><p class="copyright">© <?=date('Y')?> Curug Muara Jaya.</p></div></footer></body></html>
