-- ============================================================
-- 1881 Music - Veritabanı Kurulum Dosyası
-- phpMyAdmin / MySQL 5.7+
-- ============================================================
-- Kullanım: phpMyAdmin'de bu dosyayı import edin
-- veya: mysql -u root -p < setup.sql
-- ============================================================

SET NAMES utf8mb4;
SET time_zone = '+03:00';
SET FOREIGN_KEY_CHECKS = 0;


USE `music1881_site`;

-- ============================================================
-- Tablo: admin_users
-- ============================================================
DROP TABLE IF EXISTS `admin_users`;
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tablo: settings
-- ============================================================
DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `setting_type` enum('text','textarea','image','url','email','phone') NOT NULL DEFAULT 'text',
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tablo: artists
-- ============================================================
DROP TABLE IF EXISTS `artists`;
CREATE TABLE `artists` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `short_bio` text,
  `long_bio` text,
  `photo` varchar(500) DEFAULT NULL,
  `spotify_url` varchar(500) DEFAULT NULL,
  `youtube_url` varchar(500) DEFAULT NULL,
  `instagram_url` varchar(500) DEFAULT NULL,
  `tiktok_url` varchar(500) DEFAULT NULL,
  `twitter_url` varchar(500) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `seo_title` varchar(200) DEFAULT NULL,
  `seo_description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tablo: songs
-- ============================================================
DROP TABLE IF EXISTS `songs`;
CREATE TABLE `songs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `artist_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `youtube_url` varchar(500) NOT NULL,
  `spotify_url` varchar(500) DEFAULT NULL,
  `cover_image` varchar(500) DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `artist_id` (`artist_id`),
  CONSTRAINT `fk_songs_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Tablo: contact_messages
-- ============================================================
DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Varsayılan Admin Kullanıcısı
-- Kullanıcı adı: admin | Şifre: admin123
-- ============================================================
INSERT INTO `admin_users` (`username`, `email`, `password`) VALUES
('admin', 'admin@1881music.com', '$2y$10$TKh8H1.PfbuSe38bpCOkleXge.NeXpzmVBBbEfuqJ13Zr8Z0kJa6');

-- ============================================================
-- Varsayılan Site Ayarları
-- ============================================================
INSERT INTO `settings` (`setting_key`, `setting_value`, `setting_type`) VALUES
('site_title', '1881 Music', 'text'),
('site_slogan', 'Müziğin Kalbi Burada Atıyor', 'text'),
('site_logo', '', 'image'),
('footer_text', '© 2024 1881 Music. Tüm hakları saklıdır.', 'textarea'),
('about_title', '1881 Music Hakkında', 'text'),
('about_content', '1881 Music, Türkiye\'nin önde gelen müzik yapım şirketlerinden biridir. Yetenekli sanatçıları keşfediyor, onların müzikal yolculuklarına rehberlik ediyor ve en kaliteli prodüksiyon hizmetleri sunuyoruz.\n\nYıllarca süren deneyimimiz ve sektördeki güçlü bağlantılarımızla, sanatçılarımızın hayallerini gerçeğe dönüştürüyoruz. Müziğin her türünde uzmanlaşmış ekibimizle, her projeye özgün bir dokunuş katıyoruz.', 'textarea'),
('about_image', '', 'image'),
('about_mission', 'Türk müziğini dünyaya taşımak, yetenekli sanatçılara platform sağlamak ve müzik sektörüne değer katmak.', 'textarea'),
('about_vision', 'Türkiye\'nin en saygın ve yenilikçi müzik şirketi olmak.', 'textarea'),
('contact_email', 'info@1881music.com', 'email'),
('contact_phone', '+90 212 000 00 00', 'phone'),
('contact_address', 'İstanbul, Türkiye', 'textarea'),
('contact_map_embed', '', 'textarea'),
('social_instagram', '', 'url'),
('social_youtube', 'https://www.youtube.com/@1881-Music/videos', 'url'),
('social_spotify', '', 'url'),
('social_tiktok', '', 'url'),
('social_twitter', '', 'url'),
('seo_title', '1881 Music - Müzik Yapım Şirketi', 'text'),
('seo_description', '1881 Music, Türkiye\'nin önde gelen müzik yapım şirketidir. En iyi sanatçılar ve hit şarkılar.', 'textarea'),
('home_show_featured_artists', '1', 'text'),
('home_show_featured_songs', '1', 'text');

