<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');
if (!$slug) { header('Location: sanatcilar.php'); exit; }

$stmt   = $pdo->prepare("SELECT * FROM artists WHERE slug=? AND is_active=1 LIMIT 1");
$stmt->execute([$slug]);
$artist = $stmt->fetch();

if (!$artist) {
    http_response_code(404);
    include '404.php';
    exit;
}

// Şarkılar
$songs = $pdo->prepare("SELECT * FROM songs WHERE artist_id=? AND is_active=1 ORDER BY sort_order ASC, release_date DESC");
$songs->execute([$artist['id']]);
$songs = $songs->fetchAll();

$currentPage = 'artists';
$settings    = getAllSettings($pdo);
$pageTitle   = e($artist['name']) . ' - Sanatçı';
$pageDesc    = $artist['seo_description'] ?: $artist['short_bio'] ?: '';

include 'includes/header.php';
?>

<!-- ARTIST HERO -->
<div class="artist-hero">
  <div class="container">
    <div class="breadcrumb" style="justify-content:flex-start;margin-bottom:32px">
      <a href="index.php">Anasayfa</a>
      <span><i class="fas fa-chevron-right" style="font-size:.6rem"></i></span>
      <a href="sanatcilar.php">Sanatçılar</a>
      <span><i class="fas fa-chevron-right" style="font-size:.6rem"></i></span>
      <span><?= e($artist['name']) ?></span>
    </div>

    <div class="artist-hero-inner">
      <div>
        <img src="<?= artistPhotoUrl($artist['photo'], $artist['name']) ?>"
             alt="<?= e($artist['name']) ?>"
             class="artist-photo-big"
             onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($artist['name']) ?>&size=600&background=c9a84c&color=0d0d0d&font-size=0.35&bold=true'">
      </div>
      <div>
        <?php if ($artist['is_featured']): ?>
        <div class="hero-badge" style="margin-bottom:16px"><i class="fas fa-star"></i> Öne Çıkan Sanatçı</div>
        <?php endif; ?>
        <h1 class="artist-info-name"><?= e($artist['name']) ?></h1>

        <?php if ($artist['long_bio']): ?>
        <div class="artist-info-bio">
          <?php foreach (explode("\n", $artist['long_bio']) as $para):
            $p = trim($para);
            if ($p): ?>
          <p style="margin-bottom:12px"><?= e($p) ?></p>
          <?php endif; endforeach; ?>
        </div>
        <?php elseif ($artist['short_bio']): ?>
        <p class="artist-info-bio"><?= e($artist['short_bio']) ?></p>
        <?php endif; ?>

        <div class="artist-social-row">
          <?php if ($artist['spotify_url']): ?>
          <a href="<?= e($artist['spotify_url']) ?>" target="_blank" rel="noopener" class="artist-social-btn spotify">
            <i class="fab fa-spotify"></i> Spotify
          </a>
          <?php endif; ?>
          <?php if ($artist['youtube_url']): ?>
          <a href="<?= e($artist['youtube_url']) ?>" target="_blank" rel="noopener" class="artist-social-btn youtube">
            <i class="fab fa-youtube"></i> YouTube
          </a>
          <?php endif; ?>
          <?php if ($artist['instagram_url']): ?>
          <a href="<?= e($artist['instagram_url']) ?>" target="_blank" rel="noopener" class="artist-social-btn instagram">
            <i class="fab fa-instagram"></i> Instagram
          </a>
          <?php endif; ?>
          <?php if ($artist['tiktok_url']): ?>
          <a href="<?= e($artist['tiktok_url']) ?>" target="_blank" rel="noopener" class="artist-social-btn tiktok">
            <i class="fab fa-tiktok"></i> TikTok
          </a>
          <?php endif; ?>
          <?php if ($artist['twitter_url']): ?>
          <a href="<?= e($artist['twitter_url']) ?>" target="_blank" rel="noopener" class="artist-social-btn twitter">
            <i class="fab fa-x-twitter"></i> X
          </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SONGS -->
<section class="section-darker">
  <div class="container">
    <div class="section-header" style="text-align:left">
      <h2 class="section-title"><?= e($artist['name']) ?>'in <span>Şarkıları</span></h2>
      <div class="divider" style="margin-left:0"></div>
    </div>

    <?php if (!empty($songs)): ?>
    <div class="song-list">
      <?php foreach ($songs as $i => $song):
        $videoId = getYouTubeVideoId($song['youtube_url']);
        $thumb   = $song['cover_image']
          ? SITE_URL . '/' . $song['cover_image']
          : ($videoId ? getYouTubeThumbnail($videoId) : '');
      ?>
      <div class="song-list-item"
           data-video-id="<?= e($videoId ?? '') ?>"
           data-title="<?= e($song['title']) ?> - <?= e($artist['name']) ?>">
        <div class="song-list-num"><?= $i + 1 ?></div>
        <img src="<?= e($thumb ?: 'data:image/svg+xml,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'50\' height=\'50\'><rect fill=\'%231a1a1a\' width=\'50\' height=\'50\'/></svg>') ?>"
             alt="" class="song-list-thumb"
             onerror="this.style.display='none'">
        <div class="song-list-info">
          <div class="song-list-title"><?= e($song['title']) ?></div>
          <?php if ($song['release_date']): ?>
          <div class="song-list-date"><?= e(formatDate($song['release_date'])) ?></div>
          <?php endif; ?>
        </div>
        <div class="song-list-actions">
          <?php if ($song['spotify_url']): ?>
          <a href="<?= e($song['spotify_url']) ?>" target="_blank" rel="noopener"
             class="song-spotify-link" onclick="event.stopPropagation()"
             style="font-size:1.3rem" title="Spotify'da Dinle">
            <i class="fab fa-spotify"></i>
          </a>
          <?php endif; ?>
          <button class="song-list-play" title="YouTube'da Oynat" onclick="event.stopPropagation()"
                  data-play-video="<?= e($videoId ?? '') ?>"
                  data-play-title="<?= e($song['title']) ?> - <?= e($artist['name']) ?>">
            <i class="fas fa-play"></i>
          </button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <?php else: ?>
    <div class="empty-state">
      <i class="fas fa-music"></i>
      <h3>Henüz şarkı eklenmedi</h3>
      <p>Bu sanatçıya ait şarkılar yakında eklenecek</p>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- Diğer Sanatçılar -->
<?php
$others = $pdo->prepare("SELECT * FROM artists WHERE is_active=1 AND id!=? ORDER BY RAND() LIMIT 4");
$others->execute([$artist['id']]);
$others = $others->fetchAll();
?>
<?php if (!empty($others)): ?>
<section class="section-dark">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title">Diğer <span>Sanatçılar</span></h2>
      <div class="divider"></div>
    </div>
    <div class="artists-grid">
      <?php foreach ($others as $other): ?>
      <a href="sanatci-detay.php?slug=<?= e($other['slug']) ?>" class="artist-card">
        <div class="artist-card-photo-wrap">
          <img src="<?= artistPhotoUrl($other['photo'], $other['name']) ?>"
               alt="<?= e($other['name']) ?>" class="artist-card-photo" loading="lazy"
               onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($other['name']) ?>&size=400&background=c9a84c&color=0d0d0d&font-size=0.4&bold=true'">
        </div>
        <div class="artist-card-body">
          <div class="artist-card-name"><?= e($other['name']) ?></div>
          <p class="artist-card-bio"><?= e($other['short_bio'] ?? '') ?></p>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
