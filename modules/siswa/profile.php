<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();

$db = getDB();
$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM siswa WHERE id = ?");
$stmt->execute([$id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    setFlash('error', 'Siswa tidak ditemukan.');
    header('Location: list.php');
    exit;
}

$pageTitle = 'Profil Siswa';
$pageSubtitle = $siswa['nama'];

// Kehadiran summary
$kehadiran = $db->prepare("
    SELECT jenis,
        COUNT(CASE WHEN status='hadir' THEN 1 END) as hadir,
        COUNT(CASE WHEN status='izin' THEN 1 END) as izin,
        COUNT(CASE WHEN status='sakit' THEN 1 END) as sakit,
        COUNT(CASE WHEN status='alpha' THEN 1 END) as alpha,
        COUNT(*) as total
    FROM kehadiran WHERE siswa_id = ? GROUP BY jenis
");
$kehadiran->execute([$id]);
$kehadiranData = $kehadiran->fetchAll(PDO::FETCH_UNIQUE|PDO::FETCH_ASSOC);

// Binjas values
$binjasNilai = $db->prepare("
    SELECT bn.*, bs.jenis_latihan, bs.tanggal 
    FROM binjas_nilai bn 
    JOIN binjas_sesi bs ON bn.sesi_id = bs.id 
    WHERE bn.siswa_id = ? 
    ORDER BY bs.tanggal DESC LIMIT 20
");
$binjasNilai->execute([$id]);
$binjasData = $binjasNilai->fetchAll();

$extraJS = ['https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js'];
include __DIR__ . '/../../includes/header.php';
?>

<a href="list.php" class="btn btn-sm btn-outline mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<!-- Profile Header -->
<div class="card mb-3">
    <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap">
        <div class="user-avatar" style="width:72px;height:72px;font-size:28px;border-radius:18px;background:linear-gradient(135deg,var(--blue),var(--purple))">
            <?= strtoupper(substr($siswa['nama'], 0, 1)) ?>
        </div>
        <div style="flex:1">
            <h2 style="font-size:22px;font-weight:700;margin-bottom:4px"><?= sanitize($siswa['nama']) ?></h2>
            <p style="color:var(--text-muted)">NIS: <span style="color:var(--blue);font-weight:600"><?= sanitize($siswa['nis']) ?></span></p>
            <div style="display:flex;gap:16px;margin-top:10px;flex-wrap:wrap">
                <span class="badge badge-primary"><i class="fas fa-graduation-cap"></i> <?= sanitize($siswa['kelas']) ?></span>
                <?php if ($siswa['regu']): ?>
                    <span class="badge badge-purple"><i class="fas fa-users"></i> <?= sanitize($siswa['regu']) ?></span>
                <?php endif; ?>
                <span class="badge <?= $siswa['jenis_kelamin'] === 'L' ? 'badge-info' : 'badge-warning' ?>">
                    <i class="fas fa-<?= $siswa['jenis_kelamin'] === 'L' ? 'mars' : 'venus' ?>"></i> 
                    <?= $siswa['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan' ?>
                </span>
                <?= $siswa['status'] === 'aktif' ? statusBadge('aktif_siswa') : statusBadge('nonaktif') ?>
            </div>
        </div>
        <a href="edit.php?id=<?= $siswa['id'] ?>" class="btn btn-outline"><i class="fas fa-pen"></i> Edit</a>
    </div>
</div>

<!-- Kehadiran Summary -->
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
    <?php
    $jenisMap = ['rabuan' => ['Rabuan','amber','calendar-week'], 'mentoring' => ['Mentoring','purple','chalkboard-user'], 'binjas' => ['Bina Jasmani','cyan','dumbbell']];
    foreach ($jenisMap as $key => $info):
        $data = $kehadiranData[$key] ?? ['hadir'=>0,'total'=>0,'izin'=>0,'sakit'=>0,'alpha'=>0];
        $pct = $data['total'] > 0 ? round(($data['hadir'] / $data['total']) * 100) : 0;
    ?>
    <div class="stat-card <?= $info[1] ?>">
        <div class="stat-info" style="width:100%">
            <h3>Kehadiran <?= $info[0] ?></h3>
            <div class="stat-value"><?= $pct ?>%</div>
            <div style="margin-top:12px">
                <div class="progress-bar">
                    <div class="progress-fill <?= $pct >= 75 ? 'green' : ($pct >= 50 ? 'amber' : 'red') ?>" style="width:<?= $pct ?>%"></div>
                </div>
                <div style="display:flex;gap:12px;margin-top:8px;font-size:11px;color:var(--text-muted)">
                    <span>H:<?= $data['hadir'] ?></span>
                    <span>I:<?= $data['izin'] ?></span>
                    <span>S:<?= $data['sakit'] ?></span>
                    <span>A:<?= $data['alpha'] ?></span>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Binjas Chart -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-line"></i> Riwayat Bina Jasmani</h3>
    </div>
    <?php if (empty($binjasData)): ?>
        <div class="empty-state" style="padding:30px">
            <i class="fas fa-chart-area"></i>
            <p>Belum ada data Bina Jasmani</p>
        </div>
    <?php else: ?>
        <div class="chart-container">
            <canvas id="chartBinjas" height="300"></canvas>
        </div>
        <div class="table-container mt-2">
            <table>
                <thead><tr><th>Tanggal</th><th>Jenis Latihan</th><th>Nilai</th><th>Predikat</th></tr></thead>
                <tbody>
                <?php foreach ($binjasData as $bn): 
                    $pred = getBinjasPredikat($bn['jenis_latihan'], $bn['nilai']);
                ?>
                    <tr>
                        <td><?= formatTanggal($bn['tanggal'], false) ?></td>
                        <td style="color:var(--text-primary)"><?= sanitize($bn['jenis_latihan']) ?></td>
                        <td><strong><?= $bn['nilai'] ?></strong></td>
                        <td><span class="badge" style="background:<?= $pred['color'] ?>20;color:<?= $pred['color'] ?>"><?= $pred['predikat'] ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
// Prepare chart data
$chartLabels = [];
$chartValues = [];
foreach (array_reverse($binjasData) as $bd) {
    $chartLabels[] = date('d/m', strtotime($bd['tanggal']));
    $chartValues[] = floatval($bd['nilai']);
}

$inlineJS = "
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('chartBinjas');
    if (ctx && " . json_encode(!empty($binjasData)) . ") {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: " . json_encode($chartLabels) . ",
                datasets: [{
                    label: 'Nilai',
                    data: " . json_encode($chartValues) . ",
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#94a3b8', font: { family: 'Inter' } } } },
                scales: {
                    x: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                }
            }
        });
    }
});
";

include __DIR__ . '/../../includes/footer.php';
?>
