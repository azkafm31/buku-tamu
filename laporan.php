<?php
include_once('templates/header.php');
require_once('function.php');

if (isset($_POST['tampilkan'])) {
    $p_awal = $_POST['p_awal'] ?? '';
    $p_akhir = $_POST['p_akhir'] ?? '';

    $link = "export-laporan.php?cari=true&p_awal=" . urlencode($p_awal) . "&p_akhir=" . urlencode($p_akhir);
    $p_awal_sql = mysqli_real_escape_string($koneksi, $p_awal);
    $p_akhir_sql = mysqli_real_escape_string($koneksi, $p_akhir);
    // Query untuk memanggil semua data dari tabel buku_tamu
    $buku_tamu = query("SELECT * FROM buku_tamu WHERE tanggal BETWEEN '$p_awal_sql' AND '$p_akhir_sql' ");
} else {
    $buku_tamu = query("SELECT * FROM buku_tamu ORDER BY tanggal DESC");
}

?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Laporan Tamu</h1>

    <div class="row mx-auto d-flex justify-content-center">
        <!-- Periode Awal -->
        <div class="col-xl-7 col-lg-8 col-md-10 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body py-2">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <form method="post" action="">
                                <div class="d-flex align-items-center" style="gap: 6px;">
                                    <span class="font-weight-bold text-primary text-uppercase" style="font-size: 13px; white-space: nowrap;">PERIODE</span>
                                    <input type="date" class="form-control form-control-sm" id="p_awal" name="p_awal" value="<?= htmlspecialchars($p_awal ?? ''); ?>" style="width: 125px; font-size: 12px; height: 31px;" required>
                                    <span class="font-weight-bold text-primary" style="font-size: 13px; white-space: nowrap;">s.d</span>
                                    <input type="date" class="form-control form-control-sm" id="p_akhir" name="p_akhir" value="<?= htmlspecialchars($p_akhir ?? ''); ?>" style="width: 125px; font-size: 12px; height: 31px;" required>
                                    <button type="submit" name="tampilkan" class="btn btn-primary btn-sm" style="font-size: 12px; padding: 4px 8px; white-space: nowrap;">Tampilkan</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a href="<?= isset($_POST['tampilkan']) ? $link : 'export-laporan.php'; ?>" target="_blank" class="btn btn-success btn-icon-split">
                <span class="icon text-white-50">
                    <i class="fas fa-file-excel"></i>
                </span>
                <span class="text">Export Laporan</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Tamu</th>
                            <th>Alamat</th>
                            <th>No. Telp/HP</th>
                            <th>Bertemu Dengan</th>
                            <th>Kepentingan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        //penomoran auto-increment
                        $no = 1;

                        foreach ($buku_tamu as $tamu) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $tamu['tanggal'] ?></td>
                                <td><?= $tamu['nama_tamu'] ?></td>
                                <td><?= $tamu['alamat'] ?></td>
                                <td><?= $tamu['no_hp'] ?></td>
                                <td><?= $tamu['bertemu'] ?></td>
                                <td><?= $tamu['kepentingan'] ?></td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<?php
include_once('templates/footer.php');
?>