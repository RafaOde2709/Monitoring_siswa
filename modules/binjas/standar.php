<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Standar Nilai Binjas';
$pageSubtitle = 'Kelola standar nilai latihan fisik';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $db->prepare("INSERT INTO binjas_standar (jenis_latihan, satuan, nilai_kurang, nilai_cukup, nilai_baik, nilai_sangat_baik, keterangan) VALUES (?,?,?,?,?,?,?)")
            ->execute([sanitize($_POST['jenis_latihan']), sanitize($_POST['satuan']), floatval($_POST['nilai_kurang']),
                       floatval($_POST['nilai_cukup']), floatval($_POST['nilai_baik']), floatval($_POST['nilai_sangat_baik']),
                       sanitize($_POST['keterangan'] ?? '')]);
        setFlash('success','Standar berhasil ditambahkan.');
    } elseif ($action === 'delete') {
        $db->prepare("DELETE FROM binjas_standar WHERE id=?")->execute([intval($_POST['std_id'])]);
        setFlash('success','Standar berhasil dihapus.');
    }
    header('Location: standar.php'); exit;
}

$standarList = $db->query("SELECT * FROM binjas_standar ORDER BY jenis_latihan")->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>

<a href="list.php" class="btn btn-sm btn-outline mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<div class="card mb-3">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-gauge-high"></i> Daftar Standar Nilai</h3>
    </div>
    <div class="table-container">
        <table>
            <thead><tr><th>Jenis Latihan</th><th>Satuan</th><th>Kurang</th><th>Cukup</th><th>Baik</th><th>Sangat Baik</th><th>Keterangan</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($standarList as $s): ?>
                <tr>
                    <td style="color:var(--text-primary);font-weight:600"><?= sanitize($s['jenis_latihan']) ?></td>
                    <td><?= sanitize($s['satuan'] ?? '-') ?></td>
                    <td><span style="color:var(--red)"><?= $s['nilai_kurang'] ?></span></td>
                    <td><span style="color:var(--amber)"><?= $s['nilai_cukup'] ?></span></td>
                    <td><span style="color:var(--blue)"><?= $s['nilai_baik'] ?></span></td>
                    <td><span style="color:var(--green)"><?= $s['nilai_sangat_baik'] ?></span></td>
                    <td style="font-size:12px;color:var(--text-muted)"><?= sanitize($s['keterangan'] ?? '-') ?></td>
                    <td>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Hapus standar ini?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="std_id" value="<?= $s['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline" style="color:var(--red)"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="max-width:800px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus"></i> Tambah Standar Baru</h3>
    </div>
    <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="form-row">
            <div class="form-group">
                <label>Jenis Latihan <span class="required">*</span></label>
                <input type="text" name="jenis_latihan" class="form-control" required placeholder="Contoh: Lari 2.4 KM">
            </div>
            <div class="form-group">
                <label>Satuan</label>
                <input type="text" name="satuan" class="form-control" placeholder="Contoh: menit, kali, detik">
            </div>
        </div>
        <div class="form-row" style="grid-template-columns:repeat(4,1fr)">
            <div class="form-group">
                <label>Nilai Kurang</label>
                <input type="number" name="nilai_kurang" step="0.01" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nilai Cukup</label>
                <input type="number" name="nilai_cukup" step="0.01" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nilai Baik</label>
                <input type="number" name="nilai_baik" step="0.01" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Nilai Sangat Baik</label>
                <input type="number" name="nilai_sangat_baik" step="0.01" class="form-control" required>
            </div>
        </div>
        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control" placeholder="Penjelasan, misal: Waktu tempuh (semakin kecil semakin baik)">
        </div>
        <div class="btn-group" style="justify-content:flex-end">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Tambah</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
