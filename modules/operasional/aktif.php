<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();

$opId = intval($_GET['id'] ?? 0);
$op = $db->prepare("SELECT * FROM operasional WHERE id=?");
$op->execute([$opId]);
$op = $op->fetch();
if (!$op) { setFlash('error','Kegiatan tidak ditemukan.'); header('Location: list.php'); exit; }

$pageTitle = 'Upload Laporan';
$pageSubtitle = $op['judul'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = sanitize($_POST['judul'] ?? 'Laporan Kegiatan');

    if (!empty($_FILES['laporan']['name'])) {
        $upload = uploadFile($_FILES['laporan'], 'assets/uploads/laporan');
        if ($upload['success']) {
            $db->prepare("INSERT INTO operasional_laporan (operasional_id, judul, laporan_path, uploaded_by) VALUES (?,?,?,?)")
               ->execute([$opId, $judul, $upload['path'], $_SESSION['user_id']]);
            setFlash('success','Laporan berhasil diupload.');
        } else {
            setFlash('error', $upload['message']);
        }
    } else {
        setFlash('error','Pilih file PDF terlebih dahulu.');
    }
    header("Location: detail.php?id=$opId"); exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<a href="detail.php?id=<?= $opId ?>" class="btn btn-sm btn-outline mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<div class="card" style="max-width:600px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-upload"></i> Upload Laporan Kegiatan</h3>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Judul Laporan</label>
            <input type="text" name="judul" class="form-control" value="Laporan Kegiatan <?= sanitize($op['judul']) ?>" placeholder="Judul laporan">
        </div>
        <div class="form-group">
            <label>File Laporan (PDF) <span class="required">*</span></label>
            <div class="file-upload">
                <i class="fas fa-cloud-arrow-up"></i>
                <p>Drag & drop atau <span>pilih file</span></p>
                <p class="file-name" style="margin-top:8px;font-size:12px;color:var(--text-muted)">Format: PDF, Maks: 10MB</p>
                <input type="file" name="laporan" accept=".pdf" required onchange="updateFileLabel(this)">
            </div>
        </div>
        <div class="btn-group" style="justify-content:flex-end">
            <a href="detail.php?id=<?= $opId ?>" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Upload</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
