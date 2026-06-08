<?php
session_start();
require_once 'koneksi.php';
require_once 'logic/auth_helper.php';

// Proteksi halaman login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

$allowed = ['dashboard', 'user', 'berita'];

if (!in_array($page, $allowed)) {
    $page = 'dashboard';
}
?>

<?php include 'templates/header.php' ?>
<?php include 'templates/sidebar.php' ?>

<div class="main">
    <div class="top-navbar d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-muted">Sistem Informasi Berita</h5>
        <div class="user-info">
            <span class="me-2 text-dark">
                <i class="fas fa-user-circle me-1"></i>
                <?= $_SESSION['nama'] ?> (<?= ucfirst($_SESSION['role']) ?>)
            </span>
        </div>
    </div>

    <div class="content">
        <?php include "pages/$page.php" ?>
    </div>

    <?php include 'templates/footer.php' ?>
