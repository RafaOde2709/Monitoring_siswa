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

$pasca = $db->prepare("SELECT * FROM pasca_operasional WHERE operasional_id=?");
$pasca->execute([$opId]);
$pasca = $pasca->fetch();
if (!$pasca) {
    $db->prepare("INSERT INTO pasca_operasional (operasional_id) VALUES (?)")->execute([$opId]);
    $pasca = $db->prepare("SELECT * FROM pasca_operasional WHERE operasional_id=?");
    $pasca->execute([$opId]);
    $pasca = $pasca->fetch();
}

$pageTitle = 'Pasca-Operasional';
$pageSubtitle = $op['judul'] . ' — Checklist Pemeliharaan';

$existChecklist = $db->prepare("SELECT * FROM pasca_checklist WHERE pasca_id=? ORDER BY jenis, nama_alat");
$existChecklist->execute([$pasca['id']]);
$existChecklist = $existChecklist->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $catatan = sanitize($_POST['catatan'] ?? '');
    $db->prepare("UPDATE pasca_operasional SET catatan=? WHERE id=?")->execute([$catatan, $pasca['id']]);

    $db->prepare("DELETE FROM pasca_checklist WHERE pasca_id=?")->execute([$pasca['id']]);
    if (!empty($_POST['alat_nama'])) {
        $ins = $db->prepare("INSERT INTO pasca_checklist (pasca_id, nama_alat, jenis, kondisi, catatan) VALUES (?,?,?,?,?)");
        foreach ($_POST['alat_nama'] as $k => $nama) {
            if ($nama) {
                $ins->execute([
                    $pasca['id'],
                    sanitize($nama),
                    sanitize($_POST['alat_jenis'][$k] ?? 'pribadi'),
                    sanitize($_POST['alat_kondisi'][$k] ?? 'layak'),
                    sanitize($_POST['alat_catatan'][$k] ?? '')
                ]);
            }
        }
    }
    setFlash('success','Checklist berhasil disimpan.');
    header("Location: detail.php?id=$opId"); exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<a href="detail.php?id=<?= $opId ?>" class="btn btn-sm btn-outline mb-3"><i class="fas fa-arrow-left"></i> Kembali</a>

<form method="POST">
    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-clipboard-check"></i> Catatan Recovery</h3></div>
        <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan pasca operasional..."><?= sanitize($pasca['catatan'] ?? '') ?></textarea>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-wrench"></i> Checklist Peralatan</h3></div>
        <div id="checklistItems">
            <?php if (empty($existChecklist)): ?>
            <div class="dynamic-row" style="display:flex;gap:10px;margin-bottom:8px;align-items:center;flex-wrap:wrap">
                <input type="text" name="alat_nama[]" class="form-control" placeholder="Nama peralatan" style="flex:2;min-width:150px">
                <select name="alat_jenis[]" class="form-control" style="flex:1;min-width:100px"><option value="pribadi">Pribadi</option><option value="regu">Regu</option></select>
                <select name="alat_kondisi[]" class="form-control" style="flex:1;min-width:140px">
                    <option value="layak">✅ Layak</option>
                    <option value="tidak_layak">❌ Tidak Layak</option>
                    <option value="butuh_perbaikan">🔧 Butuh Perbaikan</option>
                </select>
                <input type="text" name="alat_catatan[]" class="form-control" placeholder="Catatan" style="flex:1.5;min-width:120px">
                <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-times"></i></button>
            </div>
            <?php else: ?>
                <?php foreach ($existChecklist as $ec): ?>
                <div class="dynamic-row" style="display:flex;gap:10px;margin-bottom:8px;align-items:center;flex-wrap:wrap">
                    <input type="text" name="alat_nama[]" class="form-control" value="<?= sanitize($ec['nama_alat']) ?>" style="flex:2;min-width:150px">
                    <select name="alat_jenis[]" class="form-control" style="flex:1;min-width:100px"><option value="pribadi" <?= $ec['jenis']==='pribadi'?'selected':'' ?>>Pribadi</option><option value="regu" <?= $ec['jenis']==='regu'?'selected':'' ?>>Regu</option></select>
                    <select name="alat_kondisi[]" class="form-control" style="flex:1;min-width:140px">
                        <option value="layak" <?= $ec['kondisi']==='layak'?'selected':'' ?>>✅ Layak</option>
                        <option value="tidak_layak" <?= $ec['kondisi']==='tidak_layak'?'selected':'' ?>>❌ Tidak Layak</option>
                        <option value="butuh_perbaikan" <?= $ec['kondisi']==='butuh_perbaikan'?'selected':'' ?>>🔧 Butuh Perbaikan</option>
                    </select>
                    <input type="text" name="alat_catatan[]" class="form-control" value="<?= sanitize($ec['catatan'] ?? '') ?>" style="flex:1.5;min-width:120px">
                    <button type="button" class="remove-row-btn" onclick="removeDynamicRow(this)"><i class="fas fa-times"></i></button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" class="add-row-btn" onclick="addChecklistItem()"><i class="fas fa-plus"></i> Tambah Item</button>
    </div>

    <div style="display:flex;justify-content:flex-end;gap:12px">
        <a href="detail.php?id=<?= $opId ?>" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Checklist</button>
    </div>
</form>

<?php
$inlineJS = "
function addChecklistItem() {
    var html = '<div class=\"dynamic-row\" style=\"display:flex;gap:10px;margin-bottom:8px;align-items:center;flex-wrap:wrap\">'
        + '<input type=\"text\" name=\"alat_nama[]\" class=\"form-control\" placeholder=\"Nama peralatan\" style=\"flex:2;min-width:150px\">'
        + '<select name=\"alat_jenis[]\" class=\"form-control\" style=\"flex:1;min-width:100px\"><option value=\"pribadi\">Pribadi</option><option value=\"regu\">Regu</option></select>'
        + '<select name=\"alat_kondisi[]\" class=\"form-control\" style=\"flex:1;min-width:140px\"><option value=\"layak\">✅ Layak</option><option value=\"tidak_layak\">❌ Tidak Layak</option><option value=\"butuh_perbaikan\">🔧 Butuh Perbaikan</option></select>'
        + '<input type=\"text\" name=\"alat_catatan[]\" class=\"form-control\" placeholder=\"Catatan\" style=\"flex:1.5;min-width:120px\">'
        + '<button type=\"button\" class=\"remove-row-btn\" onclick=\"removeDynamicRow(this)\"><i class=\"fas fa-times\"></i></button></div>';
    document.getElementById('checklistItems').insertAdjacentHTML('beforeend', html);
}
";
include __DIR__ . '/../../includes/footer.php';
?>
