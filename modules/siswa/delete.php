<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("DELETE FROM siswa WHERE id = ?");
$stmt->execute([$id]);
setFlash('success', 'Data siswa berhasil dihapus.');
header('Location: list.php');
exit;
