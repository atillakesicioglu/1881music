<?php
// ============================================================
// Veritabanı Ayarları - Kendi bilgilerinize göre güncelleyin
// ============================================================
define('DB_HOST', 'localhost');
define('DB_NAME', '');
define('DB_USER', '');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Site URL'i (sondaki / olmadan)
define('SITE_URL', 'https://1881music.com');

// Upload dizinleri
define('UPLOAD_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR);
define('UPLOAD_URL', SITE_URL . '/uploads/');

// PDO bağlantısı
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $pdoOptions = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $pdoOptions);
} catch (PDOException $e) {
    die('
    <!DOCTYPE html><html lang="tr"><head>
    <meta charset="UTF-8"><title>Bağlantı Hatası</title>
    <style>body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;height:100vh;background:#0d0d0d;color:#fff;margin:0}
    .box{background:#1a1a1a;border:1px solid #c9a84c;padding:30px 40px;border-radius:8px;max-width:500px;text-align:center}
    h2{color:#c9a84c}code{background:#111;padding:4px 8px;border-radius:4px;font-size:13px}</style>
    </head><body><div class="box">
    <h2>⚠ Veritabanı Bağlantı Hatası</h2>
    <p>' . htmlspecialchars($e->getMessage()) . '</p>
    <p>Lütfen <code>config/database.php</code> dosyasını düzenleyin ve<br><code>install/setup.sql</code> dosyasını import edin.</p>
    </div></body></html>');
}
