<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$pageTitle_adm = 'Şarkı Ekle';
$activePage    = 'songs';

$artists = $pdo->query("SELECT id, name FROM artists WHERE is_active=1 ORDER BY name ASC")->fetchAll();
$preArtist = (int)($_GET['artist'] ?? 0);

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $artistId   = (int)($_POST['artist_id']   ?? 0);
    $title      = trim($_POST['title']         ?? '');
    $ytUrl      = trim($_POST['youtube_url']   ?? '');
    $spUrl      = trim($_POST['spotify_url']   ?? '');
    $releaseDate = trim($_POST['release_date'] ?? '') ?: null;
    $featured   = isset($_POST['is_featured']) ? 1 : 0;
    $active     = isset($_POST['is_active'])   ? 1 : 0;
    $sort       = (int)($_POST['sort_order']   ?? 0);

    if (!$artistId) $errors[] = 'Sanatçı seçimi zorunludur.';
    if (!$title)    $errors[] = 'Şarkı adı zorunludur.';
    if (!$ytUrl)    $errors[] = 'YouTube linki zorunludur.';

    if (empty($errors)) {
        $cover = null;
        if (!empty($_FILES['cover_image']['name'])) {
            $cover = uploadImage($_FILES['cover_image'], 'songs');
        }
        $stmt = $pdo->prepare("INSERT INTO songs (artist_id,title,youtube_url,spotify_url,cover_image,release_date,is_featured,is_active,sort_order) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$artistId,$title,$ytUrl,$spUrl,$cover,$releaseDate,$featured,$active,$sort]);
        redirect(SITE_URL . '/admin/songs.php?added=1');
    }
}

include 'includes/header.php';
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
            <option value="">— Sanatçı Seçin —</option>
            <?php foreach ($artists as $a): ?>
            <option value="<?= $a['id'] ?>" <?= ((isset($_POST['artist_id']) ? (int)$_POST['artist_id'] : $preArtist) == $a['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($a['name']) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="adm-form-group">
          <label>Şarkı Adı <span class="req">*</span></label>
          <input type="text" name="title" value="<?= isset($_POST['title']) ? e($_POST['title']) : '' ?>" required placeholder="Şarkı adı">
        </div>

        <div class="adm-form-group">
          <label><i class="fab fa-youtube" style="color:#ff0000"></i> YouTube Linki <span class="req">*</span></label>
          <input type="url" name="youtube_url" value="<?= isset($_POST['youtube_url']) ? e($_POST['youtube_url']) : '' ?>" required placeholder="https://youtube.com/watch?v=...">
          <div class="adm-form-hint">Şarkı gömülü oynatıcı için kullanılır</div>
        </div>

        <div class="adm-form-group">
          <label><i class="fab fa-spotify" style="color:#1db954"></i> Spotify Track Linki</label>
          <input type="url" name="spotify_url" value="<?= isset($_POST['spotify_url']) ? e($_POST['spotify_url']) : '' ?>" placeholder="https://open.spotify.com/track/... (opsiyonel)">
        </div>

        <div class="adm-form-group">
          <label>Yayın Tarihi</label>
          <input type="date" name="release_date" value="<?= isset($_POST['release_date']) ? e($_POST['release_date']) : '' ?>">
        </div>
      </div>
    </div>

    <div>
      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-image"></i> Kapak Görseli (Opsiyonel)</div></div>
        <div class="adm-image-upload-box">
          <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:var(--adm-muted);margin-bottom:10px;display:block"></i>
          <p style="color:var(--adm-muted);font-size:.85rem">Boş bırakılırsa YouTube thumbnail kullanılır</p>
          <p class="adm-text-muted" style="font-size:.75rem">JPG, PNG, WebP — Max 5MB</p>
          <input type="file" name="cover_image" accept="image/*">
        </div>
      </div>

      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-toggle-on"></i> Ayarlar</div></div>

        <div class="adm-form-group">
          <div class="adm-toggle-wrap">
            <label class="adm-toggle">
              <input type="checkbox" name="is_active" checked>
              <span class="adm-toggle-slider"></span>
            </label>
            <div>
              <div style="font-size:.875rem;font-weight:600">Aktif</div>
              <div class="adm-text-muted" style="font-size:.75rem">Sitede görüntülensin mi?</div>
            </div>
          </div>
        </div>
        <div class="adm-divider"></div>
        <div class="adm-form-group">
          <div class="adm-toggle-wrap">
            <label class="adm-toggle">
              <input type="checkbox" name="is_featured">
              <span class="adm-toggle-slider"></span>
            </label>
            <div>
              <div style="font-size:.875rem;font-weight:600">Öne Çıkar</div>
              <div class="adm-text-muted" style="font-size:.75rem">Anasayfada göster</div>
            </div>
          </div>
        </div>
        <div class="adm-divider"></div>
        <div class="adm-form-group">
          <label>Sıralama</label>
          <input type="number" name="sort_order" value="<?= isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0 ?>" min="0">
          <div class="adm-form-hint">Sanatçının şarkı listesindeki sırası</div>
        </div>
      </div>

      <div style="display:flex;gap:10px">
        <button type="submit" class="adm-btn adm-btn-primary" style="flex:1;justify-content:center">
          <i class="fas fa-save"></i> Şarkıyı Kaydet
        </button>
        <a href="songs.php" class="adm-btn adm-btn-ghost">İptal</a>
      </div>
    </div>
  </div>
</form>

<?php include 'includes/footer.php'; ?>
