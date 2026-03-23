<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';

$done    = false;
$errors  = [];
$newHash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? 'admin');
    $email    = trim($_POST['email']    ?? 'admin@1881music.com');
    $password = trim($_POST['password'] ?? '');

    if (strlen($password) < 6) {
        $errors[] = 'Şifre en az 6 karakter olmalıdır.';
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $check = $pdo->prepare("SELECT id FROM admin_users WHERE username=? OR email=?");
        $check->execute([$username, $email]);
        $existing = $check->fetch();

        if ($existing) {
            $stmt = $pdo->prepare("UPDATE admin_users SET username=?, email=?, password=? WHERE id=?");
            $stmt->execute([$username, $email, $hash, $existing['id']]);
            $msg = "Mevcut admin güncellendi.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO admin_users (username, email, password) VALUES (?,?,?)");
            $stmt->execute([$username, $email, $hash]);
            $msg = "Yeni admin oluşturuldu.";
        }

        $done    = true;
        $newHash = $hash;
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Admin Şifre Sıfırla</title>
<style>
  body { font-family: 'Segoe UI', sans-serif; background: #0d0d0d; color: #fff; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
  .box { background: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 12px; padding: 36px 40px; width: 100%; max-width: 420px; }
  h2 { color: #c9a84c; margin-bottom: 6px; font-size: 1.3rem; }
  p.sub { color: #666; font-size: .82rem; margin-bottom: 24px; }
  label { display: block; font-size: .82rem; color: #888; margin-bottom: 6px; font-weight: 600; }
  input { width: 100%; background: #111; border: 1px solid #333; color: #fff; padding: 10px 14px; border-radius: 8px; font-size: .9rem; margin-bottom: 16px; outline: none; box-sizing: border-box; }
  input:focus { border-color: #c9a84c; }
  button { width: 100%; background: #c9a84c; color: #000; border: none; padding: 12px; border-radius: 8px; font-size: .95rem; font-weight: 700; cursor: pointer; }
  button:hover { background: #e0c070; }
  .success { background: rgba(29,185,84,.1); border: 1px solid rgba(29,185,84,.3); color: #1db954; padding: 14px; border-radius: 8px; margin-bottom: 16px; font-size: .875rem; line-height: 1.7; }
  .error { background: rgba(229,57,53,.1); border: 1px solid rgba(229,57,53,.3); color: #e53935; padding: 14px; border-radius: 8px; margin-bottom: 16px; font-size: .875rem; }
  a.link { display: block; text-align: center; margin-top: 16px; color: #c9a84c; font-size: .9rem; text-decoration: none; }
  .warn { background: rgba(255,167,38,.1); border: 1px solid rgba(255,167,38,.3); color: #ffa726; padding: 10px 14px; border-radius: 8px; font-size: .78rem; margin-top: 16px; line-height: 1.6; }
</style>
</head>
<body>
<div class="box">
  <h2>🔑 Admin Şifre Sıfırla</h2>
  <p class="sub">Yeni kullanıcı adı ve şifre belirleyin</p>

  <?php if ($done): ?>
    <div class="success">
      ✅ <?= htmlspecialchars($msg) ?><br><br>
      <strong>Kullanıcı Adı:</strong> <?= htmlspecialchars($_POST['username']) ?><br>
      <strong>Şifre:</strong> <?= htmlspecialchars($_POST['password']) ?>
    </div>
    <a href="../admin/login.php" class="link">→ Admin Paneline Giriş Yap</a>
    <div class="warn">⚠️ Güvenlik için bu dosyayı (<code>install/reset-password.php</code>) hosting'den silmeyi unutmayın!</div>

  <?php else: ?>
    <?php if (!empty($errors)): ?>
    <div class="error"><?= htmlspecialchars($errors[0]) ?></div>
    <?php endif; ?>

    <form method="POST">
      <label>Kullanıcı Adı</label>
      <input type="text" name="username" value="admin" required>
      <label>E-Posta</label>
      <input type="email" name="email" value="admin@1881music.com">
      <label>Yeni Şifre</label>
      <input type="password" name="password" placeholder="En az 6 karakter" required autofocus>
      <button type="submit">Şifreyi Kaydet</button>
    </form>
  <?php endif; ?>
</div>
</body>
</html>
