<?php
/**
 * SAMS - Dashboard
 */
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/helpers.php';
requireLogin();

$db = getDB();
$pageTitle = 'Dashboard';
$pageSubtitle = 'Ringkasan aktivitas monitoring siswa';

// Stats
$totalSiswa = $db->query("SELECT COUNT(*) FROM siswa WHERE status='aktif'")->fetchColumn();
$totalRabuan = $db->query("SELECT COUNT(*) FROM rabuan WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())")->fetchColumn();
$totalMentoring = $db->query("SELECT COUNT(*) FROM mentoring WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())")->fetchColumn();
$totalBinjas = $db->query("SELECT COUNT(*) FROM binjas_sesi WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())")->fetchColumn();
$totalOperasional = $db->query("SELECT COUNT(*) FROM operasional WHERE status != 'selesai'")->fetchColumn();

// Kehadiran stats bulan ini
$kehadiranBulanIni = $db->query("
    SELECT 
        COUNT(CASE WHEN status='hadir' THEN 1 END) as hadir,
        COUNT(*) as total
    FROM kehadiran 
    WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())
")->fetch();
$persentaseHadir = $kehadiranBulanIni['total'] > 0 
    ? round(($kehadiranBulanIni['hadir'] / $kehadiranBulanIni['total']) * 100) 
    : 0;

// Recent activities
$recentRabuan = $db->query("SELECT * FROM rabuan ORDER BY tanggal DESC LIMIT 5")->fetchAll();
$recentMentoring = $db->query("SELECT * FROM mentoring ORDER BY tanggal DESC LIMIT 5")->fetchAll();

// Kehadiran chart data
$chartKehadiran = $db->query("
    SELECT jenis,
        COUNT(CASE WHEN status='hadir' THEN 1 END) as hadir,
        COUNT(CASE WHEN status='izin' THEN 1 END) as izin,
        COUNT(CASE WHEN status='sakit' THEN 1 END) as sakit,
        COUNT(CASE WHEN status='alpha' THEN 1 END) as alpha
    FROM kehadiran 
    WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())
    GROUP BY jenis
")->fetchAll();

$extraJS = [
    'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js'
];

include __DIR__ . '/includes/header.php';
?>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-info">
            <h3>Total Siswa Aktif</h3>
            <div class="stat-value"><?= $totalSiswa ?></div>
            <div class="stat-change up"><i class="fas fa-user-check"></i> Siswa terdaftar</div>
        </div>
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
    </div>

    <div class="stat-card green">
        <div class="stat-info">
            <h3>Kehadiran Bulan Ini</h3>
            <div class="stat-value"><?= $persentaseHadir ?>%</div>
            <div class="stat-change up"><i class="fas fa-arrow-trend-up"></i> <?= $kehadiranBulanIni['hadir'] ?>/<?= $kehadiranBulanIni['total'] ?> record</div>
        </div>
        <div class="stat-icon green"><i class="fas fa-clipboard-check"></i></div>
    </div>

    <div class="stat-card amber">
        <div class="stat-info">
            <h3>Rabuan Bulan Ini</h3>
            <div class="stat-value"><?= $totalRabuan ?></div>
            <div class="stat-change"><i class="fas fa-calendar-week"></i> Sesi rapat</div>
        </div>
        <div class="stat-icon amber"><i class="fas fa-calendar-week"></i></div>
    </div>

    <div class="stat-card purple">
        <div class="stat-info">
            <h3>Mentoring Bulan Ini</h3>
            <div class="stat-value"><?= $totalMentoring ?></div>
            <div class="stat-change"><i class="fas fa-chalkboard-user"></i> Sesi aktif</div>
        </div>
        <div class="stat-icon purple"><i class="fas fa-chalkboard-user"></i></div>
    </div>

    <div class="stat-card cyan">
        <div class="stat-info">
            <h3>Bina Jasmani</h3>
            <div class="stat-value"><?= $totalBinjas ?></div>
            <div class="stat-change"><i class="fas fa-dumbbell"></i> Sesi bulan ini</div>
        </div>
        <div class="stat-icon cyan"><i class="fas fa-dumbbell"></i></div>
    </div>

    <div class="stat-card red">
        <div class="stat-info">
            <h3>Operasional Aktif</h3>
            <div class="stat-value"><?= $totalOperasional ?></div>
            <div class="stat-change"><i class="fas fa-mountain-sun"></i> Kegiatan berjalan</div>
        </div>
        <div class="stat-icon red"><i class="fas fa-mountain-sun"></i></div>
    </div>
</div>

