CREATE DATABASE  IF NOT EXISTS `perpustakaan_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `perpustakaan_db`;
-- MySQL dump 10.13  Distrib 8.0.42, for Win64 (x86_64)
--
-- Host: localhost    Database: perpustakaan_db
-- ------------------------------------------------------
-- Server version	8.0.42

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `anggota`
--

DROP TABLE IF EXISTS `anggota`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anggota` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) DEFAULT NULL,
  `jk` enum('L','P') NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `nisn` varchar(20) DEFAULT NULL,
  `kelas` varchar(20) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anggota`
--

LOCK TABLES `anggota` WRITE;
/*!40000 ALTER TABLE `anggota` DISABLE KEYS */;
INSERT INTO `anggota` VALUES (1,'Rara Wulandari','P','Rani',NULL,'10001','X IPA 1','Jl. Melati 1','88888888888'),(2,'Andi Prasetyo','L',NULL,NULL,'10002','X IPA 2','Jl. Kenanga 2',NULL),(3,'Siti Nurhaliza','L',NULL,NULL,'10003','XI IPS 1','Jl. Cempaka 3',NULL),(4,'Dimas Hidayat','L',NULL,NULL,'10004','XII IPA','Jl. Mawar 4',NULL),(5,'Lina Sari','L',NULL,NULL,'10005','X IPA 3','Jl. Anggrek 5',NULL),(6,'Rudi Hartono','L','ujang',NULL,'10006','XI IPA 2','Jl. Dahlia 6',NULL),(7,'Ayu Lestari','L',NULL,NULL,'10007','X IPS 1','Jl. Flamboyan 7',NULL),(8,'Budi Santoso','L','budi',NULL,'10008','XI IPA 1','Jl. Teratai 8','55555'),(9,'Mega Purnama','L','mega ',NULL,'10009','XII IPS','Jl. Kamboja 9','34345454'),(10,'Hasan Basri','L','hasan',NULL,'10010','X IPA 4','Jl. Sawo 10','111111'),(11,'siti','P','siti mawar','$2y$10$hKkWnp8iRgZ4rfhZyGJ.CeH9SnFwzBsmW2nHnSTCFfzYXZxraPN5G','3243242435','11','tambun','2222222'),(13,'ujang','L','ujang mandor',NULL,'78667687676','12 TKR','buek raya','09775636546'),(14,'galuh udin','L','galuh',NULL,'78667687676','12 tkj','bulak','6666666'),(15,'evan umar','L','evan',NULL,'222222','11 tsm','bekasi','555555'),(16,'lola febyola','P','lola',NULL,'77777','10 tkj','tambun','2222222'),(17,'wanto sudirman','L','wanto',NULL,'456355435','12 TKR','jakarta','34545454'),(18,'yoga','L','yoga',NULL,'3333333','12 tsm','bekasi','222222'),(19,'annisa','P','annisa','$2y$10$.JppGO90lY6i6pTQO4f/AeK7JKzgapg/8CAKNdRX77Q3nWtj3Ymn2','45546546','12 TKJ','bekasi','086576578'),(20,'rahma','L','rahma',NULL,NULL,'','',''),(21,'kiki','L','kiki',NULL,NULL,'','',''),(22,'mila','L','mila',NULL,'222222','12 RPL','jakarta','078679679');
/*!40000 ALTER TABLE `anggota` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-21 13:38:05
