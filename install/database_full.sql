-- MySQL dump 10.13  Distrib 8.0.40, for macos12.7 (arm64)
--
-- Host: 127.0.0.1    Database: ozone_realestate
-- ------------------------------------------------------
-- Server version	8.0.40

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
-- Current Database: `ozone_realestate`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `ozone_realestate` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `ozone_realestate`;

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `blogs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `author_id` int unsigned DEFAULT NULL,
  `title` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(240) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'General',
  `tags` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published','archived') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `views` int unsigned NOT NULL DEFAULT '0',
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_blog_author` (`author_id`),
  CONSTRAINT `fk_blog_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blogs`
--

LOCK TABLES `blogs` WRITE;
/*!40000 ALTER TABLE `blogs` DISABLE KEYS */;
INSERT INTO `blogs` VALUES (1,1,'How to Price Your Gurugram Flat in 2026','price-gurugram-flat-2026','A practical guide to pricing residential inventory across Golf Course Road and New Gurugram.','<p>Pricing well is the fastest way to attract serious buyers. Start with recent comparable sales in your micro-market, then adjust for floor, view, furnishing, and parking.</p><p>Ozone listings that include clear photos and transparent pricing receive up to 3× more inquiries.</p>','https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1200&q=80','Guides','pricing,gurugram','published',0,'2026-11-30 13:18:05','2026-11-30 07:48:05','2026-11-30 07:48:05'),(2,1,'Rent vs Buy: What NCR Families Should Consider','rent-vs-buy-ncr','Break-even maths, lifestyle fit, and when renting still wins.','<p>Buying builds equity, but renting preserves liquidity. Map your 5-year plan, EMI comfort, and transferability before you decide.</p>','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80','Insights','rent,buy','published',0,'2026-11-30 13:18:05','2026-11-30 07:48:05','2026-11-30 07:48:05'),(3,1,'7 Photo Tips That Sell Homes Faster','photo-tips-sell-homes','Light, angles, and staging that make listings convert.','<p>Shoot during golden hour, declutter surfaces, and always include a hero exterior shot plus kitchen and primary bedroom.</p>','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200&q=80','Marketing','photos,listing','published',0,'2026-11-30 13:18:05','2026-11-30 07:48:05','2026-11-30 07:48:05');
/*!40000 ALTER TABLE `blogs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contact_messages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','read','replied') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorites` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `property_id` int unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_fav` (`user_id`,`property_id`),
  KEY `fk_fav_prop` (`property_id`),
  CONSTRAINT `fk_fav_prop` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fav_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hero_slides`
--

DROP TABLE IF EXISTS `hero_slides`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hero_slides` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `button_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hero_slides`
--

LOCK TABLES `hero_slides` WRITE;
/*!40000 ALTER TABLE `hero_slides` DISABLE KEYS */;
INSERT INTO `hero_slides` VALUES (1,'Eight Years. Elevated Living.','Buy, sell, and rent with NCR\'s trusted Ozone advisors — since 2018','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1800&q=80','Explore Homes','properties.php?listing_type=sale',1,'active','2026-11-30 07:48:05'),(2,'The Ozone Standard','Verified homes, honest pricing, and guidance from shortlist to keys','https://images.unsplash.com/photo-1600047509807-ba8f99d2cdbc?w=1800&q=80','View Packages','packages.php',2,'active','2026-11-30 07:48:05');
/*!40000 ALTER TABLE `hero_slides` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inquiries`
--

DROP TABLE IF EXISTS `inquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inquiries` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `property_id` int unsigned NOT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','read','replied','closed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_inq_prop` (`property_id`),
  KEY `fk_inq_user` (`user_id`),
  CONSTRAINT `fk_inq_prop` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_inq_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inquiries`
--

LOCK TABLES `inquiries` WRITE;
/*!40000 ALTER TABLE `inquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `inquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` int unsigned DEFAULT '0',
  `alt_text` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `folder` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT 'general',
  `uploaded_by` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_media_user` (`uploaded_by`),
  CONSTRAINT `fk_media_user` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `packages`
--

DROP TABLE IF EXISTS `packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `packages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tagline` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `compare_price` decimal(12,2) DEFAULT NULL,
  `duration_days` int unsigned NOT NULL DEFAULT '30',
  `listing_limit` int NOT NULL DEFAULT '5',
  `featured_limit` int NOT NULL DEFAULT '0',
  `urgent_limit` int NOT NULL DEFAULT '0',
  `features` text COLLATE utf8mb4_unicode_ci,
  `badge` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_popular` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `packages`
--

LOCK TABLES `packages` WRITE;
/*!40000 ALTER TABLE `packages` DISABLE KEYS */;
INSERT INTO `packages` VALUES (1,'Starter','starter','For owners listing a few homes',999.00,1499.00,30,3,0,0,'3 active listings|Basic analytics|Email support|Standard placement',NULL,0,1,'active','2026-11-30 07:48:05','2026-11-30 07:48:05'),(2,'Growth','growth','Best for active agents',2499.00,3999.00,30,15,3,2,'15 active listings|3 featured slots|2 urgent boosts|Priority support|Lead dashboard','Most Popular',1,2,'active','2026-11-30 07:48:05','2026-11-30 07:48:05'),(3,'Pro Agency','pro-agency','Scale your brokerage',7999.00,11999.00,90,100,20,10,'100 listings|20 featured|10 urgent|Agency branding|Dedicated manager|API access soon','Best Value',0,3,'active','2026-11-30 07:48:05','2026-11-30 07:48:05');
/*!40000 ALTER TABLE `packages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `meta_title` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `show_in_footer` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'Terms & Conditions','terms','<h2>Terms of Use</h2><p>By using Ozone Real Estate you agree to list accurate property information and respect inquiry privacy. Ozone has operated across NCR since 2018 and holds quality of listings as a brand promise.</p><p>Packages are billed as described at checkout. Refunds follow our fair-use policy within 7 days if unused.</p>','Terms — Ozone','Terms of use for Ozone Real Estate — trusted across NCR since 2018.','published',1,1,'2026-11-30 07:48:05','2026-11-30 08:43:04'),(2,'Privacy Policy','privacy','<h2>Privacy Policy</h2><p>We collect account and inquiry data to operate the Ozone marketplace and serve clients with the same care we have practised since 2018. We do not sell personal data.</p><p>Contact hello@ozonerealestate.com for data requests.</p>','Privacy — Ozone','How Ozone handles your data.','published',1,2,'2026-11-30 07:48:05','2026-11-30 08:43:04'),(3,'FAQ','faq','<h2>FAQ</h2><p><strong>How long has Ozone been in business?</strong><br>Ozone Real Estate has served NCR since 2018 — eight years of advisory, verified listings, and trusted closings.</p><p><strong>Who can list?</strong><br>Owners and registered agents can list after creating an account. Featured and urgent boosts are available via packages.</p><p><strong>Are listings verified?</strong><br>Yes. Our team reviews photos, pricing, and key details before a listing goes live under the Ozone brand.</p><p><strong>How fast do you respond?</strong><br>Most inquiries receive a same-day response from an Ozone advisor during business hours.</p>','FAQ — Ozone Real Estate','Common questions about Ozone Real Estate — 8 years trusted across NCR.','published',1,3,'2026-11-30 07:48:05','2026-11-30 08:43:04');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `subscription_id` int unsigned DEFAULT NULL,
  `user_id` int unsigned DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INR',
  `method` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT 'manual',
  `reference` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `meta` text COLLATE utf8mb4_unicode_ci,
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_pay_sub` (`subscription_id`),
  KEY `fk_pay_user` (`user_id`),
  CONSTRAINT `fk_pay_sub` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_pay_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,2,2499.00,'INR','upi','OZ-DEMO-1001','completed',NULL,'2026-11-30 13:18:05','2026-11-30 07:48:05'),(2,2,3,999.00,'INR','manual','OZ-DEMO-1002','completed',NULL,'2026-11-30 13:18:05','2026-11-30 07:48:05'),(3,3,4,7999.00,'INR','bank','OZ-DEMO-1003','completed',NULL,'2026-11-30 13:18:05','2026-11-30 07:48:05');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `properties`
--

DROP TABLE IF EXISTS `properties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `properties` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `property_type` enum('apartment','house','villa','plot','commercial','office','pg') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'apartment',
  `listing_type` enum('sale','rent') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sale',
  `price` decimal(15,2) NOT NULL,
  `price_period` enum('total','monthly','yearly') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'total',
  `bedrooms` int unsigned DEFAULT '0',
  `bathrooms` int unsigned DEFAULT '0',
  `area` decimal(12,2) DEFAULT '0.00',
  `area_unit` enum('sqft','sqm','acre','bigha') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'sqft',
  `floor_no` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_floors` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `furnishing` enum('unfurnished','semi','fully') COLLATE utf8mb4_unicode_ci DEFAULT 'unfurnished',
  `parking` int unsigned DEFAULT '0',
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Haryana',
  `pincode` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `amenities` text COLLATE utf8mb4_unicode_ci,
  `featured` tinyint(1) NOT NULL DEFAULT '0',
  `urgent` tinyint(1) NOT NULL DEFAULT '0',
  `status` enum('pending','approved','rejected','sold','rented') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `views` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_prop_user` (`user_id`),
  KEY `idx_listing` (`listing_type`,`status`),
  KEY `idx_city` (`city`),
  KEY `idx_type` (`property_type`),
  KEY `idx_featured` (`featured`,`status`),
  CONSTRAINT `fk_prop_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `properties`
--

LOCK TABLES `properties` WRITE;
/*!40000 ALTER TABLE `properties` DISABLE KEYS */;
INSERT INTO `properties` VALUES (1,2,'Skyline Penthouse with Terrace Garden','skyline-penthouse-terrace-garden','An elevated penthouse experience with floor-to-ceiling glass, a private terrace garden, and panoramic city views. Premium fittings, smart home ready, and clubhouse access.','apartment','sale',18500000.00,'total',4,4,2850.00,'sqft',NULL,NULL,'fully',2,'DLF Phase 5, Golf Course Road','Gurugram','Haryana','122009',NULL,NULL,'Swimming Pool,Gym,Clubhouse,Security,Power Backup,Lift,Garden',1,0,'approved',129,'2026-11-30 07:13:28','2026-11-30 08:13:14'),(2,2,'Modern 3BHK in Cyber City','modern-3bhk-cyber-city','Bright corner apartment steps from Cyber Hub. Open kitchen, modular wardrobe, and two covered parking slots. Ideal for professionals.','apartment','rent',65000.00,'monthly',3,3,1680.00,'sqft',NULL,NULL,'fully',2,'Sector 24, Cyber City','Gurugram','Haryana','122002',NULL,NULL,'Gym,Security,Power Backup,Lift,Parking',1,1,'approved',96,'2026-11-30 07:13:28','2026-11-30 07:13:28'),(3,3,'Palm Villa with Private Pool','palm-villa-private-pool','Independent villa surrounded by palms. Private pool, landscaped lawn, and double-height living. Perfect for families who want space and calm.','villa','sale',42000000.00,'total',5,5,5200.00,'sqft',NULL,NULL,'fully',3,'Sushant Lok Phase 1','Gurugram','Haryana','122001',NULL,NULL,'Swimming Pool,Garden,Security,Power Backup,Servant Room',1,0,'approved',210,'2026-11-30 07:13:28','2026-11-30 07:13:28'),(4,3,'Garden Flat near Metro','garden-flat-near-metro','Peaceful 2BHK with balcony overlooking landscaped greens. Walking distance to metro. Semi-furnished and move-in ready.','apartment','rent',28000.00,'monthly',2,2,1100.00,'sqft',NULL,NULL,'semi',1,'Sector 56','Gurugram','Haryana','122011',NULL,NULL,'Park,Security,Lift,Power Backup',0,1,'approved',74,'2026-11-30 07:13:28','2026-11-30 07:13:28'),(5,4,'Luxury Farmhouse Escape','luxury-farmhouse-escape','Weekend retreat with orchard views, outdoor kitchen, and guest cottage. Quiet roads, fresh air — true ozone living outside the city rush.','house','sale',35000000.00,'total',6,5,8500.00,'sqft',NULL,NULL,'fully',4,'Near Manesar Highway','Gurugram','Haryana','122051',NULL,NULL,'Garden,Parking,Security,Servant Room,Power Backup',1,0,'approved',157,'2026-11-30 07:13:28','2026-11-30 09:16:18'),(6,4,'Corner Plot — Premium Sector','corner-plot-premium-sector','East-facing corner plot in a gated sector. Clear title, ready for construction. Excellent investment for villa builders.','plot','sale',9800000.00,'total',0,0,2250.00,'sqft',NULL,NULL,'unfurnished',0,'Sector 57','Gurugram','Haryana','122003',NULL,NULL,'Gated Community,Security',0,1,'approved',88,'2026-11-30 07:13:28','2026-11-30 07:13:28'),(7,2,'Boutique Office Space','boutique-office-space','Plug-and-play office with glass cabins, pantry, and meeting room. High footfall commercial belt with ample visitor parking.','office','rent',120000.00,'monthly',0,2,2200.00,'sqft',NULL,NULL,'fully',4,'Golf Course Extension Road','Gurugram','Haryana','122102',NULL,NULL,'Lift,Power Backup,Security,Parking,AC',1,0,'approved',63,'2026-11-30 07:13:28','2026-11-30 07:13:28'),(8,3,'Sunlit Studio for Professionals','sunlit-studio-professionals','Compact studio with full kitchenette and work nook. Ideal for singles or corporate stays. Flexible yearly lease.','apartment','rent',18000.00,'monthly',1,1,520.00,'sqft',NULL,NULL,'fully',1,'Sector 45','Gurugram','Haryana','122003',NULL,NULL,'Security,Lift,Power Backup,WiFi',0,0,'approved',41,'2026-11-30 07:13:28','2026-11-30 07:13:28'),(9,4,'Heritage Bungalow Renovation','heritage-bungalow-renovation','Character bungalow with high ceilings, courtyard, and mature trees. Recently renovated while preserving original charm.','house','sale',27500000.00,'total',4,3,4100.00,'sqft',NULL,NULL,'semi',2,'Civil Lines adjacent','Delhi','Delhi','110054',NULL,NULL,'Garden,Parking,Security',1,0,'approved',119,'2026-11-30 07:13:28','2026-11-30 07:13:28');
/*!40000 ALTER TABLE `properties` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `property_images`
--

DROP TABLE IF EXISTS `property_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `property_images` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `property_id` int unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_img_prop` (`property_id`),
  CONSTRAINT `fk_img_prop` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `property_images`
--

LOCK TABLES `property_images` WRITE;
/*!40000 ALTER TABLE `property_images` DISABLE KEYS */;
INSERT INTO `property_images` VALUES (1,1,'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1200&q=80',1,0,'2026-11-30 07:13:28'),(2,1,'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200&q=80',0,1,'2026-11-30 07:13:28'),(3,2,'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200&q=80',1,0,'2026-11-30 07:13:28'),(4,2,'https://images.unsplash.com/photo-1560448204-e02f11c3be52?w=1200&q=80',0,1,'2026-11-30 07:13:28'),(5,3,'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=1200&q=80',1,0,'2026-11-30 07:13:28'),(6,3,'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80',0,1,'2026-11-30 07:13:28'),(7,4,'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=1200&q=80',1,0,'2026-11-30 07:13:28'),(8,5,'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=1200&q=80',1,0,'2026-11-30 07:13:28'),(9,5,'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1200&q=80',0,1,'2026-11-30 07:13:28'),(10,6,'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=1200&q=80',1,0,'2026-11-30 07:13:28'),(11,7,'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1200&q=80',1,0,'2026-11-30 07:13:28'),(12,8,'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=1200&q=80',1,0,'2026-11-30 07:13:28'),(13,9,'https://images.unsplash.com/photo-1605276374104-dee2a0ed3cd6?w=1200&q=80',1,0,'2026-11-30 07:13:28');
/*!40000 ALTER TABLE `property_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `setting_key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES ('admin_notify_email','admin@ozone.com'),('commission_note','Ozone helps you monetize listings through packages and featured boosts.'),('currency_symbol','₹'),('enable_packages','1'),('free_listing_limit','1'),('promo_ticker','🌿 Ozone Real Estate — 8 years trusted across NCR · Est. 2018 | 🔥 Flat 20% OFF on Growth Package — limited seats | 🏠 Free featured boost on your first listing with Ozone | ✅ Verified NCR properties · Zero brokerage on select rentals | 📦 Pro Agency — 90 days + priority leads | 🤝 Advisor-led deals from shortlist to handover'),('razorpay_enabled','0'),('razorpay_key_id',''),('razorpay_key_secret',''),('site_about','Since 2018, Ozone Real Estate has helped buyers, sellers, and tenants move with clarity across NCR — combining neighbourhood expertise with a modern marketplace built for elevated living.'),('site_address','Unit No. 31C, Ground Floor, Amrapali Corporate Hub, Sector 2, IMT Manesar'),('site_email','hello@ozonerealestate.com'),('site_name','Ozone Real Estate'),('site_phone','+91 95404 05011'),('social_facebook','#'),('social_instagram','#'),('social_linkedin','#');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscriptions`
--

DROP TABLE IF EXISTS `subscriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscriptions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `package_id` int unsigned NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `payment_method` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT 'manual',
  `payment_ref` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` enum('pending','paid','failed','refunded','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_sub_user` (`user_id`),
  KEY `fk_sub_pkg` (`package_id`),
  KEY `idx_sub_status` (`payment_status`),
  KEY `idx_sub_dates` (`starts_at`,`ends_at`),
  CONSTRAINT `fk_sub_pkg` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_sub_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscriptions`
--

LOCK TABLES `subscriptions` WRITE;
/*!40000 ALTER TABLE `subscriptions` DISABLE KEYS */;
INSERT INTO `subscriptions` VALUES (1,2,2,2499.00,'upi','OZ-DEMO-1001','paid','2026-11-30 13:18:05','2026-12-30 13:18:05','Demo Growth plan','2026-11-30 07:48:05','2026-11-30 07:48:05'),(2,3,1,999.00,'manual','OZ-DEMO-1002','paid','2026-11-30 13:18:05','2026-12-30 13:18:05','Demo Starter','2026-11-30 07:48:05','2026-11-30 07:48:05'),(3,4,3,7999.00,'bank','OZ-DEMO-1003','paid','2026-11-30 13:18:05','2027-02-28 13:18:05','Demo Pro Agency','2026-11-30 07:48:05','2026-11-30 07:48:05');
/*!40000 ALTER TABLE `subscriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned DEFAULT '5',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (4,'Sonu Shekhawat','Home Buyer · Sector 50','We bought our Gurugram home through Ozone after comparing three agencies. Eight years of local knowledge showed — genuine listings and follow-through till handover.',5,NULL,'active','2026-11-30 09:05:55'),(5,'Sanjay Gupta','Investor · Golf Course Road','As an investor I need speed and honesty. Ozone has delivered both for years — verified inventory, clear pricing, and advisors who know the micro-market.',5,NULL,'active','2026-11-30 09:05:55'),(6,'Neha Kapoor','Tenant · Sector 49','Rented a flat within a week. Transparent pricing, no spam calls, and the same Ozone care my friends recommended years ago.',5,NULL,'active','2026-11-30 09:05:55'),(7,'Rohit Malhotra','Home Buyer · DLF Phase 4','Looking on Golf Course Extension felt overwhelming until Ozone shortlisted three genuine options. Closed in under a month with zero drama.',5,NULL,'active','2026-11-30 09:05:55'),(8,'Priya Arora','Seller · Sohna Road','Listed my apartment with Ozone and got serious buyers, not tyre-kickers. Photography and pricing advice made a real difference.',5,NULL,'active','2026-11-30 09:05:55'),(9,'Amit Bansal','Investor · Dwarka Expressway','Ozone helped me pick a New Gurgaon plot with clear title and honest comps. That local judgment is hard to find online.',5,NULL,'active','2026-11-30 09:05:55'),(10,'Kavita Sharma','Tenant · Sector 82','Faridabad rental search was messy until Ozone stepped in. Clean paperwork, fair rent, and an advisor who actually answered calls.',5,NULL,'active','2026-11-30 09:05:55'),(11,'Vikram Singh','Home Buyer · Greater Faridabad','First home for our family. Ozone walked us through every document and neighbourhood trade-off. Felt like a partner, not a portal.',5,NULL,'active','2026-11-30 09:05:55'),(12,'Meera Joshi','Seller · Palam Vihar','Sold within 45 days. Ozone featured the listing properly and filtered inquiries so we only met serious buyers.',5,NULL,'active','2026-11-30 09:05:55'),(13,'Ankit Yadav','Buyer · Bahadurgarh Sector 9','Bahadurgarh options were confusing online. Ozone showed real inventory near Line Par and helped negotiate a fair deal.',5,NULL,'active','2026-11-30 09:05:55'),(14,'Sonal Mehta','Tenant · Cyber City','Needed a furnished flat near Cyber Hub fast. Ozone delivered viewings the same week and a clean leave-and-license.',5,NULL,'active','2026-11-30 09:05:55'),(15,'Rajesh Khanna','Investor · Manesar','Commercial lease in IMT Manesar — Ozone knew the industrial pocket and saved us from a weak title issue early.',5,NULL,'active','2026-11-30 09:05:55');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','agent','customer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `company` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('active','inactive','pending') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ozone Admin','admin@ozone.com','9876543210','$2y$10$iniY77TMDq.wPK6VPNGC9uvzpWFVVyo.ND6BkuDmu1mxT7gvgpt7C','admin',NULL,'Platform administrator','Ozone Real Estate','active','2026-11-30 07:13:28','2026-11-30 07:13:28'),(2,'Priya Sharma','priya@ozone.com','9811111111','$2y$10$JL3ZMgkMgWXWfu02QeZDY.zvzinNXlKpjWDEErx/dWzEgygaJABIy','agent',NULL,'Luxury residential specialist. Part of the Ozone family for years — guiding families across Golf Course Road, DLF, and South Delhi.','Ozone Premier','active','2026-11-30 07:13:28','2026-11-30 08:43:04'),(3,'Rahul Mehta','rahul@ozone.com','9822222222','$2y$10$JL3ZMgkMgWXWfu02QeZDY.zvzinNXlKpjWDEErx/dWzEgygaJABIy','agent',NULL,'Commercial & investment properties across Gurugram. Brings Ozone\'s pricing discipline to offices, plots, and portfolio deals.','Ozone Capital','active','2026-11-30 07:13:28','2026-11-30 08:43:04'),(4,'Ananya Verma','ananya@ozone.com','9833333333','$2y$10$JL3ZMgkMgWXWfu02QeZDY.zvzinNXlKpjWDEErx/dWzEgygaJABIy','agent',NULL,'Helping families find their first home with the Ozone standard — clarity, patience, and neighbourhood truth.','Ozone Homes','active','2026-11-30 07:13:28','2026-11-30 08:43:04'),(5,'Amit Kumar','amit@example.com','9844444444','$2y$10$JL3ZMgkMgWXWfu02QeZDY.zvzinNXlKpjWDEErx/dWzEgygaJABIy','customer',NULL,NULL,NULL,'active','2026-11-30 07:13:28','2026-11-30 07:13:28');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'ozone_realestate'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-01 11:56:40
