<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Rabuan';
$pageSubtitle = 'Kelola rapat rutin Rabuan';

$page = max(1, intval($_GET['page'] ?? 1));
$total = $db->query("SELECT COUNT(*) FROM rabuan")->fetchColumn();
$pagination = paginate($total, 10, $page);

$stmt = $db->prepare("SELECT r.*, u.full_name as uploader FROM rabuan r LEFT JOIN users u ON r.uploaded_by=u.id ORDER BY r.tanggal DESC LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}");
$stmt->execute();
$list = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="toolbar">
    <div></div>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Rabuan</a>
</div>

<div class="card">
    <?php if (empty($list)): ?>
        <div class="empty-state">
            <i class="fas fa-calendar-xmark"></i>
            <h3>Belum ada data Rabuan</h3>
            <p>Mulai dengan menambahkan jadwal rapat Rabuan</p>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead><tr><th>No</th><th>Tanggal</th><th>Judul</th><th>Notulensi</th><th>Oleh</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($list as $i => $r): ?>
                    <tr>
                        <td><?= $pagination['offset'] + $i + 1 ?></td>
                        <td style="white-space:nowrap"><?= formatTanggal($r['tanggal']) ?></td>
                        <td style="color:var(--text-primary);font-weight:500"><?= sanitize($r['judul']) ?></td>
                        <td>
                            <?php if ($r['notulensi_path']): ?>
                                <a href="<?= BASE_URL ?>/<?= $r['notulensi_path'] ?>" target="_blank" class="btn btn-sm btn-success">
                                    <i class="fas fa-file-pdf"></i> Lihat PDF
                                </a>
                            <?php else: ?>
                                <span class="badge badge-danger">Belum diupload</span>
                            <?php endif; ?>
                        </td>
                        <td><?= sanitize($r['uploader'] ?? '-') ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline"><i class="fas fa-pen"></i></a>
                                <a href="javascript:void(0)" onclick="confirmDelete('Hapus rabuan ini?','delete.php?id=<?= $r['id'] ?>')" class="btn btn-sm btn-outline" style="color:var(--red)"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= renderPagination($pagination, 'list.php') ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
