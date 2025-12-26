-- MySQL dump 10.13  Distrib 8.0.44, for Linux (x86_64)
--
-- Host: localhost    Database: putra_travel
-- ------------------------------------------------------
-- Server version	8.0.44-0ubuntu0.24.04.1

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_12_08_013944_create_kursi_mobils_table',2),(5,'2025_12_08_014020_create_kursi_terpakais_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('ebQ1M5jw9kBqQS145fxQeQvQvgdTHSkBPlEoEn13',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoib2g3Q0tEcGk2NHhmZXBCWERWeXhxZVI0VXBHb0d5YThlc3IzWHpSNyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fX0=',1765555413),('rNZdxlhiIhT447obYSjKODrUn9QnMbDpmvL4uM2k',2,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMTQxSG1IRHJCZk5tQ1JKSXNnSFVEbUs3MUp4ODIxTjBqa3R2SUQzbiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9BZG1pbmlzdHJhdG9yL3BlbWJheWFyYW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=',1765614406);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_jadwal`
--

DROP TABLE IF EXISTS `tbl_jadwal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_jadwal` (
  `id_jadwal` int NOT NULL AUTO_INCREMENT,
  `rute_id` int NOT NULL,
  `jam_berangkat` time NOT NULL DEFAULT '16:00:00',
  `kursi_total` int NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `status` enum('Tersedia','Tidak Tersedia') DEFAULT NULL,
  PRIMARY KEY (`id_jadwal`),
  KEY `rute_id` (`rute_id`),
  CONSTRAINT `tbl_jadwal_ibfk_3` FOREIGN KEY (`rute_id`) REFERENCES `tbl_rute` (`id_rute`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_jadwal`
--

