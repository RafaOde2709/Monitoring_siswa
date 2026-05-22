<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Visualisasi Data';
$pageSubtitle = 'Dashboard analitik komprehensif';

// Overall stats
$totalSiswa = $db->query("SELECT COUNT(*) FROM siswa WHERE status='aktif'")->fetchColumn();

// Kehadiran by type per month (last 6 months)
$months = [];
$monthLabels = [];
$bulanNama = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
for ($i = 5; $i >= 0; $i--) {
    $m = date('Y-m', strtotime("-$i months"));
    $months[] = $m;
    $monthLabels[] = $bulanNama[intval(substr($m,5,2))] . ' ' . substr($m,2,2);
}

$kehadiranTrend = ['rabuan'=>[],'mentoring'=>[],'binjas'=>[]];
foreach ($months as $m) {
    $y = substr($m,0,4); $mn = substr($m,5,2);
    foreach (['rabuan','mentoring','binjas'] as $jenis) {
        $stmt = $db->prepare("SELECT COUNT(CASE WHEN status='hadir' THEN 1 END) as h, COUNT(*) as t FROM kehadiran WHERE jenis=? AND YEAR(tanggal)=? AND MONTH(tanggal)=?");
        $stmt->execute([$jenis, $y, $mn]);
        $r = $stmt->fetch();
        $kehadiranTrend[$jenis][] = $r['t'] > 0 ? round(($r['h']/$r['t'])*100) : 0;
    }
}

