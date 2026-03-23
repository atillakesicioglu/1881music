<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$id   = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM songs WHERE id=?");
$stmt->execute([$id]);
$song = $stmt->fetch();
if (!$song) redirect(SITE_URL . '/admin/songs.php');

$pageTitle_adm = 'Şarkı Düzenle';
$activePage    = 'songs';
$artists       = $pdo->query("SELECT id, name FROM artists ORDER BY name ASC")->fetchAll();
$errors        = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $artistId    = (int)($_POST['artist_id']   ?? 0);
    $title       = trim($_POST['title']         ?? '');
    $ytUrl       = trim($_POST['youtube_url']   ?? '');
    $spUrl       = trim($_POST['spotify_url']   ?? '');
    $releaseDate = trim($_POST['release_date']  ?? '') ?: null;
    $featured    = isset($_POST['is_featured']) ? 1 : 0;
    $active      = isset($_POST['is_active'])   ? 1 : 0;
    $sort        = (int)($_POST['sort_order']   ?? 0);

    if (!$artistId) $errors[] = 'Sanatçı seçimi zorunludur.';
    if (!$title)    $errors[] = 'Şarkı adı zorunludur.';
    if (!$ytUrl)    $errors[] = 'YouTube linki zorunludur.';

    if (empty($errors)) {
        $cover = $song['cover_image'];

        if (isset($_POST['remove_cover']) && $_POST['remove_cover'] === '1') {
            deleteFile($cover);
            $cover = null;
        }

        if (!empty($_FILES['cover_image']['name'])) {
            $newCover = uploadImage($_FILES['cover_image'], 'songs');
            if ($newCover) {
                deleteFile($cover);
                $cover = $newCover;
            } else {
                $errors[] = 'Kapak görseli yüklenemedi.';
            }
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("UPDATE songs SET artist_id=?,title=?,youtube_url=?,spotify_url=?,cover_image=?,release_date=?,is_featured=?,is_active=?,sort_order=?,updated_at=NOW() WHERE id=?");
            $stmt->execute([$artistId,$title,$ytUrl,$spUrl,$cover,$releaseDate,$featured,$active,$sort,$id]);
            redirect(SITE_URL . '/admin/songs.php?updated=1');
        }
    }
    $song = array_merge($song, $_POST);
}

include 'includes/header.php';
$vid = getYouTubeVideoId($song['youtube_url'] ?? '');
$thumb = $song['cover_image'] ? SITE_URL . '/' . $song['cover_image'] : ($vid ? getYouTubeThumbnail($vid) : '');
?>

<?php if (!empty($errors)): ?>
<div class="adm-alert adm-alert-danger"><i class="fas fa-exclamation-circle"></i><div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div></div>
<?php endif; ?>

<div style="margin-bottom:20px">
  <a href="songs.php" class="adm-btn adm-btn-ghost adm-btn-sm"><i class="fas fa-arrow-left"></i> Geri</a>
</div>

<form method="POST" enctype="multipart/form-data">
  <div class="adm-grid-2">
    <div>
      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-music"></i> Şarkı Bilgileri</div></div>

        <div class="adm-form-group">
          <label>Sanatçı <span class="req">*</span></label>
          <select name="artist_id" required>
            <?php foreach ($artists as $a): ?>
            <option value="<?= $a['id'] ?>" <?= $song['artist_id'] == $a['id'] ? 'selected' : '' ?>><?= htmlspecialchars($a['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="adm-form-group">
          <label>Şarkı Adı <span class="req">*</span></label>
          <input type="text" name="title" value="<?= e($song['title']) ?>" required>
        </div>
        <div class="adm-form-group">
          <label><i class="fab fa-youtube" style="color:#ff0000"></i> YouTube Linki <span class="req">*</span></label>
          <input type="url" name="youtube_url" value="<?= e($song['youtube_url']) ?>" required>
        </div>
        <div class="adm-form-group">
          <label><i class="fab fa-spotify" style="color:#1db954"></i> Spotify Linki</label>
          <input type="url" name="spotify_url" value="<?= e($song['spotify_url'] ?? '') ?>" placeholder="opsiyonel">
        </div>
        <div class="adm-form-group">
          <label>Yayın Tarihi</label>
          <input type="date" name="release_date" value="<?= e($song['release_date'] ?? '') ?>">
        </div>
      </div>
    </div>

    <div>
      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-image"></i> Kapak Görseli</div></div>
        <?php if ($thumb): ?>
        <div style="margin-bottom:16px;text-align:center">
          <img src="<?= e($thumb) ?>" alt="" style="max-height:160px;border-radius:8px;border:1px solid var(--adm-border)">
          <?php if ($song['cover_image']): ?>
          <div style="margin-top:10px">
            <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;color:var(--adm-danger);font-size:.8rem">
              <input type="checkbox" name="remove_cover" value="1"> Kapak görselini kaldır
            </label>
          </div>
          <?php else: ?>
          <p class="adm-text-muted" style="font-size:.75rem;margin-top:6px">YouTube thumbnail</p>
          <?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="adm-image-upload-box">
          <i class="fas fa-cloud-upload-alt" style="font-size:1.5rem;color:var(--adm-muted);margin-bottom:8px;display:block"></i>
          <p style="color:var(--adm-muted);font-size:.82rem">Yeni kapak yükle</p>
          <input type="file" name="cover_image" accept="image/*">
        </div>
      </div>

      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-toggle-on"></i> Ayarlar</div></div>
        <div class="adm-form-group">
          <div class="adm-toggle-wrap">
            <label class="adm-toggle">
              <input type="checkbox" name="is_active" <?= $song['is_active'] ? 'checked' : '' ?>>
              <span class="adm-toggle-slider"></span>
            </label>
            <div><div style="font-size:.875rem;font-weight:600">Aktif</div></div>
          </div>
        </div>
        <div class="adm-divider"></div>
        <div class="adm-form-group">
          <div class="adm-toggle-wrap">
            <label class="adm-toggle">
              <input type="checkbox" name="is_featured" <?= $song['is_featured'] ? 'checked' : '' ?>>
              <span class="adm-toggle-slider"></span>
            </label>
            <div><div style="font-size:.875rem;font-weight:600">Öne Çıkar</div></div>
          </div>
        </div>
        <div class="adm-divider"></div>
        <div class="adm-form-group">
          <label>Sıralama</label>
          <input type="number" name="sort_order" value="<?= (int)($song['sort_order'] ?? 0) ?>" min="0">
        </div>
      </div>

      <div style="display:flex;gap:10px">
        <button type="submit" class="adm-btn adm-btn-primary" style="flex:1;justify-content:center">
          <i class="fas fa-save"></i> Kaydet
        </button>
        <a href="songs.php" class="adm-btn adm-btn-ghost">İptal</a>
      </div>
    </div>
  </div>
</form>

<?php include 'includes/footer.php'; ?>
