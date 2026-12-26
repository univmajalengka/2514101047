<?php
require __DIR__ . '/koneksi.php';
function page_escape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function page_rupiah($value) { return 'Rp' . number_format((float)$value, 0, ',', '.'); }
$services = $pdo->query('SELECT nama,slug,deskripsi,harga,gambar FROM layanan WHERE aktif=1 ORDER BY urutan,id')->fetchAll();
$cards = '';
foreach ($services as $service) {
    $name = page_escape($service['nama']);
    $slug = rawurlencode($service['slug']);
    $description = page_escape($service['deskripsi']);
    $image = page_escape($service['gambar']);
    $price = page_rupiah($service['harga']);
    $cards .= '<article class="package-card reveal"><img src="' . $image . '" alt="' . $name . '" onerror="this.src=\'images/begron.jpeg\'"><div class="package-body"><span class="package-tag">LAYANAN WISATA</span><h3>' . $name . '</h3><p>' . $description . '</p><h3 class="package-price">' . $price . '</h3><p class="price-note">Harga per orang per hari</p><a class="btn btn-primary" href="pemesanan.php?layanan=' . $slug . '">Pilih ' . $name . '</a></div></article>';
}
$section = '<!-- PAKET WISATA --><section class="section package-section" id="paket"><div class="container"><div class="section-heading reveal"><span class="eyebrow">PILIH LAYANAN WISATA</span><h2>Lengkapi Pengalaman <span>Liburanmu</span></h2><p>Pilih layanan yang kamu butuhkan untuk menikmati perjalanan di Curug Muara Jaya.</p></div><div class="package-grid">' . $cards . '</div></div></section>' . PHP_EOL . PHP_EOL;
$html = file_get_contents(__DIR__ . '/index.html');
$html = preg_replace('~<!-- PAKET WISATA -->.*?(?=<!-- VIDEO YOUTUBE -->)~s', str_replace('$', '\\$', $section), $html, 1);
echo $html;
