<?php
session_start();

if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('login dulu dong');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// membatasi halaman sesuai user login (menggunakan 'and' agar tidak salah menolak akses)
if ($_SESSION["level"] != 1 and $_SESSION["level"] != 3) {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

$title = 'Data Mahasiswa';

include_once "config/app.php";
include "layout/header.php";

// menampilkan data mahasiswa
$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");
?>

<style>
    #tabel_mahasiswa td img {
        max-width: 120px;
        height: auto !important;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Data Mahasiswa</h1>
        </div><!-- /.col -->
        <div class="col-sm-6">
       
        </div><!-- /.col -->
      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Tabel Data Mahasiswa</h3>
        </div>
        <div class="card-body">
          <a href="tambah-mahasiswa.php" class="btn btn-primary btn-sm mb-3">
            <i class="fas fa-plus-circle"></i> Tambah Data
          </a>
          <a href="dowload-excel-mahasiswa.php" class="btn btn-success btn-sm mb-3">
            <i class="fas fa-file-excel"></i> Dowload Excel
          </a>
          <a href="dowload-pdf-mahasiswa.php" class="btn btn-danger btn-sm mb-3">
            <i class="fas fa-file-pdf"></i> Dowload PDF
          </a>

          <!-- Tabel Data Mahasiswa -->
          <div class="table-responsive">
            <table id="tabel_mahasiswa" class="table table-bordered table-striped table-hover align-middle">
              <thead>
                <tr>
                  <th scope="col" style="width: 5%;">No</th>
                  <th scope="col" style="width: 13%;">Nama</th>
                  <th scope="col" style="width: 12%;">Jurusan</th>
                  <th scope="col" style="width: 10%;">Jenis Kelamin</th>
                  <th scope="col" style="width: 11%;">Telepon</th>
                  <th scope="col" style="width: 17%;">Alamat</th>
                  <th scope="col" style="width: 12%;">Email</th>
                  <th scope="col" style="width: 5%;">Foto</th>
                  <th scope="col" style="width: 15%;">Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1; ?>
                <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $mahasiswa['nama']; ?></td>
                    <td><?= $mahasiswa['prodi']; ?></td>
                    <td><?= $mahasiswa['jk']; ?></td>
                    <td><?= $mahasiswa['telepon']; ?></td>
                    <td><?= htmlspecialchars_decode($mahasiswa['Alamat']); ?></td>
                    <td><?= $mahasiswa['email']; ?></td>
                    <td class="text-center">
                      <img src="assets/img/<?= $mahasiswa['foto']; ?>" width="50" alt="foto" class="rounded">
                    </td>

                    <!-- Tombol Aksi -->
                    <td class="text-center">
                      <a href="detail-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>"
                         class="btn btn-secondary btn-sm d-block mb-1">Detail</a>

                      <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>"
                         class="btn btn-success btn-sm d-block mb-1">Ubah</a>

                      <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>"
                         class="btn btn-danger btn-sm d-block"
                         onclick="return confirm('Yakin Data Mahasiswa Akan Dihapus.?')">Hapus</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php
include "layout/footer.php";
?>