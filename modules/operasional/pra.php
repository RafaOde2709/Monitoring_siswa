<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();

$opId = intval($_GET['id'] ?? 0);
$op = $db->prepare("SELECT * FROM operasional WHERE id=?");
$op->execute([$opId]);
$op = $op->fetch();
if (!$op) { setFlash('error','Kegiatan tidak ditemukan.'); header('Location: list.php'); exit; }

$pra = $db->prepare("SELECT * FROM pra_operasional WHERE operasional_id=?");
$pra->execute([$opId]);
$pra = $pra->fetch();
if (!$pra) {
    $db->prepare("INSERT INTO pra_operasional (operasional_id) VALUES (?)")->execute([$opId]);
    $pra = $db->prepare("SELECT * FROM pra_operasional WHERE operasional_id=?");
    $pra->execute([$opId]);
    $pra = $pra->fetch();
}

$pageTitle = 'Pra-Operasional';
$pageSubtitle = $op['judul'];

// Get siswa list
$siswaList = $db->query("SELECT * FROM siswa WHERE status='aktif' ORDER BY nama")->fetchAll();
$existingPeserta = [];
$stmt = $db->prepare("SELECT siswa_id FROM pra_peserta WHERE pra_id=?");
$stmt->execute([$pra['id']]);
foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $sid) { $existingPeserta[$sid] = true; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $perencanaan = sanitize($_POST['perencanaan'] ?? '');
    $db->prepare("UPDATE pra_operasional SET perencanaan=? WHERE id=?")->execute([$perencanaan, $pra['id']]);

    // Peralatan Pribadi
    $db->prepare("DELETE FROM pra_peralatan_pribadi WHERE pra_id=?")->execute([$pra['id']]);
    if (!empty($_POST['alat_pribadi_nama'])) {
        $insertPP = $db->prepare("INSERT INTO pra_peralatan_pribadi (pra_id, nama_alat, jumlah, status) VALUES (?,?,?,?)");
        foreach ($_POST['alat_pribadi_nama'] as $k => $nama) {
            if ($nama) $insertPP->execute([$pra['id'], sanitize($nama), intval($_POST['alat_pribadi_jumlah'][$k] ?? 1), sanitize($_POST['alat_pribadi_status'][$k] ?? 'tersedia')]);
        }
    }

    // Peralatan Regu
    $db->prepare("DELETE FROM pra_peralatan_regu WHERE pra_id=?")->execute([$pra['id']]);
    if (!empty($_POST['alat_regu_nama'])) {
        $insertPR = $db->prepare("INSERT INTO pra_peralatan_regu (pra_id, nama_alat, jumlah, regu, status) VALUES (?,?,?,?,?)");
        foreach ($_POST['alat_regu_nama'] as $k => $nama) {
            if ($nama) $insertPR->execute([$pra['id'], sanitize($nama), intval($_POST['alat_regu_jumlah'][$k] ?? 1), sanitize($_POST['alat_regu_regu'][$k] ?? ''), sanitize($_POST['alat_regu_status'][$k] ?? 'tersedia')]);
        }
    }

    // Perbekalan
    $db->prepare("DELETE FROM pra_perbekalan WHERE pra_id=?")->execute([$pra['id']]);
    if (!empty($_POST['perbekalan_nama'])) {
        $insertPB = $db->prepare("INSERT INTO pra_perbekalan (pra_id, nama_item, jumlah, regu) VALUES (?,?,?,?)");
        foreach ($_POST['perbekalan_nama'] as $k => $nama) {
            if ($nama) $insertPB->execute([$pra['id'], sanitize($nama), intval($_POST['perbekalan_jumlah'][$k] ?? 1), sanitize($_POST['perbekalan_regu'][$k] ?? '')]);
        }
    }

    // Peserta
    $db->prepare("DELETE FROM pra_peserta WHERE pra_id=?")->execute([$pra['id']]);
    if (!empty($_POST['peserta'])) {
        $insertPS = $db->prepare("INSERT INTO pra_peserta (pra_id, siswa_id, regu, keterangan) VALUES (?,?,?,?)");
        foreach ($_POST['peserta'] as $siswaId) {
            $insertPS->execute([$pra['id'], intval($siswaId), sanitize($_POST['peserta_regu'][$siswaId] ?? ''), sanitize($_POST['peserta_ket'][$siswaId] ?? '')]);
        }
    }

    setFlash('success', 'Data Pra-Operasional berhasil disimpan.');
    header("Location: detail.php?id=$opId"); exit;
}

