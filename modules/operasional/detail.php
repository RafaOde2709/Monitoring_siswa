<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();

$id = intval($_GET['id'] ?? 0);
$op = $db->prepare("SELECT * FROM operasional WHERE id=?");
$op->execute([$id]);
$op = $op->fetch();
if (!$op) { setFlash('error','Kegiatan tidak ditemukan.'); header('Location: list.php'); exit; }

$pageTitle = $op['judul'];
$pageSubtitle = 'Detail Kegiatan Operasional';

// Get pra-operasional
$pra = $db->prepare("SELECT * FROM pra_operasional WHERE operasional_id=?");
$pra->execute([$id]);
$pra = $pra->fetch();

$praPeralatanPribadi = $pra ? $db->prepare("SELECT * FROM pra_peralatan_pribadi WHERE pra_id=?") : null;
if ($praPeralatanPribadi) { $praPeralatanPribadi->execute([$pra['id']]); $praPeralatanPribadi = $praPeralatanPribadi->fetchAll(); } else { $praPeralatanPribadi = []; }

$praPeralatanRegu = $pra ? $db->prepare("SELECT * FROM pra_peralatan_regu WHERE pra_id=?") : null;
if ($praPeralatanRegu) { $praPeralatanRegu->execute([$pra['id']]); $praPeralatanRegu = $praPeralatanRegu->fetchAll(); } else { $praPeralatanRegu = []; }

$praPerbekalan = $pra ? $db->prepare("SELECT * FROM pra_perbekalan WHERE pra_id=?") : null;
if ($praPerbekalan) { $praPerbekalan->execute([$pra['id']]); $praPerbekalan = $praPerbekalan->fetchAll(); } else { $praPerbekalan = []; }

$praPeserta = $pra ? $db->prepare("SELECT pp.*, s.nama, s.nis, s.kelas FROM pra_peserta pp JOIN siswa s ON pp.siswa_id=s.id WHERE pp.pra_id=?") : null;
if ($praPeserta) { $praPeserta->execute([$pra['id']]); $praPeserta = $praPeserta->fetchAll(); } else { $praPeserta = []; }

// Get laporan
$laporanList = $db->prepare("SELECT ol.*, u.full_name FROM operasional_laporan ol LEFT JOIN users u ON ol.uploaded_by=u.id WHERE ol.operasional_id=? ORDER BY ol.created_at DESC");
$laporanList->execute([$id]);
$laporanList = $laporanList->fetchAll();

// Get pasca-operasional
$pasca = $db->prepare("SELECT * FROM pasca_operasional WHERE operasional_id=?");
$pasca->execute([$id]);
$pasca = $pasca->fetch();

$pascaChecklist = $pasca ? $db->prepare("SELECT * FROM pasca_checklist WHERE pasca_id=? ORDER BY jenis, nama_alat") : null;
if ($pascaChecklist) { $pascaChecklist->execute([$pasca['id']]); $pascaChecklist = $pascaChecklist->fetchAll(); } else { $pascaChecklist = []; }

