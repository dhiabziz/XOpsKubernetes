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
  `cv_path` varchar(50) NOT NULL,
  `video_path` varchar(50) DEFAULT NULL,
  `status` enum('accepted','rejected','waiting') NOT NULL DEFAULT 'waiting',
  `status_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`lamaran_id`),
  KEY `user_id` (`user_id`),
  KEY `lowongan_id` (`lowongan_id`),
  CONSTRAINT `lamaran_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  CONSTRAINT `lamaran_ibfk_2` FOREIGN KEY (`lowongan_id`) REFERENCES `lowongan` (`lowongan_id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lamaran`
--

LOCK TABLES `lamaran` WRITE;
/*!40000 ALTER TABLE `lamaran` DISABLE KEYS */;
INSERT INTO `lamaran` VALUES
(1,1,1,'files/cv1.pdf','files/video1.mp4','waiting',NULL,'2024-10-19 08:46:59'),
(2,2,2,'files/cv2.pdf',NULL,'waiting',NULL,'2024-10-19 08:46:59'),
(3,3,3,'files/cv3.pdf','files/video3.mp4','waiting',NULL,'2024-10-19 08:46:59'),
(4,4,4,'files/cv4.pdf',NULL,'waiting',NULL,'2024-10-19 08:46:59'),
(5,9,5,'files/cv5.pdf','files/video5.mp4','waiting',NULL,'2024-10-19 08:46:59'),
(6,10,6,'files/cv6.pdf',NULL,'waiting',NULL,'2024-10-19 08:46:59'),
(7,1,7,'files/cv7.pdf','files/video7.mp4','accepted','Great qualifications.','2024-10-19 08:46:59'),
(8,2,8,'files/cv8.pdf',NULL,'rejected','Not a good fit.','2024-10-19 08:46:59'),
(9,3,9,'files/cv9.pdf','files/video9.mp4','waiting',NULL,'2024-10-19 08:46:59'),
(10,4,10,'files/cv10.pdf',NULL,'waiting',NULL,'2024-10-19 08:46:59');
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
  `jenis_pekerjaan` varchar(30) DEFAULT NULL,
  `jenis_lokasi` enum('on-site','hybrid','remote') NOT NULL,
  `is_open` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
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
(1,5,'Software Engineer','Developing scalable software solutions.','Full-time','on-site',1,'2024-10-19 08:46:47','2024-10-19 08:46:47'),
(2,5,'Data Scientist','Analyze large datasets to drive business decisions.','Full-time','hybrid',1,'2024-10-19 08:46:47','2024-10-19 08:46:47'),
(3,6,'Product Manager','Lead product development and lifecycle.','Full-time','remote',1,'2024-10-19 08:46:47','2024-10-19 08:46:47'),
(4,9,'UX Designer','Design user interfaces and experiences.','Full-time','on-site',1,'2024-10-19 08:46:47','2024-10-19 08:46:47'),
(5,7,'DevOps Engineer','Automate cloud infrastructure.','Contract','hybrid',1,'2024-10-19 08:46:47','2024-10-19 08:46:47'),
(6,7,'Marketing Specialist','Drive digital marketing campaigns.','Full-time','remote',1,'2024-10-19 08:46:47','2024-10-19 08:46:47'),
(7,8,'QA Engineer','Test and ensure the quality of software.','Part-time','on-site',1,'2024-10-19 08:46:47','2024-10-19 08:46:47'),
(8,1,'Frontend Developer','Build user-friendly web interfaces.','Full-time','hybrid',1,'2024-10-19 08:46:47','2024-10-19 08:46:47'),
(9,6,'Backend Developer','Develop server-side logic and APIs.','Contract','remote',1,'2024-10-19 08:46:47','2024-10-19 08:46:47'),
(10,3,'HR Manager','Manage human resources and recruitment.','Full-time','on-site',1,'2024-10-19 08:46:47','2024-10-19 08:46:47');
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
  `password` varchar(30) NOT NULL,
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
(1,'alice@example.com','password1','jobseeker','Alice Johnson'),
(2,'bob@example.com','password2','jobseeker','Bob Smith'),
(3,'charlie@example.com','password3','jobseeker','Charlie Brown'),
(4,'dave@example.com','password4','jobseeker','Dave White'),
(5,'emma@company.com','password5','company','Emma Corp'),
(6,'frank@company.com','password6','company','Frank Enterprises'),
(7,'grace@company.com','password7','company','Grace Tech'),
(8,'harry@company.com','password8','company','Harry Solutions'),
(9,'irene@example.com','password9','jobseeker','Irene Taylor'),
(10,'jack@example.com','password10','jobseeker','Jack Daniels');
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

-- Dump completed on 2024-10-19 15:48:42
