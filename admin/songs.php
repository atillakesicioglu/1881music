<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$pageTitle_adm = 'Şarkılar';
$activePage    = 'songs';

$filterArtist = (int)($_GET['artist'] ?? 0);

if ($filterArtist) {
    $stmt = $pdo->prepare("SELECT s.*, a.name AS artist_name, a.slug AS artist_slug FROM songs s JOIN artists a ON s.artist_id=a.id WHERE s.artist_id=? ORDER BY s.sort_order ASC, s.created_at DESC");
    $stmt->execute([$filterArtist]);
} else {
    $stmt = $pdo->query("SELECT s.*, a.name AS artist_name, a.slug AS artist_slug FROM songs s JOIN artists a ON s.artist_id=a.id ORDER BY a.name ASC, s.sort_order ASC");
}
$songs = $stmt->fetchAll();

$artists = $pdo->query("SELECT id, name FROM artists ORDER BY name ASC")->fetchAll();

include 'includes/header.php';

$selectedArtistName = '';
if ($filterArtist) {
    foreach ($artists as $a) {
        if ($a['id'] == $filterArtist) { $selectedArtistName = $a['name']; break; }
    }
}
?>

<?php if (isset($_GET['added'])): ?>
<div class="adm-alert adm-alert-success"><i class="fas fa-check-circle"></i> Şarkı başarıyla eklendi.</div>
<?php elseif (isset($_GET['updated'])): ?>
<div class="adm-alert adm-alert-success"><i class="fas fa-check-circle"></i> Şarkı başarıyla güncellendi.</div>
<?php elseif (isset($_GET['deleted'])): ?>
<div class="adm-alert adm-alert-warning"><i class="fas fa-trash"></i> Şarkı silindi.</div>
<?php endif; ?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px">
  <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
    <?php if ($filterArtist): ?>
    <a href="songs.php" class="adm-btn adm-btn-ghost adm-btn-sm"><i class="fas fa-times"></i> Filtreyi Kaldır</a>
    <span class="adm-badge adm-badge-gold"><?= htmlspecialchars($selectedArtistName) ?></span>
    <?php endif; ?>
    <span class="adm-text-muted"><?= count($songs) ?> şarkı</span>

    <form method="GET" style="display:flex;gap:8px;align-items:center">
      <select name="artist" onchange="this.form.submit()" style="background:var(--adm-card);border:1px solid var(--adm-border);color:var(--adm-text);padding:7px 12px;border-radius:var(--adm-radius);font-size:.82rem;cursor:pointer">
        <option value="">— Sanatçıya Göre Filtrele —</option>
        <?php foreach ($artists as $a): ?>
        <option value="<?= $a['id'] ?>" <?= $filterArtist == $a['id'] ? 'selected' : '' ?>><?= htmlspecialchars($a['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </form>
  </div>
  <a href="song-add.php<?= $filterArtist ? '?artist='.$filterArtist : '' ?>" class="adm-btn adm-btn-primary">
    <i class="fas fa-plus"></i> Yeni Şarkı
  </a>
</div>

<div class="adm-card">
  <?php if (empty($songs)): ?>
  <div class="adm-empty">
    <i class="fas fa-music"></i>
    <p>Henüz şarkı yok. <a href="song-add.php">Şarkı ekleyin.</a></p>
  </div>
  <?php else: ?>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr>
          <th>Şarkı</th>
          <th>Sanatçı</th>
          <th>Platformlar</th>
          <th>Yayın</th>
          <th>Sıra</th>
          <th>Öne Çıkan</th>
          <th>Durum</th>
          <th>İşlemler</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($songs as $song):
          $vid = getYouTubeVideoId($song['youtube_url']);
          $thumb = $song['cover_image'] ? SITE_URL . '/' . $song['cover_image'] : ($vid ? getYouTubeThumbnail($vid, 'default') : '');
        ?>
        <tr>
          <td>
            <div style="display:flex;align-items:center;gap:10px">
              <?php if ($thumb): ?>
              <img src="<?= e($thumb) ?>" alt="" class="adm-table-thumb" onerror="this.style.display='none'">
              <?php else: ?>
              <div class="adm-table-thumb" style="background:var(--adm-card2);display:flex;align-items:center;justify-content:center;color:var(--adm-muted)"><i class="fas fa-music"></i></div>
              <?php endif; ?>
              <div style="font-weight:600;font-size:.875rem"><?= htmlspecialchars($song['title']) ?></div>
            </div>
          </td>
          <td>
            <a href="songs.php?artist=<?= $song['artist_id'] ?>" class="adm-text-muted" style="font-size:.82rem">
              <?= htmlspecialchars($song['artist_name']) ?>
            </a>
          </td>
          <td>
            <div style="display:flex;gap:8px;align-items:center">
              <?php if ($song['youtube_url']): ?>
              <a href="<?= e($song['youtube_url']) ?>" target="_blank" style="color:#ff0000" title="YouTube"><i class="fab fa-youtube"></i></a>
              <?php endif; ?>
              <?php if ($song['spotify_url']): ?>
              <a href="<?= e($song['spotify_url']) ?>" target="_blank" style="color:#1db954" title="Spotify"><i class="fab fa-spotify"></i></a>
              <?php endif; ?>
            </div>
          </td>
          <td class="adm-text-muted" style="font-size:.8rem;white-space:nowrap">
            <?= $song['release_date'] ? formatDate($song['release_date']) : '—' ?>
          </td>
          <td class="adm-text-muted" style="text-align:center"><?= $song['sort_order'] ?></td>
          <td>
            <?php if ($song['is_featured']): ?>
            <span class="adm-badge adm-badge-gold"><i class="fas fa-star"></i></span>
            <?php else: ?><span class="adm-text-muted">—</span><?php endif; ?>
          </td>
          <td>
            <?php if ($song['is_active']): ?>
            <span class="adm-badge adm-badge-success"><i class="fas fa-circle" style="font-size:.4rem"></i> Aktif</span>
            <?php else: ?>
            <span class="adm-badge adm-badge-danger"><i class="fas fa-circle" style="font-size:.4rem"></i> Pasif</span>
            <?php endif; ?>
          </td>
          <td>
            <div style="display:flex;gap:5px">
              <a href="song-edit.php?id=<?= $song['id'] ?>" class="adm-btn adm-btn-ghost adm-btn-sm adm-btn-icon" title="Düzenle">
                <i class="fas fa-pen"></i>
              </a>
              <button onclick="confirmDelete('song-delete.php?id=<?= $song['id'] ?>', '\"<?= htmlspecialchars($song['title'], ENT_QUOTES) ?>\" şarkısını silmek istiyor musunuz?')"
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
