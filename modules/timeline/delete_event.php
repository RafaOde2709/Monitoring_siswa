<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$id = intval($_GET['id'] ?? 0);
$db->prepare("DELETE FROM timeline WHERE id=?")->execute([$id]);
setFlash('success','Event berhasil dihapus.');
header('Location: index.php'); exit;