// Handle status update
if (isset($_GET['set_status'])) {
    $newStatus = sanitize($_GET['set_status']);
    if (in_array($newStatus, ['pra','aktif','pasca','selesai'])) {
        $db->prepare("UPDATE operasional SET status=? WHERE id=?")->execute([$newStatus, $id]);
        setFlash('success', 'Status berhasil diperbarui.');
        header("Location: detail.php?id=$id"); exit;
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<a href="list.php" class="btn btn-sm btn-outline mb-3"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>

<!-- Status Info -->
<div class="card mb-3">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px">
        <div>
            <h2 style="font-size:20px;font-weight:700"><?= sanitize($op['judul']) ?></h2>
            <p style="color:var(--text-muted);margin-top:4px">
                <i class="fas fa-calendar"></i> <?= formatTanggal($op['tanggal_mulai']) ?><?= $op['tanggal_selesai'] ? ' — ' . formatTanggal($op['tanggal_selesai']) : '' ?>
                <?php if ($op['lokasi']): ?> &nbsp;|&nbsp; <i class="fas fa-map-pin"></i> <?= sanitize($op['lokasi']) ?><?php endif; ?>
            </p>
        </div>
        <div><?= statusBadge($op['status']) ?></div>
    </div>
</div>

<!-- Stepper -->
<div class="stepper">
    <div class="step <?= $op['status'] === 'pra' ? 'active' : (in_array($op['status'], ['aktif','pasca','selesai']) ? 'completed' : '') ?>">
        <div class="step-circle"><?= in_array($op['status'], ['aktif','pasca','selesai']) ? '<i class="fas fa-check"></i>' : '1' ?></div>
        <div class="step-label">Pra-Operasional</div>
    </div>
    <div class="step-line <?= in_array($op['status'], ['aktif','pasca','selesai']) ? 'completed' : '' ?>"></div>
    <div class="step <?= $op['status'] === 'aktif' ? 'active' : (in_array($op['status'], ['pasca','selesai']) ? 'completed' : '') ?>">
        <div class="step-circle"><?= in_array($op['status'], ['pasca','selesai']) ? '<i class="fas fa-check"></i>' : '2' ?></div>
        <div class="step-label">Operasional</div>
    </div>
    <div class="step-line <?= in_array($op['status'], ['pasca','selesai']) ? 'completed' : '' ?>"></div>
    <div class="step <?= $op['status'] === 'pasca' ? 'active' : ($op['status'] === 'selesai' ? 'completed' : '') ?>">
        <div class="step-circle"><?= $op['status'] === 'selesai' ? '<i class="fas fa-check"></i>' : '3' ?></div>
        <div class="step-label">Pasca-Operasional</div>
    </div>
    <div class="step-line <?= $op['status'] === 'selesai' ? 'completed' : '' ?>"></div>
    <div class="step <?= $op['status'] === 'selesai' ? 'completed' : '' ?>">
        <div class="step-circle"><?= $op['status'] === 'selesai' ? '<i class="fas fa-check"></i>' : '4' ?></div>
        <div class="step-label">Selesai</div>
    </div>
</div>

<!-- Status Control Buttons -->
<div style="display:flex;gap:8px;justify-content:center;margin-bottom:28px;flex-wrap:wrap">
    <?php if ($op['status'] === 'pra'): ?>
        <a href="?id=<?= $id ?>&set_status=aktif" class="btn btn-primary btn-sm"><i class="fas fa-play"></i> Mulai Operasional</a>
    <?php elseif ($op['status'] === 'aktif'): ?>
        <a href="?id=<?= $id ?>&set_status=pasca" class="btn btn-warning btn-sm"><i class="fas fa-forward"></i> Ke Pasca-Op</a>
    <?php elseif ($op['status'] === 'pasca'): ?>
        <a href="?id=<?= $id ?>&set_status=selesai" class="btn btn-success btn-sm"><i class="fas fa-check-double"></i> Selesai</a>
    <?php endif; ?>
</div>

<!-- Tabs for each phase -->
<div class="card">
    <div class="tabs">
        <button class="tab active" data-tab="tab-pra">Pra-Operasional</button>
        <button class="tab" data-tab="tab-ops">Operasional</button>
        <button class="tab" data-tab="tab-pasca">Pasca-Operasional</button>
    </div>

    <!-- Pra-Operasional Tab -->
    <div class="tab-content active" id="tab-pra">
        <a href="pra.php?id=<?= $id ?>" class="btn btn-sm btn-primary mb-2"><i class="fas fa-edit"></i> Edit Pra-Operasional</a>
        
        <?php if ($pra && $pra['perencanaan']): ?>
            <div class="mb-3">
                <h4 style="font-size:14px;margin-bottom:8px;color:var(--text-secondary)"><i class="fas fa-clipboard-list"></i> Perencanaan</h4>
                <p style="color:var(--text-muted);padding:12px;background:var(--bg-input);border-radius:var(--radius-sm)"><?= nl2br(sanitize($pra['perencanaan'])) ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($praPeralatanPribadi)): ?>
        <h4 style="font-size:14px;margin:16px 0 8px;color:var(--text-secondary)"><i class="fas fa-backpack"></i> Peralatan Pribadi</h4>
        <div class="table-container mb-2">
            <table><thead><tr><th>Nama Alat</th><th>Jumlah</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($praPeralatanPribadi as $pp): ?>
                <tr><td><?= sanitize($pp['nama_alat']) ?></td><td><?= $pp['jumlah'] ?></td><td><?= statusBadge($pp['status']) ?></td></tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
        <?php endif; ?>

        <?php if (!empty($praPeralatanRegu)): ?>
        <h4 style="font-size:14px;margin:16px 0 8px;color:var(--text-secondary)"><i class="fas fa-toolbox"></i> Peralatan Regu</h4>
        <div class="table-container mb-2">
            <table><thead><tr><th>Nama Alat</th><th>Jumlah</th><th>Regu</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($praPeralatanRegu as $pr): ?>
                <tr><td><?= sanitize($pr['nama_alat']) ?></td><td><?= $pr['jumlah'] ?></td><td><?= sanitize($pr['regu'] ?? '-') ?></td><td><?= statusBadge($pr['status']) ?></td></tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
        <?php endif; ?>

        <?php if (!empty($praPeserta)): ?>
        <h4 style="font-size:14px;margin:16px 0 8px;color:var(--text-secondary)"><i class="fas fa-users"></i> Peserta (<?= count($praPeserta) ?> siswa)</h4>
        <div class="table-container">
            <table><thead><tr><th>NIS</th><th>Nama</th><th>Kelas</th><th>Regu</th><th>Keterangan</th></tr></thead><tbody>
            <?php foreach ($praPeserta as $ps): ?>
                <tr><td><?= sanitize($ps['nis']) ?></td><td style="font-weight:500;color:var(--text-primary)"><?= sanitize($ps['nama']) ?></td><td><?= sanitize($ps['kelas']) ?></td><td><?= sanitize($ps['regu'] ?? '-') ?></td><td><?= sanitize($ps['keterangan'] ?? '-') ?></td></tr>
            <?php endforeach; ?>
            </tbody></table>
        </div>
        <?php endif; ?>
        
        <?php if (!$pra || (empty($praPeralatanPribadi) && empty($praPeralatanRegu) && empty($praPeserta) && !$pra['perencanaan'])): ?>
            <div class="empty-state" style="padding:30px"><i class="fas fa-clipboard-list"></i><p>Belum ada data pra-operasional</p></div>
        <?php endif; ?>
    </div>

    <!-- Operasional Tab -->
    <div class="tab-content" id="tab-ops">
        <a href="aktif.php?id=<?= $id ?>" class="btn btn-sm btn-primary mb-2"><i class="fas fa-upload"></i> Upload Laporan</a>
        
        <?php if (empty($laporanList)): ?>
            <div class="empty-state" style="padding:30px"><i class="fas fa-file-lines"></i><p>Belum ada laporan</p></div>
        <?php else: ?>
            <div class="table-container">
                <table><thead><tr><th>Judul</th><th>File</th><th>Oleh</th><th>Tanggal</th></tr></thead><tbody>
                <?php foreach ($laporanList as $lp): ?>
                    <tr>
                        <td style="font-weight:500;color:var(--text-primary)"><?= sanitize($lp['judul'] ?? 'Laporan') ?></td>
                        <td><a href="<?= BASE_URL ?>/<?= $lp['laporan_path'] ?>" target="_blank" class="btn btn-sm btn-success"><i class="fas fa-file-pdf"></i> Lihat PDF</a></td>
                        <td><?= sanitize($lp['full_name'] ?? '-') ?></td>
                        <td><?= formatTanggal($lp['created_at'], false) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody></table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pasca-Operasional Tab -->
    <div class="tab-content" id="tab-pasca">
        <a href="pasca.php?id=<?= $id ?>" class="btn btn-sm btn-primary mb-2"><i class="fas fa-edit"></i> Edit Checklist</a>
        
        <?php if (empty($pascaChecklist)): ?>
            <div class="empty-state" style="padding:30px"><i class="fas fa-wrench"></i><p>Belum ada checklist pemeliharaan</p></div>
        <?php else: ?>
            <div class="table-container">
                <table><thead><tr><th>Nama Peralatan</th><th>Jenis</th><th>Kondisi</th><th>Catatan</th></tr></thead><tbody>
                <?php foreach ($pascaChecklist as $pc): ?>
                    <tr>
                        <td style="font-weight:500;color:var(--text-primary)"><?= sanitize($pc['nama_alat']) ?></td>
                        <td><span class="badge <?= $pc['jenis'] === 'pribadi' ? 'badge-info' : 'badge-purple' ?>"><?= ucfirst($pc['jenis']) ?></span></td>
                        <td><?= statusBadge($pc['kondisi']) ?></td>
                        <td style="font-size:13px;color:var(--text-muted)"><?= sanitize($pc['catatan'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody></table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
