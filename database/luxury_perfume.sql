-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: luxury_perfume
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
-- Table structure for table `announcements`
--

DROP TABLE IF EXISTS `announcements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `announcements` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `message` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `link_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bg_color` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#151515',
  `text_color` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#F8F6F2',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `is_active_sort_order` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `announcements`
--

LOCK TABLES `announcements` WRITE;
/*!40000 ALTER TABLE `announcements` DISABLE KEYS */;
INSERT INTO `announcements` VALUES (1,'COMPLIMENTARY INSURED SHIPPING DI ATAS RP 1.500.000 • VOUCHER EKSKLUSIF 15%: WELCOME15','/page/halaman-promosi','#151515','#F8F6F2',NULL,NULL,1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(2,'ATELIER GIFT WRAPPING & SAMPEL VIAL GRATIS UNTUK SETIAP PEMBELIAN EXTRAIT DE PARFUM','/catalog?category=parfum-premium','#38291F','#F8F6F2',NULL,NULL,2,1,'2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `announcements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `user_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_role` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_type` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_id` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `old_values` longtext COLLATE utf8mb4_unicode_ci,
  `new_values` longtext COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `module` (`module`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,1,'Super Administrator','super_admin','login','auth','user','1','Login berhasil: superadmin@luxuryperfume.id',NULL,NULL,'::1','Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:161.0) Gecko/20100101 Firefox/161.0','2026-11-30 12:14:37'),(2,NULL,'System/Guest','guest','register_pending_otp','auth','user','7','Registrasi menunggu verifikasi OTP: putriduyung231105@gmail.com',NULL,NULL,'::1','','2026-11-30 12:20:59'),(3,NULL,'System/Guest','guest','send_otp_register','auth','user','7','Kode OTP (register) dikirim ke putriduyung231105@gmail.com',NULL,NULL,'::1','','2026-11-30 12:21:04'),(4,NULL,'System/Guest','guest','verify_register_otp','auth','user','7','Email berhasil diverifikasi dengan OTP: putriduyung231105@gmail.com',NULL,NULL,'::1','','2026-11-30 12:21:06'),(5,7,'Putri Duyung Test','customer','logout','auth','user','7','Logout pengguna: putriduyung231105@gmail.com',NULL,NULL,'::1','','2026-11-30 12:21:07'),(6,NULL,'System/Guest','guest','send_otp_reset_password','auth','user','7','Kode OTP (reset_password) dikirim ke putriduyung231105@gmail.com',NULL,NULL,'::1','','2026-11-30 12:21:13'),(7,NULL,'System/Guest','guest','verify_reset_otp','auth','user','7','OTP lupa password terverifikasi untuk putriduyung231105@gmail.com',NULL,NULL,'::1','','2026-11-30 12:21:14'),(8,NULL,'System/Guest','guest','reset_password','auth','user','7','Password berhasil direset melalui verifikasi OTP untuk putriduyung231105@gmail.com',NULL,NULL,'::1','','2026-11-30 12:21:15'),(9,7,'Putri Duyung Test','customer','login','auth','user','7','Login berhasil: putriduyung231105@gmail.com',NULL,NULL,'::1','','2026-11-30 12:21:16');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `badge_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `button_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `button_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_button_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_button_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hero',
  `sort_order` int NOT NULL DEFAULT '0',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `position_is_active` (`position`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (1,'Oud Velours & Rose Damascena','COLLECTION PRIVÉE • HAUTE PARFUMERIE','Edisi Terbatas','Komposisi gaharu langka dan kelopak mawar senja yang diracik dalam konsentrasi Extrait de Parfum untuk jejak berwibawa.','uploads/banners/hero-1.webp','Jelajahi Koleksi','/catalog','Lihat Koleksi Eksklusif','/catalog?category=parfum-premium','hero',1,NULL,NULL,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(2,'Lumière de Rose Impériale','ATELIER DE GRASSE','Best Seller','Kelembutan kelopak mawar Mei Grasse yang dipetik saat fajar, berpadu white cashmere musk dalam siluet botol Prancis modern.','uploads/banners/hero-2.webp','Jelajahi Koleksi','/catalog?gender=Wanita','Lihat Koleksi Eksklusif','/catalog?category=parfum-floral','hero',2,NULL,NULL,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(3,'Neroli & Bergamote d\'Amalfi','RIVIERA MÉDITERRANÉE','Koleksi Segar','Kesegaran sitrus Italia dan bunga jeruk Tunisia yang jernih, elegan, dan menyegarkan sepanjang hari.','uploads/banners/hero-3.webp','Jelajahi Koleksi','/catalog?category=parfum-fresh','Lihat Koleksi Eksklusif','/catalog?gender=Unisex','hero',3,NULL,NULL,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(4,'Keistimewaan Pelanggan Baru — Potongan 15%','PRIVILÈGE BIENVENUE','Voucher Eksklusif','Gunakan kode voucher WELCOME15 pada pesanan pertama Anda. Berlaku untuk koleksi Eau de Parfum & Extrait pilihan.','uploads/banners/promo-1.webp','Klaim Penawaran','/catalog',NULL,NULL,'promo',1,NULL,NULL,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(5,'Kemasan Kotak Linen Eksklusif & Kartu Personal','L\'ART DU CADEAU','Complimentary','Setiap flacon dikemas dalam kotak pelindung berlapis beludru dengan segel emas L\'ESSENCE dan pengiriman berasuransi penuh.','uploads/banners/brand-story.webp','Pelajari Layanan','/page/halaman-promosi',NULL,NULL,'promo',2,NULL,NULL,1,'2026-11-30 12:14:09','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_origin` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Maison Royale Paris','maison-royale','uploads/brands/maison-royale.svg','Prancis','Rumah parfum haute couture asal Paris sejak 1928 dengan warisan ekstraksi bunga Grasse.',1,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(2,'Al-Haramain Privé','al-haramain-prive','uploads/brands/al-haramain-prive.svg','Uni Emirat Arab','Spesialis oud kerajaan, minyak mawar Taif, dan ambergris murni Timur Tengah.',1,1,2,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(3,'Nusantara Botanica','nusantara-botanica','uploads/brands/nusantara-botanica.svg','Indonesia','Perfumeri niche kebanggaan Indonesia yang mengangkat kayu cendana Sumba dan nilam Aceh.',1,1,3,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(4,'Atelier Lumière','atelier-lumiere','uploads/brands/atelier-lumiere.svg','Prancis','Eksplorasi aroma cahaya Mediterania dengan sitrus segar dan floral transparan.',1,1,4,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(5,'Velours Noir','velours-noir','uploads/brands/velours-noir.svg','Italia','Komposisi avant-garde penuh misteri dengan nuansa leather, iris hitam, dan rempah malam.',1,1,5,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(6,'Ambre d\'Orient','ambre-dorient','uploads/brands/ambre-dorient.svg','Oman','Harmoni frankincense Oman, myrrh, dan vanilla resinous berkualitas tinggi.',1,1,6,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(7,'Soraia Artisan','soraia-artisan','uploads/brands/soraia-artisan.svg','Indonesia','Koleksi parfum modern minimalis dengan sentuhan teh putih, melati, dan musk bersih.',0,1,7,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(8,'Oud Impérial','oud-imperial','uploads/brands/oud-imperial.svg','Qatar','Ekstrak gaharu tua pilihan yang diperam dalam tong kayu ek untuk sillage megah.',0,1,8,'2026-11-30 12:14:09','2026-11-30 12:14:09');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `product_variant_id` int unsigned DEFAULT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  KEY `cart_items_product_variant_id_foreign` (`product_variant_id`),
  KEY `cart_id` (`cart_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `cart_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `session_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_code` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_province` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `session_token` (`session_token`),
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
INSERT INTO `carts` VALUES (1,NULL,'c7efbb1472d56f6dba84a002052992587985fab2',NULL,NULL,NULL,0.00,'2026-11-30 12:14:15','2026-11-30 12:14:15'),(2,NULL,'3b53767c6cd881a1fd52ecd56edd5d769f4a177c',NULL,NULL,NULL,0.00,'2026-11-30 12:15:56','2026-11-30 12:15:56');
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned DEFAULT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(140) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `discount_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,NULL,'Parfum Pria','parfum-pria','Koleksi parfum maskulin berkarakter tegas, hangat, dan berwibawa.','uploads/categories/parfum-pria.webp',0.00,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(2,NULL,'Parfum Wanita','parfum-wanita','Rangkaian aroma anggun dengan harmoni floral, gourmand, dan musky.','uploads/categories/parfum-wanita.webp',0.00,2,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(3,NULL,'Unisex','unisex','Parfum kontemporer tanpa batas gender dengan komposisi niche.','uploads/categories/unisex.webp',0.00,3,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(4,NULL,'Eau de Parfum','eau-de-parfum','Konsentrasi minyak esensial tinggi (15-20%) untuk ketahanan optimal.','uploads/categories/eau-de-parfum.webp',0.00,4,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(5,NULL,'Eau de Toilette','eau-de-toilette','Aroma ringan dan menyegarkan untuk aktivitas harian.','uploads/categories/eau-de-toilette.webp',0.00,5,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(6,NULL,'Parfum Premium','parfum-premium','Koleksi haute parfumerie dengan bahan baku langka kelas dunia.','uploads/categories/parfum-premium.webp',0.00,6,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(7,NULL,'Parfum Lokal','parfum-lokal','Karya perfumer artisan Indonesia dengan rempah dan kayu tropis pilihan.','uploads/categories/parfum-lokal.webp',5.00,7,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(8,NULL,'Parfum Arab','parfum-arab','Kemewahan oud, saffron, rose taif, dan amber khas Timur Tengah.','uploads/categories/parfum-arab.webp',0.00,8,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(9,NULL,'Parfum Fresh','parfum-fresh','Nuansa citrus, neroli, marine, dan bergamot yang membangkitkan energi.','uploads/categories/parfum-fresh.webp',0.00,9,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(10,NULL,'Parfum Floral','parfum-floral','Buket bunga mawar Grasse, melati putih, peony, dan iris.','uploads/categories/parfum-floral.webp',0.00,10,1,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(11,NULL,'Parfum Woody','parfum-woody','Kehangatan sandalwood, cedarwood, vetiver, dan patchouli.','uploads/categories/parfum-woody.webp',0.00,11,1,'2026-11-30 12:14:09','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupon_usages`
--

DROP TABLE IF EXISTS `coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupon_usages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` int unsigned NOT NULL,
  `user_id` int unsigned NOT NULL,
  `order_id` int unsigned NOT NULL,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `used_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `coupon_usages_user_id_foreign` (`user_id`),
  KEY `coupon_usages_order_id_foreign` (`order_id`),
  KEY `coupon_id_user_id` (`coupon_id`,`user_id`),
  CONSTRAINT `coupon_usages_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `coupon_usages_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `coupon_usages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupon_usages`
--

LOCK TABLES `coupon_usages` WRITE;
/*!40000 ALTER TABLE `coupon_usages` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `discount_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(15,2) NOT NULL DEFAULT '0.00',
  `min_purchase` decimal(15,2) NOT NULL DEFAULT '0.00',
  `max_discount` decimal(15,2) DEFAULT NULL,
  `category_id` int unsigned DEFAULT NULL,
  `usage_limit` int DEFAULT NULL,
  `usage_limit_per_user` int NOT NULL DEFAULT '1',
  `used_count` int NOT NULL DEFAULT '0',
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `coupons_category_id_foreign` (`category_id`),
  CONSTRAINT `coupons_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'WELCOME15','Diskon Sambutan Pelanggan Baru 15%','Potongan 15% hingga Rp 150.000 dengan minimum belanja Rp 500.000.','percentage',15.00,500000.00,150000.00,NULL,200,1,0,'2026-11-23 00:00:00','2027-05-29 23:59:59',1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(2,'LUXURY100K','Voucher Belanja Rp 100.000','Potongan langsung Rp 100.000 untuk pembelian minimum Rp 1.200.000.','fixed',100000.00,1200000.00,100000.00,NULL,100,2,0,'2026-11-23 00:00:00','2027-05-29 23:59:59',1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(3,'ARABIAN10','Spesial Koleksi Parfum Arab 10%','Diskon 10% khusus produk kategori Parfum Arab.','percentage',10.00,750000.00,250000.00,8,50,2,0,'2026-11-23 00:00:00','2027-02-28 23:59:59',1,'2026-11-30 12:14:09','2026-11-30 12:14:09');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_addresses`
--

DROP TABLE IF EXISTS `customer_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer_addresses` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `label` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Rumah',
  `recipient_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subdistrict` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `customer_addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_addresses`
--

LOCK TABLES `customer_addresses` WRITE;
/*!40000 ALTER TABLE `customer_addresses` DISABLE KEYS */;
INSERT INTO `customer_addresses` VALUES (1,6,'Rumah Utama','Nadia Kusumawardhani','081288776655','DKI Jakarta','Jakarta Selatan','Kebayoran Baru','Senopati','12190','Jl. Senopati Raya No. 48, Kebayoran Baru','Rumah pagar hitam sebelah galeri seni',1,'2026-11-30 12:14:09','2026-11-30 12:14:09');
/*!40000 ALTER TABLE `customer_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_movements`
--

DROP TABLE IF EXISTS `inventory_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_movements` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int unsigned NOT NULL,
  `product_variant_id` int unsigned DEFAULT NULL,
  `order_id` int unsigned DEFAULT NULL,
  `movement_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `stock_before` int NOT NULL,
  `stock_after` int NOT NULL,
  `reference_code` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `product_variant_id` (`product_variant_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `inventory_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `inventory_movements_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_movements`
--

LOCK TABLES `inventory_movements` WRITE;
/*!40000 ALTER TABLE `inventory_movements` DISABLE KEYS */;
INSERT INTO `inventory_movements` VALUES (1,1,1,NULL,'in',18,0,18,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(2,1,2,NULL,'in',24,0,24,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(3,1,3,NULL,'in',15,0,15,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(4,2,4,NULL,'in',20,0,20,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(5,2,5,NULL,'in',25,0,25,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(6,2,6,NULL,'in',14,0,14,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(7,3,7,NULL,'in',30,0,30,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(8,3,8,NULL,'in',22,0,22,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(9,4,9,NULL,'in',16,0,16,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(10,4,10,NULL,'in',12,0,12,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(11,5,11,NULL,'in',14,0,14,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(12,5,12,NULL,'in',9,0,9,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(13,6,13,NULL,'in',35,0,35,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(14,6,14,NULL,'in',28,0,28,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(15,6,15,NULL,'in',19,0,19,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(16,7,16,NULL,'in',4,0,4,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(17,7,17,NULL,'in',3,0,3,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(18,8,18,NULL,'in',22,0,22,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(19,8,19,NULL,'in',17,0,17,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(20,9,20,NULL,'in',26,0,26,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09'),(21,9,21,NULL,'in',18,0,18,'INIT-STOCK','Stok awal persediaan gudang',1,'2026-11-30 12:14:09');
/*!40000 ALTER TABLE `inventory_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_reservations`
--

DROP TABLE IF EXISTS `inventory_reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_reservations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `product_variant_id` int unsigned DEFAULT NULL,
  `quantity` int unsigned NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `expires_at` datetime NOT NULL,
  `released_at` datetime DEFAULT NULL,
  `committed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_reservations_product_id_foreign` (`product_id`),
  KEY `inventory_reservations_product_variant_id_foreign` (`product_variant_id`),
  KEY `order_id` (`order_id`),
  KEY `status_expires_at` (`status`,`expires_at`),
  CONSTRAINT `inventory_reservations_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `inventory_reservations_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `inventory_reservations_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_reservations`
--

LOCK TABLES `inventory_reservations` WRITE;
/*!40000 ALTER TABLE `inventory_reservations` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory_reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `landing_page_revisions`
--

DROP TABLE IF EXISTS `landing_page_revisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `landing_page_revisions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `landing_page_id` int unsigned NOT NULL,
  `version_number` int unsigned NOT NULL,
  `action_type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'publish',
  `summary` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `revision_data` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_lpr_page_ver` (`landing_page_id`,`version_number`),
  CONSTRAINT `landing_page_revisions_landing_page_id_foreign` FOREIGN KEY (`landing_page_id`) REFERENCES `landing_pages` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `landing_page_revisions`
--

LOCK TABLES `landing_page_revisions` WRITE;
/*!40000 ALTER TABLE `landing_page_revisions` DISABLE KEYS */;
INSERT INTO `landing_page_revisions` VALUES (1,1,1,'initial','Konfigurasi awal L\'ESSENCE Haute Parfumerie (12 section)','{\"sections\":[{\"id\":1,\"section_type\":\"hero_banner\",\"section_name\":\"Hero Banner Utama\",\"section_key\":\"hero_main\",\"config\":{\"subtitle\":\"HAUTE PARFUMERIE — PARIS • GRASSE • JAKARTA\",\"heading\":\"L\'Art du Parfum Contemporain\",\"description\":\"Kurasi Extrait de Parfum dan Eau de Parfum berkarakter abadi yang diracik dari konsentrat Oud, Rose de Mai, dan botani langka.\",\"desktop_image\":\"uploads\\/banners\\/hero-1.webp\",\"mobile_image\":\"\",\"product_image\":\"uploads\\/products\\/oud-velours.webp\",\"layout\":\"editorial\",\"image_position\":\"center\",\"text_alignment\":\"left\",\"text_color\":\"#F8F6F2\",\"bg_color\":\"#151515\",\"overlay_color\":\"#151515\",\"overlay_opacity\":68,\"section_height\":\"medium\",\"content_width\":\"standard\",\"cta_text\":\"Jelajahi Koleksi\",\"cta_url\":\"\\/catalog\",\"secondary_cta_text\":\"Lihat Koleksi Eksklusif\",\"secondary_cta_url\":\"\\/catalog?category=parfum-premium\",\"animation_style\":\"fade_up\",\"sync_hero_banners\":1,\"padding_y_desktop\":0,\"padding_y_mobile\":0,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":1,\"is_active\":1},{\"id\":2,\"section_type\":\"brand_introduction\",\"section_name\":\"Brand Introduction\",\"section_key\":\"brand_intro\",\"config\":{\"small_heading\":\"L\'ESSENCE — HAUTE PARFUMERIE\",\"main_heading\":\"Discover Your Signature Scent\",\"description\":\"Setiap flakon di L\'ESSENCE dipilih melalui kurasi ketat untuk menghadirkan karakter aroma yang mencerminkan kepribadian, keanggunan, dan kehadiran yang tak terlupakan.\",\"image\":\"uploads\\/banners\\/brand-story.webp\",\"image_position\":\"left\",\"alignment\":\"left\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"cta_text\":\"Eksplorasi Koleksi\",\"cta_url\":\"\\/catalog\",\"show_assurance_strip\":1,\"pillars\":[{\"icon\":\"bi-patch-check\",\"title\":\"100% Authentic\",\"subtitle\":\"Batch resmi & garansi keaslian\"},{\"icon\":\"bi-snow2\",\"title\":\"18°C Cold Vault\",\"subtitle\":\"Penyimpanan suhu terkontrol\"},{\"icon\":\"bi-gift\",\"title\":\"Atelier Packaging\",\"subtitle\":\"Kotak linen & perlindungan berlapis\"},{\"icon\":\"bi-shield-lock\",\"title\":\"Midtrans & COD\",\"subtitle\":\"Transaksi aman & berasuransi\"}],\"padding_y_desktop\":72,\"padding_y_mobile\":44,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":2,\"is_active\":1},{\"id\":3,\"section_type\":\"featured_categories\",\"section_name\":\"Featured Categories\",\"section_key\":\"featured_categories\",\"config\":{\"subtitle\":\"OLFACTORY WARDROBE\",\"title\":\"Koleksi Berdasarkan Kategori\",\"description\":\"\",\"category_ids\":[],\"limit\":6,\"columns_desktop\":6,\"columns_tablet\":3,\"columns_mobile\":2,\"image_ratio\":\"3:4\",\"card_style\":\"overlay_luxury\",\"sort_by\":\"sort_order\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"cta_text\":\"Lihat Seluruh Koleksi\",\"cta_url\":\"\\/catalog\",\"padding_y_desktop\":56,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":3,\"is_active\":1},{\"id\":4,\"section_type\":\"product_collection\",\"section_name\":\"Signature Collection\",\"section_key\":\"signature_collection\",\"config\":{\"subtitle\":\"MAISON CURATIONS\",\"title\":\"Signature Collection\",\"description\":\"\",\"product_source\":\"featured\",\"product_ids\":[],\"category_id\":0,\"brand_id\":0,\"limit\":4,\"columns_desktop\":4,\"columns_tablet\":2,\"columns_mobile\":2,\"sort_by\":\"default\",\"card_style\":\"atelier_standard\",\"show_price\":1,\"show_rating\":1,\"show_discount\":1,\"show_wishlist\":1,\"show_add_to_cart\":1,\"cta_text\":\"Lihat Koleksi Signature\",\"cta_url\":\"\\/catalog\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"padding_y_desktop\":52,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":4,\"is_active\":1},{\"id\":5,\"section_type\":\"product_collection\",\"section_name\":\"Best Seller Products\",\"section_key\":\"best_sellers\",\"config\":{\"subtitle\":\"MOST COVETED\",\"title\":\"Best Seller Parfums\",\"description\":\"\",\"product_source\":\"bestsellers\",\"product_ids\":[],\"category_id\":0,\"brand_id\":0,\"limit\":4,\"columns_desktop\":4,\"columns_tablet\":2,\"columns_mobile\":2,\"sort_by\":\"default\",\"card_style\":\"atelier_standard\",\"show_price\":1,\"show_rating\":1,\"show_discount\":1,\"show_wishlist\":1,\"show_add_to_cart\":1,\"cta_text\":\"Lihat Terlaris\",\"cta_url\":\"\\/catalog?sort=bestseller\",\"bg_color\":\"#FFFFFF\",\"text_color\":\"#151515\",\"padding_y_desktop\":52,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":5,\"is_active\":1},{\"id\":6,\"section_type\":\"promotional_banner\",\"section_name\":\"Promotional Banner\",\"section_key\":\"seasonal_promo\",\"config\":{\"subtitle\":\"LIMITED SEASONAL CAMPAIGN\",\"heading\":\"Complimentary Discovery Vial & Gift Wrapping\",\"description\":\"Nikmati kemasan kado linen bertanda tangan kaligrafi serta gratis ongkos kirim berasuransi untuk pembelian di atas Rp 1.500.000.\",\"desktop_image\":\"uploads\\/banners\\/promo-1.webp\",\"mobile_image\":\"\",\"layout\":\"boxed_split\",\"image_position\":\"right\",\"bg_color\":\"#E9E1D5\",\"text_color\":\"#151515\",\"overlay_color\":\"#F8F6F2\",\"overlay_opacity\":85,\"cta_text\":\"Klaim Penawaran\",\"cta_url\":\"\\/page\\/halaman-promosi\",\"secondary_cta_text\":\"\",\"secondary_cta_url\":\"\",\"start_date\":\"\",\"end_date\":\"\",\"padding_y_desktop\":44,\"padding_y_mobile\":28,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":6,\"is_active\":1},{\"id\":7,\"section_type\":\"fragrance_notes\",\"section_name\":\"Fragrance Guide & Notes\",\"section_key\":\"fragrance_guide\",\"config\":{\"subtitle\":\"OLFACTORY COMPASS\",\"title\":\"Temukan Karakter Aroma Anda\",\"description\":\"Jelajahi koleksi parfum berdasarkan bahan baku olfaktori utama yang paling selaras dengan kepribadian Anda.\",\"card_style\":\"luxury_tile\",\"columns_desktop\":5,\"columns_tablet\":3,\"columns_mobile\":2,\"bg_color\":\"#151515\",\"text_color\":\"#F8F6F2\",\"notes\":[{\"name\":\"Oud\",\"family\":\"Resinous & Regal\",\"description\":\"Kayu gaharu langka bernuansa hangat, smoky, dan berwibawa.\",\"image\":\"uploads\\/products\\/oud-velours.webp\",\"query\":\"Oud\",\"product_id\":1},{\"name\":\"Rose\",\"family\":\"Velvet Floral\",\"description\":\"Kelopak Rose de Mai Grasse yang romantis dan berlapis.\",\"image\":\"uploads\\/products\\/rose-imperiale.webp\",\"query\":\"Rose\",\"product_id\":2},{\"name\":\"Citrus\",\"family\":\"Luminous & Crisp\",\"description\":\"Kesegaran Bergamot Calabria dan Neroli Mediterania.\",\"image\":\"uploads\\/products\\/neroli-riviera.webp\",\"query\":\"Bergamot\",\"product_id\":3},{\"name\":\"Amber\",\"family\":\"Warm & Sensual\",\"description\":\"Perpaduan labdanum, benzoin, dan rempah malam yang memikat.\",\"image\":\"uploads\\/products\\/ambre-nuit.webp\",\"query\":\"Amber\",\"product_id\":4},{\"name\":\"Woody\",\"family\":\"Creamy & Grounded\",\"description\":\"Cendana Mysore dan Cedarwood yang tenang serta elegan.\",\"image\":\"uploads\\/products\\/santal-sacre.webp\",\"query\":\"Sandalwood\",\"product_id\":5}],\"padding_y_desktop\":68,\"padding_y_mobile\":44,\"mobile_alignment\":\"center\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":7,\"is_active\":1},{\"id\":8,\"section_type\":\"product_collection\",\"section_name\":\"New Arrivals\",\"section_key\":\"new_arrivals\",\"config\":{\"subtitle\":\"RECENT CREATIONS\",\"title\":\"Kreasi Parfum Terbaru\",\"description\":\"\",\"product_source\":\"newest\",\"product_ids\":[],\"category_id\":0,\"brand_id\":0,\"limit\":4,\"columns_desktop\":4,\"columns_tablet\":2,\"columns_mobile\":2,\"sort_by\":\"default\",\"card_style\":\"atelier_standard\",\"show_price\":1,\"show_rating\":1,\"show_discount\":1,\"show_wishlist\":1,\"show_add_to_cart\":1,\"cta_text\":\"Lihat Rilis Baru\",\"cta_url\":\"\\/catalog?sort=newest\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"padding_y_desktop\":52,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":8,\"is_active\":1},{\"id\":9,\"section_type\":\"brand_collection\",\"section_name\":\"Brand Collection\",\"section_key\":\"maison_brands\",\"config\":{\"subtitle\":\"MAISONS DE PARFUM\",\"title\":\"Rumah Parfum Resmi L\'ESSENCE\",\"description\":\"\",\"brand_ids\":[],\"limit\":8,\"columns_desktop\":4,\"columns_tablet\":4,\"columns_mobile\":2,\"layout\":\"grid_cards\",\"show_logo\":1,\"show_origin\":1,\"bg_color\":\"#FFFFFF\",\"text_color\":\"#151515\",\"cta_text\":\"Direktori Brand\",\"cta_url\":\"\\/brands\",\"padding_y_desktop\":64,\"padding_y_mobile\":40,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":9,\"is_active\":1},{\"id\":10,\"section_type\":\"testimonials\",\"section_name\":\"Client Testimonials\",\"section_key\":\"client_testimonials\",\"config\":{\"subtitle\":\"VERIFIED IMPRESSIONS\",\"title\":\"Kesan Kolektor L\'ESSENCE\",\"description\":\"\",\"testimonial_ids\":[],\"limit\":3,\"layout\":\"grid_3\",\"show_rating\":1,\"show_product\":1,\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"padding_y_desktop\":64,\"padding_y_mobile\":40,\"mobile_alignment\":\"center\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":10,\"is_active\":1},{\"id\":11,\"section_type\":\"journal\",\"section_name\":\"Journal & Articles\",\"section_key\":\"fragrance_journal\",\"config\":{\"subtitle\":\"EDITORIAL & OLFACTORY GUIDE\",\"title\":\"Jurnal Aroma L\'ESSENCE\",\"description\":\"\",\"article_ids\":[],\"limit\":4,\"layout\":\"grid_4\",\"cta_text\":\"Semua Artikel\",\"cta_url\":\"\\/blog\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"padding_y_desktop\":56,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":11,\"is_active\":1},{\"id\":12,\"section_type\":\"newsletter\",\"section_name\":\"Private Circle Newsletter\",\"section_key\":\"private_newsletter\",\"config\":{\"eyebrow\":\"L\'ESSENCE PRIVATE CIRCLE\",\"heading\":\"Undangan Koleksi Terbatas & Jurnal Olfaktori\",\"description\":\"Berlangganan untuk menerima kurasi rilis terbaru, panduan memilih konsentrasi parfum, dan hak akses voucher eksklusif anggota.\",\"bg_color\":\"#151515\",\"text_color\":\"#F8F6F2\",\"background_image\":\"\",\"overlay_opacity\":82,\"layout\":\"centered_vault\",\"placeholder_text\":\"Alamat email Anda...\",\"button_text\":\"Daftar\",\"success_message\":\"Terima kasih telah bergabung dengan L\'ESSENCE Private Journal.\",\"padding_y_desktop\":56,\"padding_y_mobile\":36,\"mobile_alignment\":\"center\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0},\"sort_order\":12,\"is_active\":1}],\"theme\":{\"primary_color\":\"#151515\",\"secondary_color\":\"#F8F6F2\",\"accent_color\":\"#C6A36B\",\"background_color\":\"#F8F6F2\",\"surface_color\":\"#FFFFFF\",\"warm_beige\":\"#E9E1D5\",\"heading_color\":\"#151515\",\"body_text_color\":\"#2B2927\",\"muted_text_color\":\"#77736E\",\"border_color\":\"#E7E2DA\",\"button_color\":\"#151515\",\"button_text_color\":\"#FFFFFF\",\"button_hover_color\":\"#38291F\",\"heading_font\":\"Cormorant Garamond\",\"body_font\":\"Inter\",\"nav_font\":\"Inter\",\"button_font\":\"Inter\",\"heading_scale\":100,\"body_size\":15,\"heading_weight\":\"600\",\"body_weight\":\"400\",\"line_height\":\"1.65\",\"heading_letter_spacing\":\"0.01em\",\"eyebrow_letter_spacing\":\"0.18em\",\"container_max_width\":1340,\"section_spacing\":72,\"section_spacing_mobile\":44,\"content_spacing\":24,\"border_radius\":4,\"button_radius\":2,\"card_radius\":4,\"grid_gap\":24,\"header_height\":78,\"footer_spacing\":64,\"button_style\":\"solid\",\"button_padding_y\":11,\"button_padding_x\":26,\"button_font_weight\":\"600\",\"button_uppercase\":1}}',1,'2026-11-30 12:14:12');
/*!40000 ALTER TABLE `landing_page_revisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `landing_page_sections`
--

DROP TABLE IF EXISTS `landing_page_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `landing_page_sections` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `landing_page_id` int unsigned NOT NULL,
  `section_type` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `section_key` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `configuration_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_lps_page_active_sort` (`landing_page_id`,`is_active`,`sort_order`),
  KEY `section_type` (`section_type`),
  KEY `section_key` (`section_key`),
  CONSTRAINT `landing_page_sections_landing_page_id_foreign` FOREIGN KEY (`landing_page_id`) REFERENCES `landing_pages` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `landing_page_sections`
--

LOCK TABLES `landing_page_sections` WRITE;
/*!40000 ALTER TABLE `landing_page_sections` DISABLE KEYS */;
INSERT INTO `landing_page_sections` VALUES (1,1,'hero_banner','Hero Banner Utama','hero_main','{\"subtitle\":\"HAUTE PARFUMERIE — PARIS • GRASSE • JAKARTA\",\"heading\":\"L\'Art du Parfum Contemporain\",\"description\":\"Kurasi Extrait de Parfum dan Eau de Parfum berkarakter abadi yang diracik dari konsentrat Oud, Rose de Mai, dan botani langka.\",\"desktop_image\":\"uploads\\/banners\\/hero-1.webp\",\"mobile_image\":\"\",\"product_image\":\"uploads\\/products\\/oud-velours.webp\",\"layout\":\"editorial\",\"image_position\":\"center\",\"text_alignment\":\"left\",\"text_color\":\"#F8F6F2\",\"bg_color\":\"#151515\",\"overlay_color\":\"#151515\",\"overlay_opacity\":68,\"section_height\":\"medium\",\"content_width\":\"standard\",\"cta_text\":\"Jelajahi Koleksi\",\"cta_url\":\"\\/catalog\",\"secondary_cta_text\":\"Lihat Koleksi Eksklusif\",\"secondary_cta_url\":\"\\/catalog?category=parfum-premium\",\"animation_style\":\"fade_up\",\"sync_hero_banners\":1,\"padding_y_desktop\":0,\"padding_y_mobile\":0,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(2,1,'brand_introduction','Brand Introduction','brand_intro','{\"small_heading\":\"L\'ESSENCE — HAUTE PARFUMERIE\",\"main_heading\":\"Discover Your Signature Scent\",\"description\":\"Setiap flakon di L\'ESSENCE dipilih melalui kurasi ketat untuk menghadirkan karakter aroma yang mencerminkan kepribadian, keanggunan, dan kehadiran yang tak terlupakan.\",\"image\":\"uploads\\/banners\\/brand-story.webp\",\"image_position\":\"left\",\"alignment\":\"left\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"cta_text\":\"Eksplorasi Koleksi\",\"cta_url\":\"\\/catalog\",\"show_assurance_strip\":1,\"pillars\":[{\"icon\":\"bi-patch-check\",\"title\":\"100% Authentic\",\"subtitle\":\"Batch resmi & garansi keaslian\"},{\"icon\":\"bi-snow2\",\"title\":\"18°C Cold Vault\",\"subtitle\":\"Penyimpanan suhu terkontrol\"},{\"icon\":\"bi-gift\",\"title\":\"Atelier Packaging\",\"subtitle\":\"Kotak linen & perlindungan berlapis\"},{\"icon\":\"bi-shield-lock\",\"title\":\"Midtrans & COD\",\"subtitle\":\"Transaksi aman & berasuransi\"}],\"padding_y_desktop\":72,\"padding_y_mobile\":44,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',2,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(3,1,'featured_categories','Featured Categories','featured_categories','{\"subtitle\":\"OLFACTORY WARDROBE\",\"title\":\"Koleksi Berdasarkan Kategori\",\"description\":\"\",\"category_ids\":[],\"limit\":6,\"columns_desktop\":6,\"columns_tablet\":3,\"columns_mobile\":2,\"image_ratio\":\"3:4\",\"card_style\":\"overlay_luxury\",\"sort_by\":\"sort_order\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"cta_text\":\"Lihat Seluruh Koleksi\",\"cta_url\":\"\\/catalog\",\"padding_y_desktop\":56,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',3,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(4,1,'product_collection','Signature Collection','signature_collection','{\"subtitle\":\"MAISON CURATIONS\",\"title\":\"Signature Collection\",\"description\":\"\",\"product_source\":\"featured\",\"product_ids\":[],\"category_id\":0,\"brand_id\":0,\"limit\":4,\"columns_desktop\":4,\"columns_tablet\":2,\"columns_mobile\":2,\"sort_by\":\"default\",\"card_style\":\"atelier_standard\",\"show_price\":1,\"show_rating\":1,\"show_discount\":1,\"show_wishlist\":1,\"show_add_to_cart\":1,\"cta_text\":\"Lihat Koleksi Signature\",\"cta_url\":\"\\/catalog\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"padding_y_desktop\":52,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',4,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(5,1,'product_collection','Best Seller Products','best_sellers','{\"subtitle\":\"MOST COVETED\",\"title\":\"Best Seller Parfums\",\"description\":\"\",\"product_source\":\"bestsellers\",\"product_ids\":[],\"category_id\":0,\"brand_id\":0,\"limit\":4,\"columns_desktop\":4,\"columns_tablet\":2,\"columns_mobile\":2,\"sort_by\":\"default\",\"card_style\":\"atelier_standard\",\"show_price\":1,\"show_rating\":1,\"show_discount\":1,\"show_wishlist\":1,\"show_add_to_cart\":1,\"cta_text\":\"Lihat Terlaris\",\"cta_url\":\"\\/catalog?sort=bestseller\",\"bg_color\":\"#FFFFFF\",\"text_color\":\"#151515\",\"padding_y_desktop\":52,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',5,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(6,1,'promotional_banner','Promotional Banner','seasonal_promo','{\"subtitle\":\"LIMITED SEASONAL CAMPAIGN\",\"heading\":\"Complimentary Discovery Vial & Gift Wrapping\",\"description\":\"Nikmati kemasan kado linen bertanda tangan kaligrafi serta gratis ongkos kirim berasuransi untuk pembelian di atas Rp 1.500.000.\",\"desktop_image\":\"uploads\\/banners\\/promo-1.webp\",\"mobile_image\":\"\",\"layout\":\"boxed_split\",\"image_position\":\"right\",\"bg_color\":\"#E9E1D5\",\"text_color\":\"#151515\",\"overlay_color\":\"#F8F6F2\",\"overlay_opacity\":85,\"cta_text\":\"Klaim Penawaran\",\"cta_url\":\"\\/page\\/halaman-promosi\",\"secondary_cta_text\":\"\",\"secondary_cta_url\":\"\",\"start_date\":\"\",\"end_date\":\"\",\"padding_y_desktop\":44,\"padding_y_mobile\":28,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',6,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(7,1,'fragrance_notes','Fragrance Guide & Notes','fragrance_guide','{\"subtitle\":\"OLFACTORY COMPASS\",\"title\":\"Temukan Karakter Aroma Anda\",\"description\":\"Jelajahi koleksi parfum berdasarkan bahan baku olfaktori utama yang paling selaras dengan kepribadian Anda.\",\"card_style\":\"luxury_tile\",\"columns_desktop\":5,\"columns_tablet\":3,\"columns_mobile\":2,\"bg_color\":\"#151515\",\"text_color\":\"#F8F6F2\",\"notes\":[{\"name\":\"Oud\",\"family\":\"Resinous & Regal\",\"description\":\"Kayu gaharu langka bernuansa hangat, smoky, dan berwibawa.\",\"image\":\"uploads\\/products\\/oud-velours.webp\",\"query\":\"Oud\",\"product_id\":1},{\"name\":\"Rose\",\"family\":\"Velvet Floral\",\"description\":\"Kelopak Rose de Mai Grasse yang romantis dan berlapis.\",\"image\":\"uploads\\/products\\/rose-imperiale.webp\",\"query\":\"Rose\",\"product_id\":2},{\"name\":\"Citrus\",\"family\":\"Luminous & Crisp\",\"description\":\"Kesegaran Bergamot Calabria dan Neroli Mediterania.\",\"image\":\"uploads\\/products\\/neroli-riviera.webp\",\"query\":\"Bergamot\",\"product_id\":3},{\"name\":\"Amber\",\"family\":\"Warm & Sensual\",\"description\":\"Perpaduan labdanum, benzoin, dan rempah malam yang memikat.\",\"image\":\"uploads\\/products\\/ambre-nuit.webp\",\"query\":\"Amber\",\"product_id\":4},{\"name\":\"Woody\",\"family\":\"Creamy & Grounded\",\"description\":\"Cendana Mysore dan Cedarwood yang tenang serta elegan.\",\"image\":\"uploads\\/products\\/santal-sacre.webp\",\"query\":\"Sandalwood\",\"product_id\":5}],\"padding_y_desktop\":68,\"padding_y_mobile\":44,\"mobile_alignment\":\"center\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',7,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(8,1,'product_collection','New Arrivals','new_arrivals','{\"subtitle\":\"RECENT CREATIONS\",\"title\":\"Kreasi Parfum Terbaru\",\"description\":\"\",\"product_source\":\"newest\",\"product_ids\":[],\"category_id\":0,\"brand_id\":0,\"limit\":4,\"columns_desktop\":4,\"columns_tablet\":2,\"columns_mobile\":2,\"sort_by\":\"default\",\"card_style\":\"atelier_standard\",\"show_price\":1,\"show_rating\":1,\"show_discount\":1,\"show_wishlist\":1,\"show_add_to_cart\":1,\"cta_text\":\"Lihat Rilis Baru\",\"cta_url\":\"\\/catalog?sort=newest\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"padding_y_desktop\":52,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',8,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(9,1,'brand_collection','Brand Collection','maison_brands','{\"subtitle\":\"MAISONS DE PARFUM\",\"title\":\"Rumah Parfum Resmi L\'ESSENCE\",\"description\":\"\",\"brand_ids\":[],\"limit\":8,\"columns_desktop\":4,\"columns_tablet\":4,\"columns_mobile\":2,\"layout\":\"grid_cards\",\"show_logo\":1,\"show_origin\":1,\"bg_color\":\"#FFFFFF\",\"text_color\":\"#151515\",\"cta_text\":\"Direktori Brand\",\"cta_url\":\"\\/brands\",\"padding_y_desktop\":64,\"padding_y_mobile\":40,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',9,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(10,1,'testimonials','Client Testimonials','client_testimonials','{\"subtitle\":\"VERIFIED IMPRESSIONS\",\"title\":\"Kesan Kolektor L\'ESSENCE\",\"description\":\"\",\"testimonial_ids\":[],\"limit\":3,\"layout\":\"grid_3\",\"show_rating\":1,\"show_product\":1,\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"padding_y_desktop\":64,\"padding_y_mobile\":40,\"mobile_alignment\":\"center\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',10,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(11,1,'journal','Journal & Articles','fragrance_journal','{\"subtitle\":\"EDITORIAL & OLFACTORY GUIDE\",\"title\":\"Jurnal Aroma L\'ESSENCE\",\"description\":\"\",\"article_ids\":[],\"limit\":4,\"layout\":\"grid_4\",\"cta_text\":\"Semua Artikel\",\"cta_url\":\"\\/blog\",\"bg_color\":\"#F8F6F2\",\"text_color\":\"#151515\",\"padding_y_desktop\":56,\"padding_y_mobile\":36,\"mobile_alignment\":\"left\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',11,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(12,1,'newsletter','Private Circle Newsletter','private_newsletter','{\"eyebrow\":\"L\'ESSENCE PRIVATE CIRCLE\",\"heading\":\"Undangan Koleksi Terbatas & Jurnal Olfaktori\",\"description\":\"Berlangganan untuk menerima kurasi rilis terbaru, panduan memilih konsentrasi parfum, dan hak akses voucher eksklusif anggota.\",\"bg_color\":\"#151515\",\"text_color\":\"#F8F6F2\",\"background_image\":\"\",\"overlay_opacity\":82,\"layout\":\"centered_vault\",\"placeholder_text\":\"Alamat email Anda...\",\"button_text\":\"Daftar\",\"success_message\":\"Terima kasih telah bergabung dengan L\'ESSENCE Private Journal.\",\"padding_y_desktop\":56,\"padding_y_mobile\":36,\"mobile_alignment\":\"center\",\"hide_desktop\":0,\"hide_tablet\":0,\"hide_mobile\":0}',12,1,'2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `landing_page_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `landing_pages`
--

DROP TABLE IF EXISTS `landing_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `landing_pages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `published_version` int unsigned NOT NULL DEFAULT '1',
  `has_unpublished_changes` tinyint(1) NOT NULL DEFAULT '0',
  `draft_sections_json` longtext COLLATE utf8mb4_unicode_ci,
  `published_by` int unsigned DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `landing_pages`
--

LOCK TABLES `landing_pages` WRITE;
/*!40000 ALTER TABLE `landing_pages` DISABLE KEYS */;
INSERT INTO `landing_pages` VALUES (1,'Homepage Utama L\'ESSENCE','home','published',1,0,NULL,1,'2026-11-30 12:14:12','2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `landing_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media_library`
--

DROP TABLE IF EXISTS `media_library`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media_library` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `file_name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `webp_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_type` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_ext` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `file_size` int unsigned NOT NULL DEFAULT '0',
  `width` int unsigned DEFAULT NULL,
  `height` int unsigned DEFAULT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `folder` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'media',
  `uploaded_by` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `file_path` (`file_path`),
  KEY `file_type` (`file_type`),
  KEY `folder` (`folder`)
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media_library`
--

LOCK TABLES `media_library` WRITE;
/*!40000 ALTER TABLE `media_library` DISABLE KEYS */;
INSERT INTO `media_library` VALUES (1,'ambre-nuit-2.svg','ambre-nuit-2.svg','uploads/products/ambre-nuit-2.svg',NULL,'image/svg+xml','svg',2072,NULL,NULL,'L\'ESSENCE — Ambre Nuit 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(2,'ambre-nuit-hover.webp','ambre-nuit-hover.webp','uploads/products/ambre-nuit-hover.webp','uploads/products/ambre-nuit-hover.webp','image/webp','webp',24352,800,1000,'L\'ESSENCE — Ambre Nuit Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(3,'ambre-nuit.svg','ambre-nuit.svg','uploads/products/ambre-nuit.svg',NULL,'image/svg+xml','svg',1908,NULL,NULL,'L\'ESSENCE — Ambre Nuit','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(4,'ambre-nuit.webp','ambre-nuit.webp','uploads/products/ambre-nuit.webp','uploads/products/ambre-nuit.webp','image/webp','webp',25292,800,1000,'L\'ESSENCE — Ambre Nuit','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(5,'bleu-souverain-2.svg','bleu-souverain-2.svg','uploads/products/bleu-souverain-2.svg',NULL,'image/svg+xml','svg',2073,NULL,NULL,'L\'ESSENCE — Bleu Souverain 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(6,'bleu-souverain-hover.webp','bleu-souverain-hover.webp','uploads/products/bleu-souverain-hover.webp','uploads/products/bleu-souverain-hover.webp','image/webp','webp',24184,800,1000,'L\'ESSENCE — Bleu Souverain Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(7,'bleu-souverain.svg','bleu-souverain.svg','uploads/products/bleu-souverain.svg',NULL,'image/svg+xml','svg',1909,NULL,NULL,'L\'ESSENCE — Bleu Souverain','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(8,'bleu-souverain.webp','bleu-souverain.webp','uploads/products/bleu-souverain.webp','uploads/products/bleu-souverain.webp','image/webp','webp',25502,800,1000,'L\'ESSENCE — Bleu Souverain','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(9,'cendana-nusantara-2.svg','cendana-nusantara-2.svg','uploads/products/cendana-nusantara-2.svg',NULL,'image/svg+xml','svg',2076,NULL,NULL,'L\'ESSENCE — Cendana Nusantara 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(10,'cendana-nusantara-hover.webp','cendana-nusantara-hover.webp','uploads/products/cendana-nusantara-hover.webp','uploads/products/cendana-nusantara-hover.webp','image/webp','webp',23236,800,1000,'L\'ESSENCE — Cendana Nusantara Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(11,'cendana-nusantara.svg','cendana-nusantara.svg','uploads/products/cendana-nusantara.svg',NULL,'image/svg+xml','svg',1912,NULL,NULL,'L\'ESSENCE — Cendana Nusantara','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(12,'cendana-nusantara.webp','cendana-nusantara.webp','uploads/products/cendana-nusantara.webp','uploads/products/cendana-nusantara.webp','image/webp','webp',24286,800,1000,'L\'ESSENCE — Cendana Nusantara','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(13,'jasmin-blanc-2.svg','jasmin-blanc-2.svg','uploads/products/jasmin-blanc-2.svg',NULL,'image/svg+xml','svg',2061,NULL,NULL,'L\'ESSENCE — Jasmin Blanc 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(14,'jasmin-blanc-hover.webp','jasmin-blanc-hover.webp','uploads/products/jasmin-blanc-hover.webp','uploads/products/jasmin-blanc-hover.webp','image/webp','webp',19278,800,1000,'L\'ESSENCE — Jasmin Blanc Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(15,'jasmin-blanc.svg','jasmin-blanc.svg','uploads/products/jasmin-blanc.svg',NULL,'image/svg+xml','svg',1897,NULL,NULL,'L\'ESSENCE — Jasmin Blanc','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(16,'jasmin-blanc.webp','jasmin-blanc.webp','uploads/products/jasmin-blanc.webp','uploads/products/jasmin-blanc.webp','image/webp','webp',19208,800,1000,'L\'ESSENCE — Jasmin Blanc','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(17,'layali-al-haram-2.svg','layali-al-haram-2.svg','uploads/products/layali-al-haram-2.svg',NULL,'image/svg+xml','svg',2078,NULL,NULL,'L\'ESSENCE — Layali Al Haram 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(18,'layali-al-haram-hover.webp','layali-al-haram-hover.webp','uploads/products/layali-al-haram-hover.webp','uploads/products/layali-al-haram-hover.webp','image/webp','webp',24326,800,1000,'L\'ESSENCE — Layali Al Haram Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(19,'layali-al-haram.svg','layali-al-haram.svg','uploads/products/layali-al-haram.svg',NULL,'image/svg+xml','svg',1914,NULL,NULL,'L\'ESSENCE — Layali Al Haram','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(20,'layali-al-haram.webp','layali-al-haram.webp','uploads/products/layali-al-haram.webp','uploads/products/layali-al-haram.webp','image/webp','webp',25312,800,1000,'L\'ESSENCE — Layali Al Haram','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(21,'neroli-riviera-2.svg','neroli-riviera-2.svg','uploads/products/neroli-riviera-2.svg',NULL,'image/svg+xml','svg',2075,NULL,NULL,'L\'ESSENCE — Neroli Riviera 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(22,'neroli-riviera-hover.webp','neroli-riviera-hover.webp','uploads/products/neroli-riviera-hover.webp','uploads/products/neroli-riviera-hover.webp','image/webp','webp',24684,800,1000,'L\'ESSENCE — Neroli Riviera Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(23,'neroli-riviera.svg','neroli-riviera.svg','uploads/products/neroli-riviera.svg',NULL,'image/svg+xml','svg',1911,NULL,NULL,'L\'ESSENCE — Neroli Riviera','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(24,'neroli-riviera.webp','neroli-riviera.webp','uploads/products/neroli-riviera.webp','uploads/products/neroli-riviera.webp','image/webp','webp',24924,800,1000,'L\'ESSENCE — Neroli Riviera','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(25,'oud-velours-2.svg','oud-velours-2.svg','uploads/products/oud-velours-2.svg',NULL,'image/svg+xml','svg',2074,NULL,NULL,'L\'ESSENCE — Oud Velours 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(26,'oud-velours-editorial.webp','oud-velours-editorial.webp','uploads/products/oud-velours-editorial.webp','uploads/products/oud-velours-editorial.webp','image/webp','webp',99146,800,1000,'L\'ESSENCE — Oud Velours Editorial','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(27,'oud-velours-hover.webp','oud-velours-hover.webp','uploads/products/oud-velours-hover.webp','uploads/products/oud-velours-hover.webp','image/webp','webp',23736,800,1000,'L\'ESSENCE — Oud Velours Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(28,'oud-velours.svg','oud-velours.svg','uploads/products/oud-velours.svg',NULL,'image/svg+xml','svg',1910,NULL,NULL,'L\'ESSENCE — Oud Velours','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(29,'oud-velours.webp','oud-velours.webp','uploads/products/oud-velours.webp','uploads/products/oud-velours.webp','image/webp','webp',24858,800,1000,'L\'ESSENCE — Oud Velours','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(30,'rose-imperiale-2.svg','rose-imperiale-2.svg','uploads/products/rose-imperiale-2.svg',NULL,'image/svg+xml','svg',2064,NULL,NULL,'L\'ESSENCE — Rose Imperiale 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(31,'rose-imperiale-hover.webp','rose-imperiale-hover.webp','uploads/products/rose-imperiale-hover.webp','uploads/products/rose-imperiale-hover.webp','image/webp','webp',19356,800,1000,'L\'ESSENCE — Rose Imperiale Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(32,'rose-imperiale.svg','rose-imperiale.svg','uploads/products/rose-imperiale.svg',NULL,'image/svg+xml','svg',1900,NULL,NULL,'L\'ESSENCE — Rose Imperiale','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(33,'rose-imperiale.webp','rose-imperiale.webp','uploads/products/rose-imperiale.webp','uploads/products/rose-imperiale.webp','image/webp','webp',19090,800,1000,'L\'ESSENCE — Rose Imperiale','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(34,'santal-sacre-2.svg','santal-sacre-2.svg','uploads/products/santal-sacre-2.svg',NULL,'image/svg+xml','svg',2072,NULL,NULL,'L\'ESSENCE — Santal Sacre 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(35,'santal-sacre-hover.webp','santal-sacre-hover.webp','uploads/products/santal-sacre-hover.webp','uploads/products/santal-sacre-hover.webp','image/webp','webp',24018,800,1000,'L\'ESSENCE — Santal Sacre Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(36,'santal-sacre.svg','santal-sacre.svg','uploads/products/santal-sacre.svg',NULL,'image/svg+xml','svg',1908,NULL,NULL,'L\'ESSENCE — Santal Sacre','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(37,'santal-sacre.webp','santal-sacre.webp','uploads/products/santal-sacre.webp','uploads/products/santal-sacre.webp','image/webp','webp',24972,800,1000,'L\'ESSENCE — Santal Sacre','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(38,'vanille-orchidee-2.svg','vanille-orchidee-2.svg','uploads/products/vanille-orchidee-2.svg',NULL,'image/svg+xml','svg',2070,NULL,NULL,'L\'ESSENCE — Vanille Orchidee 2','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(39,'vanille-orchidee-hover.webp','vanille-orchidee-hover.webp','uploads/products/vanille-orchidee-hover.webp','uploads/products/vanille-orchidee-hover.webp','image/webp','webp',20662,800,1000,'L\'ESSENCE — Vanille Orchidee Hover','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(40,'vanille-orchidee.svg','vanille-orchidee.svg','uploads/products/vanille-orchidee.svg',NULL,'image/svg+xml','svg',1906,NULL,NULL,'L\'ESSENCE — Vanille Orchidee','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(41,'vanille-orchidee.webp','vanille-orchidee.webp','uploads/products/vanille-orchidee.webp','uploads/products/vanille-orchidee.webp','image/webp','webp',20056,800,1000,'L\'ESSENCE — Vanille Orchidee','products',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(42,'brand-story.webp','brand-story.webp','uploads/banners/brand-story.webp','uploads/banners/brand-story.webp','image/webp','webp',16534,1600,760,'L\'ESSENCE — Brand Story','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(43,'hero-1.svg','hero-1.svg','uploads/banners/hero-1.svg',NULL,'image/svg+xml','svg',2117,NULL,NULL,'L\'ESSENCE — Hero 1','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(44,'hero-1.webp','hero-1.webp','uploads/banners/hero-1.webp','uploads/banners/hero-1.webp','image/webp','webp',99346,1600,760,'L\'ESSENCE — Hero 1','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(45,'hero-2.svg','hero-2.svg','uploads/banners/hero-2.svg',NULL,'image/svg+xml','svg',2117,NULL,NULL,'L\'ESSENCE — Hero 2','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(46,'hero-2.webp','hero-2.webp','uploads/banners/hero-2.webp','uploads/banners/hero-2.webp','image/webp','webp',15326,1600,760,'L\'ESSENCE — Hero 2','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(47,'hero-3.svg','hero-3.svg','uploads/banners/hero-3.svg',NULL,'image/svg+xml','svg',2117,NULL,NULL,'L\'ESSENCE — Hero 3','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(48,'hero-3.webp','hero-3.webp','uploads/banners/hero-3.webp','uploads/banners/hero-3.webp','image/webp','webp',16584,1600,760,'L\'ESSENCE — Hero 3','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(49,'promo-1.svg','promo-1.svg','uploads/banners/promo-1.svg',NULL,'image/svg+xml','svg',2117,NULL,NULL,'L\'ESSENCE — Promo 1','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(50,'promo-1.webp','promo-1.webp','uploads/banners/promo-1.webp','uploads/banners/promo-1.webp','image/webp','webp',16958,1600,760,'L\'ESSENCE — Promo 1','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(51,'promo-2.svg','promo-2.svg','uploads/banners/promo-2.svg',NULL,'image/svg+xml','svg',2117,NULL,NULL,'L\'ESSENCE — Promo 2','banners',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(52,'eau-de-parfum.svg','eau-de-parfum.svg','uploads/categories/eau-de-parfum.svg',NULL,'image/svg+xml','svg',573,NULL,NULL,'L\'ESSENCE — Eau De Parfum','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(53,'eau-de-parfum.webp','eau-de-parfum.webp','uploads/categories/eau-de-parfum.webp','uploads/categories/eau-de-parfum.webp','image/webp','webp',12672,600,720,'L\'ESSENCE — Eau De Parfum','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(54,'eau-de-toilette.svg','eau-de-toilette.svg','uploads/categories/eau-de-toilette.svg',NULL,'image/svg+xml','svg',575,NULL,NULL,'L\'ESSENCE — Eau De Toilette','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(55,'eau-de-toilette.webp','eau-de-toilette.webp','uploads/categories/eau-de-toilette.webp','uploads/categories/eau-de-toilette.webp','image/webp','webp',12518,600,720,'L\'ESSENCE — Eau De Toilette','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(56,'parfum-arab.svg','parfum-arab.svg','uploads/categories/parfum-arab.svg',NULL,'image/svg+xml','svg',571,NULL,NULL,'L\'ESSENCE — Parfum Arab','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(57,'parfum-arab.webp','parfum-arab.webp','uploads/categories/parfum-arab.webp','uploads/categories/parfum-arab.webp','image/webp','webp',12816,600,720,'L\'ESSENCE — Parfum Arab','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(58,'parfum-floral.svg','parfum-floral.svg','uploads/categories/parfum-floral.svg',NULL,'image/svg+xml','svg',574,NULL,NULL,'L\'ESSENCE — Parfum Floral','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(59,'parfum-floral.webp','parfum-floral.webp','uploads/categories/parfum-floral.webp','uploads/categories/parfum-floral.webp','image/webp','webp',10022,600,720,'L\'ESSENCE — Parfum Floral','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(60,'parfum-fresh.svg','parfum-fresh.svg','uploads/categories/parfum-fresh.svg',NULL,'image/svg+xml','svg',572,NULL,NULL,'L\'ESSENCE — Parfum Fresh','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(61,'parfum-fresh.webp','parfum-fresh.webp','uploads/categories/parfum-fresh.webp','uploads/categories/parfum-fresh.webp','image/webp','webp',12518,600,720,'L\'ESSENCE — Parfum Fresh','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(62,'parfum-lokal.svg','parfum-lokal.svg','uploads/categories/parfum-lokal.svg',NULL,'image/svg+xml','svg',573,NULL,NULL,'L\'ESSENCE — Parfum Lokal','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(63,'parfum-lokal.webp','parfum-lokal.webp','uploads/categories/parfum-lokal.webp','uploads/categories/parfum-lokal.webp','image/webp','webp',12232,600,720,'L\'ESSENCE — Parfum Lokal','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(64,'parfum-premium.svg','parfum-premium.svg','uploads/categories/parfum-premium.svg',NULL,'image/svg+xml','svg',570,NULL,NULL,'L\'ESSENCE — Parfum Premium','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(65,'parfum-premium.webp','parfum-premium.webp','uploads/categories/parfum-premium.webp','uploads/categories/parfum-premium.webp','image/webp','webp',52036,600,720,'L\'ESSENCE — Parfum Premium','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(66,'parfum-pria.svg','parfum-pria.svg','uploads/categories/parfum-pria.svg',NULL,'image/svg+xml','svg',570,NULL,NULL,'L\'ESSENCE — Parfum Pria','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(67,'parfum-pria.webp','parfum-pria.webp','uploads/categories/parfum-pria.webp','uploads/categories/parfum-pria.webp','image/webp','webp',12724,600,720,'L\'ESSENCE — Parfum Pria','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(68,'parfum-wanita.svg','parfum-wanita.svg','uploads/categories/parfum-wanita.svg',NULL,'image/svg+xml','svg',570,NULL,NULL,'L\'ESSENCE — Parfum Wanita','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(69,'parfum-wanita.webp','parfum-wanita.webp','uploads/categories/parfum-wanita.webp','uploads/categories/parfum-wanita.webp','image/webp','webp',9844,600,720,'L\'ESSENCE — Parfum Wanita','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(70,'parfum-woody.svg','parfum-woody.svg','uploads/categories/parfum-woody.svg',NULL,'image/svg+xml','svg',571,NULL,NULL,'L\'ESSENCE — Parfum Woody','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(71,'parfum-woody.webp','parfum-woody.webp','uploads/categories/parfum-woody.webp','uploads/categories/parfum-woody.webp','image/webp','webp',12760,600,720,'L\'ESSENCE — Parfum Woody','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(72,'unisex.svg','unisex.svg','uploads/categories/unisex.svg',NULL,'image/svg+xml','svg',573,NULL,NULL,'L\'ESSENCE — Unisex','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(73,'unisex.webp','unisex.webp','uploads/categories/unisex.webp','uploads/categories/unisex.webp','image/webp','webp',12460,600,720,'L\'ESSENCE — Unisex','categories',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(74,'al-haramain-prive.svg','al-haramain-prive.svg','uploads/brands/al-haramain-prive.svg',NULL,'image/svg+xml','svg',614,NULL,NULL,'L\'ESSENCE — Al Haramain Prive','brands',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(75,'ambre-dorient.svg','ambre-dorient.svg','uploads/brands/ambre-dorient.svg',NULL,'image/svg+xml','svg',613,NULL,NULL,'L\'ESSENCE — Ambre Dorient','brands',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(76,'atelier-lumiere.svg','atelier-lumiere.svg','uploads/brands/atelier-lumiere.svg',NULL,'image/svg+xml','svg',616,NULL,NULL,'L\'ESSENCE — Atelier Lumiere','brands',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(77,'maison-royale.svg','maison-royale.svg','uploads/brands/maison-royale.svg',NULL,'image/svg+xml','svg',604,NULL,NULL,'L\'ESSENCE — Maison Royale','brands',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(78,'nusantara-botanica.svg','nusantara-botanica.svg','uploads/brands/nusantara-botanica.svg',NULL,'image/svg+xml','svg',614,NULL,NULL,'L\'ESSENCE — Nusantara Botanica','brands',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(79,'oud-imperial.svg','oud-imperial.svg','uploads/brands/oud-imperial.svg',NULL,'image/svg+xml','svg',606,NULL,NULL,'L\'ESSENCE — Oud Imperial','brands',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(80,'soraia-artisan.svg','soraia-artisan.svg','uploads/brands/soraia-artisan.svg',NULL,'image/svg+xml','svg',612,NULL,NULL,'L\'ESSENCE — Soraia Artisan','brands',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(81,'velours-noir.svg','velours-noir.svg','uploads/brands/velours-noir.svg',NULL,'image/svg+xml','svg',607,NULL,NULL,'L\'ESSENCE — Velours Noir','brands',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(82,'favicon.svg','favicon.svg','uploads/logos/favicon.svg',NULL,'image/svg+xml','svg',333,NULL,NULL,'L\'ESSENCE — Favicon','logos',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(83,'logo-footer.svg','logo-footer.svg','uploads/logos/logo-footer.svg',NULL,'image/svg+xml','svg',737,NULL,NULL,'L\'ESSENCE — Logo Footer','logos',1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(84,'logo-header.svg','logo-header.svg','uploads/logos/logo-header.svg',NULL,'image/svg+xml','svg',737,NULL,NULL,'L\'ESSENCE — Logo Header','logos',1,'2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `media_library` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (49,'2026-11-30-000001','App\\Database\\Migrations\\CreateAuthAndRbacTables','default','App',1796015646,1),(50,'2026-11-30-000002','App\\Database\\Migrations\\CreateCatalogTables','default','App',1796015646,1),(51,'2026-11-30-000003','App\\Database\\Migrations\\CreateCartWishlistPromotionTables','default','App',1796015646,1),(52,'2026-11-30-000004','App\\Database\\Migrations\\CreateOrderPaymentShipmentTables','default','App',1796015647,1),(53,'2026-11-30-000005','App\\Database\\Migrations\\CreateInventoryAndReviewTables','default','App',1796015647,1),(54,'2026-11-30-000006','App\\Database\\Migrations\\CreateCmsSettingsAuditTables','default','App',1796015647,1),(55,'2026-11-30-000007','App\\Database\\Migrations\\EnhanceRedesignFeaturesAndIndexes','default','App',1796015648,1),(56,'2026-11-30-000008','App\\Database\\Migrations\\CreateDynamicLandingPageCms','default','App',1796015649,1),(57,'2026-11-30-000009','App\\Database\\Migrations\\CreateOtpVerificationsTable','default','App',1796015829,2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `navigation_menus`
--

DROP TABLE IF EXISTS `navigation_menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `navigation_menus` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int unsigned DEFAULT NULL,
  `location` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'header',
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '_self',
  `icon` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `location_is_active` (`location`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `navigation_menus`
--

LOCK TABLES `navigation_menus` WRITE;
/*!40000 ALTER TABLE `navigation_menus` DISABLE KEYS */;
INSERT INTO `navigation_menus` VALUES (9,NULL,'footer_shop','Semua Parfum','/catalog','_self',NULL,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(10,NULL,'footer_shop','Extrait de Parfum','/catalog?concentration=Extrait+de+Parfum','_self',NULL,2,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(11,NULL,'footer_shop','Koleksi Parfum Arab','/catalog?category=parfum-arab','_self',NULL,3,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(12,NULL,'footer_shop','Artisan Lokal','/catalog?category=parfum-lokal','_self',NULL,4,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(13,NULL,'footer_info','Tentang Kami','/page/tentang-kami','_self',NULL,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(14,NULL,'footer_info','Hubungi Kami','/page/kontak','_self',NULL,2,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(15,NULL,'footer_info','FAQ','/page/faq','_self',NULL,3,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(16,NULL,'footer_info','Kebijakan Pengiriman','/page/kebijakan-pengiriman','_self',NULL,4,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(17,NULL,'footer_info','Kebijakan Pengembalian','/page/kebijakan-pengembalian','_self',NULL,5,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(18,NULL,'footer_info','Kebijakan Privasi','/page/kebijakan-privasi','_self',NULL,6,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(19,NULL,'footer_info','Syarat & Ketentuan','/page/syarat-dan-ketentuan','_self',NULL,7,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(20,NULL,'header','Beranda','/','_self',NULL,1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(21,NULL,'header','Katalog Parfum','/catalog','_self',NULL,2,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(22,NULL,'header','Parfum Pria','/catalog?gender=Pria','_self',NULL,3,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(23,NULL,'header','Parfum Wanita','/catalog?gender=Wanita','_self',NULL,4,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(24,NULL,'header','Unisex & Niche','/catalog?gender=Unisex','_self',NULL,5,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(25,NULL,'header','Brand','/brands','_self',NULL,6,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(26,NULL,'header','Promosi','/page/halaman-promosi','_self',NULL,7,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(27,NULL,'header','Jurnal Aroma','/blog','_self',NULL,8,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(28,NULL,'header','Lacak Pesanan','/track-order','_self',NULL,9,1,'2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `navigation_menus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `newsletter_subscribers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `subscribed_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned DEFAULT NULL,
  `target_role` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'system',
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id_is_read` (`user_id`,`is_read`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `product_id` int unsigned DEFAULT NULL,
  `product_variant_id` int unsigned DEFAULT NULL,
  `product_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variant_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sku` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `volume_ml` int NOT NULL DEFAULT '0',
  `weight_grams` int NOT NULL DEFAULT '0',
  `original_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `unit_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `product_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_reviewed` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  KEY `order_items_product_variant_id_foreign` (`product_variant_id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `order_items_product_variant_id_foreign` FOREIGN KEY (`product_variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_histories`
--

DROP TABLE IF EXISTS `order_status_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_status_histories` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `changed_by` int unsigned DEFAULT NULL,
  `actor_role` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_status_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_histories`
--

LOCK TABLES `order_status_histories` WRITE;
/*!40000 ALTER TABLE `order_status_histories` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_status_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` int unsigned NOT NULL,
  `coupon_id` int unsigned DEFAULT NULL,
  `coupon_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recipient_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subdistrict` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_notes` text COLLATE utf8mb4_unicode_ci,
  `subtotal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `product_discount_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `coupon_discount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `shipping_service` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT 'Reguler Berasuransi',
  `cod_fee` decimal(15,2) NOT NULL DEFAULT '0.00',
  `grand_total` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `order_status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'awaiting_payment',
  `payment_deadline` datetime DEFAULT NULL,
  `cancel_reason` text COLLATE utf8mb4_unicode_ci,
  `cancelled_by` int unsigned DEFAULT NULL,
  `cancelled_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `orders_coupon_id_foreign` (`coupon_id`),
  KEY `user_id` (`user_id`),
  KEY `order_status` (`order_status`),
  KEY `payment_status` (`payment_status`),
  KEY `payment_method` (`payment_method`),
  KEY `idx_orders_created_pay_ord` (`created_at`,`payment_status`,`order_status`),
  CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `page_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'page',
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `featured_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_title` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `page_type_is_published` (`page_type`,`is_published`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'page','Tentang Kami','tentang-kami','Mengenal filosofi kurasi wewangian mewah dan komitmen keaslian L\'Essence Royale.','<h3>Warisan & Filosofi Kurasi</h3><p>L\'Essence Royale hadir sebagai destinasi utama pencinta wewangian mewah di Indonesia. Kami bekerja sama langsung dengan distributor resmi dan rumah parfum artisan dari Prancis, Italia, Timur Tengah, hingga perfumer terbaik Nusantara.</p><h3>Standar Penyimpanan Ruang Dingin</h3><p>Setiap flacon disimpan dalam ruang bersuhu terkontrol (18–20°C) bebas paparan sinar UV untuk menjaga keutuhan molekul top, middle, dan base notes hingga tiba di tangan Anda.</p>','uploads/banners/hero-1.svg','Tim Kurator L\'Essence','Tentang Kami | L\'Essence Royale','Mengenal filosofi kurasi wewangian mewah dan komitmen keaslian L\'Essence Royale.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(2,'page','Kontak Kami','kontak','Layanan Fragrance Concierge kami siap mendampingi konsultasi aroma dan pesanan Anda.','<h3>Butik & Layanan Pelanggan</h3><p><strong>Alamat Butik:</strong> Plaza Senayan Arcade Lt. 1 No. 18, Jakarta Pusat 10270</p><p><strong>Jam Operasional:</strong> Senin – Minggu, 10.00 – 22.00 WIB</p><p><strong>Email Concierge:</strong> concierge@luxuryperfume.id</p><p><strong>Telepon / WhatsApp:</strong> (021) 5790-8899 / +62 811-9988-7700</p>','uploads/banners/hero-1.svg','Tim Kurator L\'Essence','Kontak Kami | L\'Essence Royale','Layanan Fragrance Concierge kami siap mendampingi konsultasi aroma dan pesanan Anda.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(3,'page','Pertanyaan yang Sering Diajukan (FAQ)','faq','Jawaban lengkap seputar keaslian parfum, metode pembayaran Midtrans & COD, serta pengiriman.','<h4>1. Apakah seluruh parfum dijamin 100% original?</h4><p>Ya, seluruh produk di L\'Essence Royale bergaransi 100% autentik lengkap dengan batch code resmi dan segel pabrik.</p><h4>2. Metode pembayaran apa saja yang tersedia?</h4><p>Kami melayani pembayaran instan terverifikasi melalui Midtrans (Virtual Account BCA/BNI/BRI/Permata, QRIS, GoPay, ShopeePay, Kartu Kredit) serta Cash on Delivery (COD) untuk wilayah terpilih.</p><h4>3. Bagaimana perbedaan Extrait de Parfum, EDP, dan EDT?</h4><p>Extrait de Parfum memiliki konsentrasi minyak wangi 25–35% (ketahanan 10–16 jam), Eau de Parfum 15–20% (8–11 jam), dan Eau de Toilette 8–12% (5–7 jam).</p>','uploads/banners/hero-1.svg','Tim Kurator L\'Essence','Pertanyaan yang Sering Diajukan (FAQ) | L\'Essence Royale','Jawaban lengkap seputar keaslian parfum, metode pembayaran Midtrans & COD, serta pengiriman.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(4,'page','Kebijakan Privasi','kebijakan-privasi','Komitmen perlindungan data pribadi pelanggan sesuai standar keamanan informasi.','<h3>Perlindungan Data Pelanggan</h3><p>Kami menjaga kerahasiaan data identitas, alamat pengiriman, dan riwayat transaksi Anda. Seluruh password disimpan menggunakan algoritma enkripsi satu arah (bcrypt/argon) dan transaksi pembayaran diproses melalui koneksi terenkripsi bersama Midtrans.</p>','uploads/banners/hero-1.svg','Tim Kurator L\'Essence','Kebijakan Privasi | L\'Essence Royale','Komitmen perlindungan data pribadi pelanggan sesuai standar keamanan informasi.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(5,'page','Syarat dan Ketentuan','syarat-dan-ketentuan','Ketentuan penggunaan layanan belanja online di L\'Essence Royale.','<h3>Ketentuan Pemesanan & Pembayaran</h3><p>Pesanan dengan metode Midtrans wajib diselesaikan sebelum batas waktu pembayaran (24 jam) agar stok yang dicadangkan tidak dilepas secara otomatis oleh sistem. Untuk pesanan COD, pembeli wajib memastikan nomor telepon aktif dan menyiapkan pembayaran sesuai total tagihan saat kurir tiba.</p>','uploads/banners/hero-1.svg','Tim Kurator L\'Essence','Syarat dan Ketentuan | L\'Essence Royale','Ketentuan penggunaan layanan belanja online di L\'Essence Royale.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(6,'page','Kebijakan Pengiriman','kebijakan-pengiriman','Standar pengemasan ekstra aman dengan bubble wrap berlapis, hardbox, dan asuransi pengiriman.','<h3>Pengemasan Khusus Botol Kaca</h3><p>Setiap botol parfum dilindungi honey-comb wrap tebal, kotak pelindung ganda, dan asuransi penuh. Pesanan yang terkonfirmasi sebelum pukul 15.00 WIB diproses pada hari kerja yang sama.</p>','uploads/banners/hero-1.svg','Tim Kurator L\'Essence','Kebijakan Pengiriman | L\'Essence Royale','Standar pengemasan ekstra aman dengan bubble wrap berlapis, hardbox, dan asuransi pengiriman.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(7,'page','Kebijakan Pengembalian','kebijakan-pengembalian','Garansi penggantian produk baru apabila terjadi kerusakan saat pengiriman.','<h3>Prosedur Klaim Garansi Pengiriman</h3><p>Apabila botol diterima dalam keadaan pecah, bocor, atau tidak sesuai pesanan, pelanggan dapat mengajukan klaim maksimal 2x24 jam sejak status paket diterima dengan melampirkan video unboxing tanpa jeda.</p>','uploads/banners/hero-1.svg','Tim Kurator L\'Essence','Kebijakan Pengembalian | L\'Essence Royale','Garansi penggantian produk baru apabila terjadi kerusakan saat pengiriman.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(8,'promo','Program Promosi & Voucher Eksklusif','halaman-promosi','Nikmati penawaran spesial pelanggan baru, voucher belanja, dan layanan kemasan hadiah.','<h3>Voucher Aktif Bulan Ini</h3><ul><li><strong>WELCOME15</strong> — Diskon 15% (maks. Rp 150.000) dengan min. belanja Rp 500.000.</li><li><strong>LUXURY100K</strong> — Potongan Rp 100.000 untuk min. belanja Rp 1.200.000.</li><li><strong>ARABIAN10</strong> — Diskon 10% khusus koleksi Parfum Arab min. belanja Rp 750.000.</li></ul>','uploads/banners/hero-1.svg','Tim Kurator L\'Essence','Program Promosi & Voucher Eksklusif | L\'Essence Royale','Nikmati penawaran spesial pelanggan baru, voucher belanja, dan layanan kemasan hadiah.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(9,'article','Panduan Memahami Piramida Aroma: Top, Middle, dan Base Notes','panduan-piramida-aroma-parfum','Mengapa wangi parfum berubah setelah 30 menit di kulit? Pelajari rahasia arsitektur piramida aroma.','<p>Setiap parfum mewah dirancang layaknya simfoni musik yang terdiri atas tiga babak. <strong>Top Notes</strong> adalah kesan pertama yang langsung tercium dalam 5–15 menit pertama—biasanya sitrus seperti bergamot atau rempah segar.</p><p>Setelah top notes menguap, <strong>Middle Notes (Heart Notes)</strong> mulai mekar selama 2–4 jam, menampilkan karakter utama seperti mawar Grasse, melati, atau lavender. Akhirnya, <strong>Base Notes</strong> seperti oud, sandalwood, vanilla, dan ambergris bertahan paling lama dan menyatu dengan kehangatan alami kulit Anda.</p>','uploads/banners/hero-1.webp','Tim Kurator L\'Essence','Panduan Memahami Piramida Aroma: Top, Middle, dan Base Notes | L\'Essence Royale','Mengapa wangi parfum berubah setelah 30 menit di kulit? Pelajari rahasia arsitektur piramida aroma.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(10,'article','5 Cara Menyimpan Koleksi Parfum Agar Kualitas Aroma Tetap Sempurna','cara-menyimpan-koleksi-parfum','Hindari kesalahan umum menyimpan parfum di kamar mandi atau dekat jendela agar molekul aroma tidak teroksidasi.','<p>Cahaya matahari langsung, fluktuasi suhu ekstrem, dan kelembapan tinggi adalah musuh utama parfum berkualitas tinggi. Simpanlah botol parfum di dalam kotak aslinya pada lemari yang sejuk dan kering, serta selalu tutup rapat cap atomizer setelah digunakan.</p>','uploads/banners/hero-1.webp','Tim Kurator L\'Essence','5 Cara Menyimpan Koleksi Parfum Agar Kualitas Aroma Tetap Sempurna | L\'Essence Royale','Hindari kesalahan umum menyimpan parfum di kamar mandi atau dekat jendela agar molekul aroma tidak teroksidasi.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(11,'article','Mengenal Keistimewaan Extrait de Parfum Dibandingkan Eau de Parfum','perbedaan-extrait-dan-eau-de-parfum','Ketahui konsentrasi minyak esensial dan cara pengaplikasian terbaik untuk Extrait de Parfum.','<p>Extrait de Parfum mengandung konsentrasi senyawa aromatik paling murni (25% hingga 40%) dengan kadar alkohol lebih rendah. Cukup 2–3 semprotan pada titik nadi (pergelangan tangan, leher, belakang telinga) tanpa digosok agar struktur molekul top notes tidak pecah.</p>','uploads/banners/hero-1.webp','Tim Kurator L\'Essence','Mengenal Keistimewaan Extrait de Parfum Dibandingkan Eau de Parfum | L\'Essence Royale','Ketahui konsentrasi minyak esensial dan cara pengaplikasian terbaik untuk Extrait de Parfum.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09','2026-11-30 12:14:09'),(12,'article','Seni Mengaplikasikan Parfum: Tips Agar Jejak Aroma Bertahan Seharian','tips-penggunaan-parfum-agar-tahan-seharian','Teknik titik nadi, kelembapan kulit, dan jarak semprot ideal yang diterapkan para perfumer Prancis.','<p>Ketahanan sebuah parfum tidak hanya ditentukan oleh konsentrasi minyak esensial, tetapi juga bagaimana molekul aroma berinteraksi dengan kulit Anda. Aplikasikan pelembap tanpa pewangi sebelum menyemprotkan parfum agar molekul volatil memiliki lapisan pengikat alami.</p><p>Semprotkan dari jarak 15–20 cm pada titik nadi hangat seperti belakang telinga, tulang selangka, dan bagian dalam siku. Hindari menggosok kedua pergelangan tangan karena gesekan panas dapat merusak harmoni <em>top notes</em> yang halus.</p>','uploads/banners/hero-2.webp','Atelier L\'ESSENCE','Seni Mengaplikasikan Parfum: Tips Agar Jejak Aroma Bertahan Seharian | L\'ESSENCE','Teknik titik nadi, kelembapan kulit, dan jarak semprot ideal yang diterapkan para perfumer Prancis.',1,'2026-11-30 12:14:12','2026-11-30 12:14:12','2026-11-30 12:14:12'),(13,'article','Kurasi Aroma Berdasarkan Aktivitas: Dari Ruang Eksekutif hingga Gala Malam','rekomendasi-aroma-parfum-berdasarkan-aktivitas','Panduan memilih keluarga olfaktori Citrus, Floral, Woody, hingga Extrait Oud sesuai momen dan suasana.','<p>Memilih parfum layaknya memilih busana yang tepat untuk setiap kesempatan. Untuk pertemuan bisnis dan aktivitas siang hari di iklim tropis, komposisi <strong>Citrus Mediterranean</strong> seperti <em>Neroli</em> dan <em>Bergamot</em> atau <strong>Woody Aromatic</strong> memberikan kesan segar, rapi, dan profesional.</p><p>Sementara untuk jamuan makan malam atau acara formal, pilihlah konsentrasi <strong>Extrait de Parfum</strong> dengan karakter <em>Oud</em>, <em>Amber</em>, <em>Damask Rose</em>, atau <em>Tahitian Vanilla</em> yang memancarkan kedalaman dan keanggunan memikat.</p>','uploads/banners/hero-3.webp','Atelier L\'ESSENCE','Kurasi Aroma Berdasarkan Aktivitas: Dari Ruang Eksekutif hingga Gala Malam | L\'ESSENCE','Panduan memilih keluarga olfaktori Citrus, Floral, Woody, hingga Extrait Oud sesuai momen dan suasana.',1,'2026-11-30 12:14:12','2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_notifications`
--

DROP TABLE IF EXISTS `payment_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment_notifications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned DEFAULT NULL,
  `payment_id` int unsigned DEFAULT NULL,
  `idempotency_key` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `midtrans_order_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_type` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gross_amount` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `signature_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_signature_valid` tinyint(1) NOT NULL DEFAULT '0',
  `is_processed` tinyint(1) NOT NULL DEFAULT '0',
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idempotency_key` (`idempotency_key`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_notifications`
--

LOCK TABLES `payment_notifications` WRITE;
/*!40000 ALTER TABLE `payment_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `payment_method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gateway` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snap_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snap_redirect_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `midtrans_order_id` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_type` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `va_number` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gross_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `fraud_status` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `expired_at` datetime DEFAULT NULL,
  `cod_collected_by` int unsigned DEFAULT NULL,
  `cod_collected_at` datetime DEFAULT NULL,
  `cod_notes` text COLLATE utf8mb4_unicode_ci,
  `raw_response` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `midtrans_order_id` (`midtrans_order_id`),
  KEY `transaction_id` (`transaction_id`),
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group_name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'view_dashboard','Dashboard','Melihat ringkasan statistik dashboard admin','2026-11-30 12:14:09','2026-11-30 12:14:09'),(2,'manage_products','Katalog','CRUD produk dan variasi ukuran parfum','2026-11-30 12:14:09','2026-11-30 12:14:09'),(3,'manage_categories','Katalog','CRUD kategori parfum','2026-11-30 12:14:09','2026-11-30 12:14:09'),(4,'manage_brands','Katalog','CRUD merek parfum','2026-11-30 12:14:09','2026-11-30 12:14:09'),(5,'manage_inventory','Gudang','Mengelola stok masuk, keluar, penyesuaian, dan reservasi','2026-11-30 12:14:09','2026-11-30 12:14:09'),(6,'manage_orders','Transaksi','Mengelola pesanan dan status transaksi','2026-11-30 12:14:09','2026-11-30 12:14:09'),(7,'manage_shipments','Pengiriman','Menginput resi dan memperbarui status pengiriman & COD','2026-11-30 12:14:09','2026-11-30 12:14:09'),(8,'manage_promotions','Promosi','Mengelola kupon diskon, banner, dan flash sale','2026-11-30 12:14:09','2026-11-30 12:14:09'),(9,'manage_reviews','Ulasan','Moderasi ulasan dan rating pelanggan','2026-11-30 12:14:09','2026-11-30 12:14:09'),(10,'manage_customers','Pengguna','Melihat dan mengelola akun pelanggan','2026-11-30 12:14:09','2026-11-30 12:14:09'),(11,'manage_cms','Konten','Mengelola halaman statis, blog, menu navigasi, dan testimoni','2026-11-30 12:14:09','2026-11-30 12:14:09'),(12,'manage_settings','Pengaturan','Mengatur identitas toko dan tampilan tema website','2026-11-30 12:14:09','2026-11-30 12:14:09'),(13,'manage_payments','Pembayaran','Mengatur konfigurasi Midtrans dan parameter COD','2026-11-30 12:14:09','2026-11-30 12:14:09'),(14,'view_reports','Laporan','Mengakses dan mengekspor laporan PDF/Excel','2026-11-30 12:14:09','2026-11-30 12:14:09'),(15,'manage_admins','Super Admin','Mengelola akun staf/admin serta role & permission','2026-11-30 12:14:09','2026-11-30 12:14:09'),(16,'manage_system','Super Admin','Melihat audit log dan membuat backup database','2026-11-30 12:14:09','2026-11-30 12:14:09');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_category`
--

DROP TABLE IF EXISTS `product_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_category` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int unsigned NOT NULL,
  `category_id` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_id_category_id` (`product_id`,`category_id`),
  KEY `product_category_category_id_foreign` (`category_id`),
  CONSTRAINT `product_category_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `product_category_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_category`
--

LOCK TABLES `product_category` WRITE;
/*!40000 ALTER TABLE `product_category` DISABLE KEYS */;
INSERT INTO `product_category` VALUES (2,1,3),(1,1,6),(3,1,11),(4,2,2),(5,2,4),(6,2,6),(7,2,10),(9,3,3),(10,3,5),(8,3,9),(12,4,1),(13,4,4),(14,4,8),(11,4,11),(16,5,3),(17,5,4),(18,5,6),(15,5,11),(20,6,2),(21,6,4),(22,6,7),(19,6,10),(24,7,1),(25,7,3),(26,7,6),(23,7,8),(28,8,3),(29,8,4),(27,8,7),(30,8,11),(31,9,1),(32,9,4),(33,9,9),(34,9,11),(35,10,2),(36,10,6),(37,10,10);
/*!40000 ALTER TABLE `product_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_text` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (21,1,'uploads/products/oud-velours.webp','Oud Velours Extrait — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(22,1,'uploads/products/oud-velours-hover.webp','Oud Velours Extrait — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(23,1,'uploads/products/oud-velours-editorial.webp','Oud Velours Extrait — Editorial Noir',0,3,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(24,2,'uploads/products/rose-imperiale.webp','Rose Impériale Eau de Parfum — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(25,2,'uploads/products/rose-imperiale-hover.webp','Rose Impériale Eau de Parfum — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(26,3,'uploads/products/neroli-riviera.webp','Neroli Riviera Eau de Toilette — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(27,3,'uploads/products/neroli-riviera-hover.webp','Neroli Riviera Eau de Toilette — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(28,4,'uploads/products/ambre-nuit.webp','Ambre de Nuit Intense — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(29,4,'uploads/products/ambre-nuit-hover.webp','Ambre de Nuit Intense — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(30,5,'uploads/products/santal-sacre.webp','Santal Sacré — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(31,5,'uploads/products/santal-sacre-hover.webp','Santal Sacré — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(32,6,'uploads/products/jasmin-blanc.webp','Jasmin Blanc & White Tea — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(33,6,'uploads/products/jasmin-blanc-hover.webp','Jasmin Blanc & White Tea — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(34,7,'uploads/products/layali-al-haram.webp','Layali Al-Haram Extrait — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(35,7,'uploads/products/layali-al-haram-hover.webp','Layali Al-Haram Extrait — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(36,7,'uploads/products/oud-velours-editorial.webp','Layali Al-Haram Extrait — Editorial Noir',0,3,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(37,8,'uploads/products/cendana-nusantara.webp','Cendana Nusantara Reserve — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(38,8,'uploads/products/cendana-nusantara-hover.webp','Cendana Nusantara Reserve — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(39,9,'uploads/products/bleu-souverain.webp','Bleu Souverain Pour Homme — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(40,9,'uploads/products/bleu-souverain-hover.webp','Bleu Souverain Pour Homme — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(41,10,'uploads/products/vanille-orchidee.webp','Vanille Orchidée Privée — Studio Flacon',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(42,10,'uploads/products/vanille-orchidee-hover.webp','Vanille Orchidée Privée — Close-Up Detail',0,2,'2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variants` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int unsigned NOT NULL,
  `sku` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variant_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `volume_ml` int NOT NULL DEFAULT '50',
  `price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_price` decimal(15,2) DEFAULT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `reserved_stock` int NOT NULL DEFAULT '0',
  `low_stock_threshold` int NOT NULL DEFAULT '5',
  `weight_grams` int NOT NULL DEFAULT '250',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,'MRP-OUD-001-30','30 ml Travel Luxe',30,980000.00,890000.00,18,0,5,180,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(2,1,'MRP-OUD-001-50','50 ml Signature',50,1550000.00,1390000.00,24,0,5,280,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(3,1,'MRP-OUD-001-100','100 ml Flacon',100,2450000.00,2150000.00,15,0,5,420,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(4,2,'MRP-ROS-002-30','30 ml Purse Spray',30,790000.00,NULL,20,0,5,170,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(5,2,'MRP-ROS-002-50','50 ml Classic',50,1290000.00,NULL,25,0,5,270,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(6,2,'MRP-ROS-002-100','100 ml Grand',100,1890000.00,NULL,14,0,5,410,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(7,3,'ATL-NER-003-50','50 ml Splash',50,920000.00,820000.00,30,0,5,260,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(8,3,'ATL-NER-003-100','100 ml Flacon',100,1350000.00,1190000.00,22,0,5,390,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(9,4,'AMO-AMB-004-50','50 ml',50,1320000.00,1180000.00,16,0,5,275,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(10,4,'AMO-AMB-004-100','100 ml',100,1950000.00,1725000.00,12,0,5,415,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(11,5,'VLN-SAN-005-30','30 ml',30,880000.00,NULL,14,0,5,175,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(12,5,'VLN-SAN-005-100','100 ml',100,2100000.00,NULL,9,0,5,405,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(13,6,'SRA-JAS-006-30','30 ml',30,325000.00,285000.00,35,0,5,165,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(14,6,'SRA-JAS-006-50','50 ml',50,485000.00,425000.00,28,0,5,255,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(15,6,'SRA-JAS-006-100','100 ml',100,685000.00,595000.00,19,0,5,385,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(16,7,'AHP-LAY-007-50','50 ml Crystal',50,1690000.00,1520000.00,4,0,5,310,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(17,7,'AHP-LAY-007-100','100 ml Crystal',100,2650000.00,2385000.00,3,0,5,460,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(18,8,'NSB-CEN-008-50','50 ml',50,580000.00,NULL,22,0,5,260,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(19,8,'NSB-CEN-008-100','100 ml',100,890000.00,NULL,17,0,5,395,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(20,9,'ATL-BLE-009-50','50 ml',50,1120000.00,990000.00,26,0,5,270,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(21,9,'ATL-BLE-009-100','100 ml',100,1650000.00,1450000.00,18,0,5,410,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(22,10,'VLN-VAN-010-50','50 ml Limited',50,1490000.00,NULL,0,0,5,280,0,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(23,10,'VLN-VAN-010-100','100 ml Limited',100,2250000.00,NULL,0,0,5,420,1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09');
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `brand_id` int unsigned DEFAULT NULL,
  `category_id` int unsigned DEFAULT NULL,
  `sku` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `base_price` decimal(15,2) NOT NULL DEFAULT '0.00',
  `discount_price` decimal(15,2) DEFAULT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `low_stock_threshold` int NOT NULL DEFAULT '5',
  `weight_grams` int NOT NULL DEFAULT '350',
  `volume_ml` int NOT NULL DEFAULT '100',
  `concentration` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Eau de Parfum',
  `gender` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Unisex',
  `fragrance_family` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scent_character` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `longevity_info` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sillage_info` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `top_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `middle_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `base_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `main_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_recommended` tinyint(1) NOT NULL DEFAULT '0',
  `is_flash_sale` tinyint(1) NOT NULL DEFAULT '0',
  `flash_sale_end` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sold_count` int NOT NULL DEFAULT '0',
  `rating_avg` decimal(3,2) NOT NULL DEFAULT '0.00',
  `rating_count` int NOT NULL DEFAULT '0',
  `meta_title` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(300) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  UNIQUE KEY `slug` (`slug`),
  KEY `brand_id` (`brand_id`),
  KEY `category_id` (`category_id`),
  KEY `is_active` (`is_active`),
  KEY `idx_products_active_cat_brand` (`is_active`,`category_id`,`brand_id`),
  KEY `idx_products_active_sold` (`is_active`,`sold_count`),
  KEY `idx_products_gender_conc` (`gender`,`concentration`),
  KEY `idx_products_rating` (`is_active`,`rating_avg`),
  CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE ON UPDATE SET NULL,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,6,'MRP-OUD-001','Oud Velours Extrait','oud-velours-extrait','Perpaduan megah gaharu Kamboja, saffron merah, dan beludru mawar Damaskus.','<p><strong>Oud Velours Extrait</strong> adalah mahakarya dari Maison Royale Paris yang menggabungkan kemewahan gaharu langka dengan kelembutan kelopak mawar Damaskus dan hangatnya amber resin. Dirancang dengan konsentrasi Extrait de Parfum (30%) untuk meninggalkan jejak elegan yang tak terlupakan di acara malam istimewa.</p><p>Setiap botol dikemas dalam kaca berat berlapis aksen emas champagne dengan nomor batch eksklusif.</p>',2450000.00,2150000.00,57,10,400,100,'Extrait de Parfum','Unisex','Oriental Oud & Rose','Woody, Oud, Warm Spicy, Velvety Rose','10 – 14 Jam (Sangat tahan lama pada kulit lembap & pakaian)','Kuat & Berkelas','Red Saffron, Pink Pepper, Calabrian Bergamot','Damask Rose, Geranium, Incense','Cambodian Oud, Ambergris, Benzoin, Leather','uploads/products/oud-velours.webp','uploads/products/oud-velours-hover.webp',1,1,1,'2026-12-14 12:14:11',1,0,0.00,0,'Oud Velours Extrait | L\'Essence Haute Parfumerie','Perpaduan megah gaharu Kamboja, saffron merah, dan beludru mawar Damaskus.','2026-11-30 12:14:09','2026-11-30 12:14:12'),(2,1,2,'MRP-ROS-002','Rose Impériale Eau de Parfum','rose-imperiale-eau-de-parfum','Buket mawar Mei Grasse yang anggun berpadu peony merah muda dan white cashmere musk.','<p><strong>Rose Impériale</strong> merayakan keanggunan klasik wanita modern. Dipetik saat embun pagi di perkebunan Grasse, kelopak Centifolia Rose berpadu sempurna dengan kesegaran lychee, peony, dan lapisan akhir white musk selembut kasmir.</p>',1890000.00,NULL,59,10,400,100,'Eau de Parfum','Wanita','Floral Centifolia','Romantic Floral, Fresh Rose, Powdery Musk','8 – 10 Jam (Jejak floral lembut sepanjang hari)','Moderat – Elegan','Lychee, Mandarin Blossom, Pear','Rose de Mai Grasse, Pink Peony, Lily of the Valley','White Cashmere Musk, Cedarwood, Vanilla Bean','uploads/products/rose-imperiale.webp','uploads/products/rose-imperiale-hover.webp',1,1,0,NULL,1,0,0.00,0,'Rose Impériale Eau de Parfum | L\'Essence Haute Parfumerie','Buket mawar Mei Grasse yang anggun berpadu peony merah muda dan white cashmere musk.','2026-11-30 12:14:09','2026-11-30 12:14:12'),(3,4,9,'ATL-NER-003','Neroli Riviera Eau de Toilette','neroli-riviera-eau-de-toilette','Semilir angin pantai Riviera dengan neroli Tunisia, petitgrain, dan lemon Amalfi.','<p>Segar, bersih, dan bercahaya. <strong>Neroli Riviera</strong> menghadirkan suasana liburan musim panas di pesisir Mediterania melalui perpaduan minyak bunga jeruk pahit, lemon Italia, serta dasar vetiver bersih.</p>',1350000.00,1190000.00,52,10,400,100,'Eau de Toilette','Unisex','Citrus Mediterranean','Crisp Citrus, White Neroli, Aromatic Marine','5 – 7 Jam (Ideal untuk cuaca tropis & aktivitas siang hari)','Segar & Menyegarkan','Amalfi Lemon, Bitter Orange, Mandarin','Tunisian Neroli, Orange Blossom, Lavender','Haitian Vetiver, White Amber, Angelica Seed','uploads/products/neroli-riviera.webp','uploads/products/neroli-riviera-hover.webp',1,0,1,'2026-12-14 12:14:11',1,0,0.00,0,'Neroli Riviera Eau de Toilette | L\'Essence Haute Parfumerie','Semilir angin pantai Riviera dengan neroli Tunisia, petitgrain, dan lemon Amalfi.','2026-11-30 12:14:09','2026-11-30 12:14:12'),(4,6,11,'AMO-AMB-004','Ambre de Nuit Intense','ambre-de-nuit-intense','Kehangatan sensual amber emas, kapulaga panggang, dan frankincense kerajaan Oman.','<p><strong>Ambre de Nuit Intense</strong> merangkum kemewahan malam gurun berbintang. Dibuka dengan kapulaga hangat dan kayu manis lembut, lalu melebur ke dalam jantung labdanum dan frankincense Oman yang menenangkan.</p>',1950000.00,1725000.00,28,10,400,100,'Eau de Parfum','Pria','Amber Resinous','Warm Amber, Resinous, Smoky Spice','9 – 12 Jam (Karakter hangat intens untuk sore & malam)','Kuat','Roasted Cardamom, Cinnamon Bark, Black Pepper','Omani Frankincense, Labdanum, Myrrh','Golden Amber, Patchouli, Tonka Bean, Sandalwood','uploads/products/ambre-nuit.webp','uploads/products/ambre-nuit-hover.webp',1,1,0,NULL,1,0,0.00,0,'Ambre de Nuit Intense | L\'Essence Haute Parfumerie','Kehangatan sensual amber emas, kapulaga panggang, dan frankincense kerajaan Oman.','2026-11-30 12:14:09','2026-11-30 12:14:12'),(5,5,11,'VLN-SAN-005','Santal Sacré','santal-sacre','Sandalwood creamy berpadu iris Florentine, violet leaf, dan smoky papyrus.','<p>Minimalis namun menghipnotis. <strong>Santal Sacré</strong> menampilkan kayu cendana bertekstur lembut dengan sentuhan kering papyrus, kapulaga hijau, dan orris butter dari Florence.</p>',2100000.00,NULL,23,10,400,100,'Eau de Parfum','Unisex','Woody Floral Musk','Creamy Woody, Powdery Iris, Subtle Leather','8 – 11 Jam (Menyatu alami dengan kimia tubuh)','Moderat – Intimate','Violet Leaf, Green Cardamom','Florentine Iris, Papyrus, Fig Milk','Mysore Sandalwood, Virginia Cedar, Soft Leather','uploads/products/santal-sacre.webp','uploads/products/santal-sacre-hover.webp',0,1,0,NULL,1,0,0.00,0,'Santal Sacré | L\'Essence Haute Parfumerie','Sandalwood creamy berpadu iris Florentine, violet leaf, dan smoky papyrus.','2026-11-30 12:14:09','2026-11-30 12:14:12'),(6,7,10,'SRA-JAS-006','Jasmin Blanc & White Tea','jasmin-blanc-white-tea','Melati sambac pagi hari diselimuti seduhan teh putih Silver Needle yang menenangkan.','<p>Diracik oleh perfumer artisan lokal Soraia, <strong>Jasmin Blanc & White Tea</strong> menghadirkan ketenangan spa mewah melalui ekstrak melati sambac Jawa, teh putih pegunungan, dan clean skin musk.</p>',685000.00,595000.00,82,10,400,100,'Eau de Parfum','Wanita','White Floral & Tea','Pure White Floral, Soothing Tea, Clean Musk','7 – 9 Jam (Nyaman untuk ruang ber-AC maupun luar ruang)','Lembut & Anggun','Silver Needle White Tea, Bergamot Zest','Java Sambac Jasmine, Freesia, Osmanthus','Clean Skin Musk, White Cedar, Ambrette','uploads/products/jasmin-blanc.webp','uploads/products/jasmin-blanc-hover.webp',1,1,1,'2026-12-14 12:14:11',1,0,0.00,0,'Jasmin Blanc & White Tea | L\'Essence Haute Parfumerie','Melati sambac pagi hari diselimuti seduhan teh putih Silver Needle yang menenangkan.','2026-11-30 12:14:09','2026-11-30 12:14:12'),(7,2,8,'AHP-LAY-007','Layali Al-Haram Extrait','layali-al-haram-extrait','Kemegahan gaharu Hindi tua, mawar Taif, madu hitam, dan musk kerajaan.','<p><strong>Layali Al-Haram</strong> merupakan penghormatan pada seni attar dan haute parfumerie Timur Tengah. Satu semprotan memancarkan wibawa mendalam dengan ketahanan luar biasa.</p>',2650000.00,2385000.00,7,10,400,100,'Extrait de Parfum','Unisex','Royal Arabian Oud','Opulent Oud, Honeyed Rose, Royal Musk','12 – 16 Jam (Konsentrasi Extrait pekat)','Sangat Kuat','Taif Rose, Nutmeg, Saffron Thread','Black Honey, Patchouli Heart, Cypriol','Aged Hindi Oud, Deer Musk Accord, Madagascar Vanilla','uploads/products/layali-al-haram.webp','uploads/products/layali-al-haram-hover.webp',1,1,0,NULL,1,0,0.00,0,'Layali Al-Haram Extrait | L\'Essence Haute Parfumerie','Kemegahan gaharu Hindi tua, mawar Taif, madu hitam, dan musk kerajaan.','2026-11-30 12:14:09','2026-11-30 12:14:12'),(8,3,7,'NSB-CEN-008','Cendana Nusantara Reserve','cendana-nusantara-reserve','Kayu cendana Sumba, akar wangi Garut, dan pala Banda dalam harmoni kontemporer.','<p>Merayakan kekayaan rempah dan kayu aromatik kepulauan Indonesia. <strong>Cendana Nusantara Reserve</strong> menyatukan minyak cendana asli NTT dengan vetiver Garut yang smoky dan cengkeh Maluku yang hangat.</p>',890000.00,NULL,39,10,400,100,'Eau de Parfum','Unisex','Woody Botanical Spice','Indonesian Spice, Earthy Vetiver, Smooth Sandalwood','8 – 10 Jam','Moderat – Berkarakter','Banda Nutmeg, Kaffir Lime Leaf, Clove Bud','Garut Vetiver, Aceh Patchouli, Ylang-Ylang','Sumba Sandalwood, Benzoin Sumatra, Teakwood','uploads/products/cendana-nusantara.webp','uploads/products/cendana-nusantara-hover.webp',0,1,0,NULL,1,0,0.00,0,'Cendana Nusantara Reserve | L\'Essence Haute Parfumerie','Kayu cendana Sumba, akar wangi Garut, dan pala Banda dalam harmoni kontemporer.','2026-11-30 12:14:09','2026-11-30 12:14:12'),(9,4,1,'ATL-BLE-009','Bleu Souverain Pour Homme','bleu-souverain-pour-homme','Grapefruit segar, jahe biru, sage aromatik, dan ambroxan maskulin modern.','<p>Dirancang bagi pria pemimpin masa kini. <strong>Bleu Souverain</strong> memadukan ledakan sitrus grapefruit dengan ketajaman jahe, aromatic clary sage, dan dasar cedar-ambroxan yang bersih nan karismatik.</p>',1650000.00,1450000.00,44,10,400,100,'Eau de Parfum','Pria','Woody Aromatic','Fresh Aromatic, Blue Woody, Crisp Amber','8 – 11 Jam (Serbaguna untuk kantor maupun acara formal)','Kuat & Bersih','Pink Grapefruit, Sicilian Bergamot, Cool Mint','Blue Ginger, Clary Sage, Geranium Bourbon','Ambroxan, Atlas Cedar, Smoky Incense, Vetiver','uploads/products/bleu-souverain.webp','uploads/products/bleu-souverain-hover.webp',1,1,1,'2026-12-14 12:14:11',1,0,0.00,0,'Bleu Souverain Pour Homme | L\'Essence Haute Parfumerie','Grapefruit segar, jahe biru, sage aromatik, dan ambroxan maskulin modern.','2026-11-30 12:14:09','2026-11-30 12:14:12'),(10,5,2,'VLN-VAN-010','Vanille Orchidée Privée','vanille-orchidee-privee','Vanilla hitam Tahiti, anggrek beludru, praline panggang, dan tonka bean.','<p>Gourmand kelas atas yang dewasa dan memikat tanpa terasa berlebihan. <strong>Vanille Orchidée Privée</strong> menggunakan biji vanilla Tahiti murni yang disempurnakan dengan bitter almond, anggrek hitam, dan kayu guaiac.</p>',2250000.00,NULL,0,10,400,100,'Extrait de Parfum','Wanita','Amber Vanilla Gourmand','Velvet Gourmand, Dark Vanilla, Floral Amber','10 – 13 Jam','Moderat – Memikat','Bitter Almond, Blood Mandarin, Rum Accord','Black Orchid, Heliotrope, Jasmine Absolute','Tahitian Vanilla Pod, Roasted Tonka, Guaiac Wood','uploads/products/vanille-orchidee.webp','uploads/products/vanille-orchidee-hover.webp',0,0,0,NULL,1,0,0.00,0,'Vanille Orchidée Privée | L\'Essence Haute Parfumerie','Vanilla hitam Tahiti, anggrek beludru, praline panggang, dan tonka bean.','2026-11-30 12:14:09','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotional_popups`
--

DROP TABLE IF EXISTS `promotional_popups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotional_popups` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` varchar(140) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `popup_type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'campaign',
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_text` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bg_color` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#F8F6F2',
  `text_color` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#151515',
  `delay_seconds` int unsigned NOT NULL DEFAULT '4',
  `frequency` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'once_per_day',
  `target_audience` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `show_desktop` tinyint(1) NOT NULL DEFAULT '1',
  `show_mobile` tinyint(1) NOT NULL DEFAULT '1',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotional_popups`
--

LOCK TABLES `promotional_popups` WRITE;
/*!40000 ALTER TABLE `promotional_popups` DISABLE KEYS */;
INSERT INTO `promotional_popups` VALUES (1,'Privilège Welcome Invitation','L\'ESSENCE PRIVATE BOUTIQUE','Nikmati potongan istimewa 15% untuk pesanan parfum pertama Anda menggunakan kode voucher eksklusif di bawah ini.','welcome_discount','uploads/products/oud-velours.webp','Jelajahi Koleksi','/catalog','WELCOME15','#F8F6F2','#151515',6,'once_per_day','all',1,1,NULL,NULL,1,'2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `promotional_popups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `order_id` int unsigned NOT NULL,
  `order_item_id` int unsigned DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `review_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `is_reported` tinyint(1) NOT NULL DEFAULT '0',
  `report_reason` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin_reply` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_order_id_foreign` (`order_id`),
  KEY `product_id` (`product_id`),
  KEY `user_id` (`user_id`),
  KEY `idx_reviews_prod_status_rate` (`product_id`,`status`,`rating`),
  CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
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
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_permissions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int unsigned NOT NULL,
  `permission_id` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_id_permission_id` (`role_id`,`permission_id`),
  KEY `role_permissions_permission_id_foreign` (`permission_id`),
  CONSTRAINT `role_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `role_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_permissions`
--

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
INSERT INTO `role_permissions` VALUES (1,1,1),(2,1,2),(3,1,3),(4,1,4),(5,1,5),(6,1,6),(7,1,7),(8,1,8),(9,1,9),(10,1,10),(11,1,11),(12,1,12),(13,1,13),(14,1,14),(15,1,15),(16,1,16),(17,2,1),(18,2,2),(19,2,3),(20,2,4),(21,2,5),(22,2,6),(23,2,7),(24,2,8),(25,2,9),(26,2,10),(27,2,11),(28,2,12),(29,2,13),(30,2,14),(31,3,1),(32,3,6),(33,3,10),(34,3,14),(35,4,1),(36,4,2),(37,4,5),(38,4,6),(39,5,1),(40,5,6),(41,5,7);
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_system` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','Super Administrator','Akses penuh ke seluruh konfigurasi sistem, admin, role, backup, dan laporan.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(2,'admin','Administrator Toko','Mengelola operasional toko, katalog, pesanan, promosi, CMS, dan laporan.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(3,'order_staff','Staf Pengelola Pesanan','Memverifikasi pesanan, pembayaran, dan konfirmasi transaksi COD.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(4,'warehouse_staff','Staf Gudang','Mengelola produk, persediaan stok masuk/keluar, dan pengemasan pesanan.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(5,'shipping_staff','Staf Pengiriman','Mengelola resi pengiriman, status kurir, dan penerimaan dana COD.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(6,'customer','Pelanggan','Pelanggan terdaftar yang dapat berbelanja, melacak pesanan, dan mengulas produk.',1,'2026-11-30 12:14:09','2026-11-30 12:14:09');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipments`
--

DROP TABLE IF EXISTS `shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int unsigned NOT NULL,
  `courier_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Luxury Express',
  `service_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Reguler Asuransi',
  `tracking_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_cost` decimal(15,2) NOT NULL DEFAULT '0.00',
  `weight_total_grams` int NOT NULL DEFAULT '0',
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `shipped_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `received_by` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_notes` text COLLATE utf8mb4_unicode_ci,
  `updated_by` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `tracking_number` (`tracking_number`),
  CONSTRAINT `shipments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipments`
--

LOCK TABLES `shipments` WRITE;
/*!40000 ALTER TABLE `shipments` DISABLE KEYS */;
/*!40000 ALTER TABLE `shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `product_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` tinyint unsigned NOT NULL DEFAULT '5',
  `quote` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Clarissa Halim','Kolektor Niche Fragrance, Surabaya',NULL,'Oud Velours Extrait (100 ml)',5,'Kualitas pengemasan luar biasa mewah dan aman. Oud Velours benar-benar autentik, sekali semprot di sore hari wanginya masih tercium lembut di blazer keesokan paginya.',1,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(2,'dr. Hendra Mahendra','Pelanggan Setia, Jakarta Selatan',NULL,'Bleu Souverain Pour Homme (100 ml)',5,'Proses checkout sangat mulus dengan Midtrans Virtual Account, status pesanan otomatis terupdate dan paket tiba keesokan harinya dalam kondisi sempurna.',2,1,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(3,'Safira Azzahra','Entrepreneur, Bandung',NULL,'Cendana Nusantara Reserve (100 ml)',5,'Bangga ada butik parfum yang mengkurasi parfum artisan lokal sejajar dengan rumah parfum Eropa. Karakter kayu cendananya sangat halus dan menenangkan.',3,1,'2026-11-30 12:14:09','2026-11-30 12:14:09');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_otps`
--

DROP TABLE IF EXISTS `user_otps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_otps` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL DEFAULT '0',
  `expires_at` datetime NOT NULL,
  `verified_at` datetime DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_otp_email_purpose` (`email`,`purpose`,`verified_at`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `user_otps_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_otps`
--

LOCK TABLES `user_otps` WRITE;
/*!40000 ALTER TABLE `user_otps` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_otps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `role_id` int unsigned NOT NULL,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` datetime DEFAULT NULL,
  `verification_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_expires_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,1,'Super Administrator','superadmin@luxuryperfume.id','081199887701','$2y$10$EHrf3ivzk9oc6yi5uepEwe/hBOzWxKLoVXtcQVJb4pT1liy/LlwLm',NULL,'2026-11-30 12:14:09',NULL,NULL,NULL,1,'2026-11-30 12:14:37','2026-11-30 12:14:09','2026-11-30 12:14:37'),(2,2,'Aurelia Pratama (Admin)','admin@luxuryperfume.id','081199887702','$2y$10$gyFHeLbUNhKl/jbHqDZDNuTfFHuRd5eXHaOWIDvLvYZ6VFBSVQX66',NULL,'2026-11-30 12:14:09',NULL,NULL,NULL,1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(3,3,'Rangga Wijaya (Staf Pesanan)','order@luxuryperfume.id','081199887703','$2y$10$EqEAxttiCCjlFL3sZuYqZuJ85nuPpAbyuJIxgYvVfIL8KQSPNWIta',NULL,'2026-11-30 12:14:09',NULL,NULL,NULL,1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(4,4,'Dimas Saputra (Staf Gudang)','warehouse@luxuryperfume.id','081199887704','$2y$10$Yyy50xm9m55AKO.BmphFwuS4CV2eWVHp0oNfDx8CAO3.mqWQO03h.',NULL,'2026-11-30 12:14:09',NULL,NULL,NULL,1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(5,5,'Bagas Nugroho (Staf Pengiriman)','shipping@luxuryperfume.id','081199887705','$2y$10$8bewKj9YdLHNY5l86bUCIeYlbzJpoRlSWPZSFafLkfNwy1f8Z6DLW',NULL,'2026-11-30 12:14:09',NULL,NULL,NULL,1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(6,6,'Nadia Kusumawardhani','pelanggan@luxuryperfume.id','081288776655','$2y$10$y60BU4SwOdV3kspvFYlHTu97EymMAciKQyax25IrQPhgnVh4vbk.G',NULL,'2026-11-30 12:14:09',NULL,NULL,NULL,1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_settings`
--

DROP TABLE IF EXISTS `website_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `website_settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `setting_group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` longtext COLLATE utf8mb4_unicode_ci,
  `setting_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `is_public` tinyint(1) NOT NULL DEFAULT '1',
  `updated_by` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`),
  KEY `setting_group` (`setting_group`)
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_settings`
--

LOCK TABLES `website_settings` WRITE;
/*!40000 ALTER TABLE `website_settings` DISABLE KEYS */;
INSERT INTO `website_settings` VALUES (1,'general','store_name','L\'ESSENCE','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(2,'general','store_tagline','HAUTE PARFUMERIE','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(3,'general','store_description','Butik parfum mewah modern berkonsep French Haute Parfumerie. Menghadirkan koleksi Extrait de Parfum, Eau de Parfum, parfum niche Eropa, Timur Tengah, dan artisan Nusantara 100% autentik.','textarea',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(4,'general','store_address','Plaza Senayan Arcade Lt. 1 No. 18, Jl. Asia Afrika, Jakarta Pusat 10270','textarea',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(5,'general','store_email','concierge@luxuryperfume.id','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(6,'general','store_phone','(021) 5790-8899','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(7,'general','store_whatsapp','6281199887700','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(8,'general','whatsapp_enabled','1','boolean',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(9,'general','whatsapp_greeting','Halo Concierge L\'Essence Royale, saya ingin berkonsultasi mengenai parfum.','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(10,'general','currency_code','IDR','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(11,'general','currency_symbol','Rp','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(12,'general','timezone','Asia/Jakarta','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(13,'social','social_instagram','https://instagram.com/lessenceroyale.id','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(14,'social','social_tiktok','https://tiktok.com/@lessenceroyale.id','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(15,'social','social_facebook','https://facebook.com/lessenceroyale.id','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(16,'social','social_youtube','https://youtube.com/@lessenceroyale','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(17,'appearance','primary_color','#151515','color',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(18,'appearance','secondary_color','#F8F6F2','color',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(19,'appearance','accent_color','#C6A36B','color',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(20,'appearance','font_heading','Cormorant Garamond','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(21,'appearance','font_body','Inter','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(22,'appearance','logo_header','uploads/logos/logo-header.svg','image',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(23,'appearance','logo_footer','uploads/logos/logo-footer.svg','image',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(24,'appearance','favicon','uploads/logos/favicon.svg','image',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(25,'appearance','footer_about','Menghadirkan pengalaman berbelanja parfum mewah yang terkurasi dengan garansi keaslian 100%, penyimpanan suhu terkontrol, dan pengiriman berasuransi ke seluruh Indonesia.','textarea',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(26,'appearance','footer_copyright','© 2026 L\'ESSENCE — HAUTE PARFUMERIE. Seluruh hak cipta dilindungi.','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(27,'homepage','homepage_sections','[{\"key\":\"brand_intro\",\"label\":\"Discover Your Signature Scent\",\"enabled\":true,\"limit\":1},{\"key\":\"categories\",\"label\":\"Featured Collections\",\"enabled\":true,\"limit\":6},{\"key\":\"featured\",\"label\":\"Signature Collection\",\"enabled\":true,\"limit\":4},{\"key\":\"bestsellers\",\"label\":\"Best Sellers\",\"enabled\":true,\"limit\":4},{\"key\":\"newest\",\"label\":\"New Arrivals\",\"enabled\":true,\"limit\":4},{\"key\":\"recommended\",\"label\":\"Exclusive Selection\",\"enabled\":true,\"limit\":4},{\"key\":\"discounted\",\"label\":\"Special Offers\",\"enabled\":true,\"limit\":4},{\"key\":\"brands\",\"label\":\"Maison & Brand Partners\",\"enabled\":true,\"limit\":8},{\"key\":\"testimonials\",\"label\":\"Client Reflections\",\"enabled\":true,\"limit\":3},{\"key\":\"newsletter\",\"label\":\"The Private Journal\",\"enabled\":true,\"limit\":1}]','json',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(28,'homepage','products_per_row','4','number',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(29,'homepage','announcement_bar','COMPLIMENTARY INSURED SHIPPING DI ATAS RP 1.500.000  •  VOUCHER EKSKLUSIF 15%: WELCOME15','text',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:12'),(30,'payment','midtrans_enabled','1','boolean',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(31,'payment','midtrans_environment','sandbox','text',0,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(32,'payment','midtrans_merchant_id','','text',0,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(33,'payment','midtrans_client_key','','secret',0,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(34,'payment','midtrans_server_key','','secret',0,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(35,'payment','midtrans_enabled_payments','credit_card,bca_va,bni_va,bri_va,permata_va,gopay,shopeepay,qris','text',0,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(36,'payment','payment_expiry_hours','24','number',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(37,'cod','cod_enabled','1','boolean',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(38,'cod','cod_fee','15000','number',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(39,'cod','cod_min_amount','150000','number',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(40,'cod','cod_max_amount','5000000','number',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(41,'cod','cod_allowed_provinces','DKI Jakarta,Jawa Barat,Banten,Jawa Tengah,DI Yogyakarta,Jawa Timur,Bali','textarea',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(42,'shipping','shipping_jabodetabek','18000','number',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(43,'shipping','shipping_jawa_bali','28000','number',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(44,'shipping','shipping_luar_jawa','48000','number',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(45,'shipping','free_shipping_min','1500000','number',1,NULL,'2026-11-30 12:14:09','2026-11-30 12:14:09'),(46,'homepage','announcement_enabled','1','boolean',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(47,'homepage','announcement_bg_color','#151515','color',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(48,'homepage','announcement_text_color','#F8F6F2','color',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(49,'homepage','announcement_url','/page/halaman-promosi','text',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(50,'homepage','announcement_start_date','','text',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(51,'homepage','announcement_end_date','','text',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(52,'homepage','brand_intro_eyebrow','L\'ESSENCE — HAUTE PARFUMERIE','text',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(53,'homepage','brand_intro_title','Discover Your Signature Scent','text',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(54,'homepage','brand_intro_body','Setiap tetes parfum adalah pernyataan karakter yang tak terlihat namun tak terlupakan. Di L\'ESSENCE, kami mengkurasi komposisi olfaktori terbaik dari Grasse, Milan, Muscat, hingga Nusantara—disimpan dalam ruang bersuhu terkontrol demi menjaga kemurnian setiap lapisan top, heart, dan base notes.','textarea',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(55,'homepage','brand_intro_image','uploads/banners/brand-story.webp','image',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(56,'homepage','brand_intro_cta_text','Eksplorasi Koleksi Signature','text',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(57,'homepage','brand_intro_cta_url','/catalog','text',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(58,'shipping','shipping_express_multiplier','1.6','number',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(59,'seo','seo_default_title','L\'ESSENCE — Haute Parfumerie | Butik Parfum Niche & Luxury Original','text',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(60,'seo','seo_default_description','Temukan parfum signature Anda di L\'ESSENCE Haute Parfumerie. Koleksi Extrait de Parfum, Eau de Parfum, dan Niche Fragrance 100% original dengan pembayaran Midtrans & COD.','textarea',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(61,'seo','seo_keywords','parfum mewah, luxury perfume indonesia, extrait de parfum, niche perfume, eau de parfum original, l\'essence haute parfumerie','text',1,NULL,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(62,'website_cms','header_bg_color','#FFFFFF','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(63,'website_cms','header_text_color','#151515','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(64,'website_cms','header_sticky','1','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(65,'website_cms','header_transparent','0','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(66,'website_cms','header_show_search','1','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(67,'website_cms','header_show_wishlist','1','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(68,'website_cms','header_show_cart','1','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(69,'website_cms','header_show_account','1','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(70,'website_cms','announcement_rotation_sec','5','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(71,'website_cms','logo_mobile','uploads/logos/logo-header.svg','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(72,'website_cms','logo_alt','uploads/logos/logo-footer.svg','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(73,'website_cms','logo_small','uploads/logos/favicon.svg','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(74,'website_cms','footer_bg_color','#151515','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(75,'website_cms','footer_text_color','#A9A39A','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(76,'website_cms','footer_shipping_info','Pengiriman berasuransi ke 34 provinsi Indonesia dengan perlindungan termal.','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(77,'website_cms','footer_payment_badges','Midtrans Snap,QRIS,Virtual Account,E-Wallet,COD','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12'),(78,'website_cms','footer_columns_json','[{\"title\":\"Koleksi\",\"links\":[{\"label\":\"Semua Parfum\",\"url\":\"\\/catalog\"},{\"label\":\"Extrait de Parfum\",\"url\":\"\\/catalog?category=parfum-premium\"},{\"label\":\"Koleksi Parfum Arab\",\"url\":\"\\/catalog?category=parfum-arab\"},{\"label\":\"Direktori Brand\",\"url\":\"\\/brands\"},{\"label\":\"Jurnal Aroma\",\"url\":\"\\/blog\"}]},{\"title\":\"Layanan & Kebijakan\",\"links\":[{\"label\":\"Lacak Pesanan\",\"url\":\"\\/track-order\"},{\"label\":\"Tentang Kami\",\"url\":\"\\/page\\/tentang-kami\"},{\"label\":\"Hubungi Kami\",\"url\":\"\\/page\\/hubungi-kami\"},{\"label\":\"FAQ\",\"url\":\"\\/page\\/faq\"},{\"label\":\"Kebijakan Pengiriman\",\"url\":\"\\/page\\/kebijakan-pengiriman\"},{\"label\":\"Kebijakan Pengembalian\",\"url\":\"\\/page\\/kebijakan-pengembalian\"},{\"label\":\"Kebijakan Privasi\",\"url\":\"\\/page\\/kebijakan-privasi\"},{\"label\":\"Syarat & Ketentuan\",\"url\":\"\\/page\\/syarat-dan-ketentuan\"}]}]','text',1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `website_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `website_themes`
--

DROP TABLE IF EXISTS `website_themes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `website_themes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `theme_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `theme_slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `configuration_json` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `draft_configuration_json` longtext COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `updated_by` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `theme_slug` (`theme_slug`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `website_themes`
--

LOCK TABLES `website_themes` WRITE;
/*!40000 ALTER TABLE `website_themes` DISABLE KEYS */;
INSERT INTO `website_themes` VALUES (1,'L\'ESSENCE Signature Haute Parfumerie','lessence-signature','{\"primary_color\":\"#151515\",\"secondary_color\":\"#F8F6F2\",\"accent_color\":\"#C6A36B\",\"background_color\":\"#F8F6F2\",\"surface_color\":\"#FFFFFF\",\"warm_beige\":\"#E9E1D5\",\"heading_color\":\"#151515\",\"body_text_color\":\"#2B2927\",\"muted_text_color\":\"#77736E\",\"border_color\":\"#E7E2DA\",\"button_color\":\"#151515\",\"button_text_color\":\"#FFFFFF\",\"button_hover_color\":\"#38291F\",\"heading_font\":\"Cormorant Garamond\",\"body_font\":\"Inter\",\"nav_font\":\"Inter\",\"button_font\":\"Inter\",\"heading_scale\":100,\"body_size\":15,\"heading_weight\":\"600\",\"body_weight\":\"400\",\"line_height\":\"1.65\",\"heading_letter_spacing\":\"0.01em\",\"eyebrow_letter_spacing\":\"0.18em\",\"container_max_width\":1340,\"section_spacing\":72,\"section_spacing_mobile\":44,\"content_spacing\":24,\"border_radius\":4,\"button_radius\":2,\"card_radius\":4,\"grid_gap\":24,\"header_height\":78,\"footer_spacing\":64,\"button_style\":\"solid\",\"button_padding_y\":11,\"button_padding_x\":26,\"button_font_weight\":\"600\",\"button_uppercase\":1}',NULL,1,1,'2026-11-30 12:14:12','2026-11-30 12:14:12');
/*!40000 ALTER TABLE `website_themes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlists` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL,
  `product_id` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id_product_id` (`user_id`,`product_id`),
  KEY `wishlists_product_id_foreign` (`product_id`),
  CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'luxury_perfume'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-30 12:21:17
