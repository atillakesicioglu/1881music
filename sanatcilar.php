<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$currentPage = 'artists';
$settings    = getAllSettings($pdo);
$pageTitle   = 'Sanatçılar';

$stmt    = $pdo->query("SELECT * FROM artists WHERE is_active=1 ORDER BY sort_order ASC, name ASC");
$artists = $stmt->fetchAll();

include 'includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Anasayfa</a>
      <span><i class="fas fa-chevron-right" style="font-size:.6rem"></i></span>
      <span>Sanatçılar</span>
    </div>
    <h1>Sanatçılarımız</h1>
    <p>1881 Music bünyesindeki tüm sanatçılarla tanışın</p>
  </div>
</section>

<section class="section-darker">
  <div class="container">

    <?php if (!empty($artists)): ?>
    <div class="search-box">
      <i class="fas fa-search"></i>
      <input type="text" id="artistSearch" placeholder="Sanatçı ara..." autocomplete="off">
    </div>

    <div class="artists-grid" id="artistsGrid">
      <?php foreach ($artists as $artist): ?>
      <a href="sanatci-detay.php?slug=<?= e($artist['slug']) ?>" class="artist-card">
        <div class="artist-card-photo-wrap">
          <img src="<?= artistPhotoUrl($artist['photo'], $artist['name']) ?>"
               alt="<?= e($artist['name']) ?>"
               class="artist-card-photo"
               loading="lazy"
               onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($artist['name']) ?>&size=400&background=c9a84c&color=0d0d0d&font-size=0.4&bold=true'">
        </div>
        <div class="artist-card-body">
          <div class="artist-card-name">
            <?= e($artist['name']) ?>
            <?php if ($artist['is_featured']): ?><span class="badge-new">Öne Çıkan</span><?php endif; ?>
          </div>
          <p class="artist-card-bio"><?= e($artist['short_bio'] ?? '') ?></p>
          <div class="artist-card-links">
            <?php if ($artist['youtube_url']):   ?><span class="artist-link-btn youtube"   title="YouTube"><i class="fab fa-youtube"></i></span><?php endif; ?>
            <?php if ($artist['spotify_url']):   ?><span class="artist-link-btn spotify"   title="Spotify"><i class="fab fa-spotify"></i></span><?php endif; ?>
            <?php if ($artist['instagram_url']): ?><span class="artist-link-btn instagram" title="Instagram"><i class="fab fa-instagram"></i></span><?php endif; ?>
            <?php if ($artist['tiktok_url']):    ?><span class="artist-link-btn tiktok"    title="TikTok"><i class="fab fa-tiktok"></i></span><?php endif; ?>
            <?php if ($artist['twitter_url']):   ?><span class="artist-link-btn twitter"   title="X/Twitter"><i class="fab fa-x-twitter"></i></span><?php endif; ?>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>

    <div class="empty-state" id="searchEmpty" style="display:none">
      <i class="fas fa-search"></i>
      <h3>Sonuç bulunamadı</h3>
      <p>Farklı bir arama terimi deneyin</p>
    </div>

    <?php else: ?>
    <div class="empty-state">
      <i class="fas fa-music"></i>
      <h3>Henüz sanatçı eklenmedi</h3>
      <p>Admin panelinden sanatçı ekleyebilirsiniz</p>
    </div>
    <?php endif; ?>

  </div>
</section>

<?php include 'includes/footer.php'; ?>
