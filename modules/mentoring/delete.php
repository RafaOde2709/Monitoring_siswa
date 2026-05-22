<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT bahan_ajar_path FROM mentoring WHERE id=?");
$stmt->execute([$id]);
$r = $stmt->fetch();
if ($r && $r['bahan_ajar_path']) deleteFile($r['bahan_ajar_path']);
$db->prepare("DELETE FROM mentoring WHERE id=?")->execute([$id]);
setFlash('success','Mentoring berhasil dihapus.');
header('Location: list.php'); exit;
