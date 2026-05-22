<?php
/**
 * SAMS - Sidebar Navigation
 */
$currentPath = $_SERVER['PHP_SELF'];
$user = currentUser();

function isActive($path) {
    global $currentPath;
    // Check if current URL contains the module path
    return (strpos($currentPath, $path) !== false) ? 'active' : '';
}
?>
<div class="sidebar-overlay"></div>
<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-shield-halved"></i>
        </div>
        <div class="sidebar-brand">
            <h2>SAMS</h2>
            <p>Monitoring Siswa</p>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">Menu Utama</div>
            <a href="<?= BASE_URL ?>/dashboard.php" class="nav-link <?= isActive('/dashboard.php') ?>">
                <i class="fas fa-grid-2"></i>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/siswa/list.php" class="nav-link <?= isActive('/modules/siswa/') ?>">
                <i class="fas fa-users"></i>
                <span class="nav-text">Data Siswa</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/kehadiran/index.php" class="nav-link <?= isActive('/modules/kehadiran/') ?>">
                <i class="fas fa-clipboard-check"></i>
                <span class="nav-text">Kehadiran</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Kegiatan</div>
            <a href="<?= BASE_URL ?>/modules/rabuan/list.php" class="nav-link <?= isActive('/modules/rabuan/') ?>">
                <i class="fas fa-calendar-week"></i>
                <span class="nav-text">Rabuan</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/mentoring/list.php" class="nav-link <?= isActive('/modules/mentoring/') ?>">
                <i class="fas fa-chalkboard-user"></i>
                <span class="nav-text">Mentoring</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/binjas/list.php" class="nav-link <?= isActive('/modules/binjas/') ?>">
                <i class="fas fa-dumbbell"></i>
                <span class="nav-text">Bina Jasmani</span>
            </a>
            <a href="<?= BASE_URL ?>/modules/timeline/index.php" class="nav-link <?= isActive('/modules/timeline/') ?>">
                <i class="fas fa-calendar-days"></i>
                <span class="nav-text">Timeline Kegiatan</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Operasional</div>
            <a href="<?= BASE_URL ?>/modules/operasional/list.php" class="nav-link <?= isActive('/modules/operasional/') ?>">
                <i class="fas fa-mountain-sun"></i>
                <span class="nav-text">Kegiatan Operasional</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">Analisis</div>
            <a href="<?= BASE_URL ?>/modules/visualisasi/index.php" class="nav-link <?= isActive('/modules/visualisasi/') ?>">
                <i class="fas fa-chart-line"></i>
                <span class="nav-text">Visualisasi Data</span>
            </a>
        </div>

        <?php if (isSuperAdmin()): ?>
        <div class="nav-section">
            <div class="nav-section-title">Pengaturan</div>
            <a href="<?= BASE_URL ?>/modules/users/list.php" class="nav-link <?= isActive('/modules/users/') ?>">
                <i class="fas fa-user-gear"></i>
                <span class="nav-text">Manajemen User</span>
            </a>
        </div>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">
                <?= strtoupper(substr($user['full_name'] ?? 'A', 0, 1)) ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?= sanitize($user['full_name'] ?? '') ?></div>
                <div class="user-role"><?= str_replace('_', ' ', $user['role'] ?? '') ?></div>
            </div>
            <a href="<?= BASE_URL ?>/logout.php" title="Logout" style="color:var(--text-muted);font-size:16px;">
                <i class="fas fa-right-from-bracket"></i>
            </a>
        </div>
    </div>
</aside>
