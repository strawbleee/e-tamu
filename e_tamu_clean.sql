-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: e_tamu
-- ------------------------------------------------------
-- Server version	8.0.30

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
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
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
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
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
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `departments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `departments_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `departments`
--

LOCK TABLES `departments` WRITE;
/*!40000 ALTER TABLE `departments` DISABLE KEYS */;
INSERT INTO `departments` VALUES (1,'Pengadaan, Pemberhentian, dan Informasi Kepegawaian','PPIK','2026-06-30 00:34:38','2026-06-30 00:34:38'),(2,'Mutasi dan Promosi','MUTPRO','2026-06-30 00:34:39','2026-06-30 00:34:39'),(3,'Penilaian Kinerja dan Evaluasi Kepegawaian','PPEK','2026-06-30 00:34:39','2026-06-30 00:34:39'),(4,'Bidang Pengembangan SDM','SDM','2026-06-30 00:34:39','2026-06-30 00:34:39'),(5,'UPT Penkom (Pengembangan Kompetensi)','PENKOM','2026-06-30 00:34:39','2026-06-30 00:34:39'),(6,'Sekretariat','SEKRETARIAT','2026-06-30 00:34:39','2026-06-30 00:34:39');
/*!40000 ALTER TABLE `departments` ENABLE KEYS */;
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
-- Table structure for table `guest_requests`
--

DROP TABLE IF EXISTS `guest_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `guest_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `guest_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `matched_department_id` bigint unsigned DEFAULT NULL,
  `accuracy_score` double NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `guest_requests_matched_department_id_foreign` (`matched_department_id`),
  CONSTRAINT `guest_requests_matched_department_id_foreign` FOREIGN KEY (`matched_department_id`) REFERENCES `departments` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `guest_requests`
--

LOCK TABLES `guest_requests` WRITE;
/*!40000 ALTER TABLE `guest_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `guest_requests` ENABLE KEYS */;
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
-- Table structure for table `keywords`
--

DROP TABLE IF EXISTS `keywords`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `keywords` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `department_id` bigint unsigned NOT NULL,
  `keyword_word` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `keywords_department_id_foreign` (`department_id`),
  CONSTRAINT `keywords_department_id_foreign` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `keywords`
--