<!-- Charts Row -->
<div class="charts-grid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-bar"></i> Kehadiran Bulan Ini</h3>
        </div>
        <div class="chart-container">
            <canvas id="chartKehadiran" height="280"></canvas>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-pie"></i> Distribusi Kegiatan</h3>
        </div>
        <div class="chart-container">
            <canvas id="chartDistribusi" height="280"></canvas>
        </div>
    </div>
</div>

<!-- Recent Activities -->
<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-calendar-week"></i> Rabuan Terbaru</h3>
            <a href="<?= BASE_URL ?>/modules/rabuan/list.php" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <?php if (empty($recentRabuan)): ?>
            <div class="empty-state" style="padding:30px">
                <i class="fas fa-calendar-xmark"></i>
                <p>Belum ada data rabuan</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead><tr><th>Tanggal</th><th>Judul</th><th>Notulensi</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentRabuan as $r): ?>
                        <tr>
                            <td><?= formatTanggal($r['tanggal'], false) ?></td>
                            <td style="color:var(--text-primary)"><?= sanitize($r['judul']) ?></td>
                            <td>
                                <?php if ($r['notulensi_path']): ?>
                                    <span class="badge badge-success"><i class="fas fa-file-pdf"></i> Ada</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Belum</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chalkboard-user"></i> Mentoring Terbaru</h3>
            <a href="<?= BASE_URL ?>/modules/mentoring/list.php" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <?php if (empty($recentMentoring)): ?>
            <div class="empty-state" style="padding:30px">
                <i class="fas fa-chalkboard"></i>
                <p>Belum ada data mentoring</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead><tr><th>Tanggal</th><th>Materi</th><th>Pengisi</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentMentoring as $m): ?>
                        <tr>
                            <td><?= formatTanggal($m['tanggal'], false) ?></td>
                            <td style="color:var(--text-primary)"><?= sanitize($m['judul_materi']) ?></td>
                            <td><?= sanitize($m['pengisi_materi']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$chartData = [];
foreach (['rabuan', 'mentoring', 'binjas'] as $jenis) {
    $found = false;
    foreach ($chartKehadiran as $ck) {
        if ($ck['jenis'] === $jenis) {
            $chartData[$jenis] = $ck;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $chartData[$jenis] = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'alpha' => 0];
    }
}

$inlineJS = "
document.addEventListener('DOMContentLoaded', function() {
    // Kehadiran Chart
    const ctxK = document.getElementById('chartKehadiran');
    if (ctxK) {
        new Chart(ctxK, {
            type: 'bar',
            data: {
                labels: ['Rabuan', 'Mentoring', 'Bina Jasmani'],
                datasets: [
                    { label: 'Hadir', data: [{$chartData['rabuan']['hadir']},{$chartData['mentoring']['hadir']},{$chartData['binjas']['hadir']}], backgroundColor: 'rgba(16,185,129,0.8)', borderRadius: 6 },
                    { label: 'Izin', data: [{$chartData['rabuan']['izin']},{$chartData['mentoring']['izin']},{$chartData['binjas']['izin']}], backgroundColor: 'rgba(6,182,212,0.8)', borderRadius: 6 },
                    { label: 'Sakit', data: [{$chartData['rabuan']['sakit']},{$chartData['mentoring']['sakit']},{$chartData['binjas']['sakit']}], backgroundColor: 'rgba(245,158,11,0.8)', borderRadius: 6 },
                    { label: 'Alpha', data: [{$chartData['rabuan']['alpha']},{$chartData['mentoring']['alpha']},{$chartData['binjas']['alpha']}], backgroundColor: 'rgba(239,68,68,0.8)', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#94a3b8', font: { family: 'Inter' } } } },
                scales: {
                    x: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true }
                }
            }
        });
    }

    // Distribusi Chart
    const ctxD = document.getElementById('chartDistribusi');
    if (ctxD) {
        new Chart(ctxD, {
            type: 'doughnut',
            data: {
                labels: ['Rabuan', 'Mentoring', 'Bina Jasmani', 'Operasional'],
                datasets: [{
                    data: [{$totalRabuan}, {$totalMentoring}, {$totalBinjas}, {$totalOperasional}],
                    backgroundColor: ['rgba(245,158,11,0.8)', 'rgba(139,92,246,0.8)', 'rgba(6,182,212,0.8)', 'rgba(239,68,68,0.8)'],
                    borderWidth: 0,
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', font: { family: 'Inter' }, padding: 16 } } }
            }
        });
    }
});
";

include __DIR__ . '/includes/footer.php';
?>
