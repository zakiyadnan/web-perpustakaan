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
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `level` enum('admin','user','siswa') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (3,'ujang','ujang','$2y$10$RsZzu9sZ6ZvDB1W88wxXou5JcCkJcS/9MIeaKHvyipp2u2KLRnjFy','siswa'),(4,'upin','upin','$2y$10$WUfty4pvYUd514FGPzhMTOIg5enVMvD2AB3Y2r7CWfjqlTqcIc21e','siswa'),(5,'evan','evan','$2y$10$iXyBEl9.p8ses2GcBjdHDu4ehOWxJ8azrE8pOLHSAAvtwk4bkzfjm','siswa'),(6,'ical','ical','$2y$10$9i7//khfHZWB34Lnbg.TIOeOCYXyyeRh.CQAq3o/q00BjVBvKEVmi','siswa'),(7,'ihsan','ihsan','$2y$10$i9qOXWvsKsrsOmyU8rPabOWODxXk5MEXQowpGFzL6LdO5zi6v8hm6','siswa'),(8,'zaky','zaky','$2y$10$aUPEKun0E4Krc4R9f.eitO73KIkfUf2MYWcwVQCYJklQrmeB5kU2S','admin'),(10,'yono','siswa','$2y$10$w4D7UvmLzYyk7taAVzhipex3PDIEkg5B8z9w05IMCpNbSIJ3DRhZy','siswa'),(11,'jihan','jihan','$2y$10$pIOqhMsbh7cc08cqi6o9ceKiVSLqZ1Gs.s3Nj6CdhTLpg3ZPDBq/u','siswa'),(16,'farhan','farhan','$2y$10$JCOdYCTVWxwlZuVtJA6ScOESfEexrR8kd9cbFoyg2LgmqGCdLGsaK','user'),(17,'galuh','galuh','$2y$10$RaIyXxzAH3ACmEEb1jXjtOokazHkc8XlxF8ZrZF3c8bnZR0KUG9zK','siswa'),(18,'bagas','bagas','$2y$10$i8AzFVCx.2dL4CXp4ilfgucPWIEI.xCQ0IsKA7pPTYv8mI8e7p8iy','siswa'),(19,'lola  febyola','lola','$2y$10$uztzaSJnxOey.WNqS6YF4OZCFw1lgRjP9ztW8QCloqA515HPQRHcS','siswa'),(20,'sidik','sidik','$2y$10$Zgsah/CyyFmcv.YWy8hime8VtE13z6DbysXN2ElHfekRaE4zwHare','siswa'),(21,'adli','adli','$2y$10$A8GIema7.EzEM2kKnUSdNerK/1NMJhEFwzHaVOg7hNypFEjbn9D6W','siswa'),(22,'ibnu','ibnu','$2y$10$QTCu6u.4pCyBa2CkHfiC2u/HF.GAMQY4ZNAdZ8qdI51qUZY/DmKi6','user'),(23,'wanto sudirman','wanto','$2y$10$P2PfxaxuXX6sQod7rKXA2urZfpOPmz8P4.Cs6SAkfiBUArMBuFQIq','siswa'),(24,'yoga','yoga','$2y$10$L2G6oYoXbj9tYSeV3aZKTuOTpMPRyYzFflHARnTohFmLUiV17x3/u','siswa'),(25,'zaidan','zaidan','$2y$10$LR.OVdxnUC2/y5Jv.HlaWeYeZnHI8TY8BgNCS7k1Jmeop5ksCBLHi','user'),(26,'annisa','annisa','$2y$10$L3TmIt2zF88R4v1p9lj/C.mcsrWOV.cbG27qa2.24540yav2LLIUe','siswa'),(27,'deny','deny','$2y$10$r0.XU8S2uL/LiHCNN2gW1.pu7S91fBsdPMUvHh/KK5.epasAuWziO','siswa'),(28,'rizki','rizki','$2y$10$F55zjS17yaeeOj1IXgq6peN3o49AtvAbw1jjJHD.v3yJi.MeSP3Hi','siswa'),(29,'rahma','rahma','$2y$10$t8ke1WDSBAGg71btf4lYzuJ8tT3GsvsvlCsmyoH5CPc6Dd5pmjFUS','siswa'),(30,'kiki','kiki','$2y$10$ARopyXc6YH3mPuRIb1K9ZeXhsDBEwgcrXeNKtdtr.yZdammcGJaee','siswa'),(31,'mila','mila','$2y$10$Dw3Fe.7JRlyTYEBQIV/nmOpH4GUz4RioV7HD5xfutlZ41itDtJ1IC','siswa');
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

-- Dump completed on 2025-08-21 13:38:04
