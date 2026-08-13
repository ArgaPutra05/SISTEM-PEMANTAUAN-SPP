-- Database: `spp_paud`
-- Sistem Pemantauan SPP Siswa PAUD Ceria

CREATE DATABASE IF NOT EXISTS `spp_paud` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `spp_paud`;

-- --------------------------------------------------------

-- Table structure for table `kelas`
DROP TABLE IF EXISTS `pembayaran_log`;
DROP TABLE IF EXISTS `siswa_spp`;
DROP TABLE IF EXISTS `siswa`;
DROP TABLE IF EXISTS `kelas`;

CREATE TABLE `kelas` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_kelas` VARCHAR(100) NOT NULL,
  `tingkat` VARCHAR(50) NOT NULL DEFAULT 'TK-A',
  `wali_kelas` VARCHAR(100) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `siswa`
CREATE TABLE `siswa` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_siswa` VARCHAR(100) NOT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `kelas_id` INT NOT NULL,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL DEFAULT 'L',
  `nama_ortu` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`kelas_id`) REFERENCES `kelas`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `siswa_spp`
CREATE TABLE `siswa_spp` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `siswa_id` INT NOT NULL,
  `bulan` VARCHAR(30) NOT NULL DEFAULT 'Agustus 2026',
  `nominal` DECIMAL(10,2) NOT NULL DEFAULT 250000.00,
  `status` ENUM('Lunas', 'Belum Bayar') NOT NULL DEFAULT 'Belum Bayar',
  `waktu_bayar` DATETIME NULL DEFAULT NULL,
  `catatan` TEXT NULL,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`siswa_id`) REFERENCES `siswa`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table structure for table `pembayaran_log`
