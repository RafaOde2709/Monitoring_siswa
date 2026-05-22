<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT notulensi_path FROM rabuan WHERE id=?");
$stmt->execute([$id]);
$r = $stmt->fetch();
if ($r && $r['notulensi_path']) deleteFile($r['notulensi_path']);
$db->prepare("DELETE FROM rabuan WHERE id=?")->execute([$id]);
setFlash('success','Rabuan berhasil dihapus.');
header('Location: list.php'); exit;
