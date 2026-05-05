-- MySQL dump 10.13  Distrib 8.0.45, for Linux (x86_64)
--
-- Host: localhost    Database: mvc
-- ------------------------------------------------------
-- Server version	8.0.45-0ubuntu0.24.04.1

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
-- Table structure for table `personas`
--

DROP TABLE IF EXISTS `personas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personas`
--

LOCK TABLES `personas` WRITE;
/*!40000 ALTER TABLE `personas` DISABLE KEYS */;
INSERT INTO `personas` VALUES (1,'nombre1'),(2,'nombre2');
/*!40000 ALTER TABLE `personas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tareas`
--

DROP TABLE IF EXISTS `tareas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tareas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `texto` varchar(20) DEFAULT NULL,
  `estado` enum('pendiente','iniciada','finalizada') DEFAULT NULL,
  `autor` varchar(55) DEFAULT NULL,
  `tema` varchar(55) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `user_id` int NOT NULL,
  `prioridad` enum('1','2','3','4','5') DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_usuario` (`user_id`),
  CONSTRAINT `id_usuario` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tareas`
--

LOCK TABLES `tareas` WRITE;
/*!40000 ALTER TABLE `tareas` DISABLE KEYS */;
INSERT INTO `tareas` VALUES (2,'cocinar','finalizada','zainab','hogar','2026-01-12',2,'1'),(4,'Hacer Pilates','finalizada','Kaoutar','Deporte','2026-01-15',1,'1'),(5,'tarea 1','finalizada','leila','hogar','2026-12-12',5,'1'),(7,'tarea4','finalizada','Personal','deporte','2026-01-26',6,'1'),(20,'tarea9','finalizada','leila','dwes','2026-02-12',7,'1'),(21,'DWES','finalizada','Kaoutar','Deures','2026-02-18',2,'5');
/*!40000 ALTER TABLE `tareas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `rol` enum('admin','user','observador','supervisor') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'admin','$2y$10$Kd4vmfsrbEHkBVFz8DkPW.nigcYBwzxfiDr/4XzuXUaN7aE0op9xG','admin'),(2,'user','$2y$10$lIffV/6Mv2vycl2K5.Bb5.zLjoKlfeqtBNKyOrZe8QRrm3oYR5SRq','user'),(5,'observador','$2y$10$77FsjrZJH/5Cu78B3YD03.GDrlc2uVE8TxEFOtdaJV0xE.0mT4duy','observador'),(6,'usuario1','$2y$10$nq4F2ZI5goYCI1KtEbjEzu7EMTg6P7FvhEB8FvsaV4g4wVS.FBhQa','observador'),(7,'usuario2','$2y$10$LoDQtLxCqhZrt1Km0CxuCOWahJmUj9n64VH9up65ZgEzG8NXb03wK','user'),(8,'usuario3','$2y$10$Tny62u.IRKHje6OCNCEmxerOYzE5mn1dMlck/r4QJxbwQY9A5YyqW','observador'),(9,'admin2','$2y$10$Jn8F2fDQdFHy9Ke8VcVj8.diTIU1Bx68QyjSyTMQWV4ELnhSt5HEC','admin'),(10,'usuario_normal','$2y$10$wvNPs1oPPsZUzN87Afj7de6wVzXbn7VwTFDLMPl5d7Qz6dEzzYa7m','observador'),(11,'admin3','$2y$10$jpmQVJtYc.jHi9lD9//ZRO9HQb6.abUXwot/fg9Yc95KPOKa8AIL2','admin'),(12,'supervisor','$2y$10$Q4ppfRHUdIFsGRnOFKxtquwTVYeys6HKkOdbbCn2w/bgNWnCb6G3q','observador'),(13,'supervisor1','$2y$10$RBBtgRJvsAIG7V0TM3hIwumvHtxUJMdiog4u2RdIiuEjAmYScqzb2','supervisor'),(14,'manu','$2y$10$KRDjBc54fooooURJBPrgD.R9g9yuRWqNF0K9rOPiLHmCINmZQsJYe','supervisor');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-05 19:28:27
