<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';
$currentPage = '';
$settings    = getAllSettings($pdo);
$pageTitle   = '404 - Sayfa Bulunamadı';
http_response_code(404);
include __DIR__ . '/includes/header.php';
?>
<div class="page-404">
  <div>
    <div class="page-404-num">404</div>
    <h2>Sayfa Bulunamadı</h2>
    <p>Aradığınız sayfa mevcut değil veya taşınmış olabilir.</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a href="<?= SITE_URL ?>/index.php" class="btn btn-primary"><i class="fas fa-home"></i> Anasayfa</a>
      <a href="<?= SITE_URL ?>/sanatcilar.php" class="btn btn-outline"><i class="fas fa-users"></i> Sanatçılar</a>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
