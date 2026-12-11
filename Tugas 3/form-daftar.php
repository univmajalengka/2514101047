<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f3f5f7; margin: 0; padding: 30px 16px; color: #222; }
        main { max-width: 620px; margin: auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 3px 14px #00000012; }
        h1 { font-size: 24px; margin-top: 0; }
        label { display: block; margin: 16px 0 7px; font-weight: bold; }
        input[type="text"], textarea, select { width: 100%; padding: 11px; border: 1px solid #bbb; border-radius: 5px; font: inherit; }
        textarea { min-height: 90px; resize: vertical; }
        .radio label { display: inline-flex; align-items: center; gap: 6px; margin-right: 18px; font-weight: normal; }
        button { margin-top: 20px; padding: 11px 20px; border: 0; border-radius: 5px; background: #1769aa; color: white; font-size: 16px; cursor: pointer; }
        button:hover { background: #105486; }
    </style>
</head>
<body>
<main>
    <h1>Formulir Pendaftaran Siswa Baru</h1>
    <p>SMK Coding</p>

    <form action="proses-pendaftaran-2.php" method="POST">
        <label for="nama">Nama lengkap</label>
        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" maxlength="64" required>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" maxlength="255" required></textarea>

        <label>Jenis kelamin</label>
        <div class="radio">
            <label><input type="radio" name="jenis_kelamin" value="laki-laki" required> Laki-laki</label>
            <label><input type="radio" name="jenis_kelamin" value="perempuan"> Perempuan</label>
        </div>

        <label for="agama">Agama</label>
        <select id="agama" name="agama" required>
            <option value="">-- Pilih agama --</option>
            <option value="Islam">Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Hindu">Hindu</option>
            <option value="Budha">Budha</option>
            <option value="Atheis">Atheis</option>
        </select>

        <label for="sekolah_asal">Sekolah asal</label>
        <input type="text" id="sekolah_asal" name="sekolah_asal" placeholder="Masukkan nama sekolah" maxlength="64" required>

        <button type="submit" name="daftar">Daftar</button>
    </form>
</main>
</body>
</html>