-- ============================================================
-- Örnek Sanatçılar
-- ============================================================
INSERT INTO `artists` (`name`, `slug`, `short_bio`, `long_bio`, `photo`, `spotify_url`, `youtube_url`, `instagram_url`, `tiktok_url`, `twitter_url`, `is_featured`, `is_active`, `sort_order`) VALUES
(
  'Emre Yıldız',
  'emre-yildiz',
  'Türk pop müziğinin yükselen yıldızı. Duygusal sözleri ve güçlü sesiyle dinleyicilerin kalbini fethediyor.',
  'Emre Yıldız, 1995 yılında İstanbul''da dünyaya geldi. Müziğe küçük yaşlarda başlayan Emre, lisans eğitimini İstanbul Teknik Üniversitesi Türk Musikisi Devlet Konservatuvarı''nda tamamladı.\n\n2018 yılında yayınladığı ilk single''ı "Geçmiyor" ile büyük ilgi gören sanatçı, kısa sürede Türkiye''nin en çok dinlenen pop sanatçıları arasına girdi. Duygusal sözleri ve güçlü sesiyle tanınan Emre Yıldız, bugüne kadar 50 milyonun üzerinde dinlenme rakamına ulaştı.\n\n1881 Music ile imzaladığı anlaşmanın ardından kariyerini uluslararası platformlara taşımayı hedefleyen sanatçı, yeni projelerine devam etmektedir.',
  NULL,
  'https://open.spotify.com/artist/example1',
  'https://www.youtube.com/@1881-Music/videos',
  'https://www.instagram.com/1881music',
  NULL,
  NULL,
  1, 1, 1
),
(
  'Selin Kara',
  'selin-kara',
  'R&B ve soul müziği Türkçe''ye taşıyan özgün sesi ve stil sahibi kimliğiyle öne çıkan sanatçı.',
  'Selin Kara, İzmir doğumlu, 1998 yılında dünyaya gelmiş bir R&B ve soul sanatçısıdır. Müziğe olan tutkusunu küçük yaşlarda keşfeden Selin, müzik teorisi ve vokal eğitimini İzmir Güzel Sanatlar Lisesi''nde aldı.\n\n2020 yılında yayınladığı "Renkler" adlı single''ı ile müzik dünyasına adım atan Selin Kara, Türkçe R&B sahnesinde kendine sağlam bir yer edindi. Uluslararası R&B ve soul sanatçılarından ilham alan Selin, bu türlere özgün bir Türkçe yorum katıyor.\n\n1881 Music bünyesinde çalışmalarını sürdüren Selin Kara, yeni projelerine devam etmektedir.',
  NULL,
  'https://open.spotify.com/artist/example2',
  'https://www.youtube.com/@1881-Music/videos',
  'https://www.instagram.com/1881music',
  'https://www.tiktok.com/@1881music',
  NULL,
  1, 1, 2
);

-- ============================================================
-- Örnek Şarkılar
-- ============================================================
INSERT INTO `songs` (`artist_id`, `title`, `youtube_url`, `spotify_url`, `release_date`, `is_featured`, `is_active`, `sort_order`) VALUES
(1, 'Geçmiyor', 'https://www.youtube.com/watch?v=9bZkp7q19f0', 'https://open.spotify.com/track/example1', '2018-03-15', 1, 1, 1),
(1, 'Her Şeye Rağmen', 'https://www.youtube.com/watch?v=9bZkp7q19f0', 'https://open.spotify.com/track/example2', '2019-07-20', 1, 1, 2),
(1, 'Sonsuz', 'https://www.youtube.com/watch?v=9bZkp7q19f0', NULL, '2020-12-01', 0, 1, 3),
(2, 'Renkler', 'https://www.youtube.com/watch?v=9bZkp7q19f0', 'https://open.spotify.com/track/example3', '2020-05-10', 1, 1, 1),
(2, 'Akşam Olunca', 'https://www.youtube.com/watch?v=9bZkp7q19f0', NULL, '2021-09-15', 0, 1, 2);

SET FOREIGN_KEY_CHECKS = 1;
