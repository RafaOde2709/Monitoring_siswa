<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Rekap Kehadiran';
$pageSubtitle = 'Rekap kehadiran per siswa';

$filterJenis = $_GET['jenis'] ?? '';
$bulan = $_GET['bulan'] ?? date('Y-m');

$params = [substr($bulan, 0, 4), substr($bulan, 5, 2)];
if ($filterJenis) {
    $params[] = $filterJenis;
}

$stmt = $db->prepare("
    SELECT s.id, s.nis, s.nama, s.kelas, s.regu,
        COUNT(CASE WHEN k.status='hadir' THEN 1 END) as hadir,
        COUNT(CASE WHEN k.status='izin' THEN 1 END) as izin,
        COUNT(CASE WHEN k.status='sakit' THEN 1 END) as sakit,
        COUNT(CASE WHEN k.status='alpha' THEN 1 END) as alpha,
        COUNT(k.id) as total
    FROM siswa s
    LEFT JOIN kehadiran k ON s.id = k.siswa_id 
        AND YEAR(k.tanggal)=? AND MONTH(k.tanggal)=?
        " . ($filterJenis ? "AND k.jenis=?" : "") . "
    WHERE s.status='aktif'
    GROUP BY s.id, s.nis, s.nama, s.kelas, s.regu
    ORDER BY s.nama ASC
");
$stmt->execute($params);
$rekapList = $stmt->fetchAll();

$extraJS = ['https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js'];
include __DIR__ . '/../../includes/header.php';
?>

<div class="toolbar">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
        <div class="form-group" style="margin-bottom:0">
            <label style="font-size:12px;margin-bottom:4px">Bulan</label>
            <input type="month" name="bulan" class="form-control" value="<?= $bulan ?>" onchange="this.form.submit()">
        </div>
        <div class="form-group" style="margin-bottom:0">
            <label style="font-size:12px;margin-bottom:4px">Kegiatan</label>
            <select name="jenis" class="form-control" onchange="this.form.submit()">
                <option value="">Semua</option>
                <option value="rabuan" <?= $filterJenis === 'rabuan' ? 'selected' : '' ?>>Rabuan</option>
                <option value="mentoring" <?= $filterJenis === 'mentoring' ? 'selected' : '' ?>>Mentoring</option>
                <option value="binjas" <?= $filterJenis === 'binjas' ? 'selected' : '' ?>>Bina Jasmani</option>
            </select>
        </div>
    </form>
    <a href="index.php" class="btn btn-primary"><i class="fas fa-clipboard-check"></i> Input Kehadiran</a>
</div>

<!-- Summary Chart -->
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-bar"></i> Grafik Kehadiran</h3>
    </div>
    <div class="chart-container" style="height:300px">
        <canvas id="chartRekap"></canvas>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-table"></i> Detail Kehadiran</h3>
        <span class="badge badge-primary"><?= count($rekapList) ?> Siswa</span>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No</th><th>NIS</th><th>Nama</th><th>Kelas</th>
                    <th class="text-center">Hadir</th>
                    <th class="text-center">Izin</th>
                    <th class="text-center">Sakit</th>
                    <th class="text-center">Alpha</th>
                    <th class="text-center">Total</th>
                    <th>Persentase</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rekapList as $i => $r):
                $pct = $r['total'] > 0 ? round(($r['hadir'] / $r['total']) * 100) : 0;
            ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><span style="color:var(--blue);font-weight:600"><?= sanitize($r['nis']) ?></span></td>
                    <td>
                        <a href="<?= BASE_URL ?>/modules/siswa/profile.php?id=<?= $r['id'] ?>" style="color:var(--text-primary);font-weight:500">
                            <?= sanitize($r['nama']) ?>
                        </a>
                    </td>
                    <td><?= sanitize($r['kelas']) ?></td>
                    <td class="text-center"><span style="color:var(--green);font-weight:600"><?= $r['hadir'] ?></span></td>
                    <td class="text-center"><span style="color:var(--cyan)"><?= $r['izin'] ?></span></td>
                    <td class="text-center"><span style="color:var(--amber)"><?= $r['sakit'] ?></span></td>
                    <td class="text-center"><span style="color:var(--red)"><?= $r['alpha'] ?></span></td>
                    <td class="text-center"><strong><?= $r['total'] ?></strong></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div class="progress-bar" style="flex:1;min-width:80px">
                                <div class="progress-fill <?= $pct >= 75 ? 'green' : ($pct >= 50 ? 'amber' : 'red') ?>" style="width:<?= $pct ?>%"></div>
                            </div>
                            <span style="font-size:13px;font-weight:600;color:<?= $pct >= 75 ? 'var(--green)' : ($pct >= 50 ? 'var(--amber)' : 'var(--red)') ?>"><?= $pct ?>%</span>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$chartNames = [];
$chartHadir = [];
$chartAlpha = [];
foreach ($rekapList as $r) {
    $chartNames[] = explode(' ', $r['nama'])[0]; // First name only
    $chartHadir[] = intval($r['hadir']);
    $chartAlpha[] = intval($r['alpha']);
}

$inlineJS = "
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chartRekap');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: " . json_encode($chartNames) . ",
                datasets: [
                    { label: 'Hadir', data: " . json_encode($chartHadir) . ", backgroundColor: 'rgba(16,185,129,0.8)', borderRadius: 4 },
                    { label: 'Alpha', data: " . json_encode($chartAlpha) . ", backgroundColor: 'rgba(239,68,68,0.8)', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#94a3b8', font: { family: 'Inter' } } } },
                scales: {
                    x: { ticks: { color: '#64748b', maxRotation: 45 }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true }
                }
            }
        });
    }
});
";
include __DIR__ . '/../../includes/footer.php';
?>
