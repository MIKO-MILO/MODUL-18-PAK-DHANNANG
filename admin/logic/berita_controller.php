<?php
// Berita CRUD Logic
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isAdmin()) {
        alert('Akses Ditolak!');
        redirect('index.php?page=berita');
    }

    if (isset($_POST['save'])) {
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $content = mysqli_real_escape_string($conn, $_POST['content']);
        $author = mysqli_real_escape_string($conn, $_POST['author']);

        // Logika Upload Gambar
        $image_name = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = time() . '_' . uniqid() . '.' . $ext;
            $target = 'upload/' . $image_name;
            
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                alert('Gagal mengunggah gambar!');
                $image_name = '';
            }
        }

        if ($id > 0) {
            // Update
            if ($image_name !== '') {
                // Hapus gambar lama jika ada
                $old = $conn->query("SELECT image FROM news WHERE id=$id")->fetch_assoc();
                if ($old && !empty($old['image']) && file_exists('upload/' . $old['image'])) {
                    unlink('upload/' . $old['image']);
                }
                $sql = "UPDATE news SET title='$title', content='$content', author='$author', image='$image_name' WHERE id=$id";
            } else {
                $sql = "UPDATE news SET title='$title', content='$content', author='$author' WHERE id=$id";
            }
        } else {
            // Insert
            $sql = "INSERT INTO news (title, content, author, image) VALUES ('$title', '$content', '$author', '$image_name')";
        }
        
        if ($conn->query($sql)) {
            alert('Berita berhasil disimpan!');
            redirect('index.php?page=berita');
        } else {
            alert('Error: ' . $conn->error);
        }
    }
}

// Logic for Delete
if ($action === 'delete' && $id > 0) {
    if (!isAdmin()) {
        alert('Akses Ditolak!');
        redirect('index.php?page=berita');
    }

    // Hapus gambar dari folder sebelum hapus data di database
    $res = $conn->query("SELECT image FROM news WHERE id=$id");
    $data = $res->fetch_assoc();
    if ($data && !empty($data['image']) && file_exists('upload/' . $data['image'])) {
        unlink('upload/' . $data['image']);
    }

    if ($conn->query("DELETE FROM news WHERE id=$id")) {
        alert('Berita berhasil dihapus!');
        redirect('index.php?page=berita');
    }
}
?>