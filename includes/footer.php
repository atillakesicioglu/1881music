<?php
$footerText  = $settings['footer_text']      ?? '© 2024 1881 Music. Tüm hakları saklıdır.';
$socialYT    = $settings['social_youtube']   ?? '';
$socialIG    = $settings['social_instagram'] ?? '';
$socialSP    = $settings['social_spotify']   ?? '';
$socialTT    = $settings['social_tiktok']    ?? '';
$socialTW    = $settings['social_twitter']   ?? '';
?>
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-col footer-brand">
        <?php if ($siteLogo && file_exists(dirname(__DIR__) . '/' . $siteLogo)): ?>
          <img src="<?= SITE_URL . '/' . e($siteLogo) ?>" alt="<?= e($siteTitle) ?>" class="footer-logo">
        <?php else: ?>
          <div class="footer-brand-name"><?= e($siteTitle) ?></div>
        <?php endif; ?>
        <p class="footer-slogan"><?= e($siteSlogan) ?></p>
      </div>

      <div class="footer-col">
        <h4>Hızlı Bağlantılar</h4>
        <ul>
          <li><a href="<?= SITE_URL ?>/index.php">Anasayfa</a></li>
          <li><a href="<?= SITE_URL ?>/hakkimizda.php">Hakkımızda</a></li>
          <li><a href="<?= SITE_URL ?>/sanatcilar.php">Sanatçılar</a></li>
          <li><a href="<?= SITE_URL ?>/sarkilar.php">Şarkılar</a></li>
          <li><a href="<?= SITE_URL ?>/iletisim.php">İletişim</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Bize Ulaşın</h4>
        <?php if (!empty($settings['contact_email'])): ?>
        <p><i class="fas fa-envelope"></i> <a href="mailto:<?= e($settings['contact_email']) ?>"><?= e($settings['contact_email']) ?></a></p>
        <?php endif; ?>
        <?php if (!empty($settings['contact_phone'])): ?>
        <p><i class="fas fa-phone"></i> <a href="tel:<?= e(preg_replace('/\s+/', '', $settings['contact_phone'])) ?>"><?= e($settings['contact_phone']) ?></a></p>
        <?php endif; ?>
        <?php if (!empty($settings['contact_address'])): ?>
        <p><i class="fas fa-map-marker-alt"></i> <?= e($settings['contact_address']) ?></p>
        <?php endif; ?>
      </div>

      <div class="footer-col">
        <h4>Bizi Takip Edin</h4>
        <div class="social-links">
          <?php if ($socialYT): ?><a href="<?= e($socialYT) ?>" target="_blank" rel="noopener" class="social-btn youtube" title="YouTube"><i class="fab fa-youtube"></i></a><?php endif; ?>
          <?php if ($socialIG): ?><a href="<?= e($socialIG) ?>" target="_blank" rel="noopener" class="social-btn instagram" title="Instagram"><i class="fab fa-instagram"></i></a><?php endif; ?>
          <?php if ($socialSP): ?><a href="<?= e($socialSP) ?>" target="_blank" rel="noopener" class="social-btn spotify" title="Spotify"><i class="fab fa-spotify"></i></a><?php endif; ?>
          <?php if ($socialTT): ?><a href="<?= e($socialTT) ?>" target="_blank" rel="noopener" class="social-btn tiktok" title="TikTok"><i class="fab fa-tiktok"></i></a><?php endif; ?>
          <?php if ($socialTW): ?><a href="<?= e($socialTW) ?>" target="_blank" rel="noopener" class="social-btn twitter" title="X / Twitter"><i class="fab fa-x-twitter"></i></a><?php endif; ?>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p><?= nl2br(e($footerText)) ?></p>
    </div>
  </div>
</footer>

<!-- YouTube Modal Oynatıcı -->
<div class="yt-modal" id="ytModal">
  <div class="yt-modal-overlay" id="ytModalOverlay"></div>
  <div class="yt-modal-content">
    <button class="yt-modal-close" id="ytModalClose"><i class="fas fa-times"></i></button>
    <div class="yt-embed-wrap">
      <iframe id="ytFrame" src="" frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen></iframe>
    </div>
    <div class="yt-modal-info">
      <p id="ytModalTitle"></p>
    </div>
  </div>
</div>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
