<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$pageTitle_adm = 'Sanatçılar';
$activePage    = 'artists';

$artists = $pdo->query("SELECT a.*, (SELECT COUNT(*) FROM songs s WHERE s.artist_id=a.id) as song_count FROM artists a ORDER BY sort_order ASC, name ASC")->fetchAll();

include 'includes/header.php';
?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
  <div>
    <span class="adm-text-muted"><?= count($artists) ?> sanatçı kayıtlı</span>
  </div>
  <a href="artist-add.php" class="adm-btn adm-btn-primary"><i class="fas fa-plus"></i> Yeni Sanatçı</a>
</div>

<div class="adm-card">
  <?php if (empty($artists)): ?>
  <div class="adm-empty">
    <i class="fas fa-users"></i>
    <p>Henüz sanatçı eklenmedi. <a href="artist-add.php">İlk sanatçıyı ekleyin.</a></p>
  </div>
  <?php else: ?>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Sanatçı</th>
          <th>Şarkı</th>
          <th>Platformlar</th>
          <th>Öne Çıkan</th>
          <th>Durum</th>
          <th>İşlemler</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($artists as $i => $a): ?>
        <tr>
          <td class="adm-text-muted" style="width:40px"><?= $i+1 ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:12px">
              <img src="<?= artistPhotoUrl($a['photo'], $a['name']) ?>"
                   alt="" class="adm-table-thumb"
                   onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($a['name']) ?>&size=88&background=c9a84c&color=0d0d0d'">
              <div>
                <div style="font-weight:600"><?= htmlspecialchars($a['name']) ?></div>
                <div class="adm-text-muted" style="font-size:.75rem"><?= htmlspecialchars(substr($a['short_bio'] ?? '', 0, 50)) ?>...</div>
              </div>
            </div>
          </td>
          <td>
            <a href="songs.php?artist=<?= $a['id'] ?>" class="adm-badge adm-badge-info"><?= $a['song_count'] ?> şarkı</a>
          </td>
          <td>
            <div style="display:flex;gap:6px">
              <?php if ($a['youtube_url']):   ?><span title="YouTube"   style="color:#ff0000"><i class="fab fa-youtube"></i></span><?php endif; ?>
              <?php if ($a['spotify_url']):   ?><span title="Spotify"   style="color:#1db954"><i class="fab fa-spotify"></i></span><?php endif; ?>
              <?php if ($a['instagram_url']): ?><span title="Instagram" style="color:#e1306c"><i class="fab fa-instagram"></i></span><?php endif; ?>
              <?php if ($a['tiktok_url']):    ?><span title="TikTok"    style="color:#69C9D0"><i class="fab fa-tiktok"></i></span><?php endif; ?>
              <?php if ($a['twitter_url']):   ?><span title="Twitter"   style="color:#aaa"><i class="fab fa-x-twitter"></i></span><?php endif; ?>
            </div>
          </td>
          <td>
            <?php if ($a['is_featured']): ?>
            <span class="adm-badge adm-badge-gold"><i class="fas fa-star"></i> Evet</span>
            <?php else: ?>
            <span class="adm-text-muted" style="font-size:.8rem">—</span>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($a['is_active']): ?>
            <span class="adm-badge adm-badge-success"><i class="fas fa-circle" style="font-size:.4rem"></i> Aktif</span>
            <?php else: ?>
            <span class="adm-badge adm-badge-danger"><i class="fas fa-circle" style="font-size:.4rem"></i> Pasif</span>
            <?php endif; ?>
          </td>
          <td>
            <div style="display:flex;gap:6px">
              <a href="<?= SITE_URL ?>/sanatci-detay.php?slug=<?= e($a['slug']) ?>" target="_blank"
                 class="adm-btn adm-btn-ghost adm-btn-sm adm-btn-icon" title="Görüntüle">
                <i class="fas fa-eye"></i>
              </a>
              <a href="artist-edit.php?id=<?= $a['id'] ?>"
                 class="adm-btn adm-btn-ghost adm-btn-sm adm-btn-icon" title="Düzenle">
                <i class="fas fa-pen"></i>
              </a>
              <button onclick="confirmDelete('artist-delete.php?id=<?= $a['id'] ?>', '<?= htmlspecialchars($a['name'], ENT_QUOTES) ?> sanatçısını ve tüm şarkılarını silmek istiyor musunuz?')"
                      class="adm-btn adm-btn-danger adm-btn-sm adm-btn-icon" title="Sil">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
