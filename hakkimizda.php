<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$currentPage = 'about';
$settings    = getAllSettings($pdo);
$pageTitle   = 'Hakkımızda';
$pageDesc    = $settings['seo_description'] ?? '';

include 'includes/header.php';

$aboutTitle   = $settings['about_title']   ?? '1881 Music Hakkında';
$aboutContent = $settings['about_content'] ?? '';
$aboutImage   = $settings['about_image']   ?? '';
$mission      = $settings['about_mission'] ?? '';
$vision       = $settings['about_vision']  ?? '';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Anasayfa</a>
      <span><i class="fas fa-chevron-right" style="font-size:.6rem"></i></span>
      <span>Hakkımızda</span>
    </div>
    <h1><?= e($aboutTitle) ?></h1>
    <p>1881 Music ailesiyle tanışın</p>
  </div>
</section>

<section class="section-darker">
  <div class="container">
    <?php if ($aboutContent): ?>
    <div class="about-grid">
      <?php if ($aboutImage && file_exists($aboutImage)): ?>
      <div class="about-image">
        <img src="<?= SITE_URL . '/' . e($aboutImage) ?>" alt="<?= e($aboutTitle) ?>" loading="lazy">
      </div>
      <div class="about-text">
      <?php else: ?>
      <div class="about-text" style="grid-column:1/-1;max-width:800px">
      <?php endif; ?>
        <?php foreach (explode("\n", $aboutContent) as $paragraph):
          $p = trim($paragraph);
          if ($p): ?>
        <p><?= e($p) ?></p>
        <?php endif; endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($mission || $vision): ?>
    <div class="about-cards" style="margin-top:64px">
      <?php if ($mission): ?>
      <div class="about-card fade-in-up">
        <div class="about-card-icon"><i class="fas fa-rocket"></i></div>
        <h3>Misyonumuz</h3>
        <p><?= e($mission) ?></p>
      </div>
      <?php endif; ?>
      <?php if ($vision): ?>
      <div class="about-card fade-in-up">
        <div class="about-card-icon"><i class="fas fa-eye"></i></div>
        <h3>Vizyonumuz</h3>
        <p><?= e($vision) ?></p>
      </div>
      <?php endif; ?>

      <div class="about-card fade-in-up">
        <div class="about-card-icon"><i class="fas fa-star"></i></div>
        <h3>Kalite</h3>
        <p>Her projede en yüksek kalite standartlarını benimseyerek, dinleyicilere mükemmel bir müzikal deneyim sunuyoruz.</p>
      </div>

      <div class="about-card fade-in-up">
        <div class="about-card-icon"><i class="fas fa-handshake"></i></div>
        <h3>Güven</h3>
        <p>Sanatçılarımızla güvene dayalı, uzun soluklu ilişkiler kurarak birlikte büyüme hedefimizi gerçekleştiriyoruz.</p>
      </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- Sanatçı Sayısı -->
<?php
$artistCount = $pdo->query("SELECT COUNT(*) FROM artists WHERE is_active=1")->fetchColumn();
$songCount   = $pdo->query("SELECT COUNT(*) FROM songs WHERE is_active=1")->fetchColumn();
?>
<section class="section-dark">
  <div class="container">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:32px;text-align:center">
      <div>
        <div style="font-size:3rem;font-weight:900;color:var(--color-gold);font-family:var(--font-display)"><?= $artistCount ?>+</div>
        <div style="color:var(--color-text-muted);margin-top:8px;font-weight:500">Sanatçı</div>
      </div>
      <div>
        <div style="font-size:3rem;font-weight:900;color:var(--color-gold);font-family:var(--font-display)"><?= $songCount ?>+</div>
        <div style="color:var(--color-text-muted);margin-top:8px;font-weight:500">Şarkı</div>
      </div>
      <div>
        <div style="font-size:3rem;font-weight:900;color:var(--color-gold);font-family:var(--font-display)">2018</div>
        <div style="color:var(--color-text-muted);margin-top:8px;font-weight:500">Kuruluş Yılı</div>
      </div>
      <div>
        <div style="font-size:3rem;font-weight:900;color:var(--color-gold);font-family:var(--font-display)">🇹🇷</div>
        <div style="color:var(--color-text-muted);margin-top:8px;font-weight:500">İstanbul Merkezli</div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
