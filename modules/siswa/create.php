<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();

$db = getDB();
$pageTitle = 'Tambah Siswa';
$pageSubtitle = 'Tambah data siswa baru';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = sanitize($_POST['nis']);
    $nama = sanitize($_POST['nama']);
    $kelas = sanitize($_POST['kelas']);
    $regu = sanitize($_POST['regu'] ?? '');
    $jk = sanitize($_POST['jenis_kelamin']);
    $telp = sanitize($_POST['no_telepon'] ?? '');
    $alamat = sanitize($_POST['alamat'] ?? '');

    try {
        $stmt = $db->prepare("INSERT INTO siswa (nis, nama, kelas, regu, jenis_kelamin, no_telepon, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nis, $nama, $kelas, $regu, $jk, $telp, $alamat]);
        setFlash('success', 'Siswa berhasil ditambahkan.');
        header('Location: list.php');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            setFlash('error', 'NIS sudah terdaftar.');
        } else {
            setFlash('error', 'Gagal menambahkan siswa: ' . $e->getMessage());
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="card" style="max-width:800px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-plus"></i> Form Tambah Siswa</h3>
        <a href="list.php" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>NIS <span class="required">*</span></label>
                <input type="text" name="nis" class="form-control" required placeholder="Nomor Induk Siswa" value="<?= sanitize($_POST['nis'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="nama" class="form-control" required placeholder="Nama lengkap siswa" value="<?= sanitize($_POST['nama'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Kelas <span class="required">*</span></label>
                <input type="text" name="kelas" class="form-control" required placeholder="Contoh: XII-IPA-1" value="<?= sanitize($_POST['kelas'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Regu</label>
                <input type="text" name="regu" class="form-control" placeholder="Nama regu/tim" value="<?= sanitize($_POST['regu'] ?? '') ?>">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Jenis Kelamin <span class="required">*</span></label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control" placeholder="08xxxxxxxxxx" value="<?= sanitize($_POST['no_telepon'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" placeholder="Alamat lengkap"><?= sanitize($_POST['alamat'] ?? '') ?></textarea>
        </div>

        <div class="btn-group" style="justify-content:flex-end">
            <a href="list.php" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
