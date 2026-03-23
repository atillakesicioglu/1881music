<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: index.php'); exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username=? OR email=? LIMIT 1");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_id']   = $user['id'];
            $_SESSION['admin_user'] = $user['username'];
            header('Location: index.php'); exit;
        } else {
            $error = 'Kullanıcı adı veya şifre hatalı.';
        }
    } else {
        $error = 'Lütfen tüm alanları doldurun.';
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Giriş — 1881 Music</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/admin.css">
</head>
<body>
<div class="adm-login-page">
  <div class="adm-login-box">
    <div class="adm-login-logo">
      <div class="adm-login-logo-name">1881 Music</div>
      <div class="adm-login-logo-sub">Yönetim Paneli</div>
    </div>

    <h2 class="adm-login-title">Giriş Yapın</h2>

    <?php if ($error): ?>
    <div class="adm-alert adm-alert-danger">
      <i class="fas fa-exclamation-circle"></i>
      <span><?= htmlspecialchars($error) ?></span>
    </div>
    <?php endif; ?>

    <form method="POST" action="">
      <div class="adm-form-group">
        <label>Kullanıcı Adı / E-Posta</label>
        <input type="text" name="username" placeholder="admin"
               value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
               autofocus required>
      </div>
      <div class="adm-form-group">
        <label>Şifre</label>
        <input type="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="adm-btn adm-btn-primary" style="width:100%;justify-content:center;padding:12px">
        <i class="fas fa-sign-in-alt"></i> Giriş Yap
      </button>
    </form>

    <div style="margin-top:20px;text-align:center">
      <a href="<?= SITE_URL ?>/index.php" class="adm-text-muted" style="font-size:0.8rem">
        <i class="fas fa-external-link-alt"></i> Siteye Geri Dön
      </a>
    </div>
  </div>
</div>
</body>
</html>
