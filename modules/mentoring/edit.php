<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM mentoring WHERE id=?");
$stmt->execute([$id]);
$m = $stmt->fetch();
if (!$m) { setFlash('error','Data tidak ditemukan.'); header('Location: list.php'); exit; }

$pageTitle = 'Edit Mentoring';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal = sanitize($_POST['tanggal']);
    $judul = sanitize($_POST['judul_materi']);
    $pengisi = sanitize($_POST['pengisi_materi']);
    $kebutuhan = sanitize($_POST['kebutuhan_logistik'] ?? '');
    $catatan = sanitize($_POST['catatan'] ?? '');
    $bahanPath = $m['bahan_ajar_path'];

    if (!empty($_FILES['bahan_ajar']['name'])) {
        if ($m['bahan_ajar_path']) deleteFile($m['bahan_ajar_path']);
        $upload = uploadFile($_FILES['bahan_ajar'], 'assets/uploads/bahan_ajar',
            ['application/pdf','application/msword','application/vnd.openxmlformats-officedocument.wordprocessingml.document',
             'application/vnd.ms-powerpoint','application/vnd.openxmlformats-officedocument.presentationml.presentation']);
        if ($upload['success']) $bahanPath = $upload['path'];
    }

    $db->prepare("UPDATE mentoring SET tanggal=?, judul_materi=?, pengisi_materi=?, bahan_ajar_path=?, kebutuhan_logistik=?, catatan=? WHERE id=?")
       ->execute([$tanggal, $judul, $pengisi, $bahanPath, $kebutuhan, $catatan, $id]);
    setFlash('success','Mentoring berhasil diperbarui.');
    header('Location: list.php'); exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="card" style="max-width:800px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-pen"></i> Edit Mentoring</h3>
        <a href="list.php" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row">
            <div class="form-group">
                <label>Tanggal <span class="required">*</span></label>
                <input type="date" name="tanggal" class="form-control" required value="<?= $m['tanggal'] ?>">
            </div>
            <div class="form-group">
                <label>Pengisi Materi <span class="required">*</span></label>
                <input type="text" name="pengisi_materi" class="form-control" required value="<?= sanitize($m['pengisi_materi']) ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Judul Materi <span class="required">*</span></label>
            <input type="text" name="judul_materi" class="form-control" required value="<?= sanitize($m['judul_materi']) ?>">
        </div>
        <div class="form-group">
            <label>Kebutuhan Logistik</label>
            <textarea name="kebutuhan_logistik" class="form-control"><?= sanitize($m['kebutuhan_logistik'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control"><?= sanitize($m['catatan'] ?? '') ?></textarea>
        </div>
        <?php if ($m['bahan_ajar_path']): ?>
            <div class="form-group">
                <label>Bahan Ajar Saat Ini</label>
                <a href="<?= BASE_URL ?>/<?= $m['bahan_ajar_path'] ?>" target="_blank" class="btn btn-sm btn-success"><i class="fas fa-file"></i> Lihat</a>
            </div>
        <?php endif; ?>
        <div class="form-group">
            <label>Upload Bahan Ajar Baru</label>
            <div class="file-upload">
                <i class="fas fa-cloud-arrow-up"></i>
                <p>Pilih file baru untuk mengganti</p>
                <p class="file-name" style="margin-top:8px;font-size:12px;color:var(--text-muted)">Kosongkan jika tidak ingin mengubah</p>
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
