<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();

$db = getDB();
$pageTitle = 'Data Siswa';
$pageSubtitle = 'Kelola data siswa';

$search = $_GET['search'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 15;

$where = '';
$params = [];
if ($search) {
    $where = "WHERE (nama LIKE ? OR nis LIKE ? OR kelas LIKE ? OR regu LIKE ?)";
    $params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

$total = $db->prepare("SELECT COUNT(*) FROM siswa $where");
$total->execute($params);
$totalRows = $total->fetchColumn();
$pagination = paginate($totalRows, $perPage, $page);

$stmt = $db->prepare("SELECT * FROM siswa $where ORDER BY nama ASC LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}");
$stmt->execute($params);
$siswaList = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="toolbar">
    <div class="search-bar">
        <form method="GET">
            <i class="fas fa-search"></i>
            <input type="text" name="search" placeholder="Cari siswa..." value="<?= sanitize($search) ?>">
        </form>
    </div>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Siswa</a>
</div>

<div class="card">
    <?php if (empty($siswaList)): ?>
        <div class="empty-state">
            <i class="fas fa-users-slash"></i>
            <h3>Belum ada data siswa</h3>
            <p>Mulai dengan menambahkan data siswa baru</p>
            <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Siswa</a>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Regu</th>
                        <th>L/P</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($siswaList as $i => $s): ?>
                    <tr>
                        <td><?= $pagination['offset'] + $i + 1 ?></td>
                        <td><span style="color:var(--blue);font-weight:600"><?= sanitize($s['nis']) ?></span></td>
                        <td>
                            <a href="profile.php?id=<?= $s['id'] ?>" style="color:var(--text-primary);font-weight:500">
                                <?= sanitize($s['nama']) ?>
                            </a>
                        </td>
                        <td><?= sanitize($s['kelas']) ?></td>
                        <td><?= sanitize($s['regu'] ?? '-') ?></td>
                        <td><?= $s['jenis_kelamin'] ?></td>
                        <td><?= $s['status'] === 'aktif' ? statusBadge('aktif_siswa') : statusBadge('nonaktif') ?></td>
                        <td>
                            <div class="btn-group">
                                <a href="profile.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline" title="Profil"><i class="fas fa-eye"></i></a>
                                <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline" title="Edit"><i class="fas fa-pen"></i></a>
                                <a href="javascript:void(0)" onclick="confirmDelete('Hapus siswa <?= sanitize($s['nama']) ?>?', 'delete.php?id=<?= $s['id'] ?>')" class="btn btn-sm btn-outline" title="Hapus" style="color:var(--red)"><i class="fas fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= renderPagination($pagination, 'list.php' . ($search ? "?search=$search&" : '')) ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
