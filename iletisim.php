<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$currentPage = 'contact';
$settings    = getAllSettings($pdo);
$pageTitle   = 'İletişim';

$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']    ?? '');
    $email   = trim($_POST['email']   ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name || !$email || !$message) {
        $error = 'Lütfen tüm alanları doldurun.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Geçerli bir e-posta adresi girin.';
    } elseif (strlen($message) < 10) {
        $error = 'Mesajınız en az 10 karakter olmalıdır.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $message]);
        $success = 'Mesajınız başarıyla gönderildi! En kısa sürede sizinle iletişime geçeceğiz.';
    }
}

include 'includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Anasayfa</a>
      <span><i class="fas fa-chevron-right" style="font-size:.6rem"></i></span>
      <span>İletişim</span>
    </div>
    <h1>İletişime Geçin</h1>
    <p>Sorularınız ve işbirliği teklifleriniz için buradayız</p>
  </div>
</section>

<section class="section-darker">
  <div class="container">
    <div class="contact-grid">

      <!-- İletişim Bilgileri -->
      <div>
        <?php if ($settings['contact_email'] ?? ''): ?>
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fas fa-envelope"></i></div>
          <div>
            <div class="contact-info-label">E-Posta</div>
            <div class="contact-info-value">
              <a href="mailto:<?= e($settings['contact_email']) ?>"><?= e($settings['contact_email']) ?></a>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($settings['contact_phone'] ?? ''): ?>
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fas fa-phone"></i></div>
          <div>
            <div class="contact-info-label">Telefon</div>
            <div class="contact-info-value">
              <a href="tel:<?= e(preg_replace('/\s+/', '', $settings['contact_phone'])) ?>"><?= e($settings['contact_phone']) ?></a>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($settings['contact_address'] ?? ''): ?>
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
          <div>
            <div class="contact-info-label">Adres</div>
            <div class="contact-info-value"><?= nl2br(e($settings['contact_address'])) ?></div>
          </div>
        </div>
        <?php endif; ?>

        <!-- Sosyal Medya -->
        <?php
        $socials = [
          'social_youtube'   => ['fab fa-youtube',   'YouTube'],
          'social_instagram' => ['fab fa-instagram', 'Instagram'],
          'social_spotify'   => ['fab fa-spotify',   'Spotify'],
          'social_tiktok'    => ['fab fa-tiktok',    'TikTok'],
          'social_twitter'   => ['fab fa-x-twitter', 'X / Twitter'],
        ];
        $hasSocials = false;
        foreach ($socials as $key => $_) { if (!empty($settings[$key])) { $hasSocials = true; break; } }
        ?>
        <?php if ($hasSocials): ?>
        <div class="contact-info-item">
          <div class="contact-icon"><i class="fas fa-share-alt"></i></div>
          <div>
            <div class="contact-info-label">Sosyal Medya</div>
            <div class="social-links" style="margin-top:10px">
              <?php foreach ($socials as $key => [$icon, $label]): ?>
                <?php if (!empty($settings[$key])): ?>
                <a href="<?= e($settings[$key]) ?>" target="_blank" rel="noopener"
                   class="social-btn <?= strtolower($label) ?>" title="<?= e($label) ?>">
                  <i class="<?= $icon ?>"></i>
                </a>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($settings['contact_map_embed'])): ?>
        <div class="map-embed">
          <?= $settings['contact_map_embed'] ?>
        </div>
        <?php endif; ?>
      </div>

      <!-- İletişim Formu -->
      <div>
        <div class="contact-form">
          <h3 style="font-size:1.3rem;margin-bottom:24px">Mesaj Gönderin</h3>

          <?php if ($success): ?>
          <div class="form-success"><i class="fas fa-check-circle"></i> <?= e($success) ?></div>
          <?php endif; ?>
          <?php if ($error): ?>
          <div class="form-error"><i class="fas fa-exclamation-circle"></i> <?= e($error) ?></div>
          <?php endif; ?>

          <?php if (!$success): ?>
          <form method="POST" action="">
            <div class="form-group">
              <label>Ad Soyad <span style="color:var(--color-gold)">*</span></label>
              <input type="text" name="name" placeholder="Adınız ve soyadınız"
                     value="<?= isset($_POST['name']) ? e($_POST['name']) : '' ?>" required>
            </div>
            <div class="form-group">
              <label>E-Posta <span style="color:var(--color-gold)">*</span></label>
              <input type="email" name="email" placeholder="ornek@email.com"
                     value="<?= isset($_POST['email']) ? e($_POST['email']) : '' ?>" required>
            </div>
            <div class="form-group">
              <label>Mesaj <span style="color:var(--color-gold)">*</span></label>
              <textarea name="message" placeholder="Mesajınızı yazın..." required><?= isset($_POST['message']) ? e($_POST['message']) : '' ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
              <i class="fas fa-paper-plane"></i> Gönder
            </button>
          </form>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
