<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$pageTitle_adm = 'Site Ayarları';
$activePage    = 'settings';
$settings      = getAllSettings($pdo);
$success       = '';
$errors        = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tab = $_POST['tab'] ?? 'general';

    $updates = [];

    if ($tab === 'general') {
        $updates = [
            'site_title'               => trim($_POST['site_title']   ?? ''),
            'site_slogan'              => trim($_POST['site_slogan']  ?? ''),
            'footer_text'              => trim($_POST['footer_text']  ?? ''),
            'home_show_featured_artists' => isset($_POST['home_show_featured_artists']) ? '1' : '0',
            'home_show_featured_songs'   => isset($_POST['home_show_featured_songs'])   ? '1' : '0',
        ];
        // Logo yükleme
        if (!empty($_FILES['site_logo']['name'])) {
            $logo = uploadImage($_FILES['site_logo'], 'logo');
            if ($logo) {
                if ($settings['site_logo']) deleteFile($settings['site_logo']);
                $updates['site_logo'] = $logo;
            } else {
                $errors[] = 'Logo yüklenemedi. Max 5MB, JPG/PNG/WebP.';
            }
        }
        if (isset($_POST['remove_logo']) && $_POST['remove_logo'] === '1') {
            deleteFile($settings['site_logo']);
            $updates['site_logo'] = '';
        }
    }

    if ($tab === 'about') {
        $updates = [
            'about_title'   => trim($_POST['about_title']   ?? ''),
            'about_content' => trim($_POST['about_content'] ?? ''),
            'about_mission' => trim($_POST['about_mission'] ?? ''),
            'about_vision'  => trim($_POST['about_vision']  ?? ''),
        ];
        if (!empty($_FILES['about_image']['name'])) {
            $img = uploadImage($_FILES['about_image'], 'misc');
            if ($img) {
                if ($settings['about_image']) deleteFile($settings['about_image']);
                $updates['about_image'] = $img;
            }
        }
        if (isset($_POST['remove_about_image']) && $_POST['remove_about_image'] === '1') {
            deleteFile($settings['about_image']);
            $updates['about_image'] = '';
        }
    }

    if ($tab === 'contact') {
        $updates = [
            'contact_email'     => trim($_POST['contact_email']     ?? ''),
            'contact_phone'     => trim($_POST['contact_phone']     ?? ''),
            'contact_address'   => trim($_POST['contact_address']   ?? ''),
            'contact_map_embed' => trim($_POST['contact_map_embed'] ?? ''),
        ];
    }

    if ($tab === 'social') {
        $updates = [
            'social_youtube'   => trim($_POST['social_youtube']   ?? ''),
            'social_instagram' => trim($_POST['social_instagram'] ?? ''),
            'social_spotify'   => trim($_POST['social_spotify']   ?? ''),
            'social_tiktok'    => trim($_POST['social_tiktok']    ?? ''),
            'social_twitter'   => trim($_POST['social_twitter']   ?? ''),
        ];
    }

    if ($tab === 'seo') {
        $updates = [
            'seo_title'       => trim($_POST['seo_title']       ?? ''),
            'seo_description' => trim($_POST['seo_description'] ?? ''),
        ];
    }

    if (empty($errors) && !empty($updates)) {
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
        foreach ($updates as $key => $value) {
            $stmt->execute([$key, $value]);
        }
        $settings = getAllSettings($pdo);
        $success  = 'Ayarlar başarıyla kaydedildi.';
    }
}

$activeTab = $_GET['tab'] ?? 'general';
include 'includes/header.php';
?>

<?php if ($success): ?>
<div class="adm-alert adm-alert-success"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
<div class="adm-alert adm-alert-danger"><i class="fas fa-exclamation-circle"></i><div><?= implode('<br>', array_map('htmlspecialchars', $errors)) ?></div></div>
<?php endif; ?>

<!-- Tab Navigasyon -->
<div style="display:flex;gap:4px;flex-wrap:wrap;margin-bottom:24px;background:var(--adm-card);border:1px solid var(--adm-border);border-radius:var(--adm-radius);padding:6px">
  <?php
  $tabs = [
    'general' => ['fas fa-sliders', 'Genel'],
    'about'   => ['fas fa-info-circle', 'Hakkımızda'],
    'contact' => ['fas fa-envelope', 'İletişim'],
    'social'  => ['fas fa-share-alt', 'Sosyal Medya'],
    'seo'     => ['fas fa-search', 'SEO'],
  ];
  foreach ($tabs as $t => [$icon, $label]):
  ?>
  <a href="?tab=<?= $t ?>" class="adm-btn adm-btn-sm <?= $activeTab === $t ? 'adm-btn-primary' : 'adm-btn-ghost' ?>">
    <i class="<?= $icon ?>"></i> <?= $label ?>
  </a>
  <?php endforeach; ?>
</div>

