CREATE DATABASE IF NOT EXISTS curug_muara_jaya CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE curug_muara_jaya;
CREATE TABLE IF NOT EXISTS layanan(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,nama VARCHAR(80) NOT NULL,slug VARCHAR(80) NOT NULL UNIQUE,deskripsi VARCHAR(255) NOT NULL,harga BIGINT UNSIGNED NOT NULL,gambar VARCHAR(255) NOT NULL,urutan TINYINT UNSIGNED NOT NULL DEFAULT 0,aktif TINYINT(1) NOT NULL DEFAULT 1) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS pesanan(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,nama_pemesan VARCHAR(120) NOT NULL,no_hp VARCHAR(20) NOT NULL,tanggal_kunjungan DATE NOT NULL,durasi_hari TINYINT UNSIGNED NOT NULL,jumlah_orang SMALLINT UNSIGNED NOT NULL,total_harga BIGINT UNSIGNED NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS detail_pesanan(pesanan_id BIGINT UNSIGNED NOT NULL,layanan_id INT UNSIGNED NOT NULL,harga_saat_pesan BIGINT UNSIGNED NOT NULL,PRIMARY KEY(pesanan_id,layanan_id),FOREIGN KEY(pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,FOREIGN KEY(layanan_id) REFERENCES layanan(id) ON DELETE RESTRICT) ENGINE=InnoDB;
INSERT INTO layanan(nama,slug,deskripsi,harga,gambar,urutan) VALUES
('Penginapan','penginapan','Istirahat nyaman saat berwisata bersama keluarga maupun teman.',1000000,'images/curug1.jpeg',1),
('Transportasi','transportasi','Layanan transportasi untuk menunjang perjalanan wisata.',1200000,'images/curug2.jpeg',2),
('Makanan','makanan','Makanan untuk menemani waktu liburanmu.',500000,'images/begron.jpeg',3)
ON DUPLICATE KEY UPDATE nama=VALUES(nama),deskripsi=VALUES(deskripsi),harga=VALUES(harga),gambar=VALUES(gambar),urutan=VALUES(urutan),aktif=1;
