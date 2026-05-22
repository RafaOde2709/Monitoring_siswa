<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireSuperAdmin();
$db = getDB();
$pageTitle = 'Manajemen User';
$pageSubtitle = 'Kelola admin sistem (Super Admin only)';

// Handle create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'create') {
    $username = sanitize($_POST['username']);
    $fullName = sanitize($_POST['full_name']);
    $password = $_POST['password'];
    $role = sanitize($_POST['role']);

    if (strlen($password) < 6) {
        setFlash('error','Password minimal 6 karakter.');
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $db->prepare("INSERT INTO users (username, password_hash, full_name, role) VALUES (?,?,?,?)")
               ->execute([$username, $hash, $fullName, $role]);
            setFlash('success',"User $username berhasil ditambahkan.");
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) setFlash('error','Username sudah digunakan.');
            else setFlash('error','Gagal menambahkan user.');
        }
    }
    header('Location: list.php'); exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $delId = intval($_GET['delete']);
    if ($delId != $_SESSION['user_id']) {
        $db->prepare("DELETE FROM users WHERE id=?")->execute([$delId]);
        setFlash('success','User berhasil dihapus.');
    } else {
        setFlash('error','Tidak bisa menghapus diri sendiri.');
    }
    header('Location: list.php'); exit;
}

$users = $db->query("SELECT * FROM users ORDER BY role DESC, full_name ASC")->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="grid-2">
    <!-- User List -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-users-gear"></i> Daftar User</h3>
            <span class="badge badge-primary"><?= count($users) ?> user</span>
        </div>
        <div class="table-container">
            <table>
                <thead><tr><th>Username</th><th>Nama Lengkap</th><th>Role</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td style="font-weight:600;color:var(--blue)"><?= sanitize($u['username']) ?></td>
                        <td style="color:var(--text-primary)"><?= sanitize($u['full_name']) ?></td>
                        <td>
                            <span class="badge <?= $u['role'] === 'super_admin' ? 'badge-warning' : 'badge-info' ?>">
                                <?= str_replace('_',' ',ucfirst($u['role'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                <a href="javascript:void(0)" onclick="confirmDelete('Hapus user <?= sanitize($u['username']) ?>?','list.php?delete=<?= $u['id'] ?>')" class="btn btn-sm btn-outline" style="color:var(--red)"><i class="fas fa-trash"></i></a>
                            <?php else: ?>
                                <span class="badge badge-success">Anda</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add User Form -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-plus"></i> Tambah User</h3>
        </div>
        <form method="POST">
            <input type="hidden" name="action" value="create">
            <div class="form-group">
                <label>Username <span class="required">*</span></label>
                <input type="text" name="username" class="form-control" required placeholder="Username login" minlength="3">
            </div>
            <div class="form-group">
                <label>Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="full_name" class="form-control" required placeholder="Nama lengkap">
            </div>
            <div class="form-group">
                <label>Password <span class="required">*</span></label>
                <input type="password" name="password" class="form-control" required placeholder="Min. 6 karakter" minlength="6">
            </div>
            <div class="form-group">
                <label>Role <span class="required">*</span></label>
                <select name="role" class="form-control" required>
                    <option value="admin">Admin</option>
                    <option value="super_admin">Super Admin</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%"><i class="fas fa-user-plus"></i> Tambah User</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
