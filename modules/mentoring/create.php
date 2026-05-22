<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Tambah Mentoring';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = sanitize($_POST['tanggal']);
    $judul = sanitize($_POST['judul_materi']);
    $pengisi = sanitize($_POST['pengisi_materi']);
    $kebutuhan = sanitize($_POST['kebutuhan_logistik'] ?? '');
    $catatan = sanitize($_POST['catatan'] ?? '');
    $bahanPath = null;

    if (!empty($_FILES['bahan_ajar']['name'])) {
        $upload = uploadFile($_FILES['bahan_ajar'], 'assets/uploads/bahan_ajar', 
            ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document',
             'application/vnd.ms-powerpoint','application/vnd.openxmlformats-officedocument.presentationml.presentation']);
        if ($upload['success']) $bahanPath = $upload['path'];
        else { setFlash('error', $upload['message']); header('Location: create.php'); exit; }
    }

    $db->prepare("INSERT INTO mentoring (tanggal, judul_materi, pengisi_materi, bahan_ajar_path, kebutuhan_logistik, catatan) VALUES (?,?,?,?,?,?)")
       ->execute([$tanggal, $judul, $pengisi, $bahanPath, $kebutuhan, $catatan]);

    $db->prepare("INSERT INTO timeline (judul, jenis, tanggal_mulai, deskripsi, warna) VALUES (?,?,?,?,?)")
       ->execute(["Mentoring: $judul", 'mentoring', $tanggal, "Pengisi: $pengisi", '#8b5cf6']);

    setFlash('success','Mentoring berhasil ditambahkan.');
    header('Location: list.php'); exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="card" style="max-width:800px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chalkboard-user"></i> Tambah Sesi Mentoring</h3>
        <a href="list.php" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal <span class="required">*</span></label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Pengisi Materi <span class="required">*</span></label>
                <input type="text" name="pengisi_materi" class="form-control" required placeholder="Nama tutor / mentor">
            </div>
        </div>
        <div class="form-group">
            <label>Judul Materi <span class="required">*</span></label>
            <input type="text" name="judul_materi" class="form-control" required placeholder="Judul materi mentoring">
        </div>
        <div class="form-group">
            <label>Kebutuhan Logistik</label>
            <textarea name="kebutuhan_logistik" class="form-control" placeholder="Kebutuhan selama sesi berlangsung (proyektor, whiteboard, dll)"></textarea>
        </div>
        <div class="form-group">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control" placeholder="Catatan tambahan"></textarea>
        </div>
        <div class="form-group">
            <label>Upload Bahan Ajar</label>
            <div class="file-upload">
                <i class="fas fa-cloud-arrow-up"></i>
                <p>Drag & drop atau <span>pilih file</span></p>
                <p class="file-name" style="margin-top:8px;font-size:12px;color:var(--text-muted)">Format: PDF, DOC, PPT | Maks: 10MB</p>
                <input type="file" name="bahan_ajar" accept=".pdf,.doc,.docx,.ppt,.pptx" onchange="updateFileLabel(this)">
            </div>
        </div>
        <div class="btn-group" style="justify-content:flex-end">
            <a href="list.php" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
