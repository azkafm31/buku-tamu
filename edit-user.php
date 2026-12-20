<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header('location: login.php');
    exit;
}

if (($_SESSION['role'] ?? '') != 'admin') {
    echo "<script>alert('Anda tidak memiliki akses')</script>";
    echo "<script>window.location.href='index.php'</script>";
    exit;
}

require_once('function.php');

// 1. Cek parameter URL (Mendukung ?id_user=... maupun ?id=...)
if (isset($_GET['id_user'])) {
    $id_user = $_GET['id_user'];
} elseif (isset($_GET['id'])) {
    $id_user = $_GET['id'];
} else {
    // Jika tidak ada ID di URL, redirect ke users.php
    header("Location: users.php");
    exit;
}

// Variable untuk menampung pesan status
$pesan = '';

// 2. Proses SIMPAN jika tombol simpan diklik
if (isset($_POST['simpan'])) {
    if (ubah_user($_POST) > 0) {
        $pesan = '<div class="alert alert-success" role="alert">Data berhasil diubah!</div>';
    } else {
        $pesan = '<div class="alert alert-danger" role="alert">Data gagal diubah atau tidak ada perubahan data!</div>';
    }
}

// 3. Ambil data terbaru dari database (Setelah proses simpan selesai)
$id_user_escaped = mysqli_real_escape_string($koneksi, $id_user);
$rows = query("SELECT * FROM users WHERE id_user = '$id_user_escaped'");
if (empty($rows)) {
    header("Location: users.php");
    exit;
}
$data = $rows[0];

// 4. Baru tampilkan header HTML
include_once('templates/header.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Data User</h1>

    <!-- Tampilkan Notifikasi Jika Ada -->
    <?= $pesan; ?>

    <!-- Konten Edit Data user -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data User</h6>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <input type="hidden" name="id_user" id="id_user" value="<?= $id_user ?>" required>

                <div class="form-group row">
                    <label for="username" class="col-sm-3 col-form-label">Username</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($data['username']) ?>" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="user_role" class="col-sm-3 col-form-label">User Role</label>
                    <div class="col-sm-8">
                        <select class="form-control" id="user_role" name="user_role">
                            <option value="admin" <?= ($data['user_role'] == 'admin') ? 'selected' : ''; ?>>Administrator</option>
                            <option value="operator" <?= ($data['user_role'] == 'operator') ? 'selected' : ''; ?>>Operator</option>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"></label>
                    <div class="col-sm-8 d-flex justify-content-end">
                        <div>
                            <a class="btn btn-danger btn-icon-split" href="users.php">
                                <span class="icon text-white-50">
                                    <i class="fas fa-chevron-left"></i>
                                </span>
                                <span class="text">Kembali</span>
                            </a>
                            <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php');
?>