// Operasional status distribution
$opStats = $db->query("SELECT status, COUNT(*) as cnt FROM operasional GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);

// Top attendance students
$topStudents = $db->query("
    SELECT s.nama, s.nis,
        COUNT(CASE WHEN k.status='hadir' THEN 1 END) as hadir,
        COUNT(k.id) as total
    FROM siswa s 
    LEFT JOIN kehadiran k ON s.id=k.siswa_id 
    WHERE s.status='aktif'
    GROUP BY s.id, s.nama, s.nis
    HAVING total > 0
    ORDER BY (COUNT(CASE WHEN k.status='hadir' THEN 1 END) / COUNT(k.id)) DESC, COUNT(CASE WHEN k.status='hadir' THEN 1 END) DESC
    LIMIT 10
")->fetchAll();

// Binjas average by exercise
$binjasAvg = $db->query("
    SELECT bs.jenis_latihan, AVG(bn.nilai) as avg_nilai, COUNT(DISTINCT bn.siswa_id) as jumlah_siswa
    FROM binjas_nilai bn 
    JOIN binjas_sesi bs ON bn.sesi_id=bs.id 
    GROUP BY bs.jenis_latihan
")->fetchAll();

// Attendance distribution overall
$attDist = $db->query("
    SELECT status, COUNT(*) as cnt FROM kehadiran GROUP BY status
")->fetchAll(PDO::FETCH_KEY_PAIR);

$extraJS = ['https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js'];
include __DIR__ . '/../../includes/header.php';
?>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-info">
            <h3>Total Siswa</h3>
            <div class="stat-value"><?= $totalSiswa ?></div>
        </div>
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
    </div>
    <div class="stat-card green">
        <div class="stat-info">
            <h3>Total Kehadiran</h3>
            <div class="stat-value"><?= array_sum($attDist) ?></div>
        </div>
        <div class="stat-icon green"><i class="fas fa-clipboard-check"></i></div>
    </div>
    <div class="stat-card amber">
        <div class="stat-info">
            <h3>Sesi Binjas</h3>
            <div class="stat-value"><?= $db->query("SELECT COUNT(*) FROM binjas_sesi")->fetchColumn() ?></div>
        </div>
        <div class="stat-icon amber"><i class="fas fa-dumbbell"></i></div>
    </div>
    <div class="stat-card purple">
        <div class="stat-info">
            <h3>Kegiatan Operasional</h3>
            <div class="stat-value"><?= $db->query("SELECT COUNT(*) FROM operasional")->fetchColumn() ?></div>
        </div>
        <div class="stat-icon purple"><i class="fas fa-mountain-sun"></i></div>
    </div>
</div>

<!-- Charts Row 1 -->
<div class="charts-grid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-line"></i> Tren Kehadiran (6 Bulan)</h3>
        </div>
        <div class="chart-container" style="height:300px">
            <canvas id="trendChart"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-pie"></i> Distribusi Kehadiran</h3>
        </div>
        <div class="chart-container" style="height:300px">
            <canvas id="distChart"></canvas>
        </div>
    </div>
</div>

<!-- Charts Row 2 -->
<div class="charts-grid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-bar"></i> Rata-rata Nilai Bina Jasmani</h3>
        </div>
        <div class="chart-container" style="height:300px">
            <canvas id="binjasChart"></canvas>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-pie"></i> Status Operasional</h3>
        </div>
        <div class="chart-container" style="height:300px">
            <canvas id="opChart"></canvas>
        </div>
    </div>
</div>

<!-- Top Students -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-trophy"></i> Leaderboard Kehadiran</h3>
    </div>
    <?php if (empty($topStudents)): ?>
        <div class="empty-state" style="padding:30px"><i class="fas fa-medal"></i><p>Belum ada data kehadiran</p></div>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead><tr><th>Rank</th><th>Nama</th><th>NIS</th><th>Hadir</th><th>Total</th><th>Persentase</th></tr></thead>
                <tbody>
                <?php foreach ($topStudents as $i => $ts): 
                    $pct = round(($ts['hadir']/$ts['total'])*100);
                    $medal = $i < 3 ? ['🥇','🥈','🥉'][$i] : ($i+1);
                ?>
                    <tr>
                        <td style="font-size:18px;text-align:center"><?= $medal ?></td>
                        <td style="color:var(--text-primary);font-weight:600"><?= sanitize($ts['nama']) ?></td>
                        <td><span style="color:var(--blue)"><?= sanitize($ts['nis']) ?></span></td>
                        <td><strong style="color:var(--green)"><?= $ts['hadir'] ?></strong></td>
                        <td><?= $ts['total'] ?></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px">
                                <div class="progress-bar" style="flex:1;min-width:80px">
                                    <div class="progress-fill <?= $pct>=75?'green':($pct>=50?'amber':'red') ?>" style="width:<?= $pct ?>%"></div>
                                </div>
                                <span style="font-weight:600;font-size:13px"><?= $pct ?>%</span>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
$binjasLabels = array_column($binjasAvg, 'jenis_latihan');
$binjasValues = array_map(fn($v)=>round($v['avg_nilai'],1), $binjasAvg);

$inlineJS = "
document.addEventListener('DOMContentLoaded', function() {
    // Trend
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: " . json_encode($monthLabels) . ",
            datasets: [
                { label: 'Rabuan', data: " . json_encode($kehadiranTrend['rabuan']) . ", borderColor: '#f59e0b', backgroundColor: 'rgba(245,158,11,0.1)', fill: true, tension: 0.4 },
                { label: 'Mentoring', data: " . json_encode($kehadiranTrend['mentoring']) . ", borderColor: '#8b5cf6', backgroundColor: 'rgba(139,92,246,0.1)', fill: true, tension: 0.4 },
                { label: 'Binjas', data: " . json_encode($kehadiranTrend['binjas']) . ", borderColor: '#06b6d4', backgroundColor: 'rgba(6,182,212,0.1)', fill: true, tension: 0.4 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#94a3b8', font: { family: 'Inter' } } } },
            scales: {
                x: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { ticks: { color: '#64748b', callback: v=>v+'%' }, grid: { color: 'rgba(255,255,255,0.05)' }, min: 0, max: 100 }
            }
        }
    });

    // Distribution
    new Chart(document.getElementById('distChart'), {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
            datasets: [{
                data: [" . ($attDist['hadir']??0) . "," . ($attDist['izin']??0) . "," . ($attDist['sakit']??0) . "," . ($attDist['alpha']??0) . "],
                backgroundColor: ['rgba(16,185,129,0.8)','rgba(6,182,212,0.8)','rgba(245,158,11,0.8)','rgba(239,68,68,0.8)'],
                borderWidth: 0, hoverOffset: 8
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '60%', plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 16 } } } }
    });

    // Binjas avg
    new Chart(document.getElementById('binjasChart'), {
        type: 'bar',
        data: {
            labels: " . json_encode($binjasLabels) . ",
            datasets: [{ label: 'Rata-rata Nilai', data: " . json_encode($binjasValues) . ", backgroundColor: 'rgba(59,130,246,0.8)', borderRadius: 6 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: {
                x: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true },
                y: { ticks: { color: '#94a3b8' }, grid: { display: false } }
            }
        }
    });

    // Op status
    new Chart(document.getElementById('opChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pra-Op', 'Aktif', 'Pasca-Op', 'Selesai'],
            datasets: [{
                data: [" . ($opStats['pra']??0) . "," . ($opStats['aktif']??0) . "," . ($opStats['pasca']??0) . "," . ($opStats['selesai']??0) . "],
                backgroundColor: ['rgba(6,182,212,0.8)','rgba(59,130,246,0.8)','rgba(245,158,11,0.8)','rgba(16,185,129,0.8)'],
                borderWidth: 0, hoverOffset: 8
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '60%', plugins: { legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 16 } } } }
    });
});
";
include __DIR__ . '/../../includes/footer.php';
?>
