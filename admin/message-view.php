<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$id   = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE id=?");
$stmt->execute([$id]);
$msg  = $stmt->fetch();
if (!$msg) redirect(SITE_URL . '/admin/messages.php');

// Okundu işaretle
if (!$msg['is_read']) {
    $pdo->prepare("UPDATE contact_messages SET is_read=1 WHERE id=?")->execute([$id]);
}

$pageTitle_adm = 'Mesaj Detayı';
$activePage    = 'messages';
include 'includes/header.php';
?>

<div style="display:flex;align-items:center;gap:10px;margin-bottom:20px">
  <a href="messages.php" class="adm-btn adm-btn-ghost adm-btn-sm"><i class="fas fa-arrow-left"></i> Mesajlara Dön</a>
  <button onclick="confirmDelete('message-delete.php?id=<?= $id ?>', 'Bu mesajı silmek istiyor musunuz?')"
          class="adm-btn adm-btn-danger adm-btn-sm"><i class="fas fa-trash"></i> Sil</button>
</div>

<div class="adm-card">
  <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:16px;margin-bottom:24px;padding-bottom:20px;border-bottom:1px solid var(--adm-border)">
    <div style="display:flex;gap:14px;align-items:flex-start">
      <div style="width:52px;height:52px;background:rgba(201,168,76,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.3rem;color:var(--adm-gold)">
        <i class="fas fa-user"></i>
      </div>
      <div>
        <div style="font-size:1.1rem;font-weight:700"><?= htmlspecialchars($msg['name']) ?></div>
        <a href="mailto:<?= e($msg['email']) ?>" style="color:var(--adm-gold);font-size:.875rem"><?= e($msg['email']) ?></a>
      </div>
    </div>
    <div style="text-align:right">
      <div class="adm-text-muted" style="font-size:.78rem"><?= formatDate($msg['created_at'], true) ?></div>
      <div class="adm-text-muted" style="font-size:.72rem;margin-top:4px"><?= timeAgo($msg['created_at']) ?></div>
    </div>
  </div>

  <div class="adm-msg-bubble"><?= nl2br(htmlspecialchars($msg['message'])) ?></div>

  <div style="margin-top:20px;display:flex;gap:10px">
    <a href="mailto:<?= e($msg['email']) ?>" class="adm-btn adm-btn-primary">
      <i class="fas fa-reply"></i> <?= e($msg['email']) ?>'e Yanıt Ver
    </a>
    <a href="messages.php" class="adm-btn adm-btn-ghost">Geri Dön</a>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
