-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: ecommerce_db
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cart_token` varchar(64) NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cart` (`cart_token`,`product_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `description` varchar(255) DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Keyboards','Mechanical, wireless and low-profile keyboards.'),(2,'Mice','Ultralight, wireless and ergonomic gaming mice.'),(3,'Headsets','Wired and wireless headsets with clear mics.'),(4,'Monitors','High refresh rate and ultrawide displays.'),(5,'PC Cases','Mid-tower, compact and full-tower cases.'),(6,'Cooling','AIO liquid coolers, air coolers and fans.'),(7,'Memory','DDR4 and DDR5 desktop memory kits.'),(8,'Streaming','Microphones and gear for creators.');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,7,2,7999.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `contact_number` varchar(30) DEFAULT NULL,
  `shipping_address` text,
  `payment_status` varchar(30) NOT NULL DEFAULT 'Pending',
  `transaction_reference` varchar(100) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` (`id`,`user_id`,`total`,`payment_method`,`status`,`created_at`,`contact_number`,`shipping_address`,`payment_status`,`transaction_reference`,`paid_at`) VALUES (1,2,15998.00,'GCash','Delivered','2026-12-09 21:35:46',NULL,NULL,'Paid','LEGACY-ORDER-1','2026-12-09 21:35:46');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `slug` varchar(150) DEFAULT '',
  `description` text,
  `specs` text,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `category_id` int NOT NULL,
  `image` varchar(255) DEFAULT '',
  `visible` tinyint(1) DEFAULT '1',
  `is_featured` tinyint(1) DEFAULT '0',
  `is_best_seller` tinyint(1) DEFAULT '0',
  `is_new_arrival` tinyint(1) DEFAULT '0',
  `sold` int DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'VX-K75 Pro Mechanical Keyboard','','Full-size mechanical keyboard with hot-swappable linear switches.','Layout: Full-size (104) | Switches: Linear hot-swap | Backlight: Per-key RGB',6499.00,7499.00,42,1,'https://placehold.co/600x450/0A192F/4DA3FF?text=VX-K75+Pro',1,1,1,0,312),(2,'VX-K60 Compact TKL Keyboard','','Tenkeyless compact mechanical keyboard.','Layout: TKL (87)',3999.00,NULL,4,1,'https://placehold.co/600x450/0A192F/4DA3FF?text=VX-K60+TKL',1,0,0,1,64),(3,'VX-K90 Wireless Low-Profile Keyboard','','Low-profile wireless mechanical keyboard.','Connectivity: 2.4G + BT',8299.00,NULL,0,1,'https://placehold.co/600x450/0A192F/4DA3FF?text=VX-K90+Wireless',1,0,0,0,41),(4,'Glide M3 Ultralight Mouse','','Ultralight 58g gaming mouse.','Weight: 58g | Sensor: 26K DPI',2999.00,NULL,65,2,'https://placehold.co/600x450/0A192F/4DA3FF?text=Glide+M3',1,1,1,0,203),(5,'Glide M9 Wireless Pro Mouse','','Wireless pro-grade gaming mouse.','Weight: 62g | Wireless: 2.4G',5499.00,5999.00,18,2,'https://placehold.co/600x450/0A192F/4DA3FF?text=Glide+M9+Pro',1,0,0,1,88),(6,'Glide M1 Ergonomic Mouse','','Ergonomic office and gaming mouse.','Sensor: 16K DPI',1499.00,NULL,3,2,'https://placehold.co/600x450/0A192F/4DA3FF?text=Glide+M1',1,0,0,0,97),(7,'Echo H7 Wireless Headset','','Wireless gaming headset with detachable mic.','Battery: 30h | Driver: 50mm',7999.00,8999.00,25,3,'https://placehold.co/600x450/0A192F/4DA3FF?text=Echo+H7',1,1,1,0,142),(8,'Echo H3 Stereo Headset','','Wired stereo headset with clear mic.','Connection: 3.5mm',2499.00,NULL,40,3,'https://placehold.co/600x450/0A192F/4DA3FF?text=Echo+H3',1,0,1,0,176),(9,'Echo H9 Studio Headset','','Studio-grade monitoring headset.','Driver: 45mm | Impedance: 32Ω',11999.00,NULL,0,3,'https://placehold.co/600x450/0A192F/4DA3FF?text=Echo+H9',1,0,0,0,19),(10,'Vista 27\" QHD 170Hz Monitor','','QHD 170Hz IPS gaming monitor.','Resolution: 2560×1440 | Refresh: 170Hz',18999.00,21999.00,12,4,'https://placehold.co/600x450/0A192F/4DA3FF?text=Vista+27',1,1,1,1,76),(11,'Vista 34\" Ultrawide Curved Monitor','','UWQHD 165Hz ultrawide curved.','Resolution: 3440×1440 | Curvature: 1500R',32999.00,NULL,2,4,'https://placehold.co/600x450/0A192F/4DA3FF?text=Vista+34',1,0,0,1,19),(12,'Forge 4000X Mid-Tower Case','','Mid-tower ATX case with tempered glass.','Form factor: ATX | Fans: 3×120mm',5999.00,NULL,15,5,'https://placehold.co/600x450/0A192F/4DA3FF?text=Forge+4000X',1,0,0,0,88),(13,'Cyclone 120 RGB Fan (3-Pack)','','Three 120mm RGB case fans with hub.','Speed: 1800 RPM | RGB: Addressable',2299.00,NULL,30,6,'https://placehold.co/600x450/0A192F/4DA3FF?text=Cyclone+120',1,0,1,0,120),(14,'Pulse DDR5 32GB 6000MHz','','DDR5 32GB (2×16GB) 6000MHz CL30.','Speed: 6000MHz | Latency: CL30',7299.00,NULL,20,7,'https://placehold.co/600x450/0A192F/4DA3FF?text=Pulse+DDR5',1,1,1,0,109),(15,'Wave USB Streaming Microphone','','USB condenser microphone for streaming.','Pattern: Cardioid | Sample: 24-bit',4999.00,NULL,22,8,'https://placehold.co/600x450/0A192F/4DA3FF?text=Wave+USB',1,0,0,1,81),(16,'Wave Boom Arm + Shock Mount','','Adjustable boom arm bundle.','Reach: 32\"',2999.00,NULL,18,8,'https://placehold.co/600x450/0A192F/4DA3FF?text=Wave+Boom',1,0,0,0,44);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `review_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `title` varchar(100) DEFAULT '',
  `review_text` text,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`review_id`),
  UNIQUE KEY `unique_review` (`user_id`,`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `reset_token` varchar(64) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'customer',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Mickey','abelidasmickey134@gmail.com','mickey_abe','$2y$10$ersKT84KR5fbel8D/q7gcuyaeS/1UMnUzAMTnNMUbhsM0aAyhkV2O',NULL,'admin'),(2,'customer','customer@demo','customer_demo','$2y$10$/mtaN/HIQce7YMb4ydy.2OgLVSWoqCyCKfd0aiP5Cr7wj1JylS32m',NULL,'customer');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist`
--

LOCK TABLES `wishlist` WRITE;
/*!40000 ALTER TABLE `wishlist` DISABLE KEYS */;
INSERT INTO `wishlist` VALUES (1,2,7,'2026-12-09 21:35:31');
/*!40000 ALTER TABLE `wishlist` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-10  5:42:50


CREATE TABLE IF NOT EXISTS `store_settings` (
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT NOT NULL,
    `updated_at` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


INSERT IGNORE INTO `store_settings`
    (`setting_key`, `setting_value`)
VALUES
    ('free_shipping_threshold', '5000'),
    ('shipping_fee', '150'),
    ('store_name', 'Overclock'),
    ('support_email', 'support');
