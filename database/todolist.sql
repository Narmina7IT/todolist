-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: todolist
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `CATEGORIES`
--

DROP TABLE IF EXISTS `CATEGORIES`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `CATEGORIES` (
  `idCategory` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(20) NOT NULL,
  PRIMARY KEY (`idCategory`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `CATEGORIES`
--

LOCK TABLES `CATEGORIES` WRITE;
/*!40000 ALTER TABLE `CATEGORIES` DISABLE KEYS */;
INSERT INTO `CATEGORIES` VALUES (1,'Work'),(2,'Study'),(3,'Personal');
/*!40000 ALTER TABLE `CATEGORIES` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `LEVELS`
--

DROP TABLE IF EXISTS `LEVELS`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `LEVELS` (
  `idLevel` int(11) NOT NULL AUTO_INCREMENT,
  `level` varchar(20) NOT NULL,
  PRIMARY KEY (`idLevel`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `LEVELS`
--

LOCK TABLES `LEVELS` WRITE;
/*!40000 ALTER TABLE `LEVELS` DISABLE KEYS */;
INSERT INTO `LEVELS` VALUES (1,'Easy'),(2,'Medium'),(3,'Hard');
/*!40000 ALTER TABLE `LEVELS` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `PRIORITIES`
--

DROP TABLE IF EXISTS `PRIORITIES`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `PRIORITIES` (
  `idPriority` int(11) NOT NULL AUTO_INCREMENT,
  `priority` varchar(50) NOT NULL,
  PRIMARY KEY (`idPriority`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `PRIORITIES`
--

LOCK TABLES `PRIORITIES` WRITE;
/*!40000 ALTER TABLE `PRIORITIES` DISABLE KEYS */;
INSERT INTO `PRIORITIES` VALUES (1,'Very Important'),(2,'Important'),(3,'Neutral'),(4,'Not Important'),(5,'You Don\'t Have To');
/*!40000 ALTER TABLE `PRIORITIES` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `STATUSES`
--

DROP TABLE IF EXISTS `STATUSES`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `STATUSES` (
  `idStatus` int(11) NOT NULL AUTO_INCREMENT,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`idStatus`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `STATUSES`
--

LOCK TABLES `STATUSES` WRITE;
/*!40000 ALTER TABLE `STATUSES` DISABLE KEYS */;
INSERT INTO `STATUSES` VALUES (1,'Pending'),(2,'In Progress'),(3,'Completed'),(4,'Cancelled');
/*!40000 ALTER TABLE `STATUSES` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `TAGS`
--

DROP TABLE IF EXISTS `TAGS`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `TAGS` (
  `idTag` int(11) NOT NULL AUTO_INCREMENT,
  `tag` varchar(20) NOT NULL,
  PRIMARY KEY (`idTag`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `TAGS`
--

LOCK TABLES `TAGS` WRITE;
/*!40000 ALTER TABLE `TAGS` DISABLE KEYS */;
INSERT INTO `TAGS` VALUES (1,'Urgent'),(2,'Exam'),(3,'Home'),(4,'Programming'),(5,'Shopping');
/*!40000 ALTER TABLE `TAGS` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `TASKS`
--

DROP TABLE IF EXISTS `TASKS`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `TASKS` (
  `idTask` int(11) NOT NULL AUTO_INCREMENT,
  `taskTitle` varchar(255) NOT NULL,
  `taskDescription` text DEFAULT NULL,
  `taskDueDate` date DEFAULT NULL,
  `idPriority` int(11) NOT NULL,
  `idStatus` int(11) NOT NULL,
  `idCategory` int(11) NOT NULL,
  `idLevel` int(11) NOT NULL,
  `createdAt` datetime NOT NULL DEFAULT current_timestamp(),
  `updatedAt` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `isArchived` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`idTask`),
  KEY `idPriority` (`idPriority`),
  KEY `idStatus` (`idStatus`),
  KEY `idCategory` (`idCategory`),
  KEY `idLevel` (`idLevel`),
  CONSTRAINT `TASKS_ibfk_1` FOREIGN KEY (`idPriority`) REFERENCES `PRIORITIES` (`idPriority`),
  CONSTRAINT `TASKS_ibfk_2` FOREIGN KEY (`idStatus`) REFERENCES `STATUSES` (`idStatus`),
  CONSTRAINT `TASKS_ibfk_3` FOREIGN KEY (`idCategory`) REFERENCES `CATEGORIES` (`idCategory`),
  CONSTRAINT `TASKS_ibfk_4` FOREIGN KEY (`idLevel`) REFERENCES `LEVELS` (`idLevel`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `TASKS`
--

LOCK TABLES `TASKS` WRITE;
/*!40000 ALTER TABLE `TASKS` DISABLE KEYS */;
INSERT INTO `TASKS` VALUES (4,'math final exam preparation','',NULL,1,3,2,2,'2026-12-23 15:38:07','2026-12-23 17:23:20',0),(8,'Test tags','','2026-12-01',2,2,3,2,'2026-12-23 15:38:07','2026-12-23 17:23:03',0),(9,'Test tags',NULL,'2026-12-01',3,2,3,2,'2026-12-23 15:38:07','2026-12-23 15:38:07',0),(10,'Test tags',NULL,'2026-12-02',3,2,3,2,'2026-12-23 15:38:07','2026-12-23 17:44:57',0),(11,'do electricity(done)','ooo my go','2026-12-24',5,3,2,2,'2026-12-23 15:38:07','2026-12-24 22:20:52',0);
/*!40000 ALTER TABLE `TASKS` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `TASKS_TAGS`
--

DROP TABLE IF EXISTS `TASKS_TAGS`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `TASKS_TAGS` (
  `idTask` int(11) NOT NULL,
  `idTag` int(11) NOT NULL,
  PRIMARY KEY (`idTask`,`idTag`),
  KEY `idTag` (`idTag`),
  CONSTRAINT `TASKS_TAGS_ibfk_1` FOREIGN KEY (`idTask`) REFERENCES `TASKS` (`idTask`),
  CONSTRAINT `TASKS_TAGS_ibfk_2` FOREIGN KEY (`idTag`) REFERENCES `TAGS` (`idTag`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `TASKS_TAGS`
--

LOCK TABLES `TASKS_TAGS` WRITE;
/*!40000 ALTER TABLE `TASKS_TAGS` DISABLE KEYS */;
INSERT INTO `TASKS_TAGS` VALUES (8,4),(8,5),(9,2),(10,1),(10,2),(10,3),(10,4),(11,2),(11,3),(11,4);
/*!40000 ALTER TABLE `TASKS_TAGS` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-24 22:26:51
