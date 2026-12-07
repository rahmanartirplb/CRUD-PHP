<?php

// 1. Fungsi Tampil Data
function select($query)
{
    global $db;
    $result = mysqli_query($db, $query);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// 2. Fungsi Tambah Barang (buat file tambah-barang.php)
function create_barang($post)
{
    global $db;

    $nama    = htmlspecialchars($post['nama']);
    $jumlah  = htmlspecialchars($post['jumlah']);
    $harga   = htmlspecialchars($post['harga']);
    $barcode = rand(100000, 999999);

    $query = "INSERT INTO barang (nama, jumlah, harga, barcode, tanggal) 
              VALUES ('$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";
    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// 3. Fungsi Ubah Barang (buat file ubah-barang.php)
function update_barang($post)
{
    global $db;

    $id_barang = $post['id_barang'];
    $nama      = $post['nama'];
    $jumlah    = $post['jumlah'];
    $harga     = $post['harga'];

    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";
    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus data barang
function delete_barang($id_barang)
{
    global $db;

    //Query hapus data barang
    $query = "DELETE FROM barang WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// 2. Fungsi Tambah data mahasiswa 
function upload_file()
{
    $namaFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    // Cek apakah ada foto yang diupload (jika required di input foto dihilangkan/opsional)
    // Tapi karena di kodinganmu pakai `required`, pastikan user wajib pilih foto
    if ($error === 4) {
        return null; // atau sesuaikan jika foto wajib
    }

    // Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFile = explode('.', $namaFile);
    $ekstensiFile = strtolower(end($ekstensiFile));

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>
                alert('Format file tidak valid (harus jpg/jpeg/png)');
              </script>";
        return false;
    }

    // Cek ukuran file (maksimal 2MB)
    if ($ukuranFile > 2048000) {
        echo "<script>
                alert('Ukuran file terlalu besar (maksimal 2MB)');
              </script>";
        return false;
    }

    // Generate nama file baru agar unik
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiFile;

    move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);

    return $namaFileBaru;
}

//fungsi menambah data mahasiswa
function create_mahasiswa($post)
{
    global $db;

    $nama = htmlspecialchars($post['nama']);
    $prodi = htmlspecialchars($post['prodi']);
    $jk = htmlspecialchars($post['jk']);
    $telepon = htmlspecialchars($post['telepon']);
    $alamat = htmlspecialchars($post['alamat']);
    $email = htmlspecialchars($post['email']);
    
    // Upload foto
    $foto = upload_file();
    if (!$foto) {
        return false;
    }

    // Query insert ke database (sesuaikan urutan kolom dengan database phpMyAdmin kamu)
    $query = "INSERT INTO mahasiswa VALUES(null, '$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus data mahasiswa
function delete_mahasiswa($id_mahasiswa)
{
    global $db;

    //Query hapus data mahasiswa
    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


// Fungsi Ubah Mahasiswa
function update_mahasiswa($post)
{
    global $db;

    $id_mahasiswa = $post['id_mahasiswa'];
    $nama         = htmlspecialchars($post['nama']);
    $prodi        = htmlspecialchars($post['prodi']);
    $jk           = htmlspecialchars($post['jk']);
    $telepon      = htmlspecialchars($post['telepon']);
    $alamat       = htmlspecialchars($post['alamat']);
    $email        = htmlspecialchars($post['email']);
    $fotoLama     = htmlspecialchars($post['fotoLama']);

    // Check apakah user pilih foto baru atau tidak
    if ($_FILES['foto']['error'] == 4) {
        // Jika tidak pilih foto baru, gunakan foto lama
        basename($fotoLama);
    } else {
        // Jika pilih foto baru, lakukan upload foto baru
        $fotoLama = upload_file(); // pastikan fungsi upload_file sudah ada sesuai modul
    }

    $query = "UPDATE mahasiswa SET nama = '$nama', prodi = '$prodi', jk = '$jk', telepon = '$telepon', alamat = '$alamat', email = '$email', foto = '$fotoLama' WHERE id_mahasiswa = $id_mahasiswa";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Fungsi tambah akun
function create_akun($post) {
    global $db;

    $nama     = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email    = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level    = strip_tags($post['level']);

    // Enkripsi password sebelum disimpan ke database
    $password = password_hash($password, PASSWORD_DEFAULT);

    // Query insert data ke tabel akun
    $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password', '$level')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// fungsi menghapus data akun
function delete_akun($id_akun)
{
    global $db;

    //Query hapus data akun
    $query = "DELETE FROM akun WHERE id_akun = $id_akun";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Fungsi ubah akun
function update_akun($post)
{
    global $db;

    $id_akun  = strip_tags($post['id_akun']);
    $nama     = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email    = strip_tags($post['email']);
    $password = strip_tags($post['password']);
    $level    = strip_tags($post['level']);

    // Enkripsi password baru
    $password = password_hash($password, PASSWORD_DEFAULT);

    // Query ubah data
    $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password = '$password', level = '$level' WHERE id_akun = '$id_akun'";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}