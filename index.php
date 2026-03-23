<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$currentPage = 'home';
$settings = getAllSettings($pdo);

// Öne çıkan sanatçılar
$featuredArtists = [];
if (($settings['home_show_featured_artists'] ?? '1') === '1') {
    $stmt = $pdo->query("SELECT * FROM artists WHERE is_featured=1 AND is_active=1 ORDER BY sort_order ASC, name ASC LIMIT 8");
    $featuredArtists = $stmt->fetchAll();
}

// Öne çıkan şarkılar
$featuredSongs = [];
if (($settings['home_show_featured_songs'] ?? '1') === '1') {
    $stmt = $pdo->query("SELECT s.*, a.name AS artist_name, a.slug AS artist_slug FROM songs s JOIN artists a ON s.artist_id=a.id WHERE s.is_featured=1 AND s.is_active=1 AND a.is_active=1 ORDER BY s.sort_order ASC, s.created_at DESC LIMIT 8");
    $featuredSongs = $stmt->fetchAll();
}

$heroImage = $settings['hero_image'] ?? '';
include 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg" <?= $heroImage ? 'style="background-image:url(' . SITE_URL . '/' . e($heroImage) . ')"' : '' ?>></div>
  <div class="hero-particles"></div>
  <div class="hero-content fade-in-up">
    <div class="hero-badge"><i class="fas fa-music"></i> Müzik Yapım Şirketi</div>
    <h1 class="hero-title">
      <?= e($settings['site_title'] ?? '1881 Music') ?><br>
      <span class="gold"><?= e($settings['site_slogan'] ?? 'Müziğin Kalbi Burada Atıyor') ?></span>
    </h1>
    <p class="hero-subtitle">Türkiye'nin en yetenekli sanatçılarını keşfedin, en yeni şarkıları dinleyin.</p>
    <div class="hero-actions">
      <a href="sanatcilar.php" class="btn btn-primary"><i class="fas fa-users"></i> Sanatçıları Keşfet</a>
      <?php if ($settings['social_youtube'] ?? ''): ?>
      <a href="<?= e($settings['social_youtube']) ?>" target="_blank" rel="noopener" class="btn btn-outline"><i class="fab fa-youtube"></i> YouTube</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="hero-scroll">
    <span>AŞAĞI KAYDIRIN</span>
    <i class="fas fa-chevron-down"></i>
  </div>
</section>

<?php if (!empty($featuredArtists)): ?>
<!-- ÖNE ÇIKAN SANATÇILAR -->
<section class="section-dark">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Öne Çıkan <span>Sanatçılar</span></h2>
      <div class="divider"></div>
      <p class="section-subtitle">1881 Music bünyesindeki yetenekli sanatçılarımızla tanışın</p>
    </div>
    <div class="artists-grid">
      <?php foreach ($featuredArtists as $artist): ?>
      <a href="sanatci-detay.php?slug=<?= e($artist['slug']) ?>" class="artist-card">
        <div class="artist-card-photo-wrap">
          <img src="<?= artistPhotoUrl($artist['photo'], $artist['name']) ?>"
               alt="<?= e($artist['name']) ?>" class="artist-card-photo"
               loading="lazy"
               onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($artist['name']) ?>&size=400&background=c9a84c&color=0d0d0d&font-size=0.4&bold=true'">
        </div>
        <div class="artist-card-body">
          <div class="artist-card-name"><?= e($artist['name']) ?></div>
          <p class="artist-card-bio"><?= e($artist['short_bio'] ?? '') ?></p>
          <div class="artist-card-links">
            <?php if ($artist['youtube_url']):  ?><span class="artist-link-btn youtube" title="YouTube"><i class="fab fa-youtube"></i></span><?php endif; ?>
            <?php if ($artist['spotify_url']):  ?><span class="artist-link-btn spotify" title="Spotify"><i class="fab fa-spotify"></i></span><?php endif; ?>
            <?php if ($artist['instagram_url']): ?><span class="artist-link-btn instagram" title="Instagram"><i class="fab fa-instagram"></i></span><?php endif; ?>
            <?php if ($artist['tiktok_url']):   ?><span class="artist-link-btn tiktok" title="TikTok"><i class="fab fa-tiktok"></i></span><?php endif; ?>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-8">
      <a href="sanatcilar.php" class="btn btn-outline">Tüm Sanatçıları Gör <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if (!empty($featuredSongs)): ?>
<!-- ÖNE ÇIKAN ŞARKILAR -->
<section class="section-darker">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Öne Çıkan <span>Şarkılar</span></h2>
      <div class="divider"></div>
      <p class="section-subtitle">En çok dinlenen ve sevilen parçalarımız</p>
    </div>
    <div class="songs-grid">
      <?php foreach ($featuredSongs as $song):
        $videoId = getYouTubeVideoId($song['youtube_url']);
        $thumb   = $song['cover_image'] ? SITE_URL . '/' . $song['cover_image'] : ($videoId ? getYouTubeThumbnail($videoId) : '');
      ?>
      <div class="song-card"
           data-video-id="<?= e($videoId ?? '') ?>"
           data-title="<?= e($song['title']) ?> - <?= e($song['artist_name']) ?>">
        <div class="song-thumb-wrap">
          <?php if ($thumb): ?>
          <img src="<?= e($thumb) ?>" alt="<?= e($song['title']) ?>" class="song-thumb" loading="lazy"
               onerror="this.parentElement.style.background='#1a1a1a'">
          <?php endif; ?>
          <div class="song-play-btn"><i class="fas fa-play"></i></div>
        </div>
        <div class="song-card-body">
          <div class="song-title"><?= e($song['title']) ?></div>
          <div class="song-artist-name"><?= e($song['artist_name']) ?></div>
          <div class="song-meta">
            <?php if ($song['release_date']): ?>
            <span class="song-date"><?= e(formatDate($song['release_date'])) ?></span>
            <?php else: ?><span></span><?php endif; ?>
            <?php if ($song['spotify_url']): ?>
            <a href="<?= e($song['spotify_url']) ?>" target="_blank" rel="noopener" class="song-spotify-link" onclick="event.stopPropagation()" title="Spotify'da Dinle"><i class="fab fa-spotify"></i></a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA BÖLÜMÜ -->
<section class="section-dark">
  <div class="container text-center">
    <h2 class="section-title" style="display:block;text-align:center">Bizimle <span>İletişime Geçin</span></h2>
    <p class="section-subtitle">Projeleriniz ve işbirliği teklifleriniz için bize ulaşın</p>
    <a href="iletisim.php" class="btn btn-primary" style="margin:0 auto"><i class="fas fa-envelope"></i> İletişim Formu</a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
