<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Tambah Kegiatan Operasional';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = sanitize($_POST['judul']);
    $mulai = sanitize($_POST['tanggal_mulai']);
    $selesai = sanitize($_POST['tanggal_selesai'] ?? '');
    $lokasi = sanitize($_POST['lokasi'] ?? '');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');

    $stmt = $db->prepare("INSERT INTO operasional (judul, tanggal_mulai, tanggal_selesai, lokasi, deskripsi) VALUES (?,?,?,?,?)");
    $stmt->execute([$judul, $mulai, $selesai ?: null, $lokasi, $deskripsi]);
    $opId = $db->lastInsertId();

    // Create pra-operasional record
    $db->prepare("INSERT INTO pra_operasional (operasional_id) VALUES (?)")->execute([$opId]);
    // Create pasca-operasional record
    $db->prepare("INSERT INTO pasca_operasional (operasional_id) VALUES (?)")->execute([$opId]);

    // Auto-add to timeline
    $db->prepare("INSERT INTO timeline (judul, jenis, tanggal_mulai, tanggal_selesai, deskripsi, warna) VALUES (?,?,?,?,?,?)")
       ->execute(["Operasional: $judul", 'operasional', $mulai, $selesai ?: null, $deskripsi, '#ef4444']);

    setFlash('success', 'Kegiatan berhasil ditambahkan.');
    header('Location: detail.php?id=' . $opId); exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="card" style="max-width:700px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-mountain-sun"></i> Tambah Kegiatan</h3>
        <a href="list.php" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <form method="POST">
        <div class="form-group">
            <label>Judul Kegiatan <span class="required">*</span></label>
            <input type="text" name="judul" class="form-control" required placeholder="Nama kegiatan operasional">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal Mulai <span class="required">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label>Lokasi</label>
            <input type="text" name="lokasi" class="form-control" placeholder="Lokasi kegiatan">
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" placeholder="Deskripsi kegiatan"></textarea>
        </div>
        <div class="btn-group" style="justify-content:flex-end">
            <a href="list.php" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
