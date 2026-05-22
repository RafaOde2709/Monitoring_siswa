<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();

$db = getDB();
$id = intval($_GET['id'] ?? 0);
$stmt = $db->prepare("SELECT * FROM siswa WHERE id = ?");
$stmt->execute([$id]);
$siswa = $stmt->fetch();

if (!$siswa) {
    setFlash('error', 'Siswa tidak ditemukan.');
    header('Location: list.php');
    exit;
}

$pageTitle = 'Edit Siswa';
$pageSubtitle = 'Edit data ' . $siswa['nama'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nis = sanitize($_POST['nis']);
    $nama = sanitize($_POST['nama']);
    $kelas = sanitize($_POST['kelas']);
    $regu = sanitize($_POST['regu'] ?? '');
    $jk = sanitize($_POST['jenis_kelamin']);
    $telp = sanitize($_POST['no_telepon'] ?? '');
    $alamat = sanitize($_POST['alamat'] ?? '');
    $status = sanitize($_POST['status']);

    try {
        $stmt = $db->prepare("UPDATE siswa SET nis=?, nama=?, kelas=?, regu=?, jenis_kelamin=?, no_telepon=?, alamat=?, status=? WHERE id=?");
        $stmt->execute([$nis, $nama, $kelas, $regu, $jk, $telp, $alamat, $status, $id]);
        setFlash('success', 'Data siswa berhasil diperbarui.');
        header('Location: list.php');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            setFlash('error', 'NIS sudah digunakan siswa lain.');
        } else {
            setFlash('error', 'Gagal memperbarui: ' . $e->getMessage());
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="card" style="max-width:800px">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-pen"></i> Edit Data Siswa</h3>
        <a href="list.php" class="btn btn-sm btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <form method="POST">
        <div class="form-row">
            <div class="form-group">
                <label>NIS <span class="required">*</span></label>
                <input type="text" name="nis" class="form-control" required value="<?= sanitize($siswa['nis']) ?>">
            </div>
            <div class="form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="nama" class="form-control" required value="<?= sanitize($siswa['nama']) ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Kelas <span class="required">*</span></label>
                <input type="text" name="kelas" class="form-control" required value="<?= sanitize($siswa['kelas']) ?>">
            </div>
            <div class="form-group">
                <label>Regu</label>
                <input type="text" name="regu" class="form-control" value="<?= sanitize($siswa['regu'] ?? '') ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Jenis Kelamin <span class="required">*</span></label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="L" <?= $siswa['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="P" <?= $siswa['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control" value="<?= sanitize($siswa['no_telepon'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?= sanitize($siswa['alamat'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="aktif" <?= $siswa['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="nonaktif" <?= $siswa['status'] === 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <div class="btn-group" style="justify-content:flex-end">
            <a href="list.php" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
