<?php
$role = $_SESSION['role'] ?? '';
$action = $_GET['action'] ?? 'index';
$id = (int)($_GET['id'] ?? 0);

// Load Logic
require_once 'logic/berita_controller.php';

// Render based on action
?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Manajemen Berita</h5>
        <?php if (isAdmin() && $action === 'index') : ?>
            <a href="index.php?page=berita&action=add" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Berita
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <?php if ($action === 'index') : ?>
            <!-- LIST BERITA -->
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="50">ID</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                            <th width="200" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $res = $conn->query("SELECT * FROM news ORDER BY date DESC");
                        while ($b = $res->fetch_assoc()) :
                        ?>
                        <tr>
                            <td><?= $b['id'] ?></td>
                            <td><?= $b['title'] ?></td>
                            <td><?= $b['author'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($b['date'])) ?></td>
                            <td class="text-center">
                                <a href="index.php?page=berita&action=detail&id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if (isAdmin()) : ?>
                                    <a href="index.php?page=berita&action=edit&id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="index.php?page=berita&action=delete&id=<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus?')">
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
            $b = ['title' => '', 'content' => '', 'author' => '', 'image' => ''];
            if ($id > 0) {
                $res = $conn->query("SELECT * FROM news WHERE id=$id");
                $b = $res->fetch_assoc();
            }
        ?>
            <!-- FORM ADD/EDIT -->
            <form action="" method="post" enctype="multipart/form-data" class="col-md-8 mx-auto">
                <div class="mb-3">
                    <label class="form-label">Judul Berita</label>
                    <input type="text" name="title" class="form-control" value="<?= $b['title'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Isi Berita</label>
                    <textarea name="content" class="form-control" rows="10" required><?= $b['content'] ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Penulis</label>
                    <input type="text" name="author" class="form-control" value="<?= $b['author'] ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Gambar Berita</label>
                    <?php if (!empty($b['image'])) : ?>
                        <div class="mb-2">
                            <img src="upload/<?= $b['image'] ?>" width="150" class="img-thumbnail">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Pilih file jika ingin mengunggah/mengganti gambar.</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" name="save" class="btn btn-primary">Simpan Berita</button>
                    <a href="index.php?page=berita" class="btn btn-secondary">Batal</a>
                </div>
            </form>

        <?php elseif ($action === 'detail' && $id > 0) : 
            $res = $conn->query("SELECT * FROM news WHERE id=$id");
            $b = $res->fetch_assoc();
        ?>
            <!-- DETAIL -->
            <div class="col-md-10 mx-auto">
                <div class="detail-header mb-4 border-bottom pb-3">
                    <h3><?= $b['title'] ?></h3>
                    <div class="text-muted">
                        <small><i class="fas fa-user me-1"></i> <?= $b['author'] ?></small> | 
                        <small><i class="fas fa-calendar me-1"></i> <?= date('d F Y H:i', strtotime($b['date'])) ?></small>
                    </div>
                </div>
                
                <?php if (!empty($b['image'])) : ?>
                    <div class="mb-4 text-center">
                        <img src="upload/<?= $b['image'] ?>" class="img-fluid rounded shadow-sm" style="max-height: 400px;">
                    </div>
                <?php endif; ?>

                <div class="detail-content mb-4">
                    <?= nl2br($b['content']) ?>
                </div>
                <a href="index.php?page=berita" class="btn btn-secondary">Kembali</a>
            </div>
        <?php endif; ?>
    </div>
</div>