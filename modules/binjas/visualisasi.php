<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Visualisasi Bina Jasmani';
$pageSubtitle = 'Perbandingan nilai per individu';

$siswaList = $db->query("SELECT id, nis, nama FROM siswa WHERE status='aktif' ORDER BY nama")->fetchAll();
$selectedSiswa = intval($_GET['siswa_id'] ?? ($siswaList[0]['id'] ?? 0));
$jenisLatihan = $db->query("SELECT DISTINCT jenis_latihan FROM binjas_standar")->fetchAll(PDO::FETCH_COLUMN);

// Get student scores grouped by exercise type
$nilaiData = [];
foreach ($jenisLatihan as $jl) {
    $stmt = $db->prepare("
        SELECT bn.nilai, bs.tanggal 
        FROM binjas_nilai bn 
        JOIN binjas_sesi bs ON bn.sesi_id=bs.id 
        WHERE bn.siswa_id=? AND bs.jenis_latihan=?
        ORDER BY bs.tanggal DESC LIMIT 1
    ");
    $stmt->execute([$selectedSiswa, $jl]);
    $latest = $stmt->fetch();
    $nilaiData[$jl] = $latest ? floatval($latest['nilai']) : 0;
}

// Get standards for radar chart
$standarValues = [];
foreach ($jenisLatihan as $jl) {
    $stmt = $db->prepare("SELECT * FROM binjas_standar WHERE jenis_latihan=?");
    $stmt->execute([$jl]);
    $standarValues[$jl] = $stmt->fetch();
}

$extraJS = ['https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js'];
include __DIR__ . '/../../includes/header.php';
?>

<div class="toolbar">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end">
        <div class="form-group" style="margin-bottom:0">
            <label style="font-size:12px;margin-bottom:4px">Pilih Siswa</label>
            <select name="siswa_id" class="form-control" onchange="this.form.submit()" style="min-width:250px">
                <?php foreach ($siswaList as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= $s['id'] == $selectedSiswa ? 'selected' : '' ?>><?= sanitize($s['nama']) ?> (<?= $s['nis'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>
    <a href="list.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="charts-grid">
    <!-- Radar Chart -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-radar"></i> Radar Kemampuan</h3>
        </div>
        <div class="chart-container" style="height:350px">
            <canvas id="radarChart"></canvas>
        </div>
    </div>

    <!-- Bar comparison -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-bar"></i> Nilai vs Standar</h3>
        </div>
        <div class="chart-container" style="height:350px">
            <canvas id="barChart"></canvas>
        </div>
    </div>
</div>

<!-- Detail table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-table"></i> Detail Nilai</h3>
    </div>
    <div class="table-container">
        <table>
            <thead><tr><th>Jenis Latihan</th><th>Nilai</th><th>Standar Baik</th><th>Standar S. Baik</th><th>Predikat</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($jenisLatihan as $jl):
                $nilai = $nilaiData[$jl];
                $std = $standarValues[$jl];
                $pred = $nilai > 0 ? getBinjasPredikat($jl, $nilai) : ['predikat'=>'-','color'=>'#6b7280'];
            ?>
                <tr>
                    <td style="color:var(--text-primary);font-weight:600"><?= sanitize($jl) ?></td>
                    <td><strong style="font-size:16px"><?= $nilai ?: '-' ?></strong> <span style="font-size:11px;color:var(--text-muted)"><?= sanitize($std['satuan'] ?? '') ?></span></td>
                    <td><?= $std['nilai_baik'] ?? '-' ?></td>
                    <td><?= $std['nilai_sangat_baik'] ?? '-' ?></td>
                    <td><span class="badge" style="background:<?= $pred['color'] ?>20;color:<?= $pred['color'] ?>"><?= $pred['predikat'] ?></span></td>
                    <td>
                        <?php if ($nilai > 0 && $std): 
                            $lowerBetter = in_array($jl, ['Lari 2.4 KM','Shuttle Run','Lari Sprint 100M']);
                            $meetsStd = $lowerBetter ? $nilai <= $std['nilai_baik'] : $nilai >= $std['nilai_baik'];
                        ?>
                            <?php if ($meetsStd): ?>
                                <span style="color:var(--green)"><i class="fas fa-check-circle"></i> Memenuhi</span>
                            <?php else: ?>
                                <span style="color:var(--red)"><i class="fas fa-times-circle"></i> Belum Memenuhi</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <span style="color:var(--text-muted)">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Normalize values for radar chart (0-100 scale)
$radarValues = [];
$radarStandar = [];
foreach ($jenisLatihan as $jl) {
    $std = $standarValues[$jl];
    $val = $nilaiData[$jl];
    if (!$std || $val == 0) { $radarValues[] = 0; $radarStandar[] = 75; continue; }
    
    $lowerBetter = in_array($jl, ['Lari 2.4 KM','Shuttle Run','Lari Sprint 100M']);
    if ($lowerBetter) {
        $normalized = $std['nilai_sangat_baik'] > 0 ? max(0, min(100, ($std['nilai_kurang'] - $val) / ($std['nilai_kurang'] - $std['nilai_sangat_baik']) * 100)) : 0;
    } else {
        $normalized = $std['nilai_sangat_baik'] > 0 ? max(0, min(100, ($val / $std['nilai_sangat_baik']) * 100)) : 0;
    }
    $radarValues[] = round($normalized);
    $radarStandar[] = 75;
}

$barNilai = array_values($nilaiData);
$barStandar = [];
foreach ($jenisLatihan as $jl) {
    $barStandar[] = floatval($standarValues[$jl]['nilai_baik'] ?? 0);
}

$inlineJS = "
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('radarChart'), {
        type: 'radar',
        data: {
            labels: " . json_encode($jenisLatihan) . ",
            datasets: [
                { label: 'Siswa', data: " . json_encode($radarValues) . ", borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,0.15)', pointBackgroundColor: '#3b82f6', pointBorderColor: '#fff', pointBorderWidth: 2 },
                { label: 'Standar', data: " . json_encode($radarStandar) . ", borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.08)', borderDash: [5,5], pointBackgroundColor: '#10b981' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            scales: { r: { ticks: { color: '#64748b', backdropColor: 'transparent' }, grid: { color: 'rgba(255,255,255,0.08)' }, pointLabels: { color: '#94a3b8', font: { family: 'Inter', size: 11 } }, suggestedMin: 0, suggestedMax: 100 } },
            plugins: { legend: { labels: { color: '#94a3b8', font: { family: 'Inter' } } } }
        }
    });

    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: " . json_encode($jenisLatihan) . ",
            datasets: [
                { label: 'Nilai Siswa', data: " . json_encode($barNilai) . ", backgroundColor: 'rgba(59,130,246,0.8)', borderRadius: 6 },
                { label: 'Standar Baik', data: " . json_encode($barStandar) . ", backgroundColor: 'rgba(16,185,129,0.4)', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#94a3b8', font: { family: 'Inter' } } } },
            scales: {
                x: { ticks: { color: '#64748b', maxRotation: 45 }, grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.05)' }, beginAtZero: true }
            }
        }
    });
});
";
include __DIR__ . '/../../includes/footer.php';
?>
