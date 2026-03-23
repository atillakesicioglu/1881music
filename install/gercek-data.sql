-- ============================================================
-- 1881 Music - Gerçek Sanatçı ve Şarkı Verileri
-- phpMyAdmin'de import edin
-- ============================================================
-- NOT: Önce mevcut örnek verileri temizler, gerçek verileri ekler
-- ============================================================

USE `music1881_site`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Eski örnek verileri temizle
DELETE FROM songs;
DELETE FROM artists;
ALTER TABLE artists AUTO_INCREMENT = 1;
ALTER TABLE songs AUTO_INCREMENT = 1;

-- ============================================================
-- SANATÇILAR
-- ============================================================
INSERT INTO `artists`
  (`id`, `name`, `slug`, `short_bio`, `long_bio`, `photo`,
   `spotify_url`, `youtube_url`, `instagram_url`, `tiktok_url`, `twitter_url`,
   `is_featured`, `is_active`, `sort_order`)
VALUES

(1, 'D.Roast',
 'd-roast',
 '1881 Music bünyesinde müziğini dinleyicilerle buluşturan özgün sesli sanatçı.',
 '1881 Music bünyesinde müziğini dinleyicilerle buluşturan D.Roast, güçlü sözleri ve özgün tarzıyla dikkat çeken bir sanatçıdır. Şiirsel ifadesiyle duyguları müziğe yansıtan D.Roast, her parçasında dinleyiciyle derin bir bağ kurmayı hedefliyor.',
 'uploads/artists/droast.png',
 NULL,
 'https://www.youtube.com/@1881-Music/videos',
 NULL, NULL, NULL,
 1, 1, 1),

(2, 'Hakan',
 'hakan',
 '1881 Music ile özlem dolu parçalarını müzik severlerle paylaşan sanatçı.',
 '1881 Music bünyesinde yer alan Hakan, duygusal yorumuyla öne çıkan bir seslendirme sanatçısıdır. Özlem ve Vazgeçtim gibi cover çalışmalarıyla dinleyicilerin kalbine dokunan Hakan, her notada samimiyetini yansıtıyor.',
 NULL,
 NULL,
 'https://www.youtube.com/@1881-Music/videos',
 NULL, NULL, NULL,
 0, 1, 2),

(3, 'Sofia',
 'sofia',
 'Derin duyguları müziğe aktaran, etkileyici yorumuyla öne çıkan sanatçı.',
 '1881 Music bünyesinde yer alan Sofia, duygusal derinliği ve güçlü yorumuyla müzik dünyasında iz bırakan bir sanatçıdır. "Şimdi Sevişme Vakti", "Yazamamak" ve "O ve Ben" gibi parçalarıyla dinleyicilerin içine işleyen Sofia, her performansında samimi bir his aktarıyor.',
 'uploads/artists/sofia.png',
 NULL,
 'https://www.youtube.com/@1881-Music/videos',
 NULL, NULL, NULL,
 1, 1, 3),

(4, 'Laminants',
 'laminants',
 'Enerjik tarzı ve yaratıcı müziğiyle dikkat çeken 1881 Music sanatçısı.',
 '1881 Music bünyesindeki Laminants, kendine özgü enerjisi ve yaratıcı müzikal yaklaşımıyla öne çıkan bir sanatçıdır. "Not Valla", "Gondol" ve "Şipidik" gibi parçalarıyla müzik dünyasında taze bir soluk getiren Laminants, her projesiyle sınırları zorluyor.',
 'uploads/artists/laminants.png',
 NULL,
 'https://www.youtube.com/@1881-Music/videos',
 NULL, NULL, NULL,
 1, 1, 4),

(5, 'Shaduman',
 'shaduman',
 'Türk halk müziğinin ruhunu modern yorumla harmanlayan cover sanatçısı.',
 '1881 Music bünyesinde yer alan Shaduman, Türk halk müziğinin köklü eserlerini modern bir yorumla yeniden hayat veren bir sanatçıdır. "Hacel Obası", "Burçak Tarlası" ve "Sarı Gelin" gibi köklü eserleri kendi özgün sesiyle seslendiren Shaduman, geleneksel müziği yeni nesle taşıyor.',
 'uploads/artists/shaduman.png',
 NULL,
 'https://www.youtube.com/@1881-Music/videos',
 NULL, NULL, NULL,
 1, 1, 5);

-- ============================================================
-- ŞARKILAR
-- Sıralama: Fotoğraftaki YouTube sırasıyla eşleştirildi
-- ============================================================
INSERT INTO `songs`
  (`artist_id`, `title`, `youtube_url`, `spotify_url`,
   `release_date`, `is_featured`, `is_active`, `sort_order`)
VALUES

-- D.Roast
(1, 'Gurur Denen Buz',
 'https://www.youtube.com/watch?v=nYaReBw9-1M',
 NULL, '2025-01-01', 1, 1, 1),

-- Hakan
(2, 'Özlem Cover',
 'https://www.youtube.com/watch?v=IQ1C5EDjM6U',
 NULL, '2024-12-01', 0, 1, 1),

(2, 'Özlem',
 'https://www.youtube.com/watch?v=Ay8NTZXSw-g',
 NULL, '2024-12-01', 0, 1, 2),

(2, 'Vazgeçtim',
 'https://www.youtube.com/watch?v=0gpCsN6E-LI',
 NULL, '2024-12-01', 0, 1, 3),

-- Sofia
(3, 'Şimdi Sevişme Vakti',
 'https://www.youtube.com/watch?v=ud2ok8TF98M',
 NULL, '2024-12-01', 1, 1, 1),

(3, 'Yazamamak',
 'https://www.youtube.com/watch?v=AGEKvEWRAoA',
 NULL, '2024-12-01', 0, 1, 2),

(3, 'O ve Ben',
 'https://www.youtube.com/watch?v=xl4RbLXgCO8',
 NULL, '2024-12-01', 1, 1, 3),

-- Laminants
(4, 'Not Valla',
 'https://www.youtube.com/watch?v=-7qwb9BkL24',
 NULL, '2024-12-01', 1, 1, 1),

(4, 'Gondol',
 'https://www.youtube.com/watch?v=5j7pzqqIzpA',
 NULL, '2024-12-01', 0, 1, 2),

(4, 'Şipidik',
 'https://www.youtube.com/watch?v=HXUnBpyWTQQ',
 NULL, '2024-12-01', 1, 1, 3),

-- Shaduman
(5, 'Hacel Obası Cover',
 'https://www.youtube.com/watch?v=Nze5iyv5u74',
 NULL, '2024-12-01', 1, 1, 1),

(5, 'Burçak Tarlası Cover',
 'https://www.youtube.com/watch?v=O5u2ahtxxp8',
 NULL, '2024-12-01', 0, 1, 2),

(5, 'Sarı Gelin Cover',
 'https://www.youtube.com/watch?v=_pGwWC95NV0',
 NULL, '2024-12-01', 1, 1, 3);

SET FOREIGN_KEY_CHECKS = 1;

-- Kontrol
SELECT a.name AS Sanatci, COUNT(s.id) AS Sarki_Sayisi
FROM artists a
LEFT JOIN songs s ON s.artist_id = a.id
GROUP BY a.id, a.name
ORDER BY a.sort_order;
