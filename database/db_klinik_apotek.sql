-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: db_klinik_apotek
-- ------------------------------------------------------
-- Server version	8.4.9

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
  CONSTRAINT `pemeriksaan_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE,
  CONSTRAINT `pemeriksaan_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemeriksaan`
--

LOCK TABLES `pemeriksaan` WRITE;
/*!40000 ALTER TABLE `pemeriksaan` DISABLE KEYS */;
INSERT INTO `pemeriksaan` VALUES (1,1,1,'2026-12-01 09:00:00','Batuk pilek 3 hari','Istirahat dan minum hangat','selesai'),(2,2,3,'2026-12-02 10:00:00','Sakit kepala dan tensi tinggi','Kontrol tekanan darah','selesai'),(3,3,1,'2026-12-03 08:30:00','Nyeri ulu hati','Hindari makanan pedas','selesai'),(4,4,4,'2026-12-04 11:00:00','Demam anak','Kompres hangat','selesai'),(5,5,5,'2026-12-05 13:00:00','Diare sejak pagi','Perbanyak cairan oralit','selesai'),(6,6,3,'2026-12-06 09:30:00','Sering haus dan lemas','Cek gula darah rutin','selesai'),(7,7,7,'2026-12-07 14:00:00','Sesak napas ringan','Siapkan inhaler','selesai'),(8,8,8,'2026-12-08 10:45:00','Gatal kemerahan','Oles salep tipis','selesai'),(9,9,9,'2026-12-09 15:00:00','Nyeri gigi geraham','Kumur air garam','selesai'),(10,10,1,'2026-12-10 09:15:00','Pegel linu','Peregangan ringan','selesai'),(11,11,2,'2026-12-11 14:20:00','Sakit tenggorokan','Hindari es','selesai'),(12,12,6,'2026-12-12 13:30:00','Telinga terasa penuh','Hindari korek kuping','selesai'),(13,13,1,'2026-12-13 08:40:00','Pusing berdenyut','Kurangi kafein','selesai'),(14,14,12,'2026-12-14 10:10:00','Kontrol kehamilan','Vitamin rutin','selesai'),(15,15,11,'2026-12-15 16:00:00','Berdebar ringan','EKG evaluasi','selesai'),(16,16,2,'2026-12-16 15:00:00','Mata merah berair','Jangan dikucek','diperiksa'),(17,17,5,'2026-12-17 09:00:00','Demam 2 hari','Cek darah bila berlanjut','diperiksa'),(18,18,8,'2026-12-18 16:15:00','Bercak jamur kulit','Jaga area tetap kering','menunggu'),(19,19,9,'2026-12-19 10:30:00','Gigi berlubang','Jadwal tambal','menunggu'),(20,20,1,'2026-12-20 08:50:00','Mual setelah makan','Makan porsi kecil','menunggu');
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
  `role` enum('admin','dokter','apoteker') NOT NULL DEFAULT 'apoteker',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin Klinik','admin01','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','2026-12-21 15:20:05'),(2,'dr. Ahmad Fauzi','dr_ahmad','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(3,'dr. Cut Zahra','dr_zahra','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(4,'dr. Teuku Rizki','dr_rizki','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(5,'dr. Nurul Huda','dr_nurul','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(6,'dr. Muhammad Iqbal','dr_iqbal','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(7,'dr. Intan Permata','dr_intan','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(8,'dr. Hafiz Maulana','dr_hafiz','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(9,'dr. Salma Safira','dr_salma','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(10,'drg. Farhan Hakim','drg_farhan','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(11,'dr. Dina Mariana','dr_dina','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(12,'Apt. Siti Rahma','apt_siti','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(13,'Apt. Budi Santoso','apt_budi','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(14,'Apt. Nadia Putri','apt_nadia','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(15,'Apt. Hendra Kusuma','apt_hendra','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(16,'Admin Loket 2','admin02','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','2026-12-21 15:20:05'),(17,'dr. Reza Pahlevi','dr_reza','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(18,'dr. Fitriani','dr_fitri','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','dokter','2026-12-21 15:20:05'),(19,'Apt. Maya Sari','apt_maya','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','apoteker','2026-12-21 15:20:05'),(20,'Admin Kasir','admin03','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','2026-12-21 15:20:05');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-21 22:36:51
