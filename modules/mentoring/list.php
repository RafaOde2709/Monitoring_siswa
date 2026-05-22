<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Mentoring';
$pageSubtitle = 'Kelola sesi mentoring';

$page = max(1, intval($_GET['page'] ?? 1));
$total = $db->query("SELECT COUNT(*) FROM mentoring")->fetchColumn();
$pagination = paginate($total, 10, $page);

$stmt = $db->prepare("SELECT * FROM mentoring ORDER BY tanggal DESC LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}");
$stmt->execute();
$list = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="toolbar">
    <div></div>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Mentoring</a>
</div>

<div class="card">
    <?php if (empty($list)): ?>
        <div class="empty-state">
            <i class="fas fa-chalkboard"></i>
            <h3>Belum ada data Mentoring</h3>
            <p>Mulai dengan menambahkan sesi mentoring baru</p>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead><tr><th>No</th><th>Tanggal</th><th>Materi</th><th>Pengisi</th><th>Bahan Ajar</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($list as $i => $m): ?>
                    <tr>
                        <td><?= $pagination['offset'] + $i + 1 ?></td>
                        <td style="white-space:nowrap"><?= formatTanggal($m['tanggal']) ?></td>
                        <td style="color:var(--text-primary);font-weight:500"><?= sanitize($m['judul_materi']) ?></td>
                        <td><?= sanitize($m['pengisi_materi']) ?></td>
                        <td>
                            <?php if ($m['bahan_ajar_path']): ?>
                                <a href="<?= BASE_URL ?>/<?= $m['bahan_ajar_path'] ?>" target="_blank" class="btn btn-sm btn-success"><i class="fas fa-file"></i> Lihat</a>
                            <?php else: ?>
                                <span class="badge badge-danger">Tidak ada</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="edit.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline"><i class="fas fa-pen"></i></a>
                                <a href="javascript:void(0)" onclick="confirmDelete('Hapus mentoring ini?','delete.php?id=<?= $m['id'] ?>')" class="btn btn-sm btn-outline" style="color:var(--red)"><i class="fas fa-trash"></i></a>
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
