<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Tambah Rabuan';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = sanitize($_POST['tanggal']);
    $judul = sanitize($_POST['judul']);
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $notulensiPath = null;

    if (!empty($_FILES['notulensi']['name'])) {
        $upload = uploadFile($_FILES['notulensi'], 'assets/uploads/notulensi');
        if ($upload['success']) {
            $notulensiPath = $upload['path'];
        } else {
            setFlash('error', $upload['message']);
            header('Location: create.php');
            exit;
        }
    }

    $stmt = $db->prepare("INSERT INTO rabuan (tanggal, judul, deskripsi, notulensi_path, uploaded_by) VALUES (?,?,?,?,?)");
    $stmt->execute([$tanggal, $judul, $deskripsi, $notulensiPath, $_SESSION['user_id']]);

    // Auto-add to timeline
    $db->prepare("INSERT INTO timeline (judul, jenis, tanggal_mulai, deskripsi, warna) VALUES (?,?,?,?,?)")
       ->execute(["Rabuan: $judul", 'rabuan', $tanggal, $deskripsi, '#f59e0b']);

    setFlash('success', 'Rabuan berhasil ditambahkan.');
    header('Location: list.php');
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="card" style="max-width:700px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-calendar-plus"></i> Tambah Rabuan</h3>
        <a href="list.php" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal <span class="required">*</span></label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Judul Rapat <span class="required">*</span></label>
                <input type="text" name="judul" class="form-control" required placeholder="Judul rapat rabuan">
            </div>
        </div>
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" placeholder="Deskripsi rapat..."></textarea>
        </div>
        <div class="form-group">
            <label>Upload Notulensi (PDF)</label>
            <div class="file-upload">
                <i class="fas fa-cloud-arrow-up"></i>
                <p>Drag & drop atau <span>pilih file</span></p>
                <p class="file-name" style="margin-top:8px;font-size:12px;color:var(--text-muted)">Format: PDF, Maks: 10MB</p>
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
