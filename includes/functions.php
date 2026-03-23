<?php
/**
 * Tüm ayarları döndür
 */
function getAllSettings(PDO $pdo): array {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    return $settings;
}

/**
 * Tek bir ayar değeri döndür
 */
function getSetting(PDO $pdo, string $key, string $default = ''): string {
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch();
    return $result ? (string)$result['setting_value'] : $default;
}

/**
 * YouTube URL'inden video ID çıkar
 */
function getYouTubeVideoId(string $url): ?string {
    preg_match(
        '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/',
        $url,
        $matches
    );
    return $matches[1] ?? null;
}

/**
 * YouTube thumbnail URL
 */
function getYouTubeThumbnail(string $videoId, string $quality = 'hqdefault'): string {
    return "https://img.youtube.com/vi/{$videoId}/{$quality}.jpg";
}

/**
 * Resim yükleme
 */
function uploadImage(array $file, string $subfolder = 'misc'): ?string {
    if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) return null;

    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $fileType = mime_content_type($file['tmp_name']);
    if (!in_array($fileType, $allowedTypes)) return null;

    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) return null;

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = uniqid('img_', true) . '.' . $extension;
    $uploadDir = UPLOAD_PATH . $subfolder . DIRECTORY_SEPARATOR;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $destination = $uploadDir . $filename;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return 'uploads/' . $subfolder . '/' . $filename;
    }
    return null;
}

/**
 * Dosya sil
 */
function deleteFile(?string $path): void {
    if (!$path) return;
    $fullPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $path), DIRECTORY_SEPARATOR);
    if (file_exists($fullPath)) {
        unlink($fullPath);
    }
}

/**
 * XSS temizleme
 */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Yönlendirme
 */
function redirect(string $url): never {
    header("Location: $url");
    exit;
}

/**
 * Admin oturum kontrolü
 */
function isAdmin(): bool {
    return isset($_SESSION['admin_id']) && (int)$_SESSION['admin_id'] > 0;
}

/**
 * Admin girişi zorunlu kıl
 */
function requireAdmin(): void {
    if (!isAdmin()) {
        redirect(SITE_URL . '/admin/login.php');
    }
}

/**
 * Tarih formatlama (Türkçe)
 */
function formatDate(string $datetime, bool $withTime = false): string {
    $turkishMonths = [
        1 => 'Ocak', 'Şubat', 'Mart', 'Nisan', 'Mayıs', 'Haziran',
        'Temmuz', 'Ağustos', 'Eylül', 'Ekim', 'Kasım', 'Aralık'
    ];
    $ts = strtotime($datetime);
    $day   = date('j', $ts);
    $month = $turkishMonths[(int)date('n', $ts)];
    $year  = date('Y', $ts);
    $result = "$day $month $year";
    if ($withTime) $result .= ' ' . date('H:i', $ts);
    return $result;
}

/**
 * Ne kadar önce (Türkçe)
 */
function timeAgo(string $datetime): string {
    $now  = time();
    $then = strtotime($datetime);
    $diff = $now - $then;

    if ($diff < 60)        return 'Az önce';
    if ($diff < 3600)      return floor($diff / 60) . ' dakika önce';
    if ($diff < 86400)     return floor($diff / 3600) . ' saat önce';
    if ($diff < 604800)    return floor($diff / 86400) . ' gün önce';
    return formatDate($datetime);
}

/**
 * Slug oluştur (Türkçe karakter dönüşümü)
 */
function createSlug(string $text): string {
    $turkishChars = ['ş','Ş','ı','İ','ğ','Ğ','ü','Ü','ö','Ö','ç','Ç'];
    $latinChars   = ['s','s','i','i','g','g','u','u','o','o','c','c'];
    $text = str_replace($turkishChars, $latinChars, $text);
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Aktif menü öğesi CSS sınıfı
 */
function activeClass(string $page, string $current): string {
    return $page === $current ? 'active' : '';
}

/**
 * Fotoğraf URL'ini döndür (yoksa placeholder)
 */
function artistPhotoUrl(?string $photo, string $name = ''): string {
    if ($photo && file_exists(dirname(__DIR__) . DIRECTORY_SEPARATOR . $photo)) {
        return SITE_URL . '/' . $photo;
    }
    $initials = strtoupper(substr($name, 0, 2));
    return "https://ui-avatars.com/api/?name=" . urlencode($name) . "&size=400&background=c9a84c&color=0d0d0d&font-size=0.4&bold=true";
}
