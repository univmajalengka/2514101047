# Aplikasi Pendaftaran Siswa Baru - SMK Coding

Project tugas materi Menulis Kode dengan Prinsip Sesuai Guidelines dan Best Practices.

## Isi project
- `form-daftar.php` — halaman formulir pendaftaran.
- `proses-pendaftaran-2.php` — validasi dan penyimpanan data ke MySQL.
- `koneksi.php` — konfigurasi koneksi database.
- `calon_siswa.sql` — membuat database dan tabel `calon_siswa`.
- `index.php` — halaman hasil/status setelah pendaftaran.

## Cara menjalankan di komputer (XAMPP)
1. Install dan jalankan Apache serta MySQL dari XAMPP Control Panel.
2. Salin folder `pendaftaran-siswa-smk-coding` ke dalam folder `C:\\xampp\\htdocs\\`.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `calon_siswa.sql`, lalu klik **Import/Go**.
5. Periksa `koneksi.php`. Konfigurasi default XAMPP biasanya user `root` dan password kosong. Jika MySQL kamu memakai password, ubah variabel `$password`.
6. Buka `http://localhost/pendaftaran-siswa-smk-coding/form-daftar.php`.
7. Isi formulir dan klik **Daftar**. Jika berhasil, halaman status akan menampilkan pesan berhasil.

## Error pada kode awal dan perbaikannya
1. `<!DOCTYPE html>` ditulis tidak lengkap sebagai `<DOCTYPE >`. Perbaikan: gunakan deklarasi `<!DOCTYPE html>`.
2. File form memanggil `proses-pendaftaran-2.php`, sedangkan proses menyertakan `koneksi.php`. Nama file harus sama persis dengan file yang tersedia; perbedaan huruf besar-kecil juga dapat berpengaruh pada server Linux.
3. Pada proses PHP, baris `sekolah = $_POST['sekolah_asal'];` tidak memiliki tanda `$`. Perbaikan: `$sekolah = $_POST['sekolah_asal'];`.
4. Query memakai `VALUE`. Bentuk yang lazim dan jelas untuk INSERT adalah `VALUES`.
5. Kode mengarahkan pengguna ke `index.php`, tetapi file `index.php` tidak disertakan pada daftar awal. Project ini menambahkan `index.php` agar tujuan redirect tersedia.
6. Kode awal mengambil `$_POST['jenis_kelamin']` secara langsung. Jika radio belum dipilih, indeks tersebut tidak tersedia. Perbaikan: validasi input dan gunakan nilai default aman (`??`).
7. Kode awal memasukkan input langsung ke SQL. Perbaikan: gunakan prepared statement (`mysqli_prepare` dan `mysqli_stmt_bind_param`) untuk menghindari SQL injection.
8. Koneksi awal menggunakan password `12345`. Password MySQL harus sesuai konfigurasi lokal. XAMPP sering menggunakan `root` tanpa password secara default; sesuaikan jika berbeda.
9. Tabel harus sudah dibuat sebelum query INSERT dijalankan. Import `calon_siswa.sql` terlebih dahulu.
10. Redirect dengan `header()` harus dilakukan sebelum ada output HTML/teks. Setelah redirect, gunakan `exit`.

## Catatan pengujian
Uji minimal:
- Mengirim formulir dengan seluruh data valid: data harus masuk ke tabel `calon_siswa`.
- Mengosongkan salah satu kolom: browser menolak pengiriman karena atribut `required`, dan validasi server juga memeriksa data.
- Membuka `proses-pendaftaran-2.php` langsung tanpa mengirim formulir: muncul pesan akses tidak diizinkan.

## Catatan GitHub
GitHub Pages hanya menyajikan situs statis dan tidak menjalankan PHP atau MySQL. Repository GitHub dapat menyimpan kode project ini, tetapi untuk menjalankannya tetap gunakan server PHP/MySQL seperti XAMPP atau hosting yang mendukung PHP dan MySQL.
