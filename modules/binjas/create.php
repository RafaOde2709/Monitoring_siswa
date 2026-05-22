<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Tambah Sesi Bina Jasmani';

$standarList = $db->query("SELECT DISTINCT jenis_latihan FROM binjas_standar ORDER BY jenis_latihan")->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = sanitize($_POST['tanggal']);
    $jenis = sanitize($_POST['jenis_latihan']);
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');

    $db->prepare("INSERT INTO binjas_sesi (tanggal, jenis_latihan, deskripsi) VALUES (?,?,?)")
       ->execute([$tanggal, $jenis, $deskripsi]);

    $db->prepare("INSERT INTO timeline (judul, jenis, tanggal_mulai, deskripsi, warna) VALUES (?,?,?,?,?)")
       ->execute(["Binjas: $jenis", 'binjas', $tanggal, $deskripsi, '#06b6d4']);

    setFlash('success', 'Sesi berhasil ditambahkan.');
    header('Location: list.php'); exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="card" style="max-width:600px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-dumbbell"></i> Tambah Sesi</h3>
        <a href="list.php" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <form method="POST">
        <div class="form-group">
            <label>Tanggal <span class="required">*</span></label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Jenis Latihan <span class="required">*</span></label>
            <select name="jenis_latihan" class="form-control" required>
                <?php foreach ($standarList as $jl): ?>
                    <option value="<?= sanitize($jl) ?>"><?= sanitize($jl) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" placeholder="Deskripsi sesi latihan"></textarea>
        </div>
        <div class="btn-group" style="justify-content:flex-end">
            <a href="list.php" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