CREATE TABLE `pembayaran_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `siswa_spp_id` INT NOT NULL,
  `nama_siswa` VARCHAR(100) NOT NULL,
  `status_lama` VARCHAR(20) NOT NULL,
  `status_baru` VARCHAR(20) NOT NULL,
  `catatan` TEXT NULL,
  `waktu_log` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Seed Data for `kelas`
INSERT INTO `kelas` (`id`, `nama_kelas`, `tingkat`, `wali_kelas`) VALUES
(1, 'Ali Bin Abi Thollib', 'PAUD A', 'Ustadzah Fatimah, S.Pd'),
(2, 'Ustman Bin Affan', 'PAUD B', 'Ustadzah Aisha, S.Pd'),
(3, 'Umar Bin Khatab A', 'TK-A', 'Ustadzah Khadijah, M.Pd'),
(4, 'Umar Bin Khatab B', 'TK-B', 'Ustadzah Maryam, S.Pd');

-- Seed Data for `siswa`
INSERT INTO `siswa` (`id`, `nama_siswa`, `alamat`, `kelas_id`, `jenis_kelamin`, `nama_ortu`, `no_hp`) VALUES
(1, 'Muhammad Afif Raihan', 'Jl. Merdeka No. 12, RT 01/02, Kebayoran', 1, 'L', 'Bpk. Ahmad Fauzi', '081234567801'),
(2, 'Aisyah Humaira Az-Zahra', 'Jl. Mawar No. 45, Komplek Permai', 1, 'P', 'Bpk. Rizky Pratama', '081234567802'),
(3, 'Fathan Al-Ghazali', 'Jl. Melati No. 88, RT 03/05, Cempaka', 1, 'L', 'Ibu Nur Hidayah', '081234567803'),
(4, 'Zahra Nafeeza', 'Gg. Kancil No. 14, Bintaro', 1, 'P', 'Bpk. Hendra Gunawan', '081234567804'),
(5, 'Rayyan Zaidan Al-Farisi', 'Jl. Anggrek No. 23, RT 04/01', 2, 'L', 'Bpk. Budi Santoso', '081234567805'),
(6, 'Nabila Syakira', 'Jl. Dahlia No. 09, Cipete', 2, 'P', 'Ibu Dewi Lestari', '081234567806'),
(7, 'Kenzo Hamizan', 'Jl. Kenanga No. 51, RT 02/04', 2, 'L', 'Bpk. Irfan Hakim', '081234567807'),
(8, 'Mikayla Khaliqa', 'Jl. Flamboyan No. 7, Tebet', 3, 'P', 'Bpk. Agung Setiawan', '081234567808'),
(9, 'Bilal Ramadhan', 'Jl. Bougenville No. 34, Pasar Minggu', 3, 'L', 'Ibu Siti Aminah', '081234567809'),
(10, 'Khanza Aqila', 'Jl. Cendana No. 19, Menteng', 3, 'P', 'Bpk. Dedi Kurniawan', '081234567810'),
(11, 'Arkan Ar-Rasyid', 'Jl. Teratai No. 62, RT 05/03', 4, 'L', 'Bpk. Eko Prasetyo', '081234567811'),
(12, 'Naura Hasna Annida', 'Jl. Kamboja No. 11, Pondok Indah', 4, 'P', 'Ibu Rina Wijaya', '081234567812');

-- Seed Data for `siswa_spp`
INSERT INTO `siswa_spp` (`id`, `siswa_id`, `bulan`, `nominal`, `status`, `waktu_bayar`, `catatan`) VALUES
(1, 1, 'Agustus 2026', 250000.00, 'Lunas', '2026-08-05 08:30:15', 'Pembayaran via Transfer Bank BCA'),
(2, 2, 'Agustus 2026', 250000.00, 'Belum Bayar', NULL, 'Menunggu konfirmasi ortu'),
(3, 3, 'Agustus 2026', 250000.00, 'Lunas', '2026-08-08 14:15:00', 'Pembayaran Tunai di Tata Usaha'),
(4, 4, 'Agustus 2026', 250000.00, 'Belum Bayar', NULL, NULL),
(5, 5, 'Agustus 2026', 250000.00, 'Lunas', '2026-08-02 10:00:22', 'Transfer QRIS'),
(6, 6, 'Agustus 2026', 250000.00, 'Belum Bayar', NULL, NULL),
(7, 7, 'Agustus 2026', 250000.00, 'Lunas', '2026-08-10 11:45:10', 'Transfer Bank Mandiri'),
(8, 8, 'Agustus 2026', 250000.00, 'Belum Bayar', NULL, 'Sudah ditagih via WA'),
(9, 9, 'Agustus 2026', 250000.00, 'Lunas', '2026-08-01 09:20:00', 'Pembayaran Tunai'),
(10, 10, 'Agustus 2026', 250000.00, 'Belum Bayar', NULL, NULL),
(11, 11, 'Agustus 2026', 250000.00, 'Lunas', '2026-08-06 16:05:40', 'Transfer Bank BRI'),
(12, 12, 'Agustus 2026', 250000.00, 'Belum Bayar', NULL, 'Janji bayar pertengahan bulan');

-- Seed Data for `pembayaran_log`
INSERT INTO `pembayaran_log` (`siswa_spp_id`, `nama_siswa`, `status_lama`, `status_baru`, `catatan`, `waktu_log`) VALUES
(1, 'Muhammad Afif Raihan', 'Belum Bayar', 'Lunas', 'Pembayaran via Transfer Bank BCA', '2026-08-05 08:30:15'),
(3, 'Fathan Al-Ghazali', 'Belum Bayar', 'Lunas', 'Pembayaran Tunai di Tata Usaha', '2026-08-08 14:15:00'),
(5, 'Rayyan Zaidan Al-Farisi', 'Belum Bayar', 'Lunas', 'Transfer QRIS', '2026-08-02 10:00:22'),
(7, 'Kenzo Hamizan', 'Belum Bayar', 'Lunas', 'Transfer Bank Mandiri', '2026-08-10 11:45:10'),
(9, 'Bilal Ramadhan', 'Belum Bayar', 'Lunas', 'Pembayaran Tunai', '2026-08-01 09:20:00'),
(11, 'Arkan Ar-Rasyid', 'Belum Bayar', 'Lunas', 'Transfer Bank BRI', '2026-08-06 16:05:40');