LOCK TABLES `tbl_jadwal` WRITE;
/*!40000 ALTER TABLE `tbl_jadwal` DISABLE KEYS */;
INSERT INTO `tbl_jadwal` VALUES (1,1,'16:00:00',7,200000.00,'Tersedia'),(2,2,'16:00:00',7,200000.00,'Tersedia'),(3,3,'16:00:00',7,200000.00,'Tersedia'),(4,4,'16:00:00',7,200000.00,'Tersedia'),(5,5,'16:00:00',7,220000.00,'Tersedia'),(6,6,'16:00:00',7,200000.00,'Tersedia');
/*!40000 ALTER TABLE `tbl_jadwal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_jadwal_harian`
--

DROP TABLE IF EXISTS `tbl_jadwal_harian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_jadwal_harian` (
  `id_jadwal_harian` int NOT NULL AUTO_INCREMENT,
  `jadwal_id` int NOT NULL,
  `mobil_id` int NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('berangkat','pending','batal') DEFAULT 'pending',
  PRIMARY KEY (`id_jadwal_harian`),
  KEY `jadwal_id` (`jadwal_id`),
  KEY `mobil_id` (`mobil_id`),
  CONSTRAINT `tbl_jadwal_harian_ibfk_1` FOREIGN KEY (`jadwal_id`) REFERENCES `tbl_jadwal` (`id_jadwal`) ON DELETE CASCADE,
  CONSTRAINT `tbl_jadwal_harian_ibfk_2` FOREIGN KEY (`mobil_id`) REFERENCES `tbl_mobil` (`id_mobil`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_jadwal_harian`
--

LOCK TABLES `tbl_jadwal_harian` WRITE;
/*!40000 ALTER TABLE `tbl_jadwal_harian` DISABLE KEYS */;
INSERT INTO `tbl_jadwal_harian` VALUES (3,2,1,'2025-12-10','berangkat');
/*!40000 ALTER TABLE `tbl_jadwal_harian` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_kursi_mobil`
--

DROP TABLE IF EXISTS `tbl_kursi_mobil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_kursi_mobil` (
  `id_kursi` int NOT NULL AUTO_INCREMENT,
  `nomor_kursi` varchar(5) NOT NULL,
  PRIMARY KEY (`id_kursi`),
  UNIQUE KEY `unique_kursi_mobil` (`nomor_kursi`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_kursi_mobil`
--

LOCK TABLES `tbl_kursi_mobil` WRITE;
/*!40000 ALTER TABLE `tbl_kursi_mobil` DISABLE KEYS */;
INSERT INTO `tbl_kursi_mobil` VALUES (2,'1'),(3,'2'),(4,'3'),(5,'4'),(6,'5'),(7,'6'),(1,'CC');
/*!40000 ALTER TABLE `tbl_kursi_mobil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_kursi_terpakai`
--

DROP TABLE IF EXISTS `tbl_kursi_terpakai`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_kursi_terpakai` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jadwal_id` int NOT NULL,
  `tanggal_keberangkatan` date NOT NULL,
  `kursi_id` int NOT NULL,
  `penumpang_id` int NOT NULL,
  `status` enum('booked','terpakai','dibatalkan') DEFAULT 'booked',
  `kursi_tersedia` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_kursi_jadwal` (`jadwal_id`,`kursi_id`),
  UNIQUE KEY `unique_kursi_jadwal_tanggal` (`jadwal_id`,`kursi_id`,`tanggal_keberangkatan`),
  KEY `jadwal_id` (`jadwal_id`),
  KEY `kursi_id` (`kursi_id`),
  KEY `penumpang_id` (`penumpang_id`),
  CONSTRAINT `tbl_kursi_terpakai_ibfk_1` FOREIGN KEY (`jadwal_id`) REFERENCES `tbl_jadwal` (`id_jadwal`) ON DELETE CASCADE,
  CONSTRAINT `tbl_kursi_terpakai_ibfk_2` FOREIGN KEY (`kursi_id`) REFERENCES `tbl_kursi_mobil` (`id_kursi`) ON DELETE CASCADE,
  CONSTRAINT `tbl_kursi_terpakai_ibfk_3` FOREIGN KEY (`penumpang_id`) REFERENCES `tbl_penumpang` (`id_penumpang`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_kursi_terpakai`
--

LOCK TABLES `tbl_kursi_terpakai` WRITE;
/*!40000 ALTER TABLE `tbl_kursi_terpakai` DISABLE KEYS */;
INSERT INTO `tbl_kursi_terpakai` VALUES (23,1,'2025-12-09',2,41,'booked',6),(24,1,'2025-12-12',3,42,'booked',5),(25,1,'2025-12-12',4,43,'booked',4),(26,2,'2025-12-13',3,44,'booked',5),(27,2,'2025-12-13',4,45,'booked',4),(29,1,'2025-12-11',6,47,'booked',6),(30,4,'2025-12-11',2,48,'booked',6),(32,1,'2025-12-12',5,50,'booked',4),(33,2,'2025-12-18',2,51,'booked',6);
/*!40000 ALTER TABLE `tbl_kursi_terpakai` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_mobil`
--

DROP TABLE IF EXISTS `tbl_mobil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_mobil` (
  `id_mobil` int NOT NULL AUTO_INCREMENT,
  `supir_id` int DEFAULT NULL,
  `nama_mobil` varchar(100) NOT NULL,
  `no_plat` varchar(20) NOT NULL,
  `kursi_total` int NOT NULL,
  `status` enum('tersedia','perbaikan','tidak_aktif') DEFAULT 'tersedia',
  PRIMARY KEY (`id_mobil`),
  UNIQUE KEY `no_plat` (`no_plat`),
  KEY `fk_mobil_supir` (`supir_id`),
  CONSTRAINT `fk_mobil_supir` FOREIGN KEY (`supir_id`) REFERENCES `tbl_supir` (`id_supir`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_mobil`
--

LOCK TABLES `tbl_mobil` WRITE;
/*!40000 ALTER TABLE `tbl_mobil` DISABLE KEYS */;
INSERT INTO `tbl_mobil` VALUES (1,1,'Panther','BA 888 GA',7,'tersedia'),(2,2,'Panther','Ba 999 GA',7,'tersedia'),(3,3,'Panther','BA 1234 BA',7,'tersedia'),(4,4,'Grand Max','BA 1212 BB',7,'tersedia'),(5,5,'Grand Max ','BA 1111 AB',7,'tersedia'),(6,5,'APV','BA 8787 BB',7,'tersedia'),(7,7,'APV','BA 9999 JK',7,'tersedia'),(8,8,'Xenia','BA 8121 KL',7,'tersedia'),(9,9,'Xenia','BA 9898 LK',7,'tersedia'),(10,NULL,'terw','121212',7,'tersedia');
/*!40000 ALTER TABLE `tbl_mobil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_pembayaran`
--

DROP TABLE IF EXISTS `tbl_pembayaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_pembayaran` (
  `id_pembayaran` int NOT NULL AUTO_INCREMENT,
  `pemesanan_id` int NOT NULL,
  `kode_pembayaran` varchar(50) NOT NULL,
  `tot_bayar` decimal(10,2) NOT NULL,
  `metode_pembayaran` enum('transfer_bank','e-wallet') DEFAULT 'transfer_bank',
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `tanggal_pembayaran` datetime DEFAULT NULL,
  `batas_waktu` datetime DEFAULT NULL,
  `status_pembayaran` enum('menunggu','dikonfirmasi','kadaluarsa','dibatalkan') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'menunggu',
  PRIMARY KEY (`id_pembayaran`),
  UNIQUE KEY `kode_pembayaran` (`kode_pembayaran`),
  KEY `id_pemesanan` (`pemesanan_id`),
  KEY `idx_kode_pembayaran` (`kode_pembayaran`),
  CONSTRAINT `tbl_pembayaran_ibfk_1` FOREIGN KEY (`pemesanan_id`) REFERENCES `tbl_pemesanan` (`id_pemesanan`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_pembayaran`
--

LOCK TABLES `tbl_pembayaran` WRITE;
/*!40000 ALTER TABLE `tbl_pembayaran` DISABLE KEYS */;
INSERT INTO `tbl_pembayaran` VALUES (11,27,'PAY-251209103657',200000.00,'transfer_bank','bukti_pembayaran/bukti_11_1765251425.png','2025-12-09 10:37:05','2025-12-10 10:36:57','dikonfirmasi'),(12,28,'PAY-251211075122',400000.00,'transfer_bank','bukti_pembayaran/bukti_12_1765414291.png','2025-12-11 07:51:31','2025-12-12 07:51:22','dikonfirmasi'),(13,29,'PAY-251211080104',400000.00,'transfer_bank','asset/bukti_bayar/bukti_13_1765414874.png','2025-12-11 08:01:14','2025-12-12 08:01:04','dikonfirmasi'),(14,32,'PAY-251211145627',200000.00,'transfer_bank','asset/bukti_bayar/bukti_14_1765439896.png','2025-12-11 14:58:16','2025-12-12 14:56:27','dikonfirmasi'),(15,33,'PAY-251211224831',200000.00,'transfer_bank','asset/bukti_bayar/bukti_15_1765468172.png','2025-12-11 22:49:32','2025-12-12 22:48:31','dikonfirmasi'),(16,35,'PAY-251212212023',200000.00,'transfer_bank','asset/bukti_bayar/bukti_16_1765549499.png','2025-12-12 21:24:59','2025-12-13 21:20:23','menunggu'),(17,36,'PAY-251212224722',200000.00,'transfer_bank','asset/bukti_bayar/bukti_17_1765555087.png','2025-12-12 22:58:07','2025-12-13 22:47:22','menunggu');
/*!40000 ALTER TABLE `tbl_pembayaran` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb3 */ ;
/*!50003 SET character_set_results = utf8mb3 */ ;
/*!50003 SET collation_connection  = utf8mb3_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_after_insert_pembayaran` AFTER INSERT ON `tbl_pembayaran` FOR EACH ROW BEGIN
    -- Set status pemesanan ke 'pending' saat pembayaran baru dibuat
    UPDATE `tbl_pemesanan` 
    SET `status_pemesanan` = 'pending'
    WHERE `id_pemesanan` = NEW.`pemesanan_id`;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb3 */ ;
