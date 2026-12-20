<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

if (($_SESSION['role'] ?? '') != 'operator') {
    echo "<script>alert('Anda tidak memiliki akses'); window.location.href='index.php';</script>";
    exit;
}

// panggil file function.php
require_once 'function.php';

// jika ada id
if (isset($_GET['id_tamu'])) {
    $id = $_GET['id_tamu'];
    if (hapus_tamu($id) > 0) {
        // jika data berhasil di hapus maka akan muncul alert
        echo "<script>alert('Data Berhasil di hapus!')</script>";
        // redirect ke halaman buku-tamu.php
        echo "<script>window.location.href='buku-tamu.php'</script>";
    } else {
        // jika gagal di hapus
        echo "<script>alert('Data Gagal di hapus!')</script>";
        echo "<script>window.location.href='buku-tamu.php'</script>";
    }
} else {
    header('Location: buku-tamu.php');
    exit;
}

?>