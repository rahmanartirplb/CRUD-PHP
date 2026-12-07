<?php
session_start();

if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('login dulu dong');
            document.location.href = 'login.php';
          </script>";
    exit;
}

include_once "config/app.php";
include "layout/header.php";

$jumlahDataPerhalaman = 5;
$halamanAktif = isset($_GET['halaman']) ? (int) $_GET['halaman'] : 1;
if ($halamanAktif < 1) {
    $halamanAktif = 1;
}

if (isset($_POST['filter'])) {
    $tgl_awal  = strip_tags($_POST['tgl_awal'] . " 00:00:00");
    $tgl_akhir = strip_tags($_POST['tgl_akhir'] . " 23:59:59");

    $semuaData = select("SELECT * FROM barang WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY id_barang DESC");
    $jumlahData = is_array($semuaData) ? count($semuaData) : 0;
    $jumlahHalaman = max(1, (int) ceil($jumlahData / $jumlahDataPerhalaman));
    if ($halamanAktif > $jumlahHalaman) {
        $halamanAktif = $jumlahHalaman;
    }
    $awalData = ($jumlahDataPerhalaman * $halamanAktif) - $jumlahDataPerhalaman;

    $data_barang = select("SELECT * FROM barang WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY id_barang DESC LIMIT $awalData, $jumlahDataPerhalaman");
} else {
    $semuaData = select("SELECT * FROM barang ORDER BY id_barang DESC");
    $jumlahData = is_array($semuaData) ? count($semuaData) : 0;
    $jumlahHalaman = max(1, (int) ceil($jumlahData / $jumlahDataPerhalaman));
    if ($halamanAktif > $jumlahHalaman) {
        $halamanAktif = $jumlahHalaman;
    }
    $awalData = ($jumlahDataPerhalaman * $halamanAktif) - $jumlahDataPerhalaman;

    $data_barang = select("SELECT * FROM barang ORDER BY id_barang DESC LIMIT $awalData, $jumlahDataPerhalaman");
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Data Barang</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <?php
  // Hitung statistik dari seluruh data barang
  $rows_barang = is_array($semuaData) ? $semuaData : [];

  $total_data_barang = count($rows_barang);
  $total_stok        = 0;
  $total_barcode     = 0;
  $total_nilai_stok  = 0;

  foreach ($rows_barang as $item) {
      $stok  = (int) ($item['jumlah'] ?? $item['stok'] ?? $item['qty'] ?? 0);
      $harga = (float) ($item['harga'] ?? 0);
      $kode  = trim((string) ($item['barcode'] ?? ''));

      $total_stok       += $stok;
      $total_nilai_stok += ($stok * $harga);

      if ($kode !== '') {
          $total_barcode++;
      }
  }
  ?>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= number_format($total_data_barang, 0, ',', '.'); ?></h3>
              <p>Data Barang</p>
            </div>
            <div class="icon">
              <i class="ion ion-bag"></i>
            </div>
            <a href="#tabel-barang" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= number_format($total_stok, 0, ',', '.'); ?></h3>
              <p>Total Stok</p>
            </div>
            <div class="icon">
              <i class="ion ion-stats-bars"></i>
            </div>
            <a href="#tabel-barang" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= number_format($total_barcode, 0, ',', '.'); ?></h3>
              <p>Barcode Barang</p>
            </div>
            <div class="icon">
              <i class="ion ion-qr-scanner"></i>
            </div>
            <a href="#tabel-barang" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?= number_format($total_nilai_stok, 0, ',', '.'); ?></h3>
              <p>Total Nilai Stok (Rp)</p>
            </div>
            <div class="icon">
              <i class="ion ion-pie-graph"></i>
            </div>
            <a href="#tabel-barang" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
      <!-- /.row -->

      <!-- Data Barang -->
      <div id="tabel-barang" class="card mt-3">
        <div class="card-header">
          <h3 class="card-title">Data Barang</h3>
        </div>
        <div class="card-body">
          <a href="tambah-barang.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus-circle"></i> Tambah Barang
          </a>
          <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#modalFilter">
            <i class="fas fa-search"></i> Filter Data
          </button>

          <table id="example1" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Barcode</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($data_barang)) : ?>
                <?php $no = $awalData + 1; ?>
                <?php foreach ($data_barang as $barang) : ?>
                  <?php $id = $barang['id_barang'] ?? $barang['id'] ?? ''; ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars((string) $barang['nama']); ?></td>
                    <td><?= (int) $barang['jumlah']; ?></td>
                    <td>Rp. <?= number_format((float) $barang['harga'], 0, ',', '.'); ?></td>
                    <td class="text-center">
                      <img src="barcode.php?codetype=Code128&size=20&text=<?= urlencode((string) $barang['barcode']); ?>&print=true" alt="barcode">
                    </td>
                    <td><?= htmlspecialchars((string) $barang['tanggal']); ?></td>
                    <td>
                      <a href="ubah-barang.php?id_barang=<?= urlencode((string) $id); ?>" class="btn btn-success btn-sm">Ubah</a>
                      <a href="hapus-barang.php?id_barang=<?= urlencode((string) $id); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin Data Barang Akan Dihapus.?')">Hapus</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else : ?>
                <tr>
                  <td colspan="7" class="text-center">Data barang tidak ditemukan.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>

          <div class="mt-2 justify-content-end d-flex">
            <nav aria-label="Page navigation example">
              <ul class="pagination">
                <?php if ($halamanAktif > 1): ?>
                  <li class="page-item">
                    <a class="page-link" href="?halaman=<?= $halamanAktif - 1 ?>" aria-label="Previous">
                      <span aria-hidden="true">&laquo;</span>
                    </a>
                  </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $jumlahHalaman; $i++): ?>
                  <?php if ($i == $halamanAktif): ?>
                    <li class="page-item active">
                      <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                  <?php else: ?>
                    <li class="page-item">
                      <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                  <?php endif; ?>
                <?php endfor; ?>

                <?php if ($halamanAktif < $jumlahHalaman): ?>
                  <li class="page-item">
                    <a class="page-link" href="?halaman=<?= $halamanAktif + 1 ?>" aria-label="Berikutnya">
                      <span aria-hidden="true">&raquo;</span>
                    </a>
                  </li>
                <?php endif; ?>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<!-- Modal Filter -->
<div class="modal fade" id="modalFilter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success">
        <h5 class="modal-title" id="exampleModalLabel">
          <i class="fas fa-search"></i> Filter Data
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="" method="post">
          <div class="form-group">
            <label for="tgl_awal">Tanggal Awal</label>
            <input type="date" name="tgl_awal" id="tgl_awal" class="form-control">
          </div>
          <div class="form-group">
            <label for="tgl_akhir">Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control">
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success btn-sm" name="filter">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
include "layout/footer.php";
?>