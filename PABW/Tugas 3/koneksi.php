<?php
// Sesuaikan konfigurasi ini dengan MySQL di komputer masing-masing.
$server = "localhost";
$user = "root";
$password = ""; // Default XAMPP biasanya kosong. Isi jika MySQL kamu memakai password.
$nama_database = "pendaftaran-siswa";

$db = mysqli_connect($server, $user, $password, $nama_database);

if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");
?>
