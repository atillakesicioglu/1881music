<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$pageTitle_adm = 'İletişim Mesajları';
$activePage    = 'messages';

// Toplu işlemler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mark_all_read'])) {
        $pdo->exec("UPDATE contact_messages SET is_read=1");
    }
}

$filter = $_GET['filter'] ?? 'all';
if ($filter === 'unread') {
    $messages = $pdo->query("SELECT * FROM contact_messages WHERE is_read=0 ORDER BY created_at DESC")->fetchAll();
} else {
    $messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
}

$unread = (int)$pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn();

include 'includes/header.php';
?>

<?php if (isset($_GET['deleted'])): ?>
<div class="adm-alert adm-alert-warning"><i class="fas fa-trash"></i> Mesaj silindi.</div>
<?php endif; ?>

<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px">
  <div style="display:flex;gap:8px;align-items:center">
    <a href="messages.php" class="adm-btn adm-btn-ghost adm-btn-sm <?= $filter === 'all' ? 'adm-btn-primary' : '' ?>">
      Tümü (<?= count($messages) ?>)
    </a>
    <a href="messages.php?filter=unread" class="adm-btn adm-btn-ghost adm-btn-sm <?= $filter === 'unread' ? 'adm-btn-primary' : '' ?>">
      Okunmamış <?php if ($unread): ?><span class="adm-nav-badge" style="position:static;margin-left:4px"><?= $unread ?></span><?php endif; ?>
    </a>
  </div>
  <?php if ($unread > 0): ?>
  <form method="POST">
    <button type="submit" name="mark_all_read" class="adm-btn adm-btn-ghost adm-btn-sm">
      <i class="fas fa-check-double"></i> Tümünü Okundu İşaretle
    </button>
  </form>
  <?php endif; ?>
</div>

<div class="adm-card">
  <?php if (empty($messages)): ?>
  <div class="adm-empty">
    <i class="fas fa-envelope-open"></i>
    <p>Henüz mesaj yok</p>
  </div>
  <?php else: ?>
  <div class="adm-table-wrap">
    <table class="adm-table">
      <thead>
        <tr><th>Gönderen</th><th>E-Posta</th><th>Mesaj</th><th>Tarih</th><th>Durum</th><th>İşlemler</th></tr>
      </thead>
      <tbody>
        <?php foreach ($messages as $msg): ?>
        <tr style="<?= !$msg['is_read'] ? 'background:rgba(201,168,76,0.03)' : '' ?>">
          <td>
            <div style="font-weight: <?= $msg['is_read'] ? '500' : '700' ?>">
              <?= htmlspecialchars($msg['name']) ?>
              <?php if (!$msg['is_read']): ?>
              <span style="width:7px;height:7px;background:var(--adm-gold);border-radius:50%;display:inline-block;margin-left:6px;vertical-align:middle"></span>
              <?php endif; ?>
            </div>
          </td>
          <td>
            <a href="mailto:<?= e($msg['email']) ?>" class="adm-text-muted" style="font-size:.82rem"><?= e($msg['email']) ?></a>
          </td>
          <td>
            <span style="color:var(--adm-muted);font-size:.82rem"><?= htmlspecialchars(substr($msg['message'], 0, 80)) ?>...</span>
          </td>
          <td class="adm-text-muted" style="font-size:.78rem;white-space:nowrap"><?= timeAgo($msg['created_at']) ?></td>
          <td>
            <?php if ($msg['is_read']): ?>
            <span class="adm-badge adm-badge-success">Okundu</span>
            <?php else: ?>
            <span class="adm-badge adm-badge-warning">Yeni</span>
            <?php endif; ?>
          </td>
          <td>
            <div style="display:flex;gap:5px">
              <a href="message-view.php?id=<?= $msg['id'] ?>" class="adm-btn adm-btn-ghost adm-btn-sm adm-btn-icon" title="Görüntüle">
                <i class="fas fa-eye"></i>
              </a>
              <button onclick="confirmDelete('message-delete.php?id=<?= $msg['id'] ?>', 'Bu mesajı silmek istiyor musunuz?')"
                      class="adm-btn adm-btn-danger adm-btn-sm adm-btn-icon" title="Sil">
                <i class="fas fa-trash"></i>
              </button>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