// Load existing data
$existPP = $db->prepare("SELECT * FROM pra_peralatan_pribadi WHERE pra_id=?");
$existPP->execute([$pra['id']]); $existPP = $existPP->fetchAll();
$existPR = $db->prepare("SELECT * FROM pra_peralatan_regu WHERE pra_id=?");
$existPR->execute([$pra['id']]); $existPR = $existPR->fetchAll();
$existPB = $db->prepare("SELECT * FROM pra_perbekalan WHERE pra_id=?");
$existPB->execute([$pra['id']]); $existPB = $existPB->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<a href="detail.php?id=<?= $opId ?>" class="btn btn-sm btn-outline mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<form method="POST">
    <!-- Perencanaan -->
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-clipboard-list"></i> Perencanaan</h3></div>
        <div class="form-group" style="margin-bottom:0">
            <textarea name="perencanaan" class="form-control" rows="4" placeholder="Rencana kegiatan, tujuan, dan arahan..."><?= sanitize($pra['perencanaan'] ?? '') ?></textarea>
        </div>
    </div>

    <!-- Peralatan Pribadi -->
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-backpack"></i> Peralatan Pribadi</h3></div>
        <div id="alatPribadi">
            <?php if (empty($existPP)): ?>
            <div class="dynamic-row" style="display:flex;gap:10px;margin-bottom:8px;align-items:center;flex-wrap:wrap">
                <input type="text" name="alat_pribadi_nama[]" class="form-control" placeholder="Nama alat" style="flex:2;min-width:150px">
                <input type="number" name="alat_pribadi_jumlah[]" class="form-control" value="1" min="1" style="flex:0.5;min-width:70px">
                <select name="alat_pribadi_status[]" class="form-control" style="flex:1;min-width:120px"><option value="tersedia">Tersedia</option><option value="tidak_tersedia">Tidak Tersedia</option></select>
                <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-times"></i></button>
            </div>
            <?php else: ?>
                <?php foreach ($existPP as $pp): ?>
                <div class="dynamic-row" style="display:flex;gap:10px;margin-bottom:8px;align-items:center;flex-wrap:wrap">
                    <input type="text" name="alat_pribadi_nama[]" class="form-control" value="<?= sanitize($pp['nama_alat']) ?>" style="flex:2;min-width:150px">
                    <input type="number" name="alat_pribadi_jumlah[]" class="form-control" value="<?= $pp['jumlah'] ?>" min="1" style="flex:0.5;min-width:70px">
                    <select name="alat_pribadi_status[]" class="form-control" style="flex:1;min-width:120px"><option value="tersedia" <?= $pp['status']==='tersedia'?'selected':'' ?>>Tersedia</option><option value="tidak_tersedia" <?= $pp['status']==='tidak_tersedia'?'selected':'' ?>>Tidak Tersedia</option></select>
                    <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-times"></i></button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" class="add-row-btn" onclick="addAlatPribadi()"><i class="fas fa-plus"></i> Tambah Alat</button>
    </div>

    <!-- Peralatan Regu -->
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-toolbox"></i> Peralatan Regu</h3></div>
        <div id="alatRegu">
            <?php if (empty($existPR)): ?>
            <div class="dynamic-row" style="display:flex;gap:10px;margin-bottom:8px;align-items:center;flex-wrap:wrap">
                <input type="text" name="alat_regu_nama[]" class="form-control" placeholder="Nama alat" style="flex:2;min-width:120px">
                <input type="number" name="alat_regu_jumlah[]" class="form-control" value="1" min="1" style="flex:0.5;min-width:60px">
                <input type="text" name="alat_regu_regu[]" class="form-control" placeholder="Regu" style="flex:1;min-width:80px">
                <select name="alat_regu_status[]" class="form-control" style="flex:1;min-width:110px"><option value="tersedia">Tersedia</option><option value="tidak_tersedia">Tidak Tersedia</option></select>
                <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-times"></i></button>
            </div>
            <?php else: ?>
                <?php foreach ($existPR as $pr): ?>
                <div class="dynamic-row" style="display:flex;gap:10px;margin-bottom:8px;align-items:center;flex-wrap:wrap">
                    <input type="text" name="alat_regu_nama[]" class="form-control" value="<?= sanitize($pr['nama_alat']) ?>" style="flex:2;min-width:120px">
                    <input type="number" name="alat_regu_jumlah[]" class="form-control" value="<?= $pr['jumlah'] ?>" style="flex:0.5;min-width:60px">
                    <input type="text" name="alat_regu_regu[]" class="form-control" value="<?= sanitize($pr['regu'] ?? '') ?>" style="flex:1;min-width:80px">
                    <select name="alat_regu_status[]" class="form-control" style="flex:1;min-width:110px"><option value="tersedia" <?= $pr['status']==='tersedia'?'selected':'' ?>>Tersedia</option><option value="tidak_tersedia" <?= $pr['status']==='tidak_tersedia'?'selected':'' ?>>Tidak Tersedia</option></select>
                    <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-times"></i></button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" class="add-row-btn" onclick="addAlatRegu()"><i class="fas fa-plus"></i> Tambah Alat Regu</button>
    </div>

    <!-- Peserta -->
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-users"></i> Peserta yang Terlibat</h3></div>
        <div style="display:flex;gap:8px;margin-bottom:12px">
            <button type="button" class="btn btn-sm btn-success" onclick="selectAllPeserta(true)"><i class="fas fa-check-double"></i> Pilih Semua</button>
            <button type="button" class="btn btn-sm btn-outline" onclick="selectAllPeserta(false)">Hapus Semua</button>
        </div>
        <div class="table-container">
            <table>
                <thead><tr><th><input type="checkbox" onchange="selectAllPeserta(this.checked)"></th><th>NIS</th><th>Nama</th><th>Kelas</th><th>Regu</th><th>Keterangan</th></tr></thead>
                <tbody>
                <?php foreach ($siswaList as $s): ?>
                    <tr>
                        <td><input type="checkbox" name="peserta[]" value="<?= $s['id'] ?>" <?= isset($existingPeserta[$s['id']]) ? 'checked' : '' ?> class="peserta-check"></td>
                        <td><?= sanitize($s['nis']) ?></td>
                        <td style="font-weight:500;color:var(--text-primary)"><?= sanitize($s['nama']) ?></td>
                        <td><?= sanitize($s['kelas']) ?></td>
                        <td><input type="text" name="peserta_regu[<?= $s['id'] ?>]" class="form-control" style="padding:4px 8px;font-size:12px;min-width:80px" value="<?= sanitize($s['regu'] ?? '') ?>"></td>
                        <td><input type="text" name="peserta_ket[<?= $s['id'] ?>]" class="form-control" style="padding:4px 8px;font-size:12px;min-width:100px" placeholder="Ket..."></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:12px">
        <a href="detail.php?id=<?= $opId ?>" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pra-Operasional</button>
    </div>
