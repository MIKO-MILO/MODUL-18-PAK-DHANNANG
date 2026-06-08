<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

$allowed = ['dashboard', 'user', 'berita'];

if (!in_array($page, $allowed)) {
    $page = 'dashboard';
}
?>

<?php include 'templates/header.php' ?>
<?php include 'templates/sidebar.php' ?>

<div class="main">
    <div class="content">
        <?php include "pages/$page.php" ?>
    </div>

    <?php include 'templates/footer.php' ?>
</div>
