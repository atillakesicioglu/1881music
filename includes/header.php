<?php
if (!isset($pdo)) {
    require_once dirname(__DIR__) . '/config/database.php';
}
if (!function_exists('getAllSettings')) {
    require_once dirname(__DIR__) . '/includes/functions.php';
}
$settings = getAllSettings($pdo);
$siteTitle  = $settings['site_title']  ?? '1881 Music';
$siteSlogan = $settings['site_slogan'] ?? 'Müziğin Kalbi Burada Atıyor';
$siteLogo   = $settings['site_logo']   ?? '';
$seoTitle   = isset($pageTitle) ? e($pageTitle) . ' | ' . e($siteTitle) : e($settings['seo_title'] ?? $siteTitle);
$seoDesc    = isset($pageDesc)  ? e($pageDesc)  : e($settings['seo_description'] ?? '');

// Okunmamış mesaj sayısı (header'da badge için)
$unreadCount = 0;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $seoTitle ?></title>
<meta name="description" content="<?= $seoDesc ?>">
<meta property="og:title" content="<?= $seoTitle ?>">
<meta property="og:description" content="<?= $seoDesc ?>">
<meta property="og:type" content="website">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<header class="site-header" id="siteHeader">
  <div class="container">
    <nav class="navbar">
      <a href="<?= SITE_URL ?>/index.php" class="brand">
        <?php if ($siteLogo && file_exists(dirname(__DIR__) . '/' . $siteLogo)): ?>
          <img src="<?= SITE_URL . '/' . e($siteLogo) ?>" alt="<?= e($siteTitle) ?>" class="brand-logo">
        <?php else: ?>
          <span class="brand-text"><?= e($siteTitle) ?></span>
        <?php endif; ?>
      </a>

      <button class="nav-toggle" id="navToggle" aria-label="Menüyü aç/kapat">
        <span></span><span></span><span></span>
      </button>

      <ul class="nav-menu" id="navMenu">
        <li><a href="<?= SITE_URL ?>/index.php" class="<?= activeClass('home', $currentPage ?? '') ?>">Anasayfa</a></li>
        <li><a href="<?= SITE_URL ?>/hakkimizda.php" class="<?= activeClass('about', $currentPage ?? '') ?>">Hakkımızda</a></li>
        <li><a href="<?= SITE_URL ?>/sanatcilar.php" class="<?= activeClass('artists', $currentPage ?? '') ?>">Sanatçılar</a></li>
        <li><a href="<?= SITE_URL ?>/sarkilar.php" class="<?= activeClass('songs', $currentPage ?? '') ?>">Şarkılar</a></li>
        <li><a href="<?= SITE_URL ?>/iletisim.php" class="<?= activeClass('contact', $currentPage ?? '') ?>">İletişim</a></li>
      </ul>
    </nav>
  </div>
</header>
