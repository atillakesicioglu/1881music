<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id) $pdo->prepare("DELETE FROM contact_messages WHERE id=?")->execute([$id]);
redirect(SITE_URL . '/admin/messages.php?deleted=1');
