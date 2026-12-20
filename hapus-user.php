<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

if (($_SESSION['role'] ?? '') != 'admin') {
    echo "<script>alert('Anda tidak memiliki akses'); document.location.href = 'index.php';</script>";
    exit;
}

// panggil file function.php
require_once 'function.php';

// Ambil parameter dari URL (mendukung ?id= maupun ?id_user=)
$id = $_GET['id'] ?? $_GET['id_user'] ?? null;

if ($id) {
    if (hapus_user($id) > 0) {
        // jika data berhasil di hapus maka akan muncul alert
        echo "<script>
            alert('Data Berhasil dihapus!');
            document.location.href = 'users.php';
        </script>";
    } else {
        // jika gagal di hapus
        echo "<script>
            alert('Data Gagal dihapus!');
            document.location.href = 'users.php';
        </script>";
    }
} else {
    // Jika tidak ada ID di URL, kembalikan ke users.php
    header("Location: users.php");
    exit;
}
?>