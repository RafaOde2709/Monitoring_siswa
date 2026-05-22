<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$id = intval($_GET['id'] ?? 0);
$db->prepare("DELETE FROM binjas_sesi WHERE id=?")->execute([$id]);
setFlash('success','Sesi berhasil dihapus.');
header('Location: list.php'); exit;
