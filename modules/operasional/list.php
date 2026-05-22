<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Kegiatan Operasional';
$pageSubtitle = 'Kelola kegiatan lapangan';

$list = $db->query("SELECT * FROM operasional ORDER BY created_at DESC")->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="toolbar">
    <div></div>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kegiatan</a>
</div>

<div class="card">
    <?php if (empty($list)): ?>
        <div class="empty-state">
            <i class="fas fa-mountain-sun"></i>
            <h3>Belum ada kegiatan operasional</h3>
            <p>Mulai dengan menambahkan kegiatan baru</p>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead><tr><th>No</th><th>Judul</th><th>Tanggal</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($list as $i => $op): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td style="color:var(--text-primary);font-weight:500"><?= sanitize($op['judul']) ?></td>
                        <td style="white-space:nowrap"><?= formatTanggal($op['tanggal_mulai'], false) ?><?= $op['tanggal_selesai'] ? ' - ' . formatTanggal($op['tanggal_selesai'], false) : '' ?></td>
                        <td><?= sanitize($op['lokasi'] ?? '-') ?></td>
                        <td><?= statusBadge($op['status']) ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="detail.php?id=<?= $op['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i> Detail</a>
                                <a href="javascript:void(0)" onclick="confirmDelete('Hapus kegiatan ini?','delete.php?id=<?= $op['id'] ?>')" class="btn btn-sm btn-outline" style="color:var(--red)"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
