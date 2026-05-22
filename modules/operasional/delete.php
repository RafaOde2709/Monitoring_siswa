<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$id = intval($_GET['id'] ?? 0);
// Delete laporan files
$laporanList = $db->prepare("SELECT laporan_path FROM operasional_laporan WHERE operasional_id=?");
$laporanList->execute([$id]);
foreach ($laporanList->fetchAll(PDO::FETCH_COLUMN) as $path) { if ($path) deleteFile($path); }
$db->prepare("DELETE FROM operasional WHERE id=?")->execute([$id]);
setFlash('success','Kegiatan berhasil dihapus.');
header('Location: list.php'); exit;
