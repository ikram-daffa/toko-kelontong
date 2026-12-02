-- Database: `db_toko`
CREATE DATABASE IF NOT EXISTS `db_toko` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_toko`;

-- Struktur tabel `products` sesuai Soal Uji Level XII RPL
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_produk` varchar(20) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `kategori` varchar(50) NOT NULL,
  `harga` int(10) UNSIGNED NOT NULL,
  `stok` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data contoh awal Toko Kelontong (opsional, bisa langsung dites)
INSERT INTO `products` (`kode_produk`, `nama_produk`, `kategori`, `harga`, `stok`, `deskripsi`, `created_at`, `updated_at`) VALUES
('KLT-001', 'Beras Pandan Wangi 5kg', 'Makanan', 72000, 15, 'Beras pulen kemasan karung 5 kg', NOW(), NOW()),
('KLT-002', 'Minyak Goreng Bimoli 2L', 'Makanan', 36500, 24, 'Minyak goreng kemasan pouch 2 liter', NOW(), NOW()),
('KLT-003', 'Teh Botol Sosro 450ml', 'Minuman', 6000, 40, 'Minuman teh melati kemasan botol', NOW(), NOW()),
('KLT-004', 'Buku Tulis Sinar Dunia 38 Lembar', 'Alat Tulis', 4500, 50, 'Buku tulis sekolah standar', NOW(), NOW()),
('KLT-005', 'Baterai ABC Alkaline AA (Isi 2)', 'Elektronik', 14000, 20, 'Baterai AA untuk jam dinding atau remote', NOW(), NOW());