LOCK TABLES `keywords` WRITE;
/*!40000 ALTER TABLE `keywords` DISABLE KEYS */;
INSERT INTO `keywords` VALUES (1,1,'pensiun','2026-06-30 00:34:39','2026-06-30 00:34:39'),(2,1,'resign','2026-06-30 00:34:39','2026-06-30 00:34:39'),(3,1,'berhenti','2026-06-30 00:34:39','2026-06-30 00:34:39'),(4,1,'nip','2026-06-30 00:34:39','2026-06-30 00:34:39'),(5,1,'pemberhentian','2026-06-30 00:34:39','2026-06-30 00:34:39'),(6,1,'pegawai baru','2026-06-30 00:34:39','2026-06-30 00:34:39'),(7,1,'cpns','2026-06-30 00:34:39','2026-06-30 00:34:39'),(8,1,'pppk','2026-06-30 00:34:39','2026-06-30 00:34:39'),(9,1,'rekrutmen','2026-06-30 00:34:39','2026-06-30 00:34:39'),(10,2,'mutasi','2026-06-30 00:34:39','2026-06-30 00:34:39'),(11,2,'pindah','2026-06-30 00:34:39','2026-06-30 00:34:39'),(12,2,'promosi','2026-06-30 00:34:39','2026-06-30 00:34:39'),(13,2,'jabatan','2026-06-30 00:34:39','2026-06-30 00:34:39'),(14,2,'pangkat','2026-06-30 00:34:39','2026-06-30 00:34:39'),(15,2,'golongan','2026-06-30 00:34:39','2026-06-30 00:34:39'),(16,2,'kenaikan pangkat','2026-06-30 00:34:39','2026-06-30 00:34:39'),(17,2,'karir','2026-06-30 00:34:39','2026-06-30 00:34:39'),(18,3,'kinerja','2026-06-30 00:34:39','2026-06-30 00:34:39'),(19,3,'evaluasi','2026-06-30 00:34:39','2026-06-30 00:34:39'),(20,3,'skp','2026-06-30 00:34:39','2026-06-30 00:34:39'),(21,3,'absensi','2026-06-30 00:34:39','2026-06-30 00:34:39'),(22,3,'nilai','2026-06-30 00:34:39','2026-06-30 00:34:39'),(23,3,'rapor','2026-06-30 00:34:39','2026-06-30 00:34:39'),(24,3,'disiplin','2026-06-30 00:34:39','2026-06-30 00:34:39'),(25,3,'pelanggaran','2026-06-30 00:34:39','2026-06-30 00:34:39'),(26,3,'hukuman','2026-06-30 00:34:39','2026-06-30 00:34:39'),(27,4,'pengembangan sdm','2026-06-30 00:34:39','2026-06-30 00:34:39'),(28,4,'sumber daya manusia','2026-06-30 00:34:39','2026-06-30 00:34:39'),(29,4,'hrd','2026-06-30 00:34:39','2026-06-30 00:34:39'),(30,4,'tugas belajar','2026-06-30 00:34:39','2026-06-30 00:34:39'),(31,4,'izin belajar','2026-06-30 00:34:39','2026-06-30 00:34:39'),(32,4,'kuliah','2026-06-30 00:34:39','2026-06-30 00:34:39'),(33,4,'beasiswa','2026-06-30 00:34:39','2026-06-30 00:34:39'),(34,4,'gelar akademik','2026-06-30 00:34:39','2026-06-30 00:34:39'),(35,4,'ijazah','2026-06-30 00:34:39','2026-06-30 00:34:39'),(36,4,'pencantuman gelar','2026-06-30 00:34:39','2026-06-30 00:34:39'),(37,4,'prakerin','2026-06-30 00:34:39','2026-06-30 00:34:39'),(38,4,'skripsi','2026-06-30 00:34:39','2026-06-30 00:34:39'),(39,4,'pelatihan','2026-06-30 00:34:39','2026-06-30 00:34:39'),(40,4,'workshop','2026-06-30 00:34:39','2026-06-30 00:34:39'),(41,4,'seminar','2026-06-30 00:34:39','2026-06-30 00:34:39'),(42,4,'kursus','2026-06-30 00:34:39','2026-06-30 00:34:39'),(43,5,'diklat','2026-06-30 00:34:39','2026-06-30 00:34:39'),(44,5,'bimtek','2026-06-30 00:34:39','2026-06-30 00:34:39'),(45,5,'sertifikasi','2026-06-30 00:34:39','2026-06-30 00:34:39'),(46,5,'training','2026-06-30 00:34:39','2026-06-30 00:34:39'),(47,5,'assessment','2026-06-30 00:34:39','2026-06-30 00:34:39'),(48,5,'uji kompetensi','2026-06-30 00:34:39','2026-06-30 00:34:39'),(49,5,'ukom','2026-06-30 00:34:39','2026-06-30 00:34:39'),(50,5,'talent pool','2026-06-30 00:34:39','2026-06-30 00:34:39'),(51,5,'profiling','2026-06-30 00:34:39','2026-06-30 00:34:39'),(52,5,'tes potensi','2026-06-30 00:34:39','2026-06-30 00:34:39'),(53,5,'psikotes','2026-06-30 00:34:39','2026-06-30 00:34:39'),(54,6,'surat','2026-06-30 00:34:39','2026-06-30 00:34:39'),(55,6,'undangan','2026-06-30 00:34:39','2026-06-30 00:34:39'),(56,6,'proposal','2026-06-30 00:34:39','2026-06-30 00:34:39'),(57,6,'arsip','2026-06-30 00:34:39','2026-06-30 00:34:39'),(58,6,'agenda','2026-06-30 00:34:39','2026-06-30 00:34:39'),(59,6,'legalisir','2026-06-30 00:34:39','2026-06-30 00:34:39'),(60,6,'keuangan','2026-06-30 00:34:39','2026-06-30 00:34:39'),(61,6,'perencanaan','2026-06-30 00:34:39','2026-06-30 00:34:39'),(62,6,'penelitian','2026-06-30 00:34:39','2026-06-30 00:34:39'),(63,6,'magang','2026-06-30 00:34:39','2026-06-30 00:34:39'),(64,6,'pkl','2026-06-30 00:34:39','2026-06-30 00:34:39'),(65,6,'siswa','2026-06-30 00:34:39','2026-06-30 00:34:39'),(66,6,'mahasiswa','2026-06-30 00:34:39','2026-06-30 00:34:39');
/*!40000 ALTER TABLE `keywords` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_06_17_074357_add_antrian_to_tamu_table',1),(5,'2026_06_18_045036_add_nik_to_tamu_table',2),(6,'2026_06_18_050125_add_queue_fields_to_tamu_table',3),(7,'2026_06_16_050149_create_departments_table',4),(8,'2026_06_16_050159_create_keywords_table',4),(9,'2026_06_16_050206_create_guest_requests_table',4),(10,'2026_06_30 add_feedback_to_tamu_table',5);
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
INSERT INTO `sessions` VALUES ('AymMBNsEAIZpfyUthBtE0n43XIOm6fHjL5DkelqC',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZVB1T3RDa0RobDZnUVYwM0Q4Q3hKUWk0ZFV3emFnTnhwWjhKODh5SSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mZWVkYmFjay8xIjtzOjU6InJvdXRlIjtzOjg6ImZlZWRiYWNrIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1782974443),('bGoYds92oyfzcWeEMQnv2vUDKR1d7o8JoGIMIalV',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZHBHRzJ4MVJwbjdPSmRiWEIzVGNzY2ViRlpaS3YzTlpHYlBRZWRpRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hbmp1bmdhbiI7czo1OiJyb3V0ZSI7czoxNDoiYW5qdW5nYW4uaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1782374705),('irFcPoAYFwINbv0qjLHAboLtsVIBm1tdu6oDAUoo',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ2pPTEFVZkc0MWtaZzBpVGtKcmMzaUZlTktUZHhmMUl1cmJrNXhmNSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hbmp1bmdhbiI7czo1OiJyb3V0ZSI7czoxNDoiYW5qdW5nYW4uaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1782657491),('NYYdy2AZuVzIPGDv8p55hHoZwopf9pFTWLGS7iAD',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoibHBKRzRCREZtSUU3M3N3SVBWaDI4TmtvdHVHZ3d0b3h3NmFPMTZOQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC90YW11IjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1782805230),('roeMSGj3X2ynqBR5xIoKpormUTS6fPZGRnKkBV2I',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiRWxZcEJoSW9IbHJidnoybnI3a2Nja3NSVkozZWFYTnhLZ21DcmQyRiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9mZWVkYmFjay8xIjtzOjU6InJvdXRlIjtzOjg6ImZlZWRiYWNrIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1782842474),('wrDZvzSvzJW007vIRdQQXs1HTeFD0TYxoMYlkHyP',NULL,'127.0.0.1','Thunder Client (https://www.thunderclient.com)','YTozOntzOjY6Il90b2tlbiI7czo0MDoiOXppUVdmWkMxTW53RE0zOG15Qk5OVEptRnNDZ0tWSmdFTnE2SDlhWiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',1782655805);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tamu`
--

DROP TABLE IF EXISTS `tamu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tamu` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_lengkap` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instansi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `keperluan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `bidang` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomor_antrian` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'waiting',
  `saran` text COLLATE utf8mb4_unicode_ci,
  `kemudahan_penggunaan` int DEFAULT NULL,
  `tampilan_sistem` int DEFAULT NULL,
  `kecepatan_sistem` int DEFAULT NULL,
  `stabilitas_sistem` int DEFAULT NULL,
  `keramahan_pegawai` int DEFAULT NULL,
  `kecepatan_pelayanan` int DEFAULT NULL,
  `kejelasan_informasi` int DEFAULT NULL,
  `kepuasan_keseluruhan` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tamu`
--

LOCK TABLES `tamu` WRITE;
/*!40000 ALTER TABLE `tamu` DISABLE KEYS */;
INSERT INTO `tamu` VALUES (1,'332873730000001','syafa','dpr','085813130093','mutasi',NULL,'1','2026-06-18','2026-06-17 22:54:42','2026-06-30 10:58:36','feedback_pelayanan',NULL,4,4,4,4,4,4,4,4),(2,'332873730000001','nabila','politeknik baja','085813130093','pengajuan magang',NULL,'2','2026-06-18','2026-06-17 23:12:31','2026-06-17 23:12:31','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(3,'332878780000004','aulia','kominfo','086537898990','pensiun',NULL,'3','2026-06-18','2026-06-17 23:19:17','2026-06-17 23:19:17','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(4,'3328090146780004','nisa','smk 1','086537890000','pengajuan magang',NULL,'1','2026-06-22','2026-06-22 10:31:12','2026-06-22 10:31:41','dipanggil',NULL,4,4,4,4,4,4,4,4),(5,'3328090146780004','nisa','smk 1','086537890000','konsultasi',NULL,'2','2026-06-22','2026-06-22 10:31:28','2026-06-22 10:31:38','dipanggil',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(6,'3328090146780002','jelda','smk 21 bandung','086537890000','pkl',NULL,'3','2026-06-22','2026-06-22 10:48:23','2026-06-22 10:48:23','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(7,'332873730000001','nabila','smk 01 surakarta','086537890000','pengajuan pkl',NULL,'1','2026-06-23','2026-06-23 06:18:15','2026-06-23 06:18:15','menunggu',NULL,4,4,4,4,4,4,4,4),(8,'3328090000000001','Budi','SMK 1','08123456789','Magang',NULL,'2','2026-06-23','2026-06-23 09:49:11','2026-06-23 09:49:11','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(9,'332873730000001','nabila','smk 01 surakarta','086537890000','pkl',NULL,'1','2026-06-24','2026-06-23 22:10:46','2026-06-23 22:10:46','menunggu',NULL,4,4,4,4,4,4,4,4),(10,'3328090146780008','Zelda','Kominfo','085678900009','Tujuan: Sekretariat (Pusat Informasi Umum) (Ket: Seminar)',NULL,'2','2026-06-24','2026-06-23 23:47:18','2026-06-23 23:47:18','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(11,'3328123456780009','Aulia','Kominfo','0867890985678','Tujuan: Sekretariat (Pusat Informasi Umum) (Ket: Pangkat)',NULL,'3','2026-06-24','2026-06-23 23:48:48','2026-06-23 23:48:48','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(12,'3328123456780009','Aulia','Bapeda','0867890985678','Tujuan: Sekretariat (Pusat Informasi Umum) (Ket: Pangkat)',NULL,'1','2026-06-25','2026-06-25 00:32:13','2026-06-25 00:32:13','menunggu',NULL,4,4,4,4,4,4,4,4),(13,'3328123456780009','Nabila','Bapeda','0867890985678','Tujuan: Sekretariat (Pusat Informasi Umum) (Ket: Workshop)',NULL,'2','2026-06-25','2026-06-25 01:05:05','2026-06-25 01:05:05','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(14,'3328090146780004','Nabila Nurul','Politeknik Baja Tegal','085813130093','Magang',NULL,'1','2026-06-28','2026-06-28 07:29:36','2026-06-28 07:29:36','menunggu',NULL,4,4,4,4,4,4,4,4),(15,'3328123456780009','Nabila','Smk','0867890985678','Tujuan: Sekretariat (Ket: PKL)',NULL,'1','2026-06-30','2026-06-30 00:35:50','2026-06-30 00:35:50','menunggu',NULL,4,4,4,4,4,4,4,4),(16,'3328123456780009','Nabila','Smk','0867890985678','Tujuan: Sekretariat (Ket: PKL SMK)',NULL,'2','2026-06-30','2026-06-30 00:36:33','2026-06-30 00:36:33','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(17,'3328123456780009','Nabila','Smp 1','0867890985678','Tujuan: Mutasi dan Promosi (Ket: Kenaikan Pangkat Guru Honorer)',NULL,'3','2026-06-30','2026-06-30 00:37:48','2026-06-30 00:37:48','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(18,'3328123456788008','nisa','dinas ketahanan pangan','0867890980000','Tujuan: Mutasi dan Promosi (Ket: mutasi)',NULL,'4','2026-06-30','2026-06-30 08:11:10','2026-06-30 08:11:10','menunggu',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(19,'3328080808080808','syafa','univ','082308230823','magang','SEKRETARIAT','1','2026-07-02','2026-07-02 03:35:00','2026-07-02 03:35:00','waiting',NULL,4,4,4,4,4,4,4,4),(20,'3328801600980027','Aul','setda','0811449900','keuangan','SEKRETARIAT','2','2026-07-02','2026-07-02 04:16:45','2026-07-02 04:16:45','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(21,'3328089377000083','Nis','univ','0887654778','pkl','SEKRETARIAT','3','2026-07-02','2026-07-02 04:28:36','2026-07-02 04:28:36','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(22,'3328080808080080','Aul','poltek','123123123123','pkl','SEKRETARIAT','4','2026-07-02','2026-07-02 04:35:28','2026-07-02 04:35:28','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(23,'8823232232338080','Aul','univ','123123123123','BAGUSSSSSS','SEKRETARIAT','5','2026-07-02','2026-07-02 04:36:40','2026-07-04 21:45:53','selesai',NULL,4,4,4,5,5,5,5,5),(24,'3328080080808080','Nisa','sma','080808080808','pkl','SEKRETARIAT','6','2026-07-02','2026-07-02 04:38:52','2026-07-04 22:00:30','selesai','bagusssssssssssss',3,3,4,2,4,4,4,4),(25,'3328080808008080','Aul','smk','0880080887','pkl','SEKRETARIAT','7','2026-07-02','2026-07-02 04:46:04','2026-07-02 04:46:04','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(26,'3328080808088080','Aul','smk 1','088008097654554','pkl','SEKRETARIAT','8','2026-07-02','2026-07-02 04:51:16','2026-07-02 04:51:16','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(27,'3328080808080880','Syafa','poltek','080808080808089','magang','SEKRETARIAT','9','2026-07-02','2026-07-02 04:57:34','2026-07-02 04:57:34','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(28,'3332808897967786','Sya','poltek','089765477','magang','SEKRETARIAT','10','2026-07-02','2026-07-02 05:00:01','2026-07-02 05:00:01','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(29,'3328033225566778','Aulia','politeknik','08763342211','magang','SEKRETARIAT','11','2026-07-02','2026-07-02 05:04:19','2026-07-02 05:04:19','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(30,'3328000889888888','Zelda Ammarsa','Politeknik Baja','0877283131','Magang','SEKRETARIAT','1','2026-07-03','2026-07-02 19:17:50','2026-07-02 19:17:50','waiting',NULL,4,4,4,4,4,4,4,4),(31,'3328099880077667','Nabila','Poltek','088990876587','Magang','SEKRETARIAT','2','2026-07-03','2026-07-02 19:23:07','2026-07-02 19:23:07','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(32,'3328028080003334','Annisa','Universitas','0880992217','Magang','SEKRETARIAT','3','2026-07-03','2026-07-02 19:32:19','2026-07-02 19:32:19','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(33,'3328098000876889','Aulia','Politeknik','08898089999','Penelitian','SEKRETARIAT','4','2026-07-03','2026-07-02 19:37:50','2026-07-02 19:37:50','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(34,'3328098970888080','Syafa','Dinas Pendidikan','082311111111111','sertifikasi','UPT PENKOM','1','2026-07-03','2026-07-02 19:40:34','2026-07-02 19:40:34','waiting',NULL,4,4,4,4,4,4,4,4),(35,'3328098000776597','Aul','Setda','089089999990','training','UPT PENKOM','2','2026-07-03','2026-07-02 19:43:13','2026-07-02 19:43:13','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(36,'3328098888888888','Zelda','Kominfo','0811234567','Ukom','UPT PENKOM','3','2026-07-03','2026-07-02 19:44:57','2026-07-02 19:44:57','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(37,'3328000000000000','Nisa','DPRD','80888888888','Sertifikasi','UPT PENKOM','4','2026-07-03','2026-07-02 19:54:25','2026-07-02 19:54:25','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(38,'3328090000998777','Zelda','Poltek','0998907769','Magang','SEKRETARIAT','1','2026-07-05','2026-07-04 17:39:40','2026-07-04 17:39:40','waiting',NULL,4,5,4,4,4,4,4,4),(39,'3328099988776600','Aul','Politeknik','088511662233','Magang','SEKRETARIAT','2','2026-07-05','2026-07-04 17:47:18','2026-07-04 17:47:18','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(40,'3328090909077780','Nabila','Universitas','0889970089','Magang','SEKRETARIAT','3','2026-07-05','2026-07-04 21:12:30','2026-07-04 21:12:30','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(41,'3328090999778800','Annisa','Univ','088997660','Magang','SEKRETARIAT','4','2026-07-05','2026-07-04 21:23:54','2026-07-04 21:23:54','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(42,'3328090809908000','Aulia','Poltek','088567890','BAGUSSSSSS','SEKRETARIAT','5','2026-07-05','2026-07-04 21:32:30','2026-07-04 21:45:53','selesai',NULL,4,4,4,5,5,5,5,5),(43,'3382088888888888','Syafa','Poltek','08888888888','beaasiswa','SEKRETARIAT','6','2026-07-05','2026-07-04 21:57:59','2026-07-04 22:00:30','selesai','bagusssssssssssss',3,3,4,2,4,4,4,4),(44,'3328080000000000','Sya','Poltek','08888888888','sertifikasi','UPT PENKOM','1','2026-07-05','2026-07-04 21:59:00','2026-07-04 21:59:00','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(45,'3328000000000000','IIM','DPRD','0888888888','Evaluasi','PPEK','1','2026-07-05','2026-07-04 22:30:29','2026-07-04 22:30:29','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(46,'3328000000000000','NISA','Setda','0089908889','Evaluasi','PPEK','2','2026-07-05','2026-07-04 22:40:41','2026-07-04 22:40:41','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(47,'3333333222222222','SYA','Dinas Pendidikan','080000000000','hukuman','PPEK','3','2026-07-05','2026-07-04 23:00:45','2026-07-04 23:19:26','selesai','BAGUSSSSSSSSS',4,4,5,5,3,4,5,3),(48,'3322222222222222','Zelda','Politeknik Baja','0808000000000','Magang','SEKRETARIAT','1','2026-07-06','2026-07-05 23:12:01','2026-07-05 23:15:02','selesai','BAGUSSSSSS',3,4,3,4,4,4,3,5),(49,'3328000000000000','Syafa','Poltek','088098080807','Seminar','Bidang Pengembangan SDM','1','2026-07-06','2026-07-05 23:20:51','2026-07-05 23:20:51','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(50,'3200000000000000','Aulia','Poltek','08080808808','Magang','SEKRETARIAT','2','2026-07-06','2026-07-05 23:27:57','2026-07-05 23:31:13','selesai','CUKUP SEKALI',2,3,3,3,3,2,2,3),(51,'3328888888888888','Nisa','Poltek','00889','Magang','SEKRETARIAT','3','2026-07-06','2026-07-06 07:46:58','2026-07-06 07:48:44','selesai','oke jugaaa',3,4,4,3,4,4,2,4),(52,'1234567890123456','Aulia Annisa','Bhakti Praja Adiwerna','089514498909','pkl','SEKRETARIAT','1','2026-07-07','2026-07-06 18:46:08','2026-07-06 18:46:08','waiting',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(53,'1234567890123456','Aulia Annisa','Bhakti Praja Adiwerna','089514498909','pkl','SEKRETARIAT','1','2026-07-08','2026-07-07 23:17:34','2026-07-07 23:20:16','selesai','Baik untuk pelayanannya',5,5,5,5,5,5,5,5),(54,'1234567891012134','Ade','Poltek Baja','0857299990000','Mutasi','MUTPRO','1','2026-07-08','2026-07-07 23:57:15','2026-07-08 00:00:03','selesai','Baik sekali',4,4,5,5,5,3,4,5);
/*!40000 ALTER TABLE `tamu` ENABLE KEYS */;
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
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-08 14:21:24
