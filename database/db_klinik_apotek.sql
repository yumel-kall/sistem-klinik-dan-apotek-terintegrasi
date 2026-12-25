-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: db_klinik_apotek
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `detail_resep`
--

DROP TABLE IF EXISTS `detail_resep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_resep` (
  `id_resep` int NOT NULL,
  `id_obat` int NOT NULL,
  `qty` int NOT NULL,
  `aturan_pakai` varchar(100) DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`id_resep`,`id_obat`),
  KEY `idx_detail_obat` (`id_obat`),
  CONSTRAINT `fk_detail_obat` FOREIGN KEY (`id_obat`) REFERENCES `obat` (`id_obat`) ON DELETE RESTRICT,
  CONSTRAINT `fk_detail_resep` FOREIGN KEY (`id_resep`) REFERENCES `resep` (`id_resep`) ON DELETE CASCADE,
  CONSTRAINT `chk_detail_qty` CHECK ((`qty` > 0))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_resep`
--

LOCK TABLES `detail_resep` WRITE;
/*!40000 ALTER TABLE `detail_resep` DISABLE KEYS */;
INSERT INTO `detail_resep` VALUES (1,1,2,'3x1 sesudah makan',10000.00),(1,11,1,'3x1 sendok takar',18000.00),(2,9,2,'1x1 pagi hari',22000.00),(3,4,2,'3x1 sebelum makan',12000.00),(3,5,1,'1x1 sebelum makan pagi',15000.00),(4,1,1,'3x1 bila demam',5000.00),(5,10,4,'Larutkan tiap BAB',10000.00),(5,18,1,'2x1 bila diare',8500.00),(6,8,2,'2x1 sesudah makan',20000.00),(7,7,1,'3x1 bila sesak',7000.00),(8,6,1,'1x1 malam hari',9000.00),(8,15,1,'Oles 2x sehari',13000.00),(9,13,2,'3x1 sesudah makan',19000.00),(10,3,2,'3x1 sesudah makan',16000.00),(11,2,1,'3x1 habiskan',12000.00),(12,2,1,'3x1 habiskan',12000.00),(13,1,2,'3x1 bila nyeri',10000.00),(13,17,1,'1x1 sesudah makan',22000.00),(14,12,2,'1x1 pagi hari',13000.00),(15,19,1,'1x1 malam hari',12500.00);
/*!40000 ALTER TABLE `detail_resep` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_kurangi_stok_obat` AFTER INSERT ON `detail_resep` FOR EACH ROW BEGIN
  UPDATE obat SET stok = stok - NEW.qty WHERE id_obat = NEW.id_obat;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_kembalikan_stok_obat` AFTER DELETE ON `detail_resep` FOR EACH ROW BEGIN
  UPDATE obat SET stok = stok + OLD.qty WHERE id_obat = OLD.id_obat;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `diagnosis`
--

DROP TABLE IF EXISTS `diagnosis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `diagnosis` (
  `id_diagnosis` int NOT NULL AUTO_INCREMENT,
  `kode_icd` varchar(15) NOT NULL,
  `nama_diagnosis` varchar(150) NOT NULL,
  `deskripsi` text,
  PRIMARY KEY (`id_diagnosis`),
  UNIQUE KEY `kode_icd` (`kode_icd`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diagnosis`
--

LOCK TABLES `diagnosis` WRITE;
/*!40000 ALTER TABLE `diagnosis` DISABLE KEYS */;
INSERT INTO `diagnosis` VALUES (1,'J06.9','ISPA Akut','Infeksi saluran pernapasan atas akut'),(2,'I10','Hipertensi Esensial','Tekanan darah tinggi tanpa penyebab sekunder'),(3,'E11.9','Diabetes Melitus Tipe 2','Gangguan metabolisme glukosa'),(4,'K29.7','Gastritis','Peradangan mukosa lambung'),(5,'A09','Diare dan Gastroenteritis','Infeksi saluran cerna'),(6,'R50.9','Demam Tidak Spesifik','Peningkatan suhu tubuh'),(7,'J02.9','Faringitis Akut','Radang tenggorokan akut'),(8,'J03.9','Tonsilitis Akut','Radang amandel akut'),(9,'M79.1','Mialgia','Nyeri otot'),(10,'G43.9','Migrain','Nyeri kepala berdenyut'),(11,'L20.9','Dermatitis Atopik','Peradangan kulit alergi'),(12,'H10.9','Konjungtivitis','Radang selaput mata'),(13,'K04.7','Abses Periapikal Gigi','Infeksi pada akar gigi'),(14,'J45.9','Asma Bronkial','Penyempitan saluran napas kronis'),(15,'E78.5','Hiperlipidemia','Kadar lemak darah tinggi'),(16,'N39.0','Infeksi Saluran Kemih','Infeksi pada kandung kemih/saluran kemih'),(17,'B35.9','Dermatofitosis','Infeksi jamur kulit'),(18,'J00','Nasofaringitis Akut','Pilek biasa'),(19,'R51','Nyeri Kepala','Sakit kepala umum'),(20,'K30','Dispepsia','Gangguan pencernaan fungsional');
/*!40000 ALTER TABLE `diagnosis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokter`
--

DROP TABLE IF EXISTS `dokter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `dokter` (
  `id_dokter` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `spesialisasi` varchar(100) NOT NULL,
  `no_sip` varchar(50) DEFAULT NULL,
  `jadwal_praktik` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_dokter`),
  UNIQUE KEY `id_user` (`id_user`),
  UNIQUE KEY `no_sip` (`no_sip`),
  CONSTRAINT `dokter_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokter`
--

LOCK TABLES `dokter` WRITE;
/*!40000 ALTER TABLE `dokter` DISABLE KEYS */;
INSERT INTO `dokter` VALUES (1,2,'Umum','SIP-001/PJJ','Senin-Sabtu 08:00-14:00'),(2,3,'Umum','SIP-002/PJJ','Senin-Jumat 14:00-20:00'),(3,4,'Penyakit Dalam','SIP-003/PJJ','Selasa-Kamis 09:00-13:00'),(4,5,'Anak','SIP-004/PJJ','Senin-Rabu 10:00-15:00'),(5,6,'Umum','SIP-005/PJJ','Rabu-Sabtu 08:00-12:00'),(6,7,'THT','SIP-006/PJJ','Kamis-Sabtu 13:00-17:00'),(7,8,'Umum','SIP-007/PJJ','Senin-Jumat 08:00-12:00'),(8,9,'Kulit','SIP-008/PJJ','Selasa-Jumat 15:00-19:00'),(9,10,'Gigi','SIP-009/PJJ','Senin-Sabtu 09:00-14:00'),(10,11,'Umum','SIP-010/PJJ','Rabu-Sabtu 14:00-19:00'),(11,17,'Jantung','SIP-011/PJJ','Senin-Rabu 16:00-20:00'),(12,18,'Kandungan','SIP-012/PJJ','Selasa-Sabtu 10:00-15:00');
/*!40000 ALTER TABLE `dokter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `obat`
--

DROP TABLE IF EXISTS `obat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `obat` (
  `id_obat` int NOT NULL AUTO_INCREMENT,
  `id_pemasok` int NOT NULL,
  `kode_obat` varchar(20) NOT NULL,
  `nama_obat` varchar(100) NOT NULL,
  `satuan` varchar(30) NOT NULL,
  `harga_jual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stok` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_obat`),
  UNIQUE KEY `kode_obat` (`kode_obat`),
  KEY `idx_obat_pemasok` (`id_pemasok`),
  CONSTRAINT `fk_obat_pemasok` FOREIGN KEY (`id_pemasok`) REFERENCES `pemasok` (`id_pemasok`) ON DELETE RESTRICT,
  CONSTRAINT `chk_obat_harga` CHECK ((`harga_jual` >= 0)),
  CONSTRAINT `chk_obat_stok` CHECK ((`stok` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `obat`
--

LOCK TABLES `obat` WRITE;
/*!40000 ALTER TABLE `obat` DISABLE KEYS */;
INSERT INTO `obat` VALUES (1,1,'OBT-001','Paracetamol 500mg','Strip',5000.00,115),(2,2,'OBT-002','Amoxicillin 500mg','Strip',12000.00,78),(3,3,'OBT-003','Ibuprofen 400mg','Strip',8000.00,98),(4,4,'OBT-004','Antasida Doen','Strip',6000.00,88),(5,5,'OBT-005','Omeprazole 20mg','Strip',15000.00,74),(6,6,'OBT-006','Cetirizine 10mg','Strip',9000.00,109),(7,7,'OBT-007','Salbutamol 2mg','Strip',7000.00,59),(8,8,'OBT-008','Metformin 500mg','Strip',10000.00,83),(9,9,'OBT-009','Amlodipine 5mg','Strip',11000.00,93),(10,10,'OBT-010','Oralit 200ml','Sachet',2500.00,196),(11,11,'OBT-011','OBH Combi Batuk','Botol',18000.00,49),(12,12,'OBT-012','Vitamin C 500mg','Strip',6500.00,148),(13,13,'OBT-013','Asam Mefenamat 500mg','Strip',9500.00,88),(14,14,'OBT-014','Ketoconazole Krim','Tube',14000.00,45),(15,15,'OBT-015','Hydrocortisone Salep','Tube',13000.00,39),(16,16,'OBT-016','Tetes Mata Insto','Botol',16000.00,55),(17,17,'OBT-017','Neurobion Forte','Strip',22000.00,69),(18,18,'OBT-018','Loperamide 2mg','Strip',8500.00,64),(19,19,'OBT-019','Simvastatin 10mg','Strip',12500.00,79),(20,20,'OBT-020','Cefixime 100mg','Strip',25000.00,50);
/*!40000 ALTER TABLE `obat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pasien`
--

DROP TABLE IF EXISTS `pasien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pasien` (
  `id_pasien` int NOT NULL AUTO_INCREMENT,
  `no_rm` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `alamat` text,
  PRIMARY KEY (`id_pasien`),
  UNIQUE KEY `no_rm` (`no_rm`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pasien`
--

LOCK TABLES `pasien` WRITE;
/*!40000 ALTER TABLE `pasien` DISABLE KEYS */;
INSERT INTO `pasien` VALUES (1,'RM-0001','Mulyadi','L','1990-01-01','0852000001','Bandar Dua, Pidie Jaya'),(2,'RM-0002','Cut Putri','P','1991-02-02','0852000002','Meureudu, Pidie Jaya'),(3,'RM-0003','Rizky Ramadhan','L','1992-03-03','0852000003','Ulee Gle, Pidie Jaya'),(4,'RM-0004','Siti Aminah','P','1993-04-04','0852000004','Banda Aceh'),(5,'RM-0005','Zulfikar','L','1994-05-05','0852000005','Bireuen'),(6,'RM-0006','Nurhayati','P','1995-06-06','0852000006','Aceh Besar'),(7,'RM-0007','Arman Hakim','L','1996-07-07','0852000007','Sigli, Pidie'),(8,'RM-0008','Rahmawati','P','1997-08-08','0852000008','Trienggadeng, Pidie Jaya'),(9,'RM-0009','Faisal Anwar','L','1998-09-09','0852000009','Banda Aceh'),(10,'RM-0010','Dewi Sartika','P','1999-10-10','0852000010','Aceh Besar'),(11,'RM-0011','Heri Susanto','L','1988-11-11','0852000011','Lhokseumawe'),(12,'RM-0012','Yuliana','P','1989-12-12','0852000012','Banda Aceh'),(13,'RM-0013','Khairul Azmi','L','1987-01-13','0852000013','Bandar Dua, Pidie Jaya'),(14,'RM-0014','Laila Sari','P','1986-02-14','0852000014','Banda Aceh'),(15,'RM-0015','Bambang Edi','L','1985-03-15','0852000015','Aceh Besar'),(16,'RM-0016','Kartini','P','1984-04-16','0852000016','Banda Aceh'),(17,'RM-0017','Ilham Akbar','L','2000-05-17','0852000017','Bireuen'),(18,'RM-0018','Salsa Nabila','P','2001-06-18','0852000018','Banda Aceh'),(19,'RM-0019','Adrian Syah','L','2002-07-19','0852000019','Aceh Besar'),(20,'RM-0020','Marlina','P','2003-08-20','0852000020','Meureudu, Pidie Jaya');
/*!40000 ALTER TABLE `pasien` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemasok`
--

DROP TABLE IF EXISTS `pemasok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemasok` (
  `id_pemasok` int NOT NULL AUTO_INCREMENT,
  `nama_pemasok` varchar(100) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `alamat` text,
  PRIMARY KEY (`id_pemasok`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemasok`
--

LOCK TABLES `pemasok` WRITE;
/*!40000 ALTER TABLE `pemasok` DISABLE KEYS */;
INSERT INTO `pemasok` VALUES (1,'PT Kimia Farma Trading','0651100001','Banda Aceh'),(2,'PT Kalbe Farma Aceh','0651100002','Banda Aceh'),(3,'PT Sanbe Farma','0651100003','Medan'),(4,'PT Dexa Medica','0651100004','Banda Aceh'),(5,'PT Bio Farma Distribusi','0651100005','Medan'),(6,'PT Tempo Scan Pacific','0651100006','Aceh Besar'),(7,'PT Pharos Indonesia','0651100007','Lhokseumawe'),(8,'PT Interbat Farma','0651100008','Banda Aceh'),(9,'PT Hexpharm Jaya','0651100009','Bireuen'),(10,'PT Bernofarm Aceh','0651100010','Sigli'),(11,'CV Medika Utama','0651100011','Banda Aceh'),(12,'CV Sejahtera Farma','0651100012','Meureudu'),(13,'PT Indofarma Global','0651100013','Medan'),(14,'PT Novell Pharmaceutical','0651100014','Banda Aceh'),(15,'PT Soho Global Health','0651100015','Aceh Besar'),(16,'PT Combiphar Distribusi','0651100016','Medan'),(17,'PT Darya-Varia','0651100017','Banda Aceh'),(18,'PT Erlimpex Aceh','0651100018','Lhokseumawe'),(19,'PT Meprofarm Medika','0651100019','Banda Aceh'),(20,'CV Serambi Alkes & Obat','0651100020','Banda Aceh');
/*!40000 ALTER TABLE `pemasok` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pembayaran`
--

DROP TABLE IF EXISTS `pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pembayaran` (
  `id_pembayaran` int NOT NULL AUTO_INCREMENT,
  `id_pemeriksaan` int NOT NULL,
  `id_user` int NOT NULL,
  `tanggal_bayar` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total_tagihan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `metode_bayar` enum('tunai','qris','transfer') NOT NULL DEFAULT 'tunai',
  `status_bayar` enum('belum_lunas','lunas') NOT NULL DEFAULT 'belum_lunas',
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `id_pemeriksaan` (`id_pemeriksaan`),
  KEY `idx_pembayaran_user` (`id_user`),
  KEY `idx_pembayaran_status` (`status_bayar`),
  CONSTRAINT `fk_pembayaran_pemeriksaan` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id_pemeriksaan`) ON DELETE CASCADE,
  CONSTRAINT `fk_pembayaran_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT,
  CONSTRAINT `chk_total_tagihan` CHECK ((`total_tagihan` >= 0))
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pembayaran`
--

LOCK TABLES `pembayaran` WRITE;
/*!40000 ALTER TABLE `pembayaran` DISABLE KEYS */;
INSERT INTO `pembayaran` VALUES (1,1,20,'2026-12-01 09:35:00',78000.00,'tunai','lunas'),(2,2,20,'2026-12-02 10:35:00',72000.00,'qris','lunas'),(3,3,20,'2026-12-03 09:05:00',77000.00,'tunai','lunas'),(4,4,20,'2026-12-04 11:35:00',55000.00,'tunai','lunas'),(5,5,20,'2026-12-05 13:35:00',68500.00,'qris','lunas'),(6,6,20,'2026-12-06 10:05:00',70000.00,'transfer','lunas'),(7,7,20,'2026-12-07 14:35:00',57000.00,'tunai','lunas'),(8,8,20,'2026-12-08 11:20:00',72000.00,'qris','lunas'),(9,9,20,'2026-12-09 15:35:00',69000.00,'tunai','lunas'),(10,10,20,'2026-12-10 09:50:00',66000.00,'transfer','lunas'),(11,11,20,'2026-12-11 14:55:00',62000.00,'tunai','lunas'),(12,12,20,'2026-12-12 14:05:00',62000.00,'qris','lunas'),(13,13,20,'2026-12-13 09:15:00',82000.00,'tunai','lunas'),(14,14,20,'2026-12-14 10:45:00',63000.00,'qris','belum_lunas'),(15,15,20,'2026-12-15 16:35:00',62500.00,'transfer','belum_lunas');
/*!40000 ALTER TABLE `pembayaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemeriksaan`
--

DROP TABLE IF EXISTS `pemeriksaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemeriksaan` (
  `id_pemeriksaan` int NOT NULL AUTO_INCREMENT,
  `id_pasien` int NOT NULL,
  `id_dokter` int NOT NULL,
  `tanggal_periksa` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `keluhan` text NOT NULL,
  `catatan_dokter` text,
  `status` enum('menunggu','diperiksa','selesai','batal') NOT NULL DEFAULT 'menunggu',
  PRIMARY KEY (`id_pemeriksaan`),
  KEY `id_pasien` (`id_pasien`),
  KEY `id_dokter` (`id_dokter`),
  KEY `idx_pemeriksaan_tanggal` (`tanggal_periksa`),
  CONSTRAINT `pemeriksaan_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE,
  CONSTRAINT `pemeriksaan_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemeriksaan`
--

LOCK TABLES `pemeriksaan` WRITE;
/*!40000 ALTER TABLE `pemeriksaan` DISABLE KEYS */;
INSERT INTO `pemeriksaan` VALUES (1,1,1,'2026-12-01 09:00:00','Batuk pilek 3 hari','Istirahat dan minum hangat','selesai'),(2,2,3,'2026-12-02 10:00:00','Sakit kepala dan tensi tinggi','Kontrol tekanan darah','selesai'),(3,3,1,'2026-12-03 08:30:00','Nyeri ulu hati','Hindari makanan pedas','selesai'),(4,4,4,'2026-12-04 11:00:00','Demam anak','Kompres hangat','selesai'),(5,5,5,'2026-12-05 13:00:00','Diare sejak pagi','Perbanyak cairan oralit','selesai'),(6,6,3,'2026-12-06 09:30:00','Sering haus dan lemas','Cek gula darah rutin','selesai'),(7,7,7,'2026-12-07 14:00:00','Sesak napas ringan','Siapkan inhaler','selesai'),(8,8,8,'2026-12-08 10:45:00','Gatal kemerahan','Oles salep tipis','selesai'),(9,9,9,'2026-12-09 15:00:00','Nyeri gigi geraham','Kumur air garam','selesai'),(10,10,1,'2026-12-10 09:15:00','Pegel linu','Peregangan ringan','selesai'),(11,11,2,'2026-12-11 14:20:00','Sakit tenggorokan','Hindari es','selesai'),(12,12,6,'2026-12-12 13:30:00','Telinga terasa penuh','Hindari korek kuping','selesai'),(13,13,1,'2026-12-13 08:40:00','Pusing berdenyut','Kurangi kafein','selesai'),(14,14,12,'2026-12-14 10:10:00','Kontrol kehamilan','Vitamin rutin','selesai'),(15,15,11,'2026-12-15 16:00:00','Berdebar ringan','EKG evaluasi','selesai'),(16,16,2,'2026-12-16 15:00:00','Mata merah berair','Jangan dikucek','diperiksa'),(17,17,5,'2026-12-17 09:00:00','Demam 2 hari','Cek darah bila berlanjut','diperiksa'),(18,18,8,'2026-12-18 16:15:00','Bercak jamur kulit','Jaga area tetap kering','selesai'),(19,19,9,'2026-12-19 10:30:00','Gigi berlubang','Jadwal tambal','menunggu'),(20,20,1,'2026-12-20 08:50:00','Mual setelah makan','Makan porsi kecil','diperiksa');
/*!40000 ALTER TABLE `pemeriksaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pemeriksaan_diagnosis`
--

DROP TABLE IF EXISTS `pemeriksaan_diagnosis`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemeriksaan_diagnosis` (
  `id_pemeriksaan` int NOT NULL,
  `id_diagnosis` int NOT NULL,
  `jenis_diagnosis` enum('utama','sekunder') NOT NULL DEFAULT 'utama',
  PRIMARY KEY (`id_pemeriksaan`,`id_diagnosis`),
  KEY `id_diagnosis` (`id_diagnosis`),
  CONSTRAINT `pemeriksaan_diagnosis_ibfk_1` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id_pemeriksaan`) ON DELETE CASCADE,
  CONSTRAINT `pemeriksaan_diagnosis_ibfk_2` FOREIGN KEY (`id_diagnosis`) REFERENCES `diagnosis` (`id_diagnosis`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemeriksaan_diagnosis`
--

LOCK TABLES `pemeriksaan_diagnosis` WRITE;
/*!40000 ALTER TABLE `pemeriksaan_diagnosis` DISABLE KEYS */;
INSERT INTO `pemeriksaan_diagnosis` VALUES (1,1,'utama'),(2,2,'utama'),(3,4,'utama'),(4,6,'utama'),(5,5,'utama'),(6,3,'utama'),(7,14,'utama'),(8,11,'utama'),(9,13,'utama'),(10,9,'utama'),(11,7,'utama'),(12,8,'utama'),(13,10,'utama'),(14,19,'utama'),(15,2,'utama'),(16,12,'utama'),(17,6,'utama'),(18,17,'utama'),(19,13,'utama'),(20,20,'utama');
/*!40000 ALTER TABLE `pemeriksaan_diagnosis` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resep`
--

DROP TABLE IF EXISTS `resep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `resep` (
  `id_resep` int NOT NULL AUTO_INCREMENT,
  `id_pemeriksaan` int NOT NULL,
  `tanggal_resep` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status_resep` enum('menunggu','disiapkan','selesai') NOT NULL DEFAULT 'menunggu',
  PRIMARY KEY (`id_resep`),
  UNIQUE KEY `id_pemeriksaan` (`id_pemeriksaan`),
  CONSTRAINT `fk_resep_pemeriksaan` FOREIGN KEY (`id_pemeriksaan`) REFERENCES `pemeriksaan` (`id_pemeriksaan`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resep`
--

LOCK TABLES `resep` WRITE;
/*!40000 ALTER TABLE `resep` DISABLE KEYS */;
INSERT INTO `resep` VALUES (1,1,'2026-12-01 09:20:00','selesai'),(2,2,'2026-12-02 10:20:00','selesai'),(3,3,'2026-12-03 08:50:00','selesai'),(4,4,'2026-12-04 11:20:00','selesai'),(5,5,'2026-12-05 13:20:00','selesai'),(6,6,'2026-12-06 09:50:00','selesai'),(7,7,'2026-12-07 14:20:00','selesai'),(8,8,'2026-12-08 11:05:00','selesai'),(9,9,'2026-12-09 15:20:00','selesai'),(10,10,'2026-12-10 09:35:00','selesai'),(11,11,'2026-12-11 14:40:00','selesai'),(12,12,'2026-12-12 13:50:00','selesai'),(13,13,'2026-12-13 09:00:00','selesai'),(14,14,'2026-12-14 10:30:00','disiapkan'),(15,15,'2026-12-15 16:20:00','menunggu');
/*!40000 ALTER TABLE `resep` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin_loket','admin_kasir','dokter','apoteker') NOT NULL DEFAULT 'apoteker',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (2,'dr. Ahmad Fauzi','dr_ahmad','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(3,'dr. Cut Zahra','dr_zahra','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(4,'dr. Teuku Rizki','dr_rizki','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(5,'dr. Nurul Huda','dr_nurul','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(6,'dr. Muhammad Iqbal','dr_iqbal','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(7,'dr. Intan Permata','dr_intan','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(8,'dr. Hafiz Maulana','dr_hafiz','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(9,'dr. Salma Safira','dr_salma','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(10,'drg. Farhan Hakim','drg_farhan','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(11,'dr. Dina Mariana','dr_dina','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(12,'Apt. Siti Rahma','apt_siti','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(13,'Apt. Budi Santoso','apt_budi','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(14,'Apt. Nadia Putri','apt_nadia','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(15,'Apt. Hendra Kusuma','apt_hendra','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(16,'Admin Loket 2','admin02','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin_loket','2026-12-21 15:20:05'),(17,'dr. Reza Pahlevi','dr_reza','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(18,'dr. Fitriani','dr_fitri','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(19,'Apt. Maya Sari','apt_maya','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(20,'Admin Kasir','admin03','$2y$10$PJbjNMW/M3J.pe/bOZ6Wyu7maBrQWC63UzzHkOfwlNdu/qD4vme6.','admin_kasir','2026-12-21 15:20:05'),(22,'Super Admin','VELA_KLINIK','$2y$10$3tfN.u3.kyUcHh61PbU5mOHcbwKfo5Ec/Zwf38ZxjTFChykBm1htq','super_admin','2026-12-22 11:07:29');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `v_rekap_pemeriksaan`
--

DROP TABLE IF EXISTS `v_rekap_pemeriksaan`;
/*!50001 DROP VIEW IF EXISTS `v_rekap_pemeriksaan`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_rekap_pemeriksaan` AS SELECT 
 1 AS `id_pemeriksaan`,
 1 AS `tanggal_periksa`,
 1 AS `no_rm`,
 1 AS `nama_pasien`,
 1 AS `nama_dokter`,
 1 AS `spesialisasi`,
 1 AS `keluhan`,
 1 AS `status`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `v_stok_obat_pemasok`
--

DROP TABLE IF EXISTS `v_stok_obat_pemasok`;
/*!50001 DROP VIEW IF EXISTS `v_stok_obat_pemasok`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `v_stok_obat_pemasok` AS SELECT 
 1 AS `id_obat`,
 1 AS `kode_obat`,
 1 AS `nama_obat`,
 1 AS `satuan`,
 1 AS `harga_jual`,
 1 AS `stok`,
 1 AS `nama_pemasok`*/;
SET character_set_client = @saved_cs_client;

--
-- Dumping routines for database 'db_klinik_apotek'
--
/*!50003 DROP PROCEDURE IF EXISTS `sp_cek_stok_menipis` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_cek_stok_menipis`(IN p_batas INT)
BEGIN
  SELECT kode_obat, nama_obat, stok, satuan
  FROM obat
  WHERE stok <= p_batas
  ORDER BY stok ASC;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `sp_hitung_total_resep` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = cp850 */ ;
/*!50003 SET character_set_results = cp850 */ ;
/*!50003 SET collation_connection  = cp850_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_hitung_total_resep`(IN p_id_resep INT)
BEGIN
  SELECT r.id_resep, SUM(dr.subtotal) AS total_harga_obat
  FROM resep r
  JOIN detail_resep dr ON r.id_resep = dr.id_resep
  WHERE r.id_resep = p_id_resep
  GROUP BY r.id_resep;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Final view structure for view `v_rekap_pemeriksaan`
--

/*!50001 DROP VIEW IF EXISTS `v_rekap_pemeriksaan`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = cp850 */;
/*!50001 SET character_set_results     = cp850 */;
/*!50001 SET collation_connection      = cp850_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_rekap_pemeriksaan` AS select `p`.`id_pemeriksaan` AS `id_pemeriksaan`,`p`.`tanggal_periksa` AS `tanggal_periksa`,`ps`.`no_rm` AS `no_rm`,`ps`.`nama_lengkap` AS `nama_pasien`,`u`.`nama` AS `nama_dokter`,`d`.`spesialisasi` AS `spesialisasi`,`p`.`keluhan` AS `keluhan`,`p`.`status` AS `status` from (((`pemeriksaan` `p` join `pasien` `ps` on((`p`.`id_pasien` = `ps`.`id_pasien`))) join `dokter` `d` on((`p`.`id_dokter` = `d`.`id_dokter`))) join `users` `u` on((`d`.`id_user` = `u`.`id_user`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `v_stok_obat_pemasok`
--

/*!50001 DROP VIEW IF EXISTS `v_stok_obat_pemasok`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = cp850 */;
/*!50001 SET character_set_results     = cp850 */;
/*!50001 SET collation_connection      = cp850_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `v_stok_obat_pemasok` AS select `o`.`id_obat` AS `id_obat`,`o`.`kode_obat` AS `kode_obat`,`o`.`nama_obat` AS `nama_obat`,`o`.`satuan` AS `satuan`,`o`.`harga_jual` AS `harga_jual`,`o`.`stok` AS `stok`,`pm`.`nama_pemasok` AS `nama_pemasok` from (`obat` `o` join `pemasok` `pm` on((`o`.`id_pemasok` = `pm`.`id_pemasok`))) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-24 23:52:06
