<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$pageTitle_adm = 'Sanatçı Ekle';
$activePage    = 'artists';

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name      = trim($_POST['name']        ?? '');
    $shortBio  = trim($_POST['short_bio']   ?? '');
    $longBio   = trim($_POST['long_bio']    ?? '');
    $spotify   = trim($_POST['spotify_url'] ?? '');
    $youtube   = trim($_POST['youtube_url'] ?? '');
    $instagram = trim($_POST['instagram_url'] ?? '');
    $tiktok    = trim($_POST['tiktok_url']  ?? '');
    $twitter   = trim($_POST['twitter_url'] ?? '');
    $featured  = isset($_POST['is_featured']) ? 1 : 0;
    $active    = isset($_POST['is_active'])   ? 1 : 0;
    $sort      = (int)($_POST['sort_order'] ?? 0);
    $seoTitle  = trim($_POST['seo_title']   ?? '');
    $seoDesc   = trim($_POST['seo_description'] ?? '');

    if (!$name) $errors[] = 'Sanatçı adı zorunludur.';

    if (empty($errors)) {
        $slug = createSlug($name);
        // Slug çakışma kontrolü
        $check = $pdo->prepare("SELECT id FROM artists WHERE slug=?");
        $check->execute([$slug]);
        if ($check->fetch()) $slug .= '-' . time();

        $photo = null;
        if (!empty($_FILES['photo']['name'])) {
            $photo = uploadImage($_FILES['photo'], 'artists');
            if (!$photo) $errors[] = 'Fotoğraf yüklenemedi. JPG/PNG/WebP formatı, max 5MB.';
        }

        if (empty($errors)) {
            $stmt = $pdo->prepare("INSERT INTO artists (name,slug,short_bio,long_bio,photo,spotify_url,youtube_url,instagram_url,tiktok_url,twitter_url,is_featured,is_active,sort_order,seo_title,seo_description) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$name,$slug,$shortBio,$longBio,$photo,$spotify,$youtube,$instagram,$tiktok,$twitter,$featured,$active,$sort,$seoTitle,$seoDesc]);
            redirect(SITE_URL . '/admin/artists.php?added=1');
        }
    }
}

include 'includes/header.php';
?>

<?php if (!empty($errors)): ?>
<div class="adm-alert adm-alert-danger"><i class="fas fa-exclamation-circle"></i><div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div></div>
<?php endif; ?>

<div style="display:flex;align-items:center;gap:10px;margin-bottom:20px">
  <a href="artists.php" class="adm-btn adm-btn-ghost adm-btn-sm"><i class="fas fa-arrow-left"></i> Geri</a>
</div>