<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="tab" value="<?= $activeTab ?>">

  <?php if ($activeTab === 'general'): ?>
  <div class="adm-grid-2">
    <div>
      <div class="adm-card" style="margin-bottom:16px">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-globe"></i> Site Kimliği</div></div>
        <div class="adm-form-group">
          <label>Site Başlığı</label>
          <input type="text" name="site_title" value="<?= e($settings['site_title'] ?? '1881 Music') ?>">
        </div>
        <div class="adm-form-group">
          <label>Slogan</label>
          <input type="text" name="site_slogan" value="<?= e($settings['site_slogan'] ?? '') ?>">
        </div>
        <div class="adm-form-group">
          <label>Footer Metni</label>
          <textarea name="footer_text" rows="3"><?= e($settings['footer_text'] ?? '') ?></textarea>
        </div>
      </div>

      <div class="adm-card">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-home"></i> Anasayfa Bölümleri</div></div>
        <div class="adm-form-group">
          <div class="adm-toggle-wrap">
            <label class="adm-toggle">
              <input type="checkbox" name="home_show_featured_artists" <?= ($settings['home_show_featured_artists'] ?? '1') === '1' ? 'checked' : '' ?>>
              <span class="adm-toggle-slider"></span>
            </label>
            <div><div style="font-size:.875rem;font-weight:600">Öne Çıkan Sanatçılar</div><div class="adm-text-muted" style="font-size:.75rem">Anasayfada sanatçı bölümünü göster</div></div>
          </div>
        </div>
        <div class="adm-divider"></div>
        <div class="adm-form-group">
          <div class="adm-toggle-wrap">
            <label class="adm-toggle">
              <input type="checkbox" name="home_show_featured_songs" <?= ($settings['home_show_featured_songs'] ?? '1') === '1' ? 'checked' : '' ?>>
              <span class="adm-toggle-slider"></span>
            </label>
            <div><div style="font-size:.875rem;font-weight:600">Öne Çıkan Şarkılar</div><div class="adm-text-muted" style="font-size:.75rem">Anasayfada şarkı bölümünü göster</div></div>
          </div>
        </div>
      </div>
    </div>

    <div>
      <div class="adm-card">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-image"></i> Site Logosu</div></div>
        <?php if (!empty($settings['site_logo'])): ?>
        <div style="margin-bottom:16px;text-align:center;padding:16px;background:var(--adm-bg);border-radius:8px">
          <img src="<?= SITE_URL . '/' . e($settings['site_logo']) ?>" alt="Logo" style="max-height:80px">
          <div style="margin-top:10px">
            <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;color:var(--adm-danger);font-size:.8rem">
              <input type="checkbox" name="remove_logo" value="1"> Logoyu kaldır
            </label>
          </div>
        </div>
        <?php endif; ?>
        <div class="adm-image-upload-box">
          <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:var(--adm-muted);margin-bottom:10px;display:block"></i>
          <p style="color:var(--adm-muted);font-size:.85rem"><?= $settings['site_logo'] ? 'Yeni logo yükle' : 'Logo yükle' ?></p>
          <p class="adm-text-muted" style="font-size:.75rem">PNG/WebP önerilir (şeffaf arka plan) — Max 5MB</p>
          <input type="file" name="site_logo" accept="image/*">
        </div>
      </div>
    </div>
  </div>

  <?php elseif ($activeTab === 'about'): ?>
  <div class="adm-grid-2">
    <div>
      <div class="adm-card">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-info-circle"></i> Hakkımızda İçeriği</div></div>
        <div class="adm-form-group">
          <label>Sayfa Başlığı</label>
          <input type="text" name="about_title" value="<?= e($settings['about_title'] ?? '') ?>">
        </div>
        <div class="adm-form-group">
          <label>İçerik</label>
          <textarea name="about_content" rows="10" placeholder="Her paragraf ayrı satıra yazın"><?= e($settings['about_content'] ?? '') ?></textarea>
          <div class="adm-form-hint">Her paragraf ayrı satırda görünecek şekilde girilmeli</div>
        </div>
        <div class="adm-form-group">
          <label>Misyon</label>
          <textarea name="about_mission" rows="3"><?= e($settings['about_mission'] ?? '') ?></textarea>
        </div>
        <div class="adm-form-group">
          <label>Vizyon</label>
          <textarea name="about_vision" rows="3"><?= e($settings['about_vision'] ?? '') ?></textarea>
        </div>
      </div>
    </div>
    <div>
      <div class="adm-card">
        <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-image"></i> Hakkımızda Görseli</div></div>
        <?php if (!empty($settings['about_image'])): ?>
        <div style="margin-bottom:16px;text-align:center">
          <img src="<?= SITE_URL . '/' . e($settings['about_image']) ?>" alt="" style="max-height:180px;border-radius:8px;border:1px solid var(--adm-border)">
          <div style="margin-top:10px">
            <label style="display:inline-flex;align-items:center;gap:6px;cursor:pointer;color:var(--adm-danger);font-size:.8rem">
              <input type="checkbox" name="remove_about_image" value="1"> Görseli kaldır
            </label>
          </div>
        </div>
        <?php endif; ?>
        <div class="adm-image-upload-box">
          <i class="fas fa-cloud-upload-alt" style="font-size:2rem;color:var(--adm-muted);margin-bottom:10px;display:block"></i>
          <p style="color:var(--adm-muted);font-size:.85rem">Hakkımızda görseli yükle</p>
          <input type="file" name="about_image" accept="image/*">
        </div>
      </div>
    </div>
  </div>

  <?php elseif ($activeTab === 'contact'): ?>
  <div class="adm-card" style="max-width:700px">
    <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-envelope"></i> İletişim Bilgileri</div></div>
    <div class="adm-form-group">
      <label><i class="fas fa-envelope"></i> E-Posta</label>
      <input type="email" name="contact_email" value="<?= e($settings['contact_email'] ?? '') ?>" placeholder="info@ornek.com">
    </div>
    <div class="adm-form-group">
      <label><i class="fas fa-phone"></i> Telefon</label>
      <input type="text" name="contact_phone" value="<?= e($settings['contact_phone'] ?? '') ?>" placeholder="+90 212 000 00 00">
    </div>
    <div class="adm-form-group">
      <label><i class="fas fa-map-marker-alt"></i> Adres</label>
      <textarea name="contact_address" rows="3" placeholder="Adres bilgisi"><?= e($settings['contact_address'] ?? '') ?></textarea>
    </div>
    <div class="adm-form-group">
      <label><i class="fas fa-map"></i> Google Maps Embed Kodu (Opsiyonel)</label>
      <textarea name="contact_map_embed" rows="5" placeholder='<iframe src="https://maps.google.com/..." ...></iframe>'><?= e($settings['contact_map_embed'] ?? '') ?></textarea>
      <div class="adm-form-hint">Google Maps → Paylaş → Haritayı yerleştir → HTML kodunu kopyalayın</div>
    </div>
  </div>

  <?php elseif ($activeTab === 'social'): ?>
  <div class="adm-card" style="max-width:700px">
    <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-share-alt"></i> Sosyal Medya Linkleri</div></div>
    <div class="adm-form-group">
      <label><i class="fab fa-youtube" style="color:#ff0000"></i> YouTube</label>
      <input type="url" name="social_youtube" value="<?= e($settings['social_youtube'] ?? '') ?>" placeholder="https://youtube.com/@1881-Music/videos">
    </div>
    <div class="adm-form-group">
      <label><i class="fab fa-instagram" style="color:#e1306c"></i> Instagram</label>
      <input type="url" name="social_instagram" value="<?= e($settings['social_instagram'] ?? '') ?>" placeholder="https://instagram.com/...">
    </div>
    <div class="adm-form-group">
      <label><i class="fab fa-spotify" style="color:#1db954"></i> Spotify</label>
      <input type="url" name="social_spotify" value="<?= e($settings['social_spotify'] ?? '') ?>" placeholder="https://open.spotify.com/...">
    </div>
    <div class="adm-form-group">
      <label><i class="fab fa-tiktok" style="color:#69C9D0"></i> TikTok</label>
      <input type="url" name="social_tiktok" value="<?= e($settings['social_tiktok'] ?? '') ?>" placeholder="https://tiktok.com/@...">
    </div>
    <div class="adm-form-group">
      <label><i class="fab fa-x-twitter"></i> X / Twitter</label>
      <input type="url" name="social_twitter" value="<?= e($settings['social_twitter'] ?? '') ?>" placeholder="https://x.com/...">
    </div>
  </div>

  <?php elseif ($activeTab === 'seo'): ?>
  <div class="adm-card" style="max-width:700px">
    <div class="adm-card-header"><div class="adm-card-title"><i class="fas fa-search"></i> SEO Ayarları</div></div>
    <div class="adm-alert adm-alert-info"><i class="fas fa-info-circle"></i> Bu ayarlar tüm site için genel meta tag değerlerini belirler. Sanatçı bazlı SEO için her sanatçının düzenleme sayfasını kullanın.</div>
    <div class="adm-form-group">
      <label>Site Genel Başlık</label>
      <input type="text" name="seo_title" value="<?= e($settings['seo_title'] ?? '') ?>" placeholder="1881 Music - Müzik Yapım Şirketi">
      <div class="adm-form-hint">Anasayfa meta title (maks. 60 karakter)</div>
    </div>
    <div class="adm-form-group">
      <label>Site Açıklaması</label>
      <textarea name="seo_description" rows="4" placeholder="Site genel açıklaması..."><?= e($settings['seo_description'] ?? '') ?></textarea>
      <div class="adm-form-hint">Maks. 160 karakter önerilir</div>
    </div>
  </div>
  <?php endif; ?>

  <div style="margin-top:20px">
    <button type="submit" class="adm-btn adm-btn-primary" style="padding:12px 32px">
      <i class="fas fa-save"></i> Ayarları Kaydet
    </button>
  </div>
</form>

<?php include 'includes/footer.php'; ?>
