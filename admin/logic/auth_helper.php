<?php
// Helper functions for authentication and authorization

if (!function_exists('isAdmin')) {
    function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
}

if (!function_exists('isLoggedIn')) {
    function isLoggedIn() {
        return isset($_SESSION['login']) && $_SESSION['login'] === true;
    }
}

function redirect($url) {
    echo "<script>window.location.href='$url';</script>";
    exit;
}

function alert($msg) {
    echo "<script>alert('$msg');</script>";
}
?>