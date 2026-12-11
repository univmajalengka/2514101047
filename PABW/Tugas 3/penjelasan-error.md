# Penjelasan Error Aplikasi Pendaftaran Siswa Baru

Dokumen ini menjelaskan kesalahan yang ditemukan pada kode awal tugas dan cara memperbaikinya setelah aplikasi dijalankan.

## 1. Error: Unknown database

**Pesan error yang muncul:**

```text
Fatal error: Uncaught mysqli_sql_exception: Unknown database 'pendaftaran_siswa'
```

**Penyebab:**

Nama database pada file `koneksi.php` tidak sama dengan nama database yang dibuat di phpMyAdmin. Kode awal menggunakan `pendaftaran_siswa`, sedangkan database yang digunakan bernama `pendaftaran-siswa`.

**Perbaikan:**

Samakan nama database pada file `koneksi.php` dengan nama yang ada di phpMyAdmin:

```php
$nama_database = "pendaftaran-siswa";
```

Setelah disamakan dan file disimpan, koneksi PHP ke database berhasil.

## 2. Kesalahan penulisan DOCTYPE pada HTML

**Kode awal:**

```html
<DOCTYPE >
```

**Penyebab:**

Deklarasi DOCTYPE tidak ditulis dengan format HTML yang benar. Browser dapat masuk ke mode kompatibilitas dan menampilkan halaman dengan cara yang tidak sesuai standar.

**Perbaikan:**

```html
<!DOCTYPE html>
```

## 3. Kesalahan variabel `$sekolah` pada PHP

**Kode awal:**

```php
sekolah = $_POST['sekolah_asal'];
```

**Penyebab:**

Nama variabel PHP harus diawali dengan tanda `$`. Tanpa tanda tersebut, PHP akan menghasilkan kesalahan sintaks.

**Perbaikan:**

```php
$sekolah = $_POST['sekolah_asal'];
```

## 4. Kemungkinan data jenis kelamin belum dipilih

**Kode awal:**

```php
$jk = $_POST['jenis_kelamin'];
```

**Penyebab:**

Jika pengguna tidak memilih salah satu radio button jenis kelamin, indeks `jenis_kelamin` tidak dikirim melalui form. Hal ini dapat menimbulkan peringatan bahwa indeks array tidak ditemukan.

**Perbaikan:**

```php
$jk = $_POST['jenis_kelamin'] ?? '';
```

Selanjutnya, data tetap harus divalidasi di sisi server sebelum disimpan.

## 5. File tujuan `index.php` belum tersedia

**Kode awal:**

```php
header('Location: index.php?status=sukses');
```

**Penyebab:**

Kode mengarahkan pengguna ke `index.php`, tetapi file tersebut tidak tercantum dalam daftar file awal tugas. Jika file tujuan tidak tersedia, browser akan menampilkan halaman Not Found setelah pengalihan.

**Perbaikan:**

Tambahkan file `index.php` sebagai halaman untuk menampilkan status pendaftaran berhasil atau gagal.

## 6. Input pengguna langsung dimasukkan ke query SQL

**Kode awal:**

```php
$sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal)
        VALUE ('$nama', '$alamat', '$jk', '$agama', '$sekolah')";
```

**Penyebab:**

Memasukkan data pengguna langsung ke dalam query berisiko terhadap SQL Injection. Ini merupakan masalah keamanan, bukan selalu menghasilkan error saat program dijalankan.

**Perbaikan:**

Gunakan prepared statement dengan `mysqli_prepare()` dan `mysqli_stmt_bind_param()` agar data pengguna dipisahkan dari perintah SQL.

## 7. Konfigurasi password database tidak sesuai

**Kode awal:**

```php
$password = "12345";
```

**Penyebab:**

Password pada kode harus sama dengan password MySQL yang digunakan di komputer. Jika tidak sama, koneksi dapat gagal dengan pesan seperti `Access denied for user`.

**Perbaikan:**

Sesuaikan nilai `$password` dengan konfigurasi MySQL. Pada instalasi XAMPP standar, password root sering kali kosong:

```php
$password = "";
```

## 8. Tabel database belum tersedia

**Penyebab:**

Jika database sudah dibuat tetapi tabel `calon_siswa` belum diimpor atau dibuat, proses INSERT dapat gagal karena tabel tidak ditemukan.

**Perbaikan:**

Jalankan file `calon_siswa.sql` melalui phpMyAdmin dan pastikan tabel `calon_siswa` tersedia di database `pendaftaran-siswa`.

## Kesimpulan

Kesalahan yang ditemukan meliputi kesalahan penulisan HTML, kesalahan sintaks PHP, ketidaksesuaian nama database, file tujuan pengalihan yang belum tersedia, serta kurangnya validasi dan pengamanan query SQL. Setelah diperbaiki, formulir dapat dibuka melalui localhost dan data pendaftaran berhasil disimpan ke tabel `calon_siswa`.

Pengujian dilakukan dengan mengisi formulir, mengirim data, lalu memeriksa hasilnya melalui menu Browse pada tabel `calon_siswa` di phpMyAdmin.
