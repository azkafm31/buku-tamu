<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['login'])) {
    header('location: login.php');
    exit;
}

if (($_SESSION['role'] ?? '') != 'operator') {
    echo "<script>alert('Anda tidak memiliki akses')</script>";
    echo "<script>window.location.href='index.php'</script>";
    exit;
}

require_once('function.php');

// jika ada id_tamu di url
if (isset($_GET['id_tamu'])) {
    $id_tamu = $_GET['id_tamu'];
} else {
    // jika tidak ada id_tamu di url, redirect ke halaman buku-tamu.php
    header("Location: buku-tamu.php");
    exit;
}

$pesan = '';
// jika ada tombol simpan
if (isset($_POST['simpan'])) {
    if (ubah_tamu($_POST) > 0) {
        $pesan = '<div class="alert alert-success" role="alert">Data berhasil diubah!</div>';
    } else {
        $pesan = '<div class="alert alert-danger" role="alert">Data gagal diubah!</div>';
    }
}

$id_tamu_escaped = mysqli_real_escape_string($koneksi, $id_tamu);
$rows = query("SELECT * FROM buku_tamu WHERE id_tamu = '$id_tamu_escaped'");
if (empty($rows)) {
    header("Location: buku-tamu.php");
    exit;
}
$data = $rows[0];

include_once('templates/header.php');
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Data Tamu</h1>

    <?= $pesan; ?>

    <!-- Konten Edit Data Tamu -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6>Data Tamu</h6>
        </div>
        <div class="card-body">
            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="id_tamu" id="id_tamu" value="<?= htmlspecialchars($id_tamu); ?>">
                <input type="hidden" name="gambarLama" id="gambarLama" value="<?= htmlspecialchars($data['gambar']); ?>">

                <div class="form-group row">
                    <label for="nama_tamu" class="col-sm-3 col-form-label">Nama Tamu</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="nama_tamu" name="nama_tamu" value="<?= htmlspecialchars($data['nama_tamu']); ?>" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="alamat" class="col-sm-3 col-form-label">Alamat</label>
                    <div class="col-sm-8">
                        <textarea class="form-control" id="alamat" name="alamat" required><?= htmlspecialchars($data['alamat']); ?></textarea>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="no_hp" class="col-sm-3 col-form-label">No. Telepon</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= htmlspecialchars($data['no_hp']); ?>" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="bertemu" class="col-sm-3 col-form-label">Bertemu dg. </label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="bertemu" name="bertemu" value="<?= htmlspecialchars($data['bertemu']); ?>" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="kepentingan" class="col-sm-3 col-form-label">Kepentingan</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" id="kepentingan" name="kepentingan" value="<?= htmlspecialchars($data['kepentingan']); ?>" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label for="gambar" class="col-sm-3 col-form-label">Gambar Foto</label>
                    <div class="col-sm-8">
                        <img src="assets/upload_gambar/<?= htmlspecialchars($data['gambar']); ?>" alt="" width="30%">
                        <input type="file" class="form-control-file" id="gambar" name="gambar">
                    </div>
                </div>

                <div class="form-group row">
                    <label for="" class="col-sm-3 col-form-label"></label>
                    <div class="col-sm-8 d-flex justify-content-end">
                        <div>
                            <a type="button" class="btn btn-danger btn-icon-split" href="buku-tamu.php">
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