</form>

<?php
$inlineJS = "
function addAlatPribadi() {
    var html = '<div class=\"dynamic-row\" style=\"display:flex;gap:10px;margin-bottom:8px;align-items:center;flex-wrap:wrap\">'
        + '<input type=\"text\" name=\"alat_pribadi_nama[]\" class=\"form-control\" placeholder=\"Nama alat\" style=\"flex:2;min-width:150px\">'
        + '<input type=\"number\" name=\"alat_pribadi_jumlah[]\" class=\"form-control\" value=\"1\" min=\"1\" style=\"flex:0.5;min-width:70px\">'
        + '<select name=\"alat_pribadi_status[]\" class=\"form-control\" style=\"flex:1;min-width:120px\"><option value=\"tersedia\">Tersedia</option><option value=\"tidak_tersedia\">Tidak Tersedia</option></select>'
        + '<button type=\"button\" class=\"remove-row-btn\" onclick=\"removeDynamicRow(this)\"><i class=\"fas fa-times\"></i></button></div>';
    document.getElementById('alatPribadi').insertAdjacentHTML('beforeend', html);
}
function addAlatRegu() {
    var html = '<div class=\"dynamic-row\" style=\"display:flex;gap:10px;margin-bottom:8px;align-items:center;flex-wrap:wrap\">'
        + '<input type=\"text\" name=\"alat_regu_nama[]\" class=\"form-control\" placeholder=\"Nama alat\" style=\"flex:2;min-width:120px\">'
        + '<input type=\"number\" name=\"alat_regu_jumlah[]\" class=\"form-control\" value=\"1\" min=\"1\" style=\"flex:0.5;min-width:60px\">'
        + '<input type=\"text\" name=\"alat_regu_regu[]\" class=\"form-control\" placeholder=\"Regu\" style=\"flex:1;min-width:80px\">'
        + '<select name=\"alat_regu_status[]\" class=\"form-control\" style=\"flex:1;min-width:110px\"><option value=\"tersedia\">Tersedia</option><option value=\"tidak_tersedia\">Tidak Tersedia</option></select>'
        + '<button type=\"button\" class=\"remove-row-btn\" onclick=\"removeDynamicRow(this)\"><i class=\"fas fa-times\"></i></button></div>';
    document.getElementById('alatRegu').insertAdjacentHTML('beforeend', html);
}
function selectAllPeserta(checked) {
    document.querySelectorAll('.peserta-check').forEach(cb => cb.checked = checked);
}
";
include __DIR__ . '/../../includes/footer.php';
?>
