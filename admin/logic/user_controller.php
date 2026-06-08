<?php
// User CRUD Logic
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isAdmin()) {
        alert('Akses Ditolak!');
        redirect('index.php?page=user');
    }

    if (isset($_POST['save'])) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = $_POST['password'];
        $user_role = $_POST['role'];

        if ($id > 0) {
            // Update
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET username='$username', password='$hashed_password', role='$user_role' WHERE id=$id";
            } else {
                $sql = "UPDATE users SET username='$username', role='$user_role' WHERE id=$id";
            }
        } else {
            // Insert
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$user_role')";
        }
        
        if ($conn->query($sql)) {
            alert('Data berhasil disimpan!');
            redirect('index.php?page=user');
        } else {
            alert('Error: ' . $conn->error);
        }
    }
}

// Logic for Delete
if ($action === 'delete' && $id > 0) {
    if (!isAdmin()) {
        alert('Akses Ditolak!');
        redirect('index.php?page=user');
    }
    if ($conn->query("DELETE FROM users WHERE id=$id")) {
        alert('Data berhasil dihapus!');
        redirect('index.php?page=user');
    }
}
?>