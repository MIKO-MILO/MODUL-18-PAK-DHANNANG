<?php
$role = $_SESSION['role'] ?? '';
$action = $_GET['action'] ?? 'index';
$id = (int)($_GET['id'] ?? 0);

// Load Logic
require_once 'logic/user_controller.php';

// Render based on action
?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Manajemen User</h5>
        <?php if (isAdmin() && $action === 'index') : ?>
            <a href="index.php?page=user&action=add" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah User
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if ($action === 'index') : ?>
            <!-- LIST USERS -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">ID</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th width="200" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM users ORDER BY id DESC");
                        while ($u = $res->fetch_assoc()) :
                        ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= $u['username'] ?></td>
                            <td>
                                <span class="badge <?= $u['role'] == 'admin' ? 'bg-danger' : 'bg-info' ?>">
                                    <?= ucfirst($u['role']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="index.php?page=user&action=detail&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if (isAdmin()) : ?>
                                    <a href="index.php?page=user&action=edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?page=user&action=delete&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($action === 'add' || $action === 'edit') : 
            if (!isAdmin()) { echo "Akses Ditolak"; exit; }
            $u = ['username' => '', 'password' => '', 'role' => 'user'];
            if ($id > 0) {
                $res = $conn->query("SELECT * FROM users WHERE id=$id");
                $u = $res->fetch_assoc();
            }
        ?>
            <!-- FORM ADD/EDIT -->
            <form action="" method="post" class="col-md-6 mx-auto">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" value="<?= $u['username'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password <?= ($id > 0) ? '<small class="text-muted">(Kosongkan jika tidak diubah)</small>' : '' ?></label>
                    <input type="password" name="password" class="form-control" <?= ($id > 0) ? '' : 'required' ?>>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="user" <?= $u['role'] == 'user' ? 'selected' : '' ?>>User</option>
                        <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="save" class="btn btn-primary">Simpan</button>
                    <a href="index.php?page=user" class="btn btn-secondary">Batal</a>
                </div>
            </form>

        <?php elseif ($action === 'detail' && $id > 0) : 
            $res = $conn->query("SELECT * FROM users WHERE id=$id");
            $u = $res->fetch_assoc();
        ?>
            <!-- DETAIL -->
            <div class="col-md-6 mx-auto">
                <table class="table table-bordered">
                    <tr><th width="150">ID</th><td><?= $u['id'] ?></td></tr>
                    <tr><th>Username</th><td><?= $u['username'] ?></td></tr>
                    <tr><th>Role</th><td><?= ucfirst($u['role']) ?></td></tr>
                </table>
                <a href="index.php?page=user" class="btn btn-secondary">Kembali</a>
            </div>
        <?php endif; ?>
    </div>
</div>