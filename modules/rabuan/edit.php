<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM rabuan WHERE id=?");
$stmt->execute([$id]);
$rabuan = $stmt->fetch();
if (!$rabuan) { setFlash('error','Data tidak ditemukan.'); header('Location: list.php'); exit; }

$pageTitle = 'Edit Rabuan';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = sanitize($_POST['tanggal']);
    $judul = sanitize($_POST['judul']);
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $notulensiPath = $rabuan['notulensi_path'];

    if (!empty($_FILES['notulensi']['name'])) {
        if ($rabuan['notulensi_path']) deleteFile($rabuan['notulensi_path']);
        $upload = uploadFile($_FILES['notulensi'], 'assets/uploads/notulensi');
        if ($upload['success']) $notulensiPath = $upload['path'];
    }

    $db->prepare("UPDATE rabuan SET tanggal=?, judul=?, deskripsi=?, notulensi_path=? WHERE id=?")
       ->execute([$tanggal, $judul, $deskripsi, $notulensiPath, $id]);
    setFlash('success','Rabuan berhasil diperbarui.');
    header('Location: list.php'); exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="card" style="max-width:700px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-pen"></i> Edit Rabuan</h3>
        <a href="list.php" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal <span class="required">*</span></label>
                <input type="date" name="tanggal" class="form-control" required value="<?= $rabuan['tanggal'] ?>">
            </div>
            <div class="form-group">
                <label>Judul <span class="required">*</span></label>
                <input type="text" name="judul" class="form-control" required value="<?= sanitize($rabuan['judul']) ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"><?= sanitize($rabuan['deskripsi'] ?? '') ?></textarea>
        </div>
        <?php if ($rabuan['notulensi_path']): ?>
            <div class="form-group">
                <label>Notulensi Saat Ini</label>
                <a href="<?= BASE_URL ?>/<?= $rabuan['notulensi_path'] ?>" target="_blank" class="btn btn-sm btn-success"><i class="fas fa-file-pdf"></i> Lihat PDF</a>
            </div>
        <?php endif; ?>
        <div class="form-group">
            <label>Upload Notulensi Baru (PDF)</label>
            <div class="file-upload">
                <i class="fas fa-cloud-arrow-up"></i>
                <p>Pilih file baru untuk mengganti</p>
                <p class="file-name" style="margin-top:8px;font-size:12px;color:var(--text-muted)">Kosongkan jika tidak ingin mengubah</p>
                <input type="file" name="notulensi" accept=".pdf" onchange="updateFileLabel(this)">
            </div>
        </div>
        <div class="btn-group" style="justify-content:flex-end">
            <a href="list.php" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
