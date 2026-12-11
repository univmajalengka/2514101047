<?php
$status = $_GET["status"] ?? "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran | SMK Coding</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f5f7; padding: 30px 16px; }
        main { max-width: 600px; margin: auto; background: white; padding: 28px; border-radius: 10px; }
        a { color: #1769aa; }
    </style>
</head>
<body>
<main>
    <?php if ($status === "sukses"): ?>
        <h1>Pendaftaran berhasil!</h1>
        <p>Data calon siswa sudah berhasil disimpan ke database.</p>
    <?php elseif ($status === "gagal"): ?>
        <h1>Pendaftaran gagal</h1>
        <p>Data belum berhasil disimpan. Silakan coba lagi.</p>
    <?php else: ?>
        <h1>Halaman Pendaftaran Siswa Baru</h1>
        <p>Selamat datang di SMK Coding.</p>
    <?php endif; ?>
    <p><a href="form-daftar.php">Kembali ke formulir pendaftaran</a></p>
</main>
</body>
</html>
