
<?php

function hitungDiskon($totalBelanja) {
    if ($totalBelanja >= 100000) {
        $diskon = 0.10 * $totalBelanja;
    } elseif ($totalBelanja >= 50000) {
        $diskon = 0.05 * $totalBelanja;
    } else {
        $diskon = 0;
    }

    return $diskon;
}

$totalBelanja = 0;
$diskon = 0;
$totalBayar = 0;
$sudahDihitung = false;

if (isset($_POST['hitung'])) {
    $totalBelanja = $_POST['totalBelanja'];

    if ($totalBelanja !== "" && $totalBelanja >= 0) {
        $diskon = hitungDiskon($totalBelanja);
        $totalBayar = $totalBelanja - $diskon;
        $sudahDihitung = true;
    }
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Diskon</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">
        <div class="card">

            <h1>Kalkulator Diskon</h1>

            <p class="deskripsi">
                Masukkan total belanja untuk menghitung diskon.
            </p>

            <form method="POST">
                <label>Masukkan Total Belanja:</label>

                <input type="number" name="totalBelanja"
                       placeholder="Contoh: 120000"
                       min="0" required>

                <button type="submit" name="hitung">
                    Hitung Diskon
                </button>
            </form>

            <?php if ($sudahDihitung): ?>

                <div class="hasil">
                    <h2>Hasil Perhitungan</h2>

                    <p>Total Belanja:
                        <b><?= rupiah($totalBelanja) ?></b>
                    </p>

                    <p>Diskon:
                        <b><?= rupiah($diskon) ?></b>
                    </p>

                    <p class="total">Total Bayar:
                        <b><?= rupiah($totalBayar) ?></b>
                    </p>
                </div>

            <?php endif; ?>

            <div class="ketentuan">
                <h3>Ketentuan Diskon</h3>
                <p>Belanja ≥ Rp100.000 : 10%</p>
                <p>Belanja ≥ Rp50.000 : 5%</p>
                <p>Belanja di bawah Rp50.000 : 0%</p>
            </div>

        </div>
    </div>

</body>

</html>
