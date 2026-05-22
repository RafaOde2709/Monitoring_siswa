<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Kehadiran';
$pageSubtitle = 'Input & rekap kehadiran siswa';

$jenis = $_GET['jenis'] ?? 'rabuan';
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

// Get all active students
$siswaList = $db->query("SELECT * FROM siswa WHERE status='aktif' ORDER BY nama ASC")->fetchAll();

// Get existing attendance for this date/type
$existing = [];
$stmt = $db->prepare("SELECT siswa_id, status, catatan FROM kehadiran WHERE jenis=? AND tanggal=?");
$stmt->execute([$jenis, $tanggal]);
foreach ($stmt->fetchAll() as $row) {
    $existing[$row['siswa_id']] = $row;
}

// Handle save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenis = sanitize($_POST['jenis']);
    $tanggal = sanitize($_POST['tanggal']);
    
    // Delete existing for this date/type first
    $db->prepare("DELETE FROM kehadiran WHERE jenis=? AND tanggal=?")->execute([$jenis, $tanggal]);
    
    $insertStmt = $db->prepare("INSERT INTO kehadiran (siswa_id, jenis, tanggal, status, catatan) VALUES (?,?,?,?,?)");
    
    foreach ($_POST['status'] as $siswaId => $status) {
        $catatan = sanitize($_POST['catatan'][$siswaId] ?? '');
        $insertStmt->execute([$siswaId, $jenis, $tanggal, $status, $catatan]);
    }
    
    setFlash('success', 'Kehadiran berhasil disimpan.');
    header("Location: index.php?jenis=$jenis&tanggal=$tanggal");
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="toolbar">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap">
        <div class="form-group" style="margin-bottom:0">
            <label style="font-size:12px;margin-bottom:4px">Jenis Kegiatan</label>
            <select name="jenis" class="form-control" onchange="this.form.submit()" style="min-width:180px">
                <option value="rabuan" <?= $jenis === 'rabuan' ? 'selected' : '' ?>>Rabuan</option>
                <option value="mentoring" <?= $jenis === 'mentoring' ? 'selected' : '' ?>>Mentoring</option>
                <option value="binjas" <?= $jenis === 'binjas' ? 'selected' : '' ?>>Bina Jasmani</option>
            </select>
        </div>
        <div class="form-group" style="margin-bottom:0">
            <label style="font-size:12px;margin-bottom:4px">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="<?= $tanggal ?>" onchange="this.form.submit()">
        </div>
    </form>
    <a href="rekap.php" class="btn btn-outline"><i class="fas fa-chart-bar"></i> Rekap Kehadiran</a>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-clipboard-check"></i> 
            Kehadiran <?= ucfirst($jenis) ?> — <?= formatTanggal($tanggal) ?>
        </h3>
        <span class="badge badge-primary"><?= count($siswaList) ?> Siswa</span>
    </div>

    <?php if (empty($siswaList)): ?>
        <div class="empty-state">
            <i class="fas fa-users-slash"></i>
            <h3>Belum ada data siswa</h3>
            <p>Tambahkan data siswa terlebih dahulu</p>
        </div>
    <?php else: ?>
        <form method="POST">
            <input type="hidden" name="jenis" value="<?= $jenis ?>">
            <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
            
            <!-- Quick actions -->
            <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap">
                <button type="button" class="btn btn-sm btn-success" onclick="setAllStatus('hadir')"><i class="fas fa-check-double"></i> Semua Hadir</button>
                <button type="button" class="btn btn-sm btn-danger" onclick="setAllStatus('alpha')"><i class="fas fa-xmark"></i> Semua Alpha</button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($siswaList as $i => $s): 
                        $currentStatus = $existing[$s['id']]['status'] ?? 'hadir';
                        $currentCatatan = $existing[$s['id']]['catatan'] ?? '';
                    ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><span style="color:var(--blue);font-weight:600"><?= sanitize($s['nis']) ?></span></td>
                            <td style="color:var(--text-primary);font-weight:500"><?= sanitize($s['nama']) ?></td>
                            <td><?= sanitize($s['kelas']) ?></td>
                            <td>
                                <div class="check-group">
                                    <label class="check-item">
                                        <input type="radio" name="status[<?= $s['id'] ?>]" value="hadir" <?= $currentStatus === 'hadir' ? 'checked' : '' ?> class="status-radio">
                                        <span style="color:var(--green)">H</span>
                                    </label>
                                    <label class="check-item">
                                        <input type="radio" name="status[<?= $s['id'] ?>]" value="izin" <?= $currentStatus === 'izin' ? 'checked' : '' ?> class="status-radio">
                                        <span style="color:var(--cyan)">I</span>
                                    </label>
                                    <label class="check-item">
                                        <input type="radio" name="status[<?= $s['id'] ?>]" value="sakit" <?= $currentStatus === 'sakit' ? 'checked' : '' ?> class="status-radio">
                                        <span style="color:var(--amber)">S</span>
                                    </label>
                                    <label class="check-item">
                                        <input type="radio" name="status[<?= $s['id'] ?>]" value="alpha" <?= $currentStatus === 'alpha' ? 'checked' : '' ?> class="status-radio">
                                        <span style="color:var(--red)">A</span>
                                    </label>
                                </div>
                            </td>
                            <td>
                                <input type="text" name="catatan[<?= $s['id'] ?>]" class="form-control" style="min-width:150px;padding:6px 10px;font-size:13px" placeholder="Catatan..." value="<?= sanitize($currentCatatan) ?>">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="display:flex;justify-content:flex-end;margin-top:20px">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Kehadiran</button>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php
$inlineJS = "
function setAllStatus(status) {
    document.querySelectorAll('.status-radio').forEach(radio => {
        if (radio.value === status) radio.checked = true;
    });
}
";
include __DIR__ . '/../../includes/footer.php';
?>
