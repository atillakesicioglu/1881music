<?php
if (!isset($pdo)) {
    require_once dirname(dirname(__DIR__)) . '/config/database.php';
}
if (!function_exists('isAdmin')) {
    require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
}
requireAdmin();

// Okunmamış mesaj sayısı
$unreadCount = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn();
$adminUser   = $_SESSION['admin_user'] ?? 'Admin';
$pageTitle_adm = $pageTitle_adm ?? 'Yönetim Paneli';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle_adm) ?> — 1881 Music Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="adm-layout">

  <!-- SIDEBAR -->
  <aside class="adm-sidebar" id="admSidebar">
    <div class="adm-sidebar-logo">
      <div>
        <div class="adm-sidebar-logo-text">1881 Music</div>
        <div class="adm-sidebar-logo-sub">Yönetim Paneli</div>
      </div>
    </div>

    <nav class="adm-nav">
      <div class="adm-nav-section">Genel</div>
      <a href="<?= SITE_URL ?>/admin/index.php" class="adm-nav-item <?= $activePage === 'dashboard' ? 'active' : '' ?>">
        <i class="fas fa-gauge-high"></i> Dashboard
      </a>

      <div class="adm-nav-section">İçerik</div>
      <a href="<?= SITE_URL ?>/admin/artists.php" class="adm-nav-item <?= $activePage === 'artists' ? 'active' : '' ?>">
        <i class="fas fa-users"></i> Sanatçılar
      </a>
      <a href="<?= SITE_URL ?>/admin/songs.php" class="adm-nav-item <?= $activePage === 'songs' ? 'active' : '' ?>">
        <i class="fas fa-music"></i> Şarkılar
      </a>

      <div class="adm-nav-section">İletişim</div>
      <a href="<?= SITE_URL ?>/admin/messages.php" class="adm-nav-item <?= $activePage === 'messages' ? 'active' : '' ?>">
        <i class="fas fa-envelope"></i> Mesajlar
        <?php if ($unreadCount > 0): ?>
        <span class="adm-nav-badge"><?= $unreadCount ?></span>
        <?php endif; ?>
      </a>

      <div class="adm-nav-section">Ayarlar</div>
      <a href="<?= SITE_URL ?>/admin/settings.php" class="adm-nav-item <?= $activePage === 'settings' ? 'active' : '' ?>">
        <i class="fas fa-sliders"></i> Site Ayarları
      </a>
    </nav>

    <div class="adm-sidebar-footer">
      <div class="adm-user-info">
        <div class="adm-user-avatar"><?= strtoupper(substr($adminUser, 0, 1)) ?></div>
        <div>
          <div class="adm-user-name"><?= htmlspecialchars($adminUser) ?></div>
          <div class="adm-user-role">Yönetici</div>
        </div>
      </div>
      <a href="<?= SITE_URL ?>/admin/logout.php" class="adm-logout-btn">
        <i class="fas fa-right-from-bracket"></i> Çıkış Yap
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="adm-main">
    <header class="adm-topbar">
      <div style="display:flex;align-items:center;gap:12px">
        <button class="adm-mobile-toggle" id="admMobileToggle" onclick="document.getElementById('admSidebar').classList.toggle('open')">
          <i class="fas fa-bars"></i>
        </button>
        <h1 class="adm-topbar-title"><?= htmlspecialchars($pageTitle_adm) ?></h1>
      </div>
      <div class="adm-topbar-actions">
        <a href="<?= SITE_URL ?>/sarkilar.php" target="_blank" class="adm-view-site" style="margin-right:4px">
          <i class="fas fa-music"></i> Şarkılar
        </a>
      <a href="<?= SITE_URL ?>/index.php" target="_blank" class="adm-view-site">
          <i class="fas fa-external-link-alt"></i> Siteyi Görüntüle
        </a>
      </div>
    </header>

    <div class="adm-content">
