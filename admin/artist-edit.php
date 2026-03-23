<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$id     = (int)($_GET['id'] ?? 0);
$artist = $id ? $pdo->prepare("SELECT * FROM artists WHERE id=?") : null;
if ($artist) { $artist->execute([$id]); $artist = $artist->fetch(); }
if (!$artist) { redirect(SITE_URL . '/admin/artists.php'); }

$pageTitle_adm = 'Sanatçı Düzenle: ' . htmlspecialchars($artist['name']);
$activePage    = 'artists';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']          ?? '');
    $shortBio  = trim($_POST['short_bio']     ?? '');
    $longBio   = trim($_POST['long_bio']      ?? '');
    $spotify   = trim($_POST['spotify_url']   ?? '');
    $youtube   = trim($_POST['youtube_url']   ?? '');
    $instagram = trim($_POST['instagram_url'] ?? '');
    $tiktok    = trim($_POST['tiktok_url']    ?? '');
    $twitter   = trim($_POST['twitter_url']   ?? '');
    $featured  = isset($_POST['is_featured']) ? 1 : 0;
    $active    = isset($_POST['is_active'])   ? 1 : 0;
    $sort      = (int)($_POST['sort_order']   ?? 0);
    $seoTitle  = trim($_POST['seo_title']     ?? '');
    $seoDesc   = trim($_POST['seo_description'] ?? '');

    if (!$name) $errors[] = 'Sanatçı adı zorunludur.';

    if (empty($errors)) {
        $photo = $artist['photo'];

        if (isset($_POST['remove_photo']) && $_POST['remove_photo'] === '1') {
            deleteFile($photo);
            $photo = null;
        }

        if (!empty($_FILES['photo']['name'])) {
            $newPhoto = uploadImage($_FILES['photo'], 'artists');
            if ($newPhoto) {
                deleteFile($photo);
                $photo = $newPhoto;
            } else {
                $errors[] = 'Fotoğraf yüklenemedi.';
            }
        }

        if (empty($errors)) {
            // Slug güncelle (ad değiştiyse)
            $slug = $artist['slug'];
            if ($name !== $artist['name']) {
                $slug = createSlug($name);
                $check = $pdo->prepare("SELECT id FROM artists WHERE slug=? AND id!=?");
                $check->execute([$slug, $id]);
                if ($check->fetch()) $slug .= '-' . time();
            }

            $stmt = $pdo->prepare("UPDATE artists SET name=?,slug=?,short_bio=?,long_bio=?,photo=?,spotify_url=?,youtube_url=?,instagram_url=?,tiktok_url=?,twitter_url=?,is_featured=?,is_active=?,sort_order=?,seo_title=?,seo_description=?,updated_at=NOW() WHERE id=?");
            $stmt->execute([$name,$slug,$shortBio,$longBio,$photo,$spotify,$youtube,$instagram,$tiktok,$twitter,$featured,$active,$sort,$seoTitle,$seoDesc,$id]);
            redirect(SITE_URL . '/admin/artists.php?updated=1');
        }
    }
    // Re-populate artist with form data on error
    $artist = array_merge($artist, $_POST);
}

include 'includes/header.php';
?>

<?php if (!empty($errors)): ?>
<div class="adm-alert adm-alert-danger"><i class="fas fa-exclamation-circle"></i><div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div></div>
<?php endif; ?>

<div style="display:flex;align-items:center;gap:10px;margin-bottom:20px">
  <a href="artists.php" class="adm-btn adm-btn-ghost adm-btn-sm"><i class="fas fa-arrow-left"></i> Geri</a>
  <a href="<?= SITE_URL ?>/sanatci-detay.php?slug=<?= e($artist['slug']) ?>" target="_blank" class="adm-btn adm-btn-ghost adm-btn-sm"><i class="fas fa-eye"></i> Önizle</a>
  <a href="songs.php?artist=<?= $id ?>" class="adm-btn adm-btn-ghost adm-btn-sm"><i class="fas fa-music"></i> Şarkıları</a>
</div>

