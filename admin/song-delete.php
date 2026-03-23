<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL . '/admin/songs.php');

$stmt = $pdo->prepare("SELECT * FROM songs WHERE id=?");
$stmt->execute([$id]);
$song = $stmt->fetch();

if ($song) {
    if ($song['cover_image']) deleteFile($song['cover_image']);
    $pdo->prepare("DELETE FROM songs WHERE id=?")->execute([$id]);
}

redirect(SITE_URL . '/admin/songs.php?deleted=1');
