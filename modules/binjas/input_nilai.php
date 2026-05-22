<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();

$sesiId = intval($_GET['sesi_id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM binjas_sesi WHERE id=?");
$stmt->execute([$sesiId]);
$sesi = $stmt->fetch();
if (!$sesi) { setFlash('error','Sesi tidak ditemukan.'); header('Location: list.php'); exit; }

$pageTitle = 'Input Nilai';
$pageSubtitle = $sesi['jenis_latihan'] . ' — ' . formatTanggal($sesi['tanggal']);

// Get standard for this exercise
$standar = $db->prepare("SELECT * FROM binjas_standar WHERE jenis_latihan=?");
$standar->execute([$sesi['jenis_latihan']]);
$standarData = $standar->fetch();

// Get all active students with existing values
$siswaList = $db->query("SELECT * FROM siswa WHERE status='aktif' ORDER BY nama ASC")->fetchAll();

$existingNilai = [];
$stmt = $db->prepare("SELECT siswa_id, nilai, catatan FROM binjas_nilai WHERE sesi_id=?");
$stmt->execute([$sesiId]);
foreach ($stmt->fetchAll() as $row) {
    $existingNilai[$row['siswa_id']] = $row;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete existing values for this session
    $db->prepare("DELETE FROM binjas_nilai WHERE sesi_id=?")->execute([$sesiId]);
    
    $insertStmt = $db->prepare("INSERT INTO binjas_nilai (sesi_id, siswa_id, nilai, catatan) VALUES (?,?,?,?)");
    foreach ($_POST['nilai'] as $siswaId => $nilai) {
        if ($nilai !== '' && $nilai !== null) {
            $catatan = sanitize($_POST['catatan'][$siswaId] ?? '');
            $insertStmt->execute([$sesiId, $siswaId, floatval($nilai), $catatan]);
        }
    }
    setFlash('success', 'Nilai berhasil disimpan.');
    header("Location: input_nilai.php?sesi_id=$sesiId"); exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<a href="list.php" class="btn btn-sm btn-outline mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<?php if ($standarData): ?>
<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-gauge-high"></i> Standar Nilai: <?= sanitize($sesi['jenis_latihan']) ?></h3>
        <span class="badge badge-info"><?= sanitize($standarData['satuan'] ?? '') ?></span>
    </div>
    <div style="display:flex;gap:16px;flex-wrap:wrap">
        <div style="flex:1;min-width:120px;padding:12px;border-radius:var(--radius-sm);background:var(--red-light);text-align:center">
            <div style="font-size:11px;color:var(--red);font-weight:600;text-transform:uppercase">Kurang</div>
            <div style="font-size:18px;font-weight:700;color:var(--red)"><?= $standarData['nilai_kurang'] ?></div>
        </div>
        <div style="flex:1;min-width:120px;padding:12px;border-radius:var(--radius-sm);background:var(--amber-light);text-align:center">
            <div style="font-size:11px;color:var(--amber);font-weight:600;text-transform:uppercase">Cukup</div>
            <div style="font-size:18px;font-weight:700;color:var(--amber)"><?= $standarData['nilai_cukup'] ?></div>
        </div>
        <div style="flex:1;min-width:120px;padding:12px;border-radius:var(--radius-sm);background:var(--blue-light);text-align:center">
            <div style="font-size:11px;color:var(--blue);font-weight:600;text-transform:uppercase">Baik</div>
            <div style="font-size:18px;font-weight:700;color:var(--blue)"><?= $standarData['nilai_baik'] ?></div>
        </div>
        <div style="flex:1;min-width:120px;padding:12px;border-radius:var(--radius-sm);background:var(--green-light);text-align:center">
            <div style="font-size:11px;color:var(--green);font-weight:600;text-transform:uppercase">Sangat Baik</div>
            <div style="font-size:18px;font-weight:700;color:var(--green)"><?= $standarData['nilai_sangat_baik'] ?></div>
        </div>
    </div>
    <?php if ($standarData['keterangan']): ?>
        <p style="margin-top:12px;font-size:13px;color:var(--text-muted)"><i class="fas fa-info-circle"></i> <?= sanitize($standarData['keterangan']) ?></p>
    <?php endif; ?>
</div>
<?php endif; ?>

<div class="card">
    <form method="POST">
        <div class="table-container">
            <table>
                <thead><tr><th>No</th><th>NIS</th><th>Nama</th><th>Nilai (<?= sanitize($standarData['satuan'] ?? '-') ?>)</th><th>Predikat</th><th>Catatan</th></tr></thead>
                <tbody>
                <?php foreach ($siswaList as $i => $s):
                    $currentNilai = $existingNilai[$s['id']]['nilai'] ?? '';
                    $currentCatatan = $existingNilai[$s['id']]['catatan'] ?? '';
                    $pred = $currentNilai !== '' ? getBinjasPredikat($sesi['jenis_latihan'], $currentNilai) : ['predikat' => '-', 'color' => '#6b7280'];
                ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><span style="color:var(--blue);font-weight:600"><?= sanitize($s['nis']) ?></span></td>
                        <td style="color:var(--text-primary);font-weight:500"><?= sanitize($s['nama']) ?></td>
                        <td>
                            <input type="number" name="nilai[<?= $s['id'] ?>]" step="0.01" class="form-control" 
                                   style="max-width:120px;padding:6px 10px;font-size:14px;font-weight:600" 
                                   value="<?= $currentNilai ?>" placeholder="0.00">
                        </td>
                        <td>
                            <span class="badge" style="background:<?= $pred['color'] ?>20;color:<?= $pred['color'] ?>"><?= $pred['predikat'] ?></span>
                        </td>
                        <td>
                            <input type="text" name="catatan[<?= $s['id'] ?>]" class="form-control" 
                                   style="min-width:140px;padding:6px 10px;font-size:13px" placeholder="Catatan..." 
                                   value="<?= sanitize($currentCatatan) ?>">
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="display:flex;justify-content:flex-end;margin-top:20px">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Nilai</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