<form method="POST" enctype="multipart/form-data">
  <div class="adm-grid-2">
    <div>
      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-user"></i> Temel Bilgiler</div></div>
        <div class="adm-form-group">
          <label>Ad <span class="req">*</span></label>
          <input type="text" name="name" value="<?= e($artist['name']) ?>" required>
        </div>
        <div class="adm-form-group">
          <label>Kısa Bio</label>
          <textarea name="short_bio" rows="3"><?= e($artist['short_bio'] ?? '') ?></textarea>
        </div>
        <div class="adm-form-group">
          <label>Uzun Bio</label>
          <textarea name="long_bio" rows="7"><?= e($artist['long_bio'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-share-alt"></i> Sosyal Medya</div></div>
        <div class="adm-form-group">
          <label><i class="fab fa-spotify" style="color:#1db954"></i> Spotify</label>
          <input type="url" name="spotify_url" value="<?= e($artist['spotify_url'] ?? '') ?>" placeholder="https://open.spotify.com/artist/...">
        </div>
        <div class="adm-form-group">
          <label><i class="fab fa-youtube" style="color:#ff0000"></i> YouTube</label>
          <input type="url" name="youtube_url" value="<?= e($artist['youtube_url'] ?? '') ?>" placeholder="https://youtube.com/@...">
        </div>
        <div class="adm-form-group">
          <label><i class="fab fa-instagram" style="color:#e1306c"></i> Instagram</label>
          <input type="url" name="instagram_url" value="<?= e($artist['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/...">
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label><i class="fab fa-tiktok" style="color:#69C9D0"></i> TikTok</label>
            <input type="url" name="tiktok_url" value="<?= e($artist['tiktok_url'] ?? '') ?>" placeholder="https://tiktok.com/@...">
          </div>
          <div class="adm-form-group">
            <label><i class="fab fa-x-twitter"></i> X / Twitter</label>
            <input type="url" name="twitter_url" value="<?= e($artist['twitter_url'] ?? '') ?>" placeholder="https://x.com/...">
          </div>
        </div>
      </div>

      <div class="adm-card">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-search"></i> SEO</div></div>
        <div class="adm-form-group">
          <label>SEO Başlık</label>
          <input type="text" name="seo_title" value="<?= e($artist['seo_title'] ?? '') ?>">
        </div>
        <div class="adm-form-group">
          <label>SEO Açıklama</label>
          <textarea name="seo_description" rows="3"><?= e($artist['seo_description'] ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <div>
      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-image"></i> Fotoğraf</div></div>
        <?php if ($artist['photo'] && file_exists(dirname(__DIR__) . '/' . $artist['photo'])): ?>
        <div style="margin-bottom:16px;text-align:center">
          <img src="<?= artistPhotoUrl($artist['photo'], $artist['name']) ?>"
               alt="" style="max-height:180px;border-radius:8px;border:1px solid var(--adm-border)">
          <div style="margin-top:10px">
            <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;color:var(--adm-danger);font-size:.8rem">
              <input type="checkbox" name="remove_photo" value="1"> Mevcut fotoğrafı kaldır
            </label>
          </div>
        </div>
        <?php endif; ?>
        <div class="adm-image-upload-box">
          <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:var(--adm-muted);margin-bottom:10px;display:block"></i>
          <p style="color:var(--adm-muted);font-size:.85rem">Yeni fotoğraf yükle</p>
          <p class="adm-text-muted" style="font-size:.75rem">JPG, PNG, WebP — Max 5MB</p>
          <input type="file" name="photo" accept="image/*">
        </div>
      </div>

      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-toggle-on"></i> Ayarlar</div></div>
        <div class="adm-form-group">
          <div class="adm-toggle-wrap">
            <label class="adm-toggle">
              <input type="checkbox" name="is_active" <?= $artist['is_active'] ? 'checked' : '' ?>>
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
              <input type="checkbox" name="is_featured" <?= $artist['is_featured'] ? 'checked' : '' ?>>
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
          <input type="number" name="sort_order" value="<?= (int)($artist['sort_order'] ?? 0) ?>" min="0">
        </div>
      </div>

      <div style="display:flex;gap:10px">
        <button type="submit" class="adm-btn adm-btn-primary" style="flex:1;justify-content:center">
          <i class="fas fa-save"></i> Kaydet
        </button>
        <a href="artists.php" class="adm-btn adm-btn-ghost">İptal</a>
      </div>
    </div>
  </div>
</form>

<?php include 'includes/footer.php'; ?>
