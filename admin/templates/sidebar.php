<div class="sidebar d-flex flex-column">
    <?php $page = $page ?? ''; ?>
    <h2><i class="fas fa-newspaper me-2"></i>Admin</h2>

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php?page=dashboard" class="nav-link <?= ($page == 'dashboard') ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="index.php?page=user" class="nav-link <?= ($page == 'user') ? 'active' : '' ?>">
                <i class="fas fa-users me-2"></i> User
            </a>
        </li>
        <li class="nav-item">
            <a href="index.php?page=berita" class="nav-link <?= ($page == 'berita') ? 'active' : '' ?>">
                <i class="fas fa-newspaper me-2"></i> Berita
            </a>
        </li>
    </ul>

    <div class="mt-auto p-3">
        <a href="logout.php" class="btn btn-danger w-100">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </div>
</div>