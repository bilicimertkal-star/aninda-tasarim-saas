-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost:3306
-- Üretim Zamanı: 03 May 2026, 06:48:17
-- Sunucu sürümü: 10.11.16-MariaDB-log
-- PHP Sürümü: 8.4.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `anindatasarim_at`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `page_id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_phone` varchar(50) NOT NULL,
  `appt_date` date NOT NULL,
  `appt_time` varchar(10) NOT NULL,
  `status` enum('pending','confirmed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `page_id` int(11) NOT NULL,
  `sender_name` varchar(100) NOT NULL,
  `sender_phone` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `messages`
--

INSERT INTO `messages` (`id`, `page_id`, `sender_name`, `sender_phone`, `message`, `is_read`, `created_at`) VALUES
(1, 4, 'asd', 'asd', 'ads', 0, '2026-04-27 17:21:52');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `template_id` int(11) NOT NULL,
  `subdomain` varchar(100) NOT NULL,
  `custom_domain` varchar(255) DEFAULT NULL,
  `page_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`page_data`)),
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `pages`
--

INSERT INTO `pages` (`id`, `user_id`, `template_id`, `subdomain`, `custom_domain`, `page_data`, `is_active`, `created_at`) VALUES
(2, 2, 2, 'mertkal-bilici-ltd-sti', NULL, '{\"company_name\":\"Mertkal Bilici LTD ŞTİ.\",\"slogan\":\"Avukatlık da en iyisi\",\"phone\":\"05389540245\",\"about_us\":\"deneme bir yazıdır denemedir\",\"brand_color\":\"#2563eb\",\"seo_title\":\"\",\"seo_desc\":\"\",\"seo_keywords\":\"\",\"logo\":\"\",\"kvkk_status\":0,\"kvkk_text\":\"Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.\",\"google_analytics\":\"\",\"meta_pixel\":\"\",\"custom_widget\":\"\",\"appt_enabled\":0,\"about_us_en\":\"\",\"slogan_en\":\"\",\"testimonials\":[],\"blogs\":[],\"products\":[]}', 1, '2026-04-27 15:46:23'),
(3, 2, 3, 'mertkal', NULL, '{\"company_name\":\"mertkal\",\"slogan\":\"asd\",\"phone\":\"+90 538 954 02 45\",\"about_us\":\"ww\",\"brand_color\":\"#2563eb\",\"seo_title\":\"mertkal - Resmi Web Sitesi\",\"seo_desc\":\"\",\"seo_keywords\":\"\",\"logo\":\"\",\"kvkk_status\":1,\"kvkk_text\":\"Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.\",\"google_analytics\":\"\",\"meta_pixel\":\"\",\"custom_widget\":\"\",\"appt_enabled\":0,\"about_us_en\":\"\",\"slogan_en\":\"\",\"testimonials\":[],\"blogs\":[],\"products\":[{\"name\":\"deneme\",\"price\":\"123\",\"desc\":\"asdadsad\",\"category\":\"Genel\",\"image\":\"prod_3_1777317823_0.png\"}],\"form_fields\":[{\"label\":\"khjkhjhkjjkhjk\",\"type\":\"textarea\",\"required\":1}]}', 1, '2026-04-27 16:09:53'),
(4, 2, 1, 'kurumsal', NULL, '{\"company_name\":\"kurumsal\",\"slogan\":\"asd\",\"phone\":\"+90 538 954 02 45\",\"about_us\":\"adsads\",\"brand_color\":\"#ff0000\",\"seo_title\":\"kurumsal - Resmi Web Sitesi\",\"seo_desc\":\"\",\"seo_keywords\":\"\",\"logo\":\"\",\"kvkk_status\":0,\"kvkk_text\":\"Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.\",\"google_analytics\":\"\",\"meta_pixel\":\"\",\"custom_widget\":\"\",\"appt_enabled\":0,\"testimonials\":[],\"blogs\":[{\"title\":\"deneme\",\"content\":\"deneme\",\"date\":\"27.04.2026\"}],\"products\":[]}', 1, '2026-04-27 17:19:40'),
(5, 3, 4, 'ads', NULL, '{\"company_name\":\"ads\",\"slogan\":\"ads\",\"phone\":\"\",\"about_us\":\"\",\"logo\":\"\",\"seo_title\":\"ads - Resmi Web Sitesi\",\"seo_desc\":\"\",\"seo_keywords\":\"\"}', 1, '2026-04-27 17:46:30'),
(6, 2, 2, 'hakki', NULL, '{\"company_name\":\"Hakki\",\"slogan\":\"Hakki\",\"phone\":\"\",\"about_us\":\"\",\"logo\":\"\",\"seo_title\":\"Hakki - Resmi Web Sitesi\",\"seo_desc\":\"\",\"seo_keywords\":\"\"}', 1, '2026-04-28 20:24:44'),
(7, 2, 4, 'qr', NULL, '{\"company_name\":\"aasd\",\"slogan\":\"\",\"phone\":\"\",\"email\":\"\",\"address\":\"\",\"about_us\":\"aasd olarak sektördeki tecrübemiz ve uzman kadromuzla sizlere en iyi hizmeti sunmaktan gurur duyuyoruz.\",\"brand_color\":\"#2563eb\",\"seo_title\":\"aasd | Kurumsal Web Sitesi\",\"seo_desc\":\"aasd -\",\"seo_keywords\":\"aasd\",\"logo\":\"\",\"catalog_link\":\"\",\"kvkk_status\":0,\"kvkk_text\":\"Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.\",\"google_analytics\":\"\",\"meta_pixel\":\"\",\"custom_widget\":\"\",\"appt_enabled\":0,\"about_us_en\":\"\",\"slogan_en\":\"\",\"sliders\":[{\"title\":\"aasd Dünyasına Hoş Geldiniz\",\"desc\":\"\",\"image\":\"\"}],\"services\":[],\"banks\":[],\"brands\":[],\"products\":[],\"testimonials\":[],\"blogs\":[],\"form_fields\":[]}', 1, '2026-04-30 12:17:44'),
(8, 2, 5, 'galeri', NULL, '{\"company_name\":\"galeri\",\"slogan\":\"\",\"phone\":\"\",\"email\":\"\",\"address\":\"\",\"about_us\":\"galeri olarak sektördeki tecrübemiz ve uzman kadromuzla sizlere en iyi hizmeti sunmaktan gurur duyuyoruz.\",\"brand_color\":\"#2563eb\",\"seo_title\":\"galeri | Kurumsal Web Sitesi\",\"seo_desc\":\"galeri -\",\"seo_keywords\":\"galeri\",\"logo\":\"\",\"catalog_link\":\"\",\"kvkk_status\":0,\"kvkk_text\":\"Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.\",\"google_analytics\":\"\",\"meta_pixel\":\"\",\"custom_widget\":\"\",\"appt_enabled\":0,\"about_us_en\":\"\",\"slogan_en\":\"\",\"sliders\":[{\"title\":\"galeri Dünyasına Hoş Geldiniz\",\"desc\":\"\",\"image\":\"\"}],\"services\":[],\"banks\":[],\"brands\":[],\"products\":[],\"testimonials\":[],\"blogs\":[],\"form_fields\":[]}', 1, '2026-04-30 12:21:14'),
(9, 2, 8, 'klinik', NULL, '{\"company_name\":\"Klinik\",\"slogan\":\"\",\"phone\":\"\",\"email\":\"\",\"address\":\"\",\"about_us\":\"Klinik olarak sektördeki tecrübemiz ve uzman kadromuzla sizlere en iyi hizmeti sunmaktan gurur duyuyoruz.\",\"brand_color\":\"#2563eb\",\"seo_title\":\"Klinik | Kurumsal Web Sitesi\",\"seo_desc\":\"Klinik -\",\"seo_keywords\":\"klinik\",\"logo\":\"\",\"kvkk_status\":0,\"kvkk_text\":\"Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.\",\"about_us_en\":\"\",\"slogan_en\":\"\",\"catalog_link\":\"\",\"google_analytics\":\"\",\"meta_pixel\":\"\",\"custom_widget\":\"\",\"appt_enabled\":0,\"sliders\":[{\"title\":\"Klinik Dünyasına Hoş Geldiniz\",\"desc\":\"\",\"image\":\"\"}],\"services\":[],\"banks\":[],\"brands\":[],\"products\":[],\"testimonials\":[],\"blogs\":[],\"form_fields\":[]}', 1, '2026-04-30 13:23:55'),
(10, 2, 5, 'galeri213', NULL, '{\"company_name\":\"Galeri\",\"slogan\":\"\",\"phone\":\"\",\"email\":\"\",\"address\":\"\",\"about_us\":\"Galeri olarak sektördeki tecrübemiz ve uzman kadromuzla sizlere en iyi hizmeti sunmaktan gurur duyuyoruz.\",\"brand_color\":\"#2563eb\",\"seo_title\":\"Galeri | Kurumsal Web Sitesi\",\"seo_desc\":\"Galeri -\",\"seo_keywords\":\"galeri\",\"logo\":\"\",\"kvkk_status\":0,\"kvkk_text\":\"Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.\",\"about_us_en\":\"\",\"slogan_en\":\"\",\"catalog_link\":\"\",\"google_analytics\":\"\",\"meta_pixel\":\"\",\"custom_widget\":\"\",\"appt_enabled\":0,\"sliders\":[{\"title\":\"Galeri Dünyasına Hoş Geldiniz\",\"desc\":\"\",\"image\":\"\"}],\"services\":[],\"banks\":[],\"brands\":[],\"products\":[],\"testimonials\":[],\"blogs\":[],\"form_fields\":[]}', 1, '2026-04-30 13:24:30'),
(11, 2, 6, 'infi', NULL, '{\"company_name\":\"infi\",\"slogan\":\"\",\"phone\":\"\",\"email\":\"\",\"address\":\"\",\"about_us\":\"infi olarak sektördeki tecrübemiz ve uzman kadromuzla sizlere en iyi hizmeti sunmaktan gurur duyuyoruz.\",\"brand_color\":\"#2563eb\",\"seo_title\":\"infi | Kurumsal Web Sitesi\",\"seo_desc\":\"infi -\",\"seo_keywords\":\"infi\",\"logo\":\"\",\"kvkk_status\":0,\"kvkk_text\":\"Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.\",\"about_us_en\":\"\",\"slogan_en\":\"\",\"catalog_link\":\"\",\"google_analytics\":\"\",\"meta_pixel\":\"\",\"custom_widget\":\"\",\"appt_enabled\":0,\"sliders\":[{\"title\":\"infi Dünyasına Hoş Geldiniz\",\"desc\":\"\",\"image\":\"\"}],\"services\":[],\"banks\":[],\"brands\":[],\"products\":[],\"testimonials\":[],\"blogs\":[],\"form_fields\":[]}', 1, '2026-04-30 13:24:53'),
(12, 2, 7, 'emlak', NULL, '{\"company_name\":\"emmlak\",\"slogan\":\"Hayalinizdeki Yaşama Açılan Kapı.\",\"phone\":\"123232\",\"email\":\"admin@sanalkey.com.tr\",\"address\":\"asd\",\"about_us\":\"emmlak olarak gayrimenkul sektöründe dürüstlük ve şeffaflık ilkeleriyle hareket ediyoruz. Satılık ve kiralık geniş portföyümüzle hayalinizdeki evi veya karlı yatırım fırsatlarını sizinle buluşturuyoruz.\",\"brand_color\":\"#2563eb\",\"seo_title\":\"emmlak | Lüks Konut ve Gayrimenkul Danışmanlığı\",\"seo_desc\":\"emmlak ile hayalinizdeki evi bulun. Satılık ve kiralık lüks daireler, villalar ve ticari mülkler.\",\"seo_keywords\":\"emlak, gayrimenkul, satılık ev, kiralık villa, lüks konut, emmlak\",\"logo\":\"\",\"kvkk_status\":0,\"kvkk_text\":\"Sitemizde size en iyi deneyimi sunabilmek için çerezler kullanılmaktadır.\",\"about_us_en\":\"\",\"slogan_en\":\"\",\"catalog_link\":\"\",\"google_analytics\":\"\",\"meta_pixel\":\"\",\"custom_widget\":\"\",\"custom_css\":\"\",\"custom_js\":\"\",\"appt_enabled\":0,\"sliders\":[{\"title\":\"emmlak Dünyasına Hoş Geldiniz\",\"desc\":\"\",\"image\":\"\"}],\"services\":[{\"title\":\"132\",\"desc\":\"123231\",\"icon\":\"123\"}],\"banks\":[{\"bank_name\":\"231321\",\"iban\":\"32132\",\"owner\":\"321321\"}],\"brands\":[{\"name\":\"12331231232\",\"image\":\"\"}],\"products\":[{\"name\":\"2+1 ev\",\"price\":\"50000000\",\"desc\":\"ASSDASDAASD\",\"category\":\"SATILIK\",\"image\":\"\"}],\"testimonials\":[{\"name\":\"4324324\",\"comment\":\"432342432\",\"stars\":5}],\"blogs\":[],\"form_fields\":[]}', 1, '2026-04-30 13:25:14'),
(13, 2, 8, 'deneme', NULL, '{\"company_name\":\"Deneme\",\"slogan\":\"\",\"phone\":\"\",\"email\":\"\",\"address\":\"\",\"about_us\":\"Deneme olarak sektördeki tecrübemiz ve uzman kadromuzla sizlere en iyi hizmeti sunmaktan gurur duyuyoruz.\",\"brand_color\":\"#2563eb\",\"seo_title\":\"Deneme | Kurumsal Web Sitesi\",\"seo_desc\":\"Deneme - \",\"seo_keywords\":\"deneme\",\"sliders\":[{\"title\":\"Deneme Dünyasına Hoş Geldiniz\",\"desc\":\"\",\"image\":\"\"}],\"services\":[],\"products\":[],\"testimonials\":[],\"blogs\":[],\"banks\":[],\"brands\":[],\"form_fields\":[]}', 1, '2026-05-02 20:18:59');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `page_views`
--

CREATE TABLE `page_views` (
  `id` int(11) NOT NULL,
  `page_id` int(11) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `view_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `page_views`
--

INSERT INTO `page_views` (`id`, `page_id`, `ip_address`, `view_date`) VALUES
(1, 3, '195.175.32.78', '2026-04-27'),
(2, 4, '195.175.32.78', '2026-04-27'),
(3, 5, '195.175.32.78', '2026-04-27'),
(4, 2, '195.175.32.78', '2026-04-27'),
(5, 6, '176.219.91.59', '2026-04-28'),
(6, 6, '66.102.9.130', '2026-04-28'),
(7, 6, '66.102.9.129', '2026-04-28'),
(8, 6, '195.175.32.78', '2026-04-29'),
(9, 4, '195.175.32.78', '2026-04-29'),
(10, 6, '195.175.32.78', '2026-04-30'),
(11, 7, '195.175.32.78', '2026-04-30'),
(12, 8, '195.175.32.78', '2026-04-30'),
(13, 9, '195.175.32.78', '2026-04-30'),
(14, 10, '195.175.32.78', '2026-04-30'),
(15, 11, '195.175.32.78', '2026-04-30'),
(16, 12, '195.175.32.78', '2026-04-30'),
(17, 12, '85.153.234.166', '2026-05-02'),
(18, 13, '85.153.234.166', '2026-05-02'),
(19, 11, '85.153.234.166', '2026-05-02'),
(20, 9, '85.153.234.166', '2026-05-02'),
(21, 8, '85.153.234.166', '2026-05-02'),
(22, 8, '74.125.208.101', '2026-05-02'),
(23, 8, '74.125.210.199', '2026-05-02'),
(24, 8, '74.125.210.197', '2026-05-02'),
(25, 7, '85.153.234.166', '2026-05-02'),
(26, 7, '66.249.81.8', '2026-05-02'),
(27, 7, '66.249.81.9', '2026-05-02'),
(28, 7, '66.102.8.171', '2026-05-02'),
(29, 2, '85.153.234.166', '2026-05-02'),
(30, 2, '66.249.81.232', '2026-05-02'),
(31, 3, '85.153.234.166', '2026-05-02'),
(32, 2, '66.102.8.65', '2026-05-02'),
(33, 2, '66.102.8.67', '2026-05-02'),
(34, 3, '88.242.217.132', '2026-05-02'),
(35, 3, '74.125.208.6', '2026-05-02'),
(36, 3, '74.125.208.7', '2026-05-02'),
(37, 3, '66.102.9.166', '2026-05-02'),
(38, 13, '88.242.217.169', '2026-05-03');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(5) DEFAULT 'TRY',
  `payment_method` varchar(50) DEFAULT 'credit_card',
  `transaction_id` varchar(100) NOT NULL,
  `status` enum('success','failed','pending') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `settings`
--

INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('free_features', '1 Adet Web Projesi\r\n.anindatasarim.com.tr Alt Alan Adı\r\nTemel Şablon Erişimi\r\nStandart Destek'),
('pro_features', 'Sınırsız Web Projesi\r\nKendi Alan Adınızı (Domain) Bağlama\r\nTüm Premium Şablonlara Erişim\r\nAnındaTasarım Reklamını Kaldırma\r\nSEO ve Pazarlama Araçları (Pixel/Analytics)\r\nÖncelikli 7/24 Teknik Destek'),
('pro_period', 'yıllık'),
('pro_price', '1499');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `subscriptions`
--

CREATE TABLE `subscriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `plan_id` varchar(50) DEFAULT NULL COMMENT 'aylik_pro, yillik_pro vb.',
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `payment_status` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL COMMENT 'PayTR/Iyzico Islem No'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `subscriptions`
--

INSERT INTO `subscriptions` (`id`, `user_id`, `plan_id`, `start_date`, `end_date`, `payment_status`, `transaction_id`) VALUES
(1, 2, NULL, '2026-04-27 17:12:49', '2027-04-27 17:12:49', 'success', NULL),
(2, 2, NULL, '2026-04-27 17:32:29', '2027-04-27 17:32:29', 'success', NULL),
(3, 2, NULL, '2026-04-30 11:12:00', '2027-04-30 11:12:00', 'success', NULL),
(4, 2, NULL, '2026-04-30 13:23:43', '2027-04-30 13:23:43', 'success', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `templates`
--

CREATE TABLE `templates` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `folder_path` varchar(255) NOT NULL,
  `preview_image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `templates`
--

INSERT INTO `templates` (`id`, `name`, `folder_path`, `preview_image`, `status`) VALUES
(1, 'Kurumsal V1', 'kurumsal_v1', 'preview_v1.jpg', 1),
(2, 'Avukat / Hukuk Bürosu V1', 'avukat_v1', 'preview_avukat.jpg', 1),
(3, 'Tek Ürün / E-Ticaret V1', 'urun_v1', 'preview_urun.jpg', 1),
(4, 'QR Menu V1\r\n', 'qr_menu_v1', 'preview_urun.jpg', 1),
(5, 'Oto Galeri V1', 'otogaleri_v1', NULL, 1),
(6, 'Link-in-Bio (Influencer) V1', 'link-in_v1', NULL, 1),
(7, 'Emlak & Gayrimenkul V1', 'gayrimenkul_v1', NULL, 1),
(8, 'Doktor & Klinik V1', 'klinik_v1', NULL, 1);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tickets`
--

CREATE TABLE `tickets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `status` enum('open','answered','closed') DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `tickets`
--

INSERT INTO `tickets` (`id`, `user_id`, `subject`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'ads', 'open', '2026-04-30 11:36:38', '2026-04-30 11:36:38');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ticket_messages`
--

CREATE TABLE `ticket_messages` (
  `id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `sender_type` enum('user','admin') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `ticket_messages`
--

INSERT INTO `ticket_messages` (`id`, `ticket_id`, `sender_type`, `message`, `created_at`) VALUES
(1, 1, 'user', 'asd', '2026-04-30 11:36:38');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `tax_id` varchar(50) DEFAULT NULL COMMENT 'TC veya Vergi No',
  `billing_address` text DEFAULT NULL,
  `plan_type` enum('freemium','pro') DEFAULT 'freemium',
  `status` tinyint(1) DEFAULT 1,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `users`
--

INSERT INTO `users` (`id`, `email`, `password_hash`, `full_name`, `phone`, `tax_id`, `billing_address`, `plan_type`, `status`, `is_admin`, `created_at`) VALUES
(2, 'bilicimertkal@gmail.com', '$2y$10$QSrHhfZA39kQlhjLnaIsHuIH8uIeZBZbQjVif5ILYmwP9E3fS9LA.', NULL, NULL, NULL, NULL, 'pro', 1, 1, '2026-04-27 15:46:23'),
(3, 'user@logged.in', '$2y$10$8Jez4nMx4IDuBlIQQJL52uEOEi/yyXU6ZpTNFnkTth11HbEaUtCxG', NULL, NULL, NULL, NULL, '', 1, 0, '2026-04-27 17:46:30');

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- Tablo için indeksler `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- Tablo için indeksler `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subdomain` (`subdomain`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `template_id` (`template_id`);

--
-- Tablo için indeksler `page_views`
--
ALTER TABLE `page_views`
  ADD PRIMARY KEY (`id`),
  ADD KEY `page_id` (`page_id`);

--
-- Tablo için indeksler `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Tablo için indeksler `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Tablo için indeksler `templates`
--
ALTER TABLE `templates`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `ticket_messages`
--
ALTER TABLE `ticket_messages`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Tablo için AUTO_INCREMENT değeri `page_views`
--
ALTER TABLE `page_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- Tablo için AUTO_INCREMENT değeri `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `subscriptions`
--
ALTER TABLE `subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Tablo için AUTO_INCREMENT değeri `templates`
--
ALTER TABLE `templates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Tablo için AUTO_INCREMENT değeri `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `ticket_messages`
--
ALTER TABLE `ticket_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `pages`
--
ALTER TABLE `pages`
  ADD CONSTRAINT `pages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pages_ibfk_2` FOREIGN KEY (`template_id`) REFERENCES `templates` (`id`);

--
-- Tablo kısıtlamaları `page_views`
--
ALTER TABLE `page_views`
  ADD CONSTRAINT `page_views_ibfk_1` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `subscriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
