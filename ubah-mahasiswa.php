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

$title = 'Ubah Mahasiswa';

include_once 'config/app.php';
include_once 'config/controller.php';

// Gunakan layout utama AdminLTE 3 (bukan layout2)
include 'layout/header.php';

// mengambil id_mahasiswa dari url
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

// query ambil data mahasiswa berdasarkan id
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

// check apakah tombol ubah ditekan
if (isset($_POST['ubah'])) {
    if (update_mahasiswa($_POST) > 0) {
        echo "<script>
                alert('Data Mahasiswa Berhasil Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Mahasiswa Gagal Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    }
}
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Ubah Mahasiswa</h1>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      
      <!-- Card Pembungkus Form ala AdminLTE -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Form Ubah Data Mahasiswa</h3>
        </div>
        <div class="card-body">
          <form action="" method="post" enctype="multipart/form-data">
              <!-- Input hidden untuk menyimpan id_mahasiswa dan foto lama -->
              <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
              <input type="hidden" name="fotoLama" value="<?= $mahasiswa['foto']; ?>">

              <div class="form-group mb-3">
                  <label for="nama" class="form-label">Nama Mahasiswa</label>
                  <input type="text" class="form-control" id="nama" name="nama" value="<?= $mahasiswa['nama']; ?>" placeholder="Nama mahasiswa..." required>
              </div>

              <div class="row">
                  <div class="form-group mb-3 col-6">
                      <label for="prodi" class="form-label">Program Studi</label>
                      <select name="prodi" id="prodi" class="form-control" required>
                          <?php $prodi = $mahasiswa['prodi']; ?>
                          <option value="Teknik Informatika" <?= $prodi == 'Teknik Informatika' ? 'selected' : null ?>>Teknik Informatika</option>
                          <option value="Teknik Mesin" <?= $prodi == 'Teknik Mesin' ? 'selected' : null ?>>Teknik Mesin</option>
                          <option value="Teknik Listrik" <?= $prodi == 'Teknik Listrik' ? 'selected' : null ?>>Teknik Listrik</option>
                          <option value="Rekayasa Perangkat Lunak" <?= $prodi == 'Rekayasa Perangkat Lunak' ? 'selected' : null ?>>Rekayasa Perangkat Lunak</option>
                      </select>
                  </div>

                  <div class="form-group mb-3 col-6">
                      <label for="jk" class="form-label">Jenis Kelamin</label>
                      <select name="jk" id="jk" class="form-control" required>
                          <?php $jk = $mahasiswa['jk']; ?>
                          <option value="Laki-laki" <?= $jk == 'Laki-laki' ? 'selected' : null ?>>Laki-laki</option>
                          <option value="Perempuan" <?= $jk == 'Perempuan' ? 'selected' : null ?>>Perempuan</option>
                      </select>
                  </div>
              </div>

              <div class="row">
                  <div class="form-group mb-3 col-6">
                      <label for="telepon" class="form-label">Telepon</label>
                      <input type="number" class="form-control" id="telepon" name="telepon" value="<?= $mahasiswa['telepon']; ?>" placeholder="Telepon..." required>
                  </div>

                  <div class="form-group mb-3 col-6">
                      <label for="email" class="form-label">Email</label>
                      <input type="email" class="form-control" id="email" name="email" value="<?= $mahasiswa['email']; ?>" placeholder="Email..." required>
                  </div>
              </div>

              <div class="form-group mb-3">
                  <label for="alamat" class="form-label">Alamat</label>
                  <textarea name="alamat" id="alamat" class="form-control" rows="5" required><?= $mahasiswa['Alamat'] ?? $mahasiswa['alamat'] ?? ''; ?></textarea>
              </div>

              <div class="form-group mb-3">
                  <label for="foto" class="form-label">Foto</label>
                  <p>
                      <small>Gambar Sebelumnya</small><br>
                      <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="foto" width="100px" class="img-thumbnail mt-1">
                  </p>
                  <input type="file" class="form-control" id="foto" name="foto">
              </div>

              <div class="card-footer px-0 bg-white">
                  <button type="submit" name="ubah" class="btn btn-primary" style="float: right;">Ubah</button>
                  <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
              </div>
          </form>
        </div>
      </div>
      <!-- /.card -->

    </div><!-- /.container-fluid -->
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php include 'layout/footer.php'; ?>

<!-- CDN CKEditor & Script Inisialisasi -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>
<script>
  CKEDITOR.replace('alamat');
</script>