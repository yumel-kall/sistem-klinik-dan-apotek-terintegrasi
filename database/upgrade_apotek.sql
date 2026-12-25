USE db_klinik_apotek;

ALTER TABLE `users`
MODIFY COLUMN `role` ENUM('super_admin','admin_loket','admin_kasir','dokter','apoteker') NOT NULL DEFAULT 'apoteker';

CREATE TABLE IF NOT EXISTS `pemasok` (
  `id_pemasok` int NOT NULL AUTO_INCREMENT,
  `nama_pemasok` varchar(100) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `alamat` text,
  PRIMARY KEY (`id_pemasok`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `obat` (
  `id_obat` int NOT NULL AUTO_INCREMENT,
  `id_pemasok` int NOT NULL,
  `kode_obat` varchar(20) NOT NULL,
  `nama_obat` varchar(100) NOT NULL,
  `satuan` varchar(30) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT 0.00,
  `stok` int NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_obat`),
  UNIQUE KEY `kode_obat` (`kode_obat`),
  KEY `idx_obat_pemasok` (`id_pemasok`),
  CONSTRAINT `fk_obat_pemasok` FOREIGN KEY (`id_pemasok`) REFERENCES `pemasok` (`id_pemasok`) ON DELETE RESTRICT,
  CONSTRAINT `chk_obat_harga` CHECK (`harga_jual` >= 0),
  CONSTRAINT `chk_obat_stok` CHECK (`stok` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `resep` (
  `id_resep` int NOT NULL AUTO_INCREMENT,
  `id_pemeriksaan` int NOT NULL,
  `tanggal_resep` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_resep` enum('menunggu','disiapkan','selesai') NOT NULL DEFAULT 'menunggu',
  PRIMARY KEY (`id_resep`),
  UNIQUE KEY `id_pemeriksaan` (`id_pemeriksaan`),
  CONSTRAINT `fk_resep_pemeriksaan` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id_pemeriksaan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `detail_resep` (
  `id_resep` int NOT NULL,
  `id_obat` int NOT NULL,
  `qty` int NOT NULL,
  `aturan_pakai` varchar(100) DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_resep`,`id_obat`),
  KEY `idx_detail_obat` (`id_obat`),
  CONSTRAINT `fk_detail_resep` FOREIGN KEY (`id_resep`) REFERENCES `resep` (`id_resep`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_obat` FOREIGN KEY (`id_obat`) REFERENCES `obat` (`id_obat`) ON DELETE RESTRICT,
  CONSTRAINT `chk_detail_qty` CHECK (`qty` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id_pembayaran` int NOT NULL AUTO_INCREMENT,
  `id_pemeriksaan` int NOT NULL,
  `id_user` int NOT NULL,
  `tanggal_bayar` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_tagihan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `metode_bayar` enum('tunai','qris','transfer') NOT NULL DEFAULT 'tunai',
  `status_bayar` enum('belum_lunas','lunas') NOT NULL DEFAULT 'belum_lunas',
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `id_pemeriksaan` (`id_pemeriksaan`),
  KEY `idx_pembayaran_user` (`id_user`),
  CONSTRAINT `fk_pembayaran_pemeriksaan` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id_pemeriksaan`) ON DELETE CASCADE,
  CONSTRAINT `fk_pembayaran_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT,
  CONSTRAINT `chk_total_tagihan` CHECK (`total_tagihan` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE OR REPLACE VIEW `v_rekap_pemeriksaan` AS
SELECT p.id_pemeriksaan, p.tanggal_periksa, ps.no_rm, ps.nama_lengkap AS nama_pasien,
       u.nama AS nama_dokter, d.spesialisasi, p.keluhan, p.status
FROM pemeriksaan p
JOIN pasien ps ON p.id_pasien = ps.id_pasien
JOIN dokter d ON p.id_dokter = d.id_dokter
JOIN users u ON d.id_user = u.id_user;

CREATE OR REPLACE VIEW `v_stok_obat_pemasok` AS
SELECT o.id_obat, o.kode_obat, o.nama_obat, o.satuan, o.harga_jual, o.stok, pm.nama_pemasok
FROM obat o
JOIN pemasok pm ON o.id_pemasok = pm.id_pemasok;

DROP TRIGGER IF EXISTS `trg_kurangi_stok_obat`;
DROP TRIGGER IF EXISTS `trg_kembalikan_stok_obat`;
DROP PROCEDURE IF EXISTS `sp_hitung_total_resep`;
DROP PROCEDURE IF EXISTS `sp_cek_stok_menipis`;

DELIMITER $$

CREATE TRIGGER `trg_kurangi_stok_obat`
AFTER INSERT ON `detail_resep`
FOR EACH ROW
BEGIN
  UPDATE obat SET stok = stok - NEW.qty WHERE id_obat = NEW.id_obat;
END$$

CREATE TRIGGER `trg_kembalikan_stok_obat`
AFTER DELETE ON `detail_resep`
FOR EACH ROW
BEGIN
  UPDATE obat SET stok = stok + OLD.qty WHERE id_obat = OLD.id_obat;
END$$

CREATE PROCEDURE `sp_hitung_total_resep`(IN p_id_resep INT)
BEGIN
  SELECT r.id_resep, SUM(dr.subtotal) AS total_harga_obat
  FROM resep r
  JOIN detail_resep dr ON r.id_resep = dr.id_resep
  WHERE r.id_resep = p_id_resep
  GROUP BY r.id_resep;
END$$

CREATE PROCEDURE `sp_cek_stok_menipis`(IN p_batas INT)
BEGIN
  SELECT kode_obat, nama_obat, stok, satuan
  FROM obat
  WHERE stok <= p_batas
  ORDER BY stok ASC;
END$$

DELIMITER ;
