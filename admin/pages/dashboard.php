<?php
$userCount = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$beritaCount = $conn->query("SELECT COUNT(*) as total FROM news")->fetch_assoc()['total'];
?>

<div class="row g-4">
    <div class="col-md-12">
        <div class="card bg-primary text-white shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="fw-bold">Selamat Datang, <?= $_SESSION['nama'] ?>!</h2>
                <p class="mb-0">Anda login sebagai <span class="badge bg-light text-primary"><?= ucfirst($_SESSION['role']) ?></span>. Gunakan menu di sebelah kiri untuk mengelola data.</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center p-4">
                <div class="flex-shrink-0 bg-info-subtle p-3 rounded-3 text-info">
                    <i class="fas fa-users fa-2x"></i>
                </div>
                <div class="flex-grow-1 ms-4">
                    <h6 class="text-muted mb-1">Total User</h6>
                    <h3 class="fw-bold mb-0"><?= $userCount ?></h3>
                </div>
                <a href="index.php?page=user" class="stretched-link"></a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center p-4">
                <div class="flex-shrink-0 bg-warning-subtle p-3 rounded-3 text-warning">
                    <i class="fas fa-newspaper fa-2x"></i>
                </div>
                <div class="flex-grow-1 ms-4">
                    <h6 class="text-muted mb-1">Total Berita</h6>
                    <h3 class="fw-bold mb-0"><?= $beritaCount ?></h3>
                </div>
                <a href="index.php?page=berita" class="stretched-link"></a>
            </div>
        </div>
    </div>
</div>