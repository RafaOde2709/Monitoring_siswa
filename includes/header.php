<?php
/**
 * SAMS - Page Header
 * Usage: $pageTitle and $pageSubtitle should be set before including this file
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SAMS - Sistem Monitoring Kegiatan Siswa">
    <title><?= sanitize($pageTitle ?? 'SAMS') ?> - SAMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <?php if (isset($extraCSS)): ?>
        <?php foreach ($extraCSS as $css): ?>
            <link rel="stylesheet" href="<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    <script>
        const savedTheme = localStorage.getItem('theme') || 'dark';
        document.documentElement.setAttribute('data-theme', savedTheme);
    </script>
</head>
<body>
<div class="app-layout">
    <?php include __DIR__ . '/sidebar.php'; ?>

    <div class="main-content">
        <header class="topbar">
            <div class="topbar-left">
                <button class="topbar-toggle" onclick="toggleSidebar()" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h1 class="page-title"><?= sanitize($pageTitle ?? 'Dashboard') ?></h1>
                    <?php if (!empty($pageSubtitle)): ?>
                        <p class="page-subtitle"><?= sanitize($pageSubtitle) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="topbar-right">
                <button class="topbar-btn" id="themeToggle" title="Toggle Theme">
                    <i class="fas fa-sun"></i>
                </button>
                <a href="<?= BASE_URL ?>/modules/timeline/index.php" class="topbar-btn" title="Timeline">
                    <i class="fas fa-calendar-days"></i>
                </a>
                <a href="<?= BASE_URL ?>/logout.php" class="topbar-btn" title="Logout">
                    <i class="fas fa-right-from-bracket"></i>
                </a>
            </div>
        </header>

        <div class="page-content">
            <?php
            $flash = getFlash();
            if ($flash):
            ?>
            <div class="flash-message <?= $flash['type'] ?>">
                <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : ($flash['type'] === 'error' ? 'exclamation-circle' : 'info-circle') ?>"></i>
                <?= sanitize($flash['message']) ?>
                <button class="close-flash"><i class="fas fa-times"></i></button>
            </div>
            <?php endif; ?>
