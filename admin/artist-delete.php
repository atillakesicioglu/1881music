<?php
session_start();
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { redirect(SITE_URL . '/admin/artists.php'); }

$stmt = $pdo->prepare("SELECT * FROM artists WHERE id=?");
$stmt->execute([$id]);
$artist = $stmt->fetch();

if ($artist) {
    // Şarkı kapak görsellerini sil
    $songs = $pdo->prepare("SELECT cover_image FROM songs WHERE artist_id=?");
    $songs->execute([$id]);
    foreach ($songs->fetchAll() as $song) {
        if ($song['cover_image']) deleteFile($song['cover_image']);
    }
    // Sanatçı fotoğrafını sil
    if ($artist['photo']) deleteFile($artist['photo']);
    // Sanatçıyı sil (songs ON DELETE CASCADE ile silinir)
    $pdo->prepare("DELETE FROM artists WHERE id=?")->execute([$id]);
}

redirect(SITE_URL . '/admin/artists.php?deleted=1');