<form method="POST" enctype="multipart/form-data">
  <div class="adm-grid-2">

    <!-- Sol Kolon -->
    <div>
      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-user"></i> Temel Bilgiler</div></div>

        <div class="adm-form-group">
          <label>Ad <span class="req">*</span></label>
          <input type="text" name="name" value="<?= isset($_POST['name']) ? e($_POST['name']) : '' ?>" required placeholder="Sanatçı adı">
        </div>
        <div class="adm-form-group">
          <label>Kısa Bio</label>
          <textarea name="short_bio" rows="3" placeholder="Kısa tanıtım (kart görünümünde kullanılır)"><?= isset($_POST['short_bio']) ? e($_POST['short_bio']) : '' ?></textarea>
        </div>
        <div class="adm-form-group">
          <label>Uzun Bio</label>
          <textarea name="long_bio" rows="7" placeholder="Detaylı biyografi (profil sayfasında gösterilir)"><?= isset($_POST['long_bio']) ? e($_POST['long_bio']) : '' ?></textarea>
        </div>
      </div>

      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-share-alt"></i> Sosyal Medya Linkleri</div></div>
        <div class="adm-form-group">
          <label><i class="fab fa-spotify" style="color:#1db954"></i> Spotify Artist</label>
          <input type="url" name="spotify_url" value="<?= isset($_POST['spotify_url']) ? e($_POST['spotify_url']) : '' ?>" placeholder="https://open.spotify.com/artist/...">
        </div>
        <div class="adm-form-group">
          <label><i class="fab fa-youtube" style="color:#ff0000"></i> YouTube</label>
          <input type="url" name="youtube_url" value="<?= isset($_POST['youtube_url']) ? e($_POST['youtube_url']) : '' ?>" placeholder="https://youtube.com/@...">
        </div>
        <div class="adm-form-group">
          <label><i class="fab fa-instagram" style="color:#e1306c"></i> Instagram</label>
          <input type="url" name="instagram_url" value="<?= isset($_POST['instagram_url']) ? e($_POST['instagram_url']) : '' ?>" placeholder="https://instagram.com/...">
        </div>
        <div class="adm-form-row">
          <div class="adm-form-group">
            <label><i class="fab fa-tiktok" style="color:#69C9D0"></i> TikTok</label>
            <input type="url" name="tiktok_url" value="<?= isset($_POST['tiktok_url']) ? e($_POST['tiktok_url']) : '' ?>" placeholder="https://tiktok.com/@...">
          </div>
          <div class="adm-form-group">
            <label><i class="fab fa-x-twitter" style="color:#aaa"></i> X / Twitter</label>
            <input type="url" name="twitter_url" value="<?= isset($_POST['twitter_url']) ? e($_POST['twitter_url']) : '' ?>" placeholder="https://x.com/...">
          </div>
        </div>
      </div>

      <div class="adm-card">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-search"></i> SEO</div></div>
        <div class="adm-form-group">
          <label>SEO Başlık</label>
          <input type="text" name="seo_title" value="<?= isset($_POST['seo_title']) ? e($_POST['seo_title']) : '' ?>" placeholder="Boş bırakılırsa sanatçı adı kullanılır">
        </div>
        <div class="adm-form-group">
          <label>SEO Açıklama</label>
          <textarea name="seo_description" rows="3" placeholder="Arama motoru açıklaması"><?= isset($_POST['seo_description']) ? e($_POST['seo_description']) : '' ?></textarea>
        </div>
      </div>
    </div>

    <!-- Sağ Kolon -->
    <div>
      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-image"></i> Fotoğraf</div></div>
        <div class="adm-image-upload-box">
          <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:var(--adm-muted);margin-bottom:10px;display:block"></i>
          <p style="color:var(--adm-muted);font-size:.85rem;margin-bottom:6px">Tıklayın veya sürükleyin</p>
          <p class="adm-text-muted" style="font-size:.75rem">JPG, PNG, WebP — Max 5MB</p>
          <input type="file" name="photo" accept="image/*">
        </div>
      </div>

      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-toggle-on"></i> Ayarlar</div></div>

        <div class="adm-form-group">
          <div class="adm-toggle-wrap">
            <label class="adm-toggle">
              <input type="checkbox" name="is_active" <?= !isset($_POST['is_active']) || isset($_POST['is_active']) ? 'checked' : '' ?>>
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
              <input type="checkbox" name="is_featured" <?= isset($_POST['is_featured']) ? 'checked' : '' ?>>
              <span class="adm-toggle-slider"></span>
            </label>
            <div>
              <div style="font-size:.875rem;font-weight:600">Öne Çıkar</div>
              <div class="adm-text-muted" style="font-size:.75rem">Anasayfada gösterilsin mi?</div>
            </div>
          </div>
        </div>

        <div class="adm-divider"></div>

        <div class="adm-form-group">
          <label>Sıralama</label>
          <input type="number" name="sort_order" value="<?= isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0 ?>" min="0">
          <div class="adm-form-hint">Küçük sayı = önce görünür</div>
        </div>
      </div>

      <div style="display:flex;gap:10px">
        <button type="submit" class="adm-btn adm-btn-primary" style="flex:1;justify-content:center">
          <i class="fas fa-save"></i> Sanatçıyı Kaydet
        </button>
        <a href="artists.php" class="adm-btn adm-btn-ghost">İptal</a>
      </div>
    </div>
  </div>
</form>

<?php include 'includes/footer.php'; ?>
