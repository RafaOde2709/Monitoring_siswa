<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$colorMap = ['rabuan'=>'#f59e0b','mentoring'=>'#8b5cf6','operasional'=>'#ef4444','binjas'=>'#06b6d4','lainnya'=>'#3b82f6'];
$judul = sanitize($_POST['judul']);
$jenis = sanitize($_POST['jenis']);
$mulai = sanitize($_POST['tanggal_mulai']);
$selesai = sanitize($_POST['tanggal_selesai'] ?? '');
$deskripsi = sanitize($_POST['deskripsi'] ?? '');
$warna = $colorMap[$jenis] ?? '#3b82f6';

$db->prepare("INSERT INTO timeline (judul, jenis, tanggal_mulai, tanggal_selesai, deskripsi, warna) VALUES (?,?,?,?,?,?)")
   ->execute([$judul, $jenis, $mulai, $selesai ?: null, $deskripsi, $warna]);
setFlash('success','Event berhasil ditambahkan.');
header('Location: index.php'); exit;
