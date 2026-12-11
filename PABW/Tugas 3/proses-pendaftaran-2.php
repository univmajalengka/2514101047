<?php
require_once "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["daftar"])) {
    http_response_code(403);
    exit("Akses tidak diizinkan. Silakan isi formulir pendaftaran.");
}

// Ambil dan bersihkan data dari formulir.
$nama = trim($_POST["nama"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");
$jk = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$sekolah = trim($_POST["sekolah_asal"] ?? "");

// Validasi sederhana sebelum data disimpan.
if ($nama === "" || $alamat === "" || $sekolah === "" ||
    !in_array($jk, ["laki-laki", "perempuan"], true) ||
    !in_array($agama, ["Islam", "Kristen", "Hindu", "Budha", "Atheis"], true)) {
    http_response_code(400);
    exit("Data belum lengkap atau tidak valid. Silakan kembali dan periksa formulir.");
}

// Prepared statement mencegah input pengguna langsung dimasukkan ke query SQL.
$sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal)
        VALUES (?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($db, $sql);

if (!$stmt) {
    http_response_code(500);
    exit("Query tidak dapat disiapkan: " . htmlspecialchars(mysqli_error($db)));
}

mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    mysqli_close($db);
    header("Location: index.php?status=sukses");
    exit;
}

$error = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
mysqli_close($db);

http_response_code(500);
echo "Pendaftaran gagal disimpan: " . htmlspecialchars($error, ENT_QUOTES, "UTF-8");
?>
