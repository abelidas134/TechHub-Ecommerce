CREATE DATABASE IF NOT EXISTS `ecommerce_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `ecommerce_db`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `users`;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `users` VALUES (1,'Mickey','abelidasmickey134@gmail.com','mickey_abe','$2y$10$ersKT84KR5fbel8D/q7gcuyaeS/1UMnUzAMTnNMUbhsM0aAyhkV2O',NULL,'admin'),(2,'customer','customer@demo','customer_demo','$2y$10$/mtaN/HIQce7YMb4ydy.2OgLVSWoqCyCKfd0aiP5Cr7wj1JylS32m',NULL,'customer');

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `description` varchar(255) DEFAULT '',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `categories` VALUES (1,'Keyboards','Mechanical, wireless and low-profile keyboards.'),(2,'Mice','Ultralight, wireless and ergonomic gaming mice.'),(3,'Headsets','Wired and wireless headsets with clear mics.'),(4,'Monitors','High refresh rate and ultrawide displays.'),(5,'PC Cases','Mid-tower, compact and full-tower cases.'),(6,'Cooling','AIO liquid coolers, air coolers and fans.'),(7,'Memory','DDR4 and DDR5 desktop memory kits.'),(8,'Streaming','Microphones and gear for creators.');

DROP TABLE IF EXISTS `products`;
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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `products` VALUES (1,'VX-K75 Pro Mechanical Keyboard','','Full-size mechanical keyboard with hot-swappable linear switches.','Layout: Full-size (104) | Switches: Linear hot-swap | Backlight: Per-key RGB',6499.00,7499.00,42,1,'https://placehold.co/600x450/0A192F/4DA3FF?text=VX-K75+Pro',1,1,1,0,312),(2,'VX-K60 Compact TKL Keyboard','','Tenkeyless compact mechanical keyboard.','Layout: TKL (87)',3999.00,NULL,4,1,'https://placehold.co/600x450/0A192F/4DA3FF?text=VX-K60+TKL',1,0,0,1,64),(3,'VX-K90 Wireless Low-Profile Keyboard','','Low-profile wireless mechanical keyboard.','Connectivity: 2.4G + BT',8299.00,NULL,0,1,'https://placehold.co/600x450/0A192F/4DA3FF?text=VX-K90+Wireless',1,0,0,0,41),(4,'Glide M3 Ultralight Mouse','','Ultralight 58g gaming mouse.','Weight: 58g | Sensor: 26K DPI',2999.00,NULL,65,2,'https://placehold.co/600x450/0A192F/4DA3FF?text=Glide+M3',1,1,1,0,203),(5,'Glide M9 Wireless Pro Mouse','','Wireless pro-grade gaming mouse.','Weight: 62g | Wireless: 2.4G',5499.00,5999.00,18,2,'https://placehold.co/600x450/0A192F/4DA3FF?text=Glide+M9+Pro',1,0,0,1,88),(6,'Glide M1 Ergonomic Mouse','','Ergonomic office and gaming mouse.','Sensor: 16K DPI',1499.00,NULL,3,2,'https://placehold.co/600x450/0A192F/4DA3FF?text=Glide+M1',1,0,0,0,97),(7,'Echo H7 Wireless Headset','','Wireless gaming headset with detachable mic.','Battery: 30h | Driver: 50mm',7999.00,8999.00,25,3,'https://placehold.co/600x450/0A192F/4DA3FF?text=Echo+H7',1,1,1,0,142),(8,'Echo H3 Stereo Headset','','Wired stereo headset with clear mic.','Connection: 3.5mm',2499.00,NULL,40,3,'https://placehold.co/600x450/0A192F/4DA3FF?text=Echo+H3',1,0,1,0,176),(9,'Echo H9 Studio Headset','','Studio-grade monitoring headset.','Driver: 45mm | Impedance: 32Ω',11999.00,NULL,0,3,'https://placehold.co/600x450/0A192F/4DA3FF?text=Echo+H9',1,0,0,0,19),(10,'Vista 27\" QHD 170Hz Monitor','','QHD 170Hz IPS gaming monitor.','Resolution: 2560×1440 | Refresh: 170Hz',18999.00,21999.00,12,4,'https://placehold.co/600x450/0A192F/4DA3FF?text=Vista+27',1,1,1,1,76),(11,'Vista 34\" Ultrawide Curved Monitor','','UWQHD 165Hz ultrawide curved.','Resolution: 3440×1440 | Curvature: 1500R',32999.00,NULL,2,4,'https://placehold.co/600x450/0A192F/4DA3FF?text=Vista+34',1,0,0,1,19),(12,'Forge 4000X Mid-Tower Case','','Mid-tower ATX case with tempered glass.','Form factor: ATX | Fans: 3×120mm',5999.00,NULL,15,5,'https://placehold.co/600x450/0A192F/4DA3FF?text=Forge+4000X',1,0,0,0,88),(13,'Cyclone 120 RGB Fan (3-Pack)','','Three 120mm RGB case fans with hub.','Speed: 1800 RPM | RGB: Addressable',2299.00,NULL,30,6,'https://placehold.co/600x450/0A192F/4DA3FF?text=Cyclone+120',1,0,1,0,120),(14,'Pulse DDR5 32GB 6000MHz','','DDR5 32GB (2×16GB) 6000MHz CL30.','Speed: 6000MHz | Latency: CL30',7299.00,NULL,20,7,'https://placehold.co/600x450/0A192F/4DA3FF?text=Pulse+DDR5',1,1,1,0,109),(15,'Wave USB Streaming Microphone','','USB condenser microphone for streaming.','Pattern: Cardioid | Sample: 24-bit',4999.00,NULL,22,8,'https://placehold.co/600x450/0A192F/4DA3FF?text=Wave+USB',1,0,0,1,81),(16,'Wave Boom Arm + Shock Mount','','Adjustable boom arm bundle.','Reach: 32\"',2999.00,NULL,18,8,'https://placehold.co/600x450/0A192F/4DA3FF?text=Wave+Boom',1,0,0,0,44);

DROP TABLE IF EXISTS `orders`;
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
  PRIMARY KEY (`id`),
  KEY `fk_orders_user` (`user_id`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `orders` (`id`,`user_id`,`total`,`payment_method`,`status`,`created_at`,`contact_number`,`shipping_address`,`payment_status`,`transaction_reference`,`paid_at`) VALUES (1,2,15998.00,'GCash','Delivered','2026-12-09 21:35:46',NULL,NULL,'Paid','LEGACY-ORDER-1','2026-12-09 21:35:46');

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `product_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_order_items_order` (`order_id`),
  KEY `fk_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `order_items` VALUES (1,1,7,2,7999.00);

DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE `cart_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `cart_token` varchar(64) NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_cart` (`cart_token`,`product_id`),
  KEY `product_id` (`product_id`),
  KEY `fk_cart_items_user` (`user_id`),
  CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `fk_cart_items_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS `reviews`;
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
  UNIQUE KEY `unique_review` (`user_id`,`product_id`),
  KEY `fk_reviews_user` (`user_id`),
  KEY `fk_reviews_product` (`product_id`),
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE `wishlist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_wishlist_user` (`user_id`),
  KEY `fk_wishlist_product` (`product_id`),
  CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `wishlist` VALUES (1,2,7,'2026-12-09 21:35:31');

DROP TABLE IF EXISTS `store_settings`;
CREATE TABLE `store_settings` (
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` TEXT NOT NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT IGNORE INTO `store_settings` (`setting_key`, `setting_value`) VALUES
    ('free_shipping_threshold', '5000'),
    ('shipping_fee', '150'),
    ('store_name', 'Overclock'),
    ('support_email', 'support');

SET FOREIGN_KEY_CHECKS = 1;