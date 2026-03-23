<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$pageTitle_adm = 'Dashboard';
$activePage    = 'dashboard';

// İstatistikler
$artistCount  = (int)$pdo->query("SELECT COUNT(*) FROM artists")->fetchColumn();
$activeArtist = (int)$pdo->query("SELECT COUNT(*) FROM artists WHERE is_active=1")->fetchColumn();
$songCount    = (int)$pdo->query("SELECT COUNT(*) FROM songs")->fetchColumn();
$msgCount     = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
$unreadMsg    = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn();

// Son eklenen sanatçılar
$recentArtists = $pdo->query("SELECT * FROM artists ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Son mesajlar
$recentMessages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();

include 'includes/header.php';
?>

<!-- Stats -->
<div class="adm-stats-grid">
  <div class="adm-stat-card">
    <div class="adm-stat-icon gold"><i class="fas fa-users"></i></div>
    <div>
      <div class="adm-stat-num"><?= $artistCount ?></div>
      <div class="adm-stat-label">Toplam Sanatçı</div>
    </div>
  </div>
  <div class="adm-stat-card">
    <div class="adm-stat-icon green"><i class="fas fa-user-check"></i></div>
    <div>
      <div class="adm-stat-num"><?= $activeArtist ?></div>
      <div class="adm-stat-label">Aktif Sanatçı</div>
    </div>
  </div>
  <div class="adm-stat-card">
    <div class="adm-stat-icon blue"><i class="fas fa-music"></i></div>
    <div>
      <div class="adm-stat-num"><?= $songCount ?></div>
      <div class="adm-stat-label">Toplam Şarkı</div>
    </div>
  </div>
  <div class="adm-stat-card">
    <div class="adm-stat-icon red"><i class="fas fa-envelope"></i></div>
    <div>
      <div class="adm-stat-num"><?= $msgCount ?> <?php if ($unreadMsg): ?><span style="font-size:0.9rem;color:var(--adm-warning)">(<?= $unreadMsg ?> yeni)</span><?php endif; ?></div>
      <div class="adm-stat-label">İletişim Mesajı</div>
    </div>
  </div>
</div>

<div class="adm-grid-2">
  <!-- Son Sanatçılar -->
  <div class="adm-card">
    <div class="adm-card-header">
      <div class="adm-card-title"><i class="fas fa-users"></i> Son Eklenen Sanatçılar</div>
      <a href="artist-add.php" class="adm-btn adm-btn-primary adm-btn-sm"><i class="fas fa-plus"></i> Ekle</a>
    </div>
    <?php if (empty($recentArtists)): ?>
    <div class="adm-empty"><i class="fas fa-users"></i><p>Henüz sanatçı yok</p></div>
    <?php else: ?>
    <div class="adm-table-wrap">
      <table class="adm-table">
        <thead><tr><th>Sanatçı</th><th>Durum</th><th>Eklenme</th><th></th></tr></thead>
        <tbody>
          <?php foreach ($recentArtists as $a): ?>
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px">
                <img src="<?= artistPhotoUrl($a['photo'], $a['name']) ?>"
                     alt="" class="adm-table-thumb"
                     onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($a['name']) ?>&size=88&background=c9a84c&color=0d0d0d'">
                <div>
                  <div style="font-weight:600;font-size:0.875rem"><?= htmlspecialchars($a['name']) ?></div>
                  <?php if ($a['is_featured']): ?><span class="adm-badge adm-badge-gold" style="font-size:.65rem">Öne Çıkan</span><?php endif; ?>
                </div>
              </div>
            </td>
            <td>
              <?php if ($a['is_active']): ?>
              <span class="adm-badge adm-badge-success"><i class="fas fa-circle" style="font-size:.4rem"></i> Aktif</span>
              <?php else: ?>
              <span class="adm-badge adm-badge-danger"><i class="fas fa-circle" style="font-size:.4rem"></i> Pasif</span>
              <?php endif; ?>
            </td>
            <td class="adm-text-muted"><?= timeAgo($a['created_at']) ?></td>
            <td>
              <a href="artist-edit.php?id=<?= $a['id'] ?>" class="adm-btn adm-btn-ghost adm-btn-sm adm-btn-icon" title="Düzenle"><i class="fas fa-pen"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div style="margin-top:16px;text-align:center">
      <a href="artists.php" class="adm-btn adm-btn-ghost adm-btn-sm">Tüm Sanatçılar <i class="fas fa-arrow-right"></i></a>
    </div>
    <?php endif; ?>
  </div>

  <!-- Son Mesajlar -->
  <div class="adm-card">
    <div class="adm-card-header">
      <div class="adm-card-title">
        <i class="fas fa-envelope"></i> Son Mesajlar
        <?php if ($unreadMsg): ?><span class="adm-badge adm-badge-danger"><?= $unreadMsg ?> yeni</span><?php endif; ?>
      </div>
      <a href="messages.php" class="adm-btn adm-btn-ghost adm-btn-sm">Tümü</a>
    </div>
    <?php if (empty($recentMessages)): ?>
    <div class="adm-empty"><i class="fas fa-envelope-open"></i><p>Henüz mesaj yok</p></div>
    <?php else: ?>
    <?php foreach ($recentMessages as $msg): ?>
    <a href="message-view.php?id=<?= $msg['id'] ?>" style="display:block;text-decoration:none">
      <div style="display:flex;gap:12px;align-items:flex-start;padding:12px 0;border-bottom:1px solid var(--adm-border);cursor:pointer">
        <div style="width:40px;height:40px;background:rgba(201,168,76,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;color:var(--adm-gold)">
          <i class="fas fa-user" style="font-size:.85rem"></i>
        </div>
        <div style="flex:1;min-width:0">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:2px">
            <span style="font-weight:<?= $msg['is_read'] ? '500' : '700' ?>;font-size:.875rem;color:var(--adm-text)">
              <?= htmlspecialchars($msg['name']) ?>
              <?php if (!$msg['is_read']): ?><span style="width:7px;height:7px;background:var(--adm-gold);border-radius:50%;display:inline-block;margin-left:5px"></span><?php endif; ?>
            </span>
            <span class="adm-text-muted" style="font-size:.72rem;flex-shrink:0"><?= timeAgo($msg['created_at']) ?></span>
          </div>
          <div style="font-size:.8rem;color:var(--adm-muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(substr($msg['message'], 0, 80)) ?>...</div>
        </div>
      </div>
    </a>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Hızlı Erişim -->
<div class="adm-card" style="margin-top:24px">
  <div class="adm-card-header">
    <div class="adm-card-title"><i class="fas fa-bolt"></i> Hızlı Erişim</div>
  </div>
  <div style="display:flex;flex-wrap:wrap;gap:10px">
    <a href="artist-add.php"  class="adm-btn adm-btn-primary"><i class="fas fa-user-plus"></i> Sanatçı Ekle</a>
    <a href="song-add.php"    class="adm-btn adm-btn-ghost"><i class="fas fa-music"></i> Şarkı Ekle</a>
    <a href="messages.php"    class="adm-btn adm-btn-ghost"><i class="fas fa-envelope"></i> Mesajlar <?php if ($unreadMsg): ?>(<?= $unreadMsg ?>)<?php endif; ?></a>
    <a href="settings.php"    class="adm-btn adm-btn-ghost"><i class="fas fa-sliders"></i> Site Ayarları</a>
    <a href="<?= SITE_URL ?>/index.php" target="_blank" class="adm-btn adm-btn-ghost"><i class="fas fa-external-link-alt"></i> Siteyi Görüntüle</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
