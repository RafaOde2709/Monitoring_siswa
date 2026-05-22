<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Bina Jasmani';
$pageSubtitle = 'Kelola sesi latihan fisik';

$list = $db->query("SELECT bs.*, COUNT(bn.id) as jumlah_nilai FROM binjas_sesi bs LEFT JOIN binjas_nilai bn ON bs.id = bn.sesi_id GROUP BY bs.id ORDER BY bs.tanggal DESC")->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="toolbar">
    <div class="btn-group">
        <a href="standar.php" class="btn btn-outline"><i class="fas fa-gauge-high"></i> Standar Nilai</a>
        <a href="visualisasi.php" class="btn btn-outline"><i class="fas fa-chart-line"></i> Visualisasi</a>
    </div>
    <a href="create.php" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Sesi</a>
</div>

<div class="card">
    <?php if (empty($list)): ?>
        <div class="empty-state">
            <i class="fas fa-dumbbell"></i>
            <h3>Belum ada sesi latihan</h3>
            <p>Mulai dengan menambahkan sesi Bina Jasmani baru</p>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead><tr><th>No</th><th>Tanggal</th><th>Jenis Latihan</th><th>Deskripsi</th><th>Nilai Terinput</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($list as $i => $s): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td style="white-space:nowrap"><?= formatTanggal($s['tanggal']) ?></td>
                        <td style="color:var(--text-primary);font-weight:500"><?= sanitize($s['jenis_latihan']) ?></td>
                        <td><?= sanitize($s['deskripsi'] ?? '-') ?></td>
                        <td><span class="badge badge-primary"><?= $s['jumlah_nilai'] ?> siswa</span></td>
                        <td>
                            <div class="btn-group">
                                <a href="input_nilai.php?sesi_id=<?= $s['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i> Input Nilai</a>
                                <a href="javascript:void(0)" onclick="confirmDelete('Hapus sesi ini?','delete_sesi.php?id=<?= $s['id'] ?>')" class="btn btn-sm btn-outline" style="color:var(--red)"><i class="fas fa-trash"></i></a>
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
