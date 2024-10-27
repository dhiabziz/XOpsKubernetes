/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.5.2-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: linkinpurrydb
-- ------------------------------------------------------
-- Server version	11.5.2-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `attachmentlowongan`
--

DROP TABLE IF EXISTS `attachmentlowongan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `attachmentlowongan` (
  `attachment_id` int(11) NOT NULL AUTO_INCREMENT,
  `lowongan_id` int(11) NOT NULL,
  `file_path` varchar(50) NOT NULL,
  PRIMARY KEY (`attachment_id`),
  KEY `lowongan_id` (`lowongan_id`),
  CONSTRAINT `attachmentlowongan_ibfk_1` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan` (`lowongan_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attachmentlowongan`
--

LOCK TABLES `attachmentlowongan` WRITE;
/*!40000 ALTER TABLE `attachmentlowongan` DISABLE KEYS */;
INSERT INTO `attachmentlowongan` VALUES
(1,1,'files/job1_attachment1.pdf'),
(2,1,'files/job1_attachment2.pdf'),
(3,2,'files/job2_attachment1.pdf'),
(4,3,'files/job3_attachment1.pdf'),
(5,4,'files/job4_attachment1.pdf'),
(6,5,'files/job5_attachment1.pdf'),
(7,6,'files/job6_attachment1.pdf'),
(8,7,'files/job7_attachment1.pdf'),
(9,8,'files/job8_attachment1.pdf'),
(10,9,'files/job9_attachment1.pdf');
/*!40000 ALTER TABLE `attachmentlowongan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `companydetail`
--

DROP TABLE IF EXISTS `companydetail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `companydetail` (
  `user_id` int(11) NOT NULL,
  `lokasi` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  PRIMARY KEY (`user_id`),
  CONSTRAINT `companydetail_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `companydetail`
--

LOCK TABLES `companydetail` WRITE;
/*!40000 ALTER TABLE `companydetail` DISABLE KEYS */;
INSERT INTO `companydetail` VALUES
(1,'New York, NY','Headquartered in NYC with global branches.'),
(2,'Los Angeles, CA','Pioneers in e-commerce platforms.'),
(3,'Chicago, IL','Innovators in digital advertising solutions.'),
(4,'San Francisco, CA','A startup revolutionizing online retail.'),
(5,'New York, NY','A leading provider of software solutions.'),
(6,'Los Angeles, CA','Innovative enterprise in the tech industry.'),
(7,'Chicago, IL','Tech company focused on AI and machine learning.'),
(8,'San Francisco, CA','Providing cutting-edge software services.'),
(9,'Seattle, WA','Corporate solutions for modern businesses.'),
(10,'Austin, TX','Specializing in cloud-based platforms.');
/*!40000 ALTER TABLE `companydetail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lamaran`
--

DROP TABLE IF EXISTS `lamaran`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lamaran` (
  `lamaran_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `lowongan_id` int(11) NOT NULL,
  `cv_path` varchar(100) NOT NULL,
  `video_path` varchar(100) DEFAULT NULL,
  `status` enum('accepted','rejected','waiting') NOT NULL DEFAULT 'waiting',
  `status_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`lamaran_id`),
  KEY `user_id` (`user_id`),
  KEY `lowongan_id` (`lowongan_id`),
  CONSTRAINT `lamaran_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `lamaran_ibfk_2` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan` (`lowongan_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lamaran`
--

LOCK TABLES `lamaran` WRITE;
/*!40000 ALTER TABLE `lamaran` DISABLE KEYS */;
INSERT INTO `lamaran` VALUES
(1,1,1,'assets/pdf/cv1.pdf','assets/videos/video1.mp4','waiting',NULL,'2024-10-01 03:00:00'),
(2,2,1,'assets/pdf/cv2.pdf',NULL,'waiting',NULL,'2024-10-02 04:15:00'),
(3,2,2,'assets/pdf/cv2.pdf',NULL,'accepted','Your qualifications are impressive and align well with our requirements, making you a strong candidate for the position.','2024-10-03 02:30:00'),
(4,3,3,'assets/pdf/cv3.pdf','assets/videos/video3.mp4','waiting',NULL,'2024-10-04 07:45:00'),
(5,4,4,'assets/pdf/cv4.pdf',NULL,'waiting',NULL,'2024-10-05 01:20:00'),
(6,9,5,'assets/pdf/cv5.pdf','assets/videos/video5.mp4','waiting',NULL,'2024-10-06 09:00:00'),
(7,10,6,'assets/pdf/cv6.pdf',NULL,'waiting',NULL,'2024-10-07 05:30:00'),
(8,1,7,'assets/pdf/cv7.pdf','assets/videos/video7.mp4','accepted','Your qualifications are impressive and align well with our requirements, making you a strong candidate for the position.','2024-10-08 03:05:00'),
(9,2,8,'assets/pdf/cv8.pdf',NULL,'rejected','After careful consideration, we believe your experience does not fully match the specific needs of our team at this time.','2024-10-09 08:20:00'),
(10,3,9,'assets/pdf/cv9.pdf','assets/videos/video9.mp4','waiting',NULL,'2024-10-10 02:50:00'),
(11,4,10,'assets/pdf/cv10.pdf',NULL,'waiting',NULL,'2024-10-11 06:35:00');
/*!40000 ALTER TABLE `lamaran` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lowongan`
--

DROP TABLE IF EXISTS `lowongan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lowongan` (
  `lowongan_id` int(11) NOT NULL AUTO_INCREMENT,
  `company_id` int(11) NOT NULL,
  `posisi` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `jenis_pekerjaan` enum('part-time','full-time','internship') NOT NULL,
  `jenis_lokasi` enum('on-site','hybrid','remote') NOT NULL,
  `is_open` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`lowongan_id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `lowongan_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lowongan`
--

LOCK TABLES `lowongan` WRITE;
/*!40000 ALTER TABLE `lowongan` DISABLE KEYS */;
INSERT INTO `lowongan` VALUES
(1,5,'Software Engineer','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','full-time','on-site',1,'2024-01-10 02:00:00','2024-01-10 02:00:00'),
(2,5,'Data Scientist','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','full-time','hybrid',1,'2024-02-15 03:30:00','2024-02-15 03:30:00'),
(3,6,'Product Manager','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','full-time','remote',1,'2024-03-05 04:45:00','2024-03-05 04:45:00'),
(4,9,'UX Designer','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','part-time','on-site',1,'2024-01-20 01:15:00','2024-01-20 01:15:00'),
(5,7,'DevOps Engineer','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','internship','hybrid',1,'2024-04-01 07:00:00','2024-04-01 07:00:00'),
(6,7,'Marketing Specialist','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','full-time','remote',1,'2024-02-28 05:00:00','2024-02-28 05:00:00'),
(7,8,'QA Engineer','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','part-time','on-site',1,'2024-03-15 06:30:00','2024-03-15 06:30:00'),
(8,1,'Frontend Developer','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','full-time','hybrid',1,'2024-01-25 09:45:00','2024-01-25 09:45:00'),
(9,6,'Backend Developer','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','internship','remote',1,'2024-02-10 08:15:00','2024-02-10 08:15:00'),
(10,3,'HR Manager','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.','full-time','on-site',1,'2024-03-20 10:00:00','2024-03-20 10:00:00');
/*!40000 ALTER TABLE `lowongan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `role` enum('jobseeker','company') NOT NULL DEFAULT 'jobseeker',
  `nama` varchar(50) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES
(1,'alice@example.com','$2y$10$OUWhP4tE1QKk36hWzE8idOnvs9liIyh1sH/K2fpi2ocsWX8ye33e2','jobseeker','Alice Johnson'),
(2,'bob@example.com','$2y$10$3WOE8bDMQ2HFlP46lpi1veCRMLmQ/leX3IgxiPLf5wq67qjtlPLJC','jobseeker','Bob Smith'),
(3,'charlie@example.com','$2y$10$M45FMfYtAmFZNZD.XT3jOeZiUFHf3FUFhGEqdZqHwNoAo7OQk8jtK','jobseeker','Charlie Brown'),
(4,'dave@example.com','$2y$10$9pcws8b8QBhZhlx8rbTcCeb.rxw8Aq6vv62Ql6tTAJ47nY/TfDphy','jobseeker','Dave White'),
(5,'emma@company.com','$2y$10$XIt8rccLsGxE17r2hL0SPePFSsxfi21dE9LP43mQjA1pZs2MsZoqO','company','Emma Corp'),
(6,'frank@company.com','$2y$10$gWGvQNoVkZTQw8WbXi47Feh7IFRpqtOqrFVMh7G6Lkv.EdfJXZJAi','company','Frank Enterprises'),
(7,'grace@company.com','$2y$10$3iAxTPe6zFQ1GqyvxA4cLO4.efcX3jk6UunIZkqgdTaN6XOwc8Axm','company','Grace Tech'),
(8,'harry@company.com','$2y$10$l/eh78.TQNENVnhjxttMkO..QrDBnZgmXzto/IvP2zManeoCY1JQa','company','Harry Solutions'),
(9,'irene@example.com','$2y$10$cTeuADy7RuLzdnm043jx9OQ7WHdbIxSsWjbsE8qVfylq0LbgE6/0y','jobseeker','Irene Taylor'),
(10,'jack@example.com','$2y$10$rDK5JtdY27N9yy7fno5roeqepkdfS5nvm56RDhWTTYJj8g0VjQw0i','jobseeker','Jack Daniels');
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2024-10-27 12:14:24