/*!50003 SET character_set_results = utf8mb3 */ ;
/*!50003 SET collation_connection  = utf8mb3_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_after_update_pembayaran` AFTER UPDATE ON `tbl_pembayaran` FOR EACH ROW BEGIN
    -- Jika status pembayaran = 'dikonfirmasi' -> pemesanan = 'completed'
    IF NEW.`status_pembayaran` = 'dikonfirmasi' THEN
        UPDATE `tbl_pemesanan` 
        SET `status_pemesanan` = 'completed'
        WHERE `id_pemesanan` = NEW.`pemesanan_id`;
    
    -- Jika status pembayaran = 'dibatalkan' atau 'kadaluarsa' -> pemesanan = 'canceled'
    ELSEIF NEW.`status_pembayaran` IN ('dibatalkan', 'kadaluarsa') THEN
        UPDATE `tbl_pemesanan` 
        SET `status_pemesanan` = 'canceled'
        WHERE `id_pemesanan` = NEW.`pemesanan_id`;
    
    -- Jika status pembayaran = 'menunggu' -> pemesanan = 'pending'
    ELSEIF NEW.`status_pembayaran` = 'menunggu' THEN
        UPDATE `tbl_pemesanan` 
        SET `status_pemesanan` = 'pending'
        WHERE `id_pemesanan` = NEW.`pemesanan_id`;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `tbl_pemesanan`
--

DROP TABLE IF EXISTS `tbl_pemesanan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_pemesanan` (
  `id_pemesanan` int NOT NULL AUTO_INCREMENT,
  `kode_pemesanan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `kode_booking` varchar(100) NOT NULL,
  `users_id` int DEFAULT NULL,
  `jadwal_id` int NOT NULL,
  `tanggal_pemesanan` datetime DEFAULT CURRENT_TIMESTAMP,
  `tanggal_keberangkatan` date DEFAULT NULL,
  `nama_pemesan` varchar(100) NOT NULL,
  `email_pemesan` varchar(100) NOT NULL,
  `no_telp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `total_penumpang` int NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `status_pemesanan` enum('pending','completed','canceled') DEFAULT 'pending',
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_pemesanan`),
  UNIQUE KEY `kode_booking` (`kode_pemesanan`),
  KEY `users_id` (`users_id`),
  KEY `jadwal_id` (`jadwal_id`),
  KEY `idx_kode_booking` (`kode_pemesanan`),
  CONSTRAINT `tbl_pemesanan_ibfk_1` FOREIGN KEY (`users_id`) REFERENCES `tbl_users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tbl_pemesanan_ibfk_2` FOREIGN KEY (`jadwal_id`) REFERENCES `tbl_jadwal` (`id_jadwal`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_pemesanan`
--

LOCK TABLES `tbl_pemesanan` WRITE;
/*!40000 ALTER TABLE `tbl_pemesanan` DISABLE KEYS */;
INSERT INTO `tbl_pemesanan` VALUES (27,'PJ-251209103657','',1,1,'2025-12-09 10:36:57','2025-12-09','rahmanda ikhsan','rahmandaikhsan88@gmail.com','213123',1,200000.00,'completed','transfer'),(28,'PJ-251211075122','',3,1,'2025-12-11 07:51:22','2025-12-12','rahmanda ikhsan','rahmandaikhsan88@gmail.com','0812121',2,400000.00,'completed','transfer'),(29,'PJ-251211080104','',3,2,'2025-12-11 08:01:04','2025-12-13','rahmanda ikhsan','rahmandaikhsan88@gmail.com','0812121',2,400000.00,'completed','transfer'),(32,'PJ-251211145627','',1,1,'2025-12-11 14:56:27','2025-12-11','rahmanda ikhsan','rahmandaikhsan88@gmail.com','213123',1,200000.00,'completed','transfer'),(33,'PJ-251211224831','',1,4,'2025-12-11 22:48:31','2025-12-11','rahmanda ikhsan','rahmandaikhsan88@gmail.com','213123',1,200000.00,'completed','transfer'),(35,'PJ-251212212023','',1,1,'2025-12-12 21:20:23','2025-12-12','rahmanda ikhsan','rahmandaikhsan88@gmail.com','213123',1,200000.00,'pending','transfer'),(36,'PJ-251212224722','TRV-251212224722',1,2,'2025-12-12 22:47:22','2025-12-18','rahmanda ikhsan','rahmandaikhsan88@gmail.com','213123',1,200000.00,'pending','transfer');
/*!40000 ALTER TABLE `tbl_pemesanan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_penumpang`
--

DROP TABLE IF EXISTS `tbl_penumpang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_penumpang` (
  `id_penumpang` int NOT NULL AUTO_INCREMENT,
  `id_pemesanan` int NOT NULL,
  `kursi_id` int DEFAULT NULL,
  `nama_penumpang` varchar(100) NOT NULL,
  PRIMARY KEY (`id_penumpang`),
  KEY `id_pemesanan` (`id_pemesanan`),
  KEY `kursi_id` (`kursi_id`),
  CONSTRAINT `tbl_penumpang_ibfk_1` FOREIGN KEY (`id_pemesanan`) REFERENCES `tbl_pemesanan` (`id_pemesanan`) ON DELETE CASCADE,
  CONSTRAINT `tbl_penumpang_ibfk_2` FOREIGN KEY (`kursi_id`) REFERENCES `tbl_kursi_mobil` (`id_kursi`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_penumpang`
--

LOCK TABLES `tbl_penumpang` WRITE;
/*!40000 ALTER TABLE `tbl_penumpang` DISABLE KEYS */;
INSERT INTO `tbl_penumpang` VALUES (41,27,2,'Rahmanda Ikhsann'),(42,28,3,'Zaenab Nur Aini'),(43,28,4,'Rahmanda Ikhsan Ferdiansyah'),(44,29,3,'Zaenab Nur Aini 2'),(45,29,4,'Rahmanda Ikhsan Ferdiansyah 2'),(47,32,6,'rahmanda ikhsan'),(48,33,2,'rahmanda ikhsan'),(50,35,5,'ferdiansyah'),(51,36,2,'Zaenab Nur Aini 2');
/*!40000 ALTER TABLE `tbl_penumpang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_rute`
--

DROP TABLE IF EXISTS `tbl_rute`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_rute` (
  `id_rute` int NOT NULL AUTO_INCREMENT,
  `kode_rute` varchar(10) NOT NULL,
  `kota_asal` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `kota_tujuan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_rute`),
  UNIQUE KEY `kode_rute` (`kode_rute`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_rute`
--

LOCK TABLES `tbl_rute` WRITE;
/*!40000 ALTER TABLE `tbl_rute` DISABLE KEYS */;
INSERT INTO `tbl_rute` VALUES (1,'001','Sicincin','Taluak kuantan',200000.00),(2,'002','Sicincin','Muaro lembu',200000.00),(3,'003','Sicincin','Peranap',200000.00),(4,'004','Sicincin','Air Molek',220000.00),(5,'005','Sicincin','Rengat',220000.00),(6,'006','Sicincin','Belilas',220000.00);
/*!40000 ALTER TABLE `tbl_rute` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_supir`
--

DROP TABLE IF EXISTS `tbl_supir`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_supir` (
  `id_supir` int NOT NULL AUTO_INCREMENT,
  `nama_supir` varchar(100) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `no_sim` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_supir`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_supir`
--

LOCK TABLES `tbl_supir` WRITE;
/*!40000 ALTER TABLE `tbl_supir` DISABLE KEYS */;
INSERT INTO `tbl_supir` VALUES (1,'John Doe','081221','12112121','Padang','john.png'),(2,'Loes2','08322','121','Padang','1765329939-6938cc13463bb.png'),(3,'Fauzan','0812121','11111111','Muaro Bungo','fauzan.pmg'),(4,'Farid','0121','2121','Pariaman','farid.png'),(5,'Nadhif','01212121','1212121','Padang','nadhif.png'),(6,'Adit','01212121','212121','Pasaman','adit.png'),(7,'Raffi','1212121','121212','Painan','raffi.png'),(8,'Alfin','121212','121212','Padang','alfin.png'),(9,'Ikhsan','121212','1212121','Bukitinggi','ikhsan.png');
/*!40000 ALTER TABLE `tbl_supir` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_users`
--

DROP TABLE IF EXISTS `tbl_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telp` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_users`
--

LOCK TABLES `tbl_users` WRITE;
/*!40000 ALTER TABLE `tbl_users` DISABLE KEYS */;
INSERT INTO `tbl_users` VALUES (1,'rahmanda ikhsan','rahmandaikhsan88@gmail.com','213123','$2y$12$pJxDk8eQCa1BJY2F6qKsC.1nKX7if/f8V/ymF5R1f3SDdMo1D8IAW','customer'),(2,'ikhsan','admin@pesisirselatankab.go.id',NULL,'$2y$12$s74hUCLGs0OSdgxfPaQf4e/Q4XwZkbBHV1r7Xn0.WZrFphKAko/1W','admin'),(3,'tessssss','zaenab@gmail.com','0812121','$2y$12$5xCiBHDS3vYsUuT92.fObOeiIL38y.mRA4RHehojYqzUbusx1mHs2','customer');
/*!40000 ALTER TABLE `tbl_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'putra_travel'
--

--
-- Dumping routines for database 'putra_travel'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-14 14:03:24
