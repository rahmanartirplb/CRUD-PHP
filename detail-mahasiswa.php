<?php
session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('login dulu dong');
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = 'Detail Mahasiswa';

include_once 'config/app.php';
include_once 'config/controller.php';

// Gunakan layout utama AdminLTE 3
include 'layout/header.php';

// mengambil id mahasiswa dari url
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

// menampilkan data mahasiswa
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Detail Mahasiswa: <?= $mahasiswa['nama']; ?></h1>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      
      <!-- Card Pembungkus ala AdminLTE -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Informasi Lengkap Mahasiswa</h3>
        </div>
        <div class="card-body">
          
          <table class="table table-bordered table-striped">
              <tr>
                  <td width="20%">Nama</td>
                  <td>: <?= $mahasiswa['nama']; ?></td>
              </tr>
              <tr>
                  <td>Jurusan</td>
                  <td>: <?= $mahasiswa['prodi']; ?></td>
              </tr>
              <tr>
                  <td>Jenis Kelamin</td>
                  <td>: <?= $mahasiswa['jk']; ?></td>
              </tr>
              <tr>
                  <td>Telepon</td>
                  <td>: <?= $mahasiswa['telepon']; ?></td>
              </tr>
              <tr>
                  <td>Alamat</td>
                  <td>: <?= isset($mahasiswa['alamat']) ? htmlspecialchars_decode($mahasiswa['alamat']) : htmlspecialchars_decode($mahasiswa['Alamat']); ?></td>
              </tr>
              <tr>
                  <td>Email</td>
                  <td>: <?= $mahasiswa['email']; ?></td>
              </tr>
              <tr>
                  <td>Foto</td>
                  <td>
                      <a href="assets/img/<?= $mahasiswa['foto']; ?>" target="_blank">
                          <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="foto" width="150" class="img-thumbnail">
                      </a>
                  </td>
              </tr>
          </table>

        </div>
        <div class="card-footer clearfix">
            <a href="mahasiswa.php" class="btn btn-secondary" style="float: right;">Kembali</a>
        </div>
      </div>
      <!-- /.card -->

    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php include 'layout/footer.php'; ?>