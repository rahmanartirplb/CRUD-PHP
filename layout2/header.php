<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/app.php';

$data_barang = select("SELECT * FROM barang");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">

    <title><?= $title; ?></title>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">CRUD PHP</a>
            <img src="img/logo 2.jpeg" width="100" style="mix-blend-mode: screen; background: transparent;" /> 

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    
                    <!-- Menu Barang (Level 1 atau 2) -->
                    <?php if ($_SESSION['level'] == 1 or $_SESSION['level'] == 2) : ?>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'index2.php' ? 'active' : ''; ?>" href="index2.php">Barang</a>
                    </li>
                    <?php endif; ?>

                    <!-- Menu Mahasiswa (Level 1 atau 3) -->
                    <?php if ($_SESSION['level'] == 1 or $_SESSION['level'] == 3) : ?>
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'mahasiswa.php' ? 'active' : ''; ?>" href="mahasiswa.php">Mahasiswa</a>
                    </li>
                    <?php endif; ?>

                    <!-- Menu Akun -->
                    <li class="nav-item">
                        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) == 'crud-modal.php' ? 'active' : ''; ?>" href="crud-modal.php">Akun</a>
                    </li>

                    <!-- Menu Keluar dengan Konfirmasi Alert -->
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin keluar.?')">keluar</a>
                    </li>

                </ul>
            </div>
            <div>
                <a class="navbar-brand" href="#"><?=$_SESSION['nama'];?></a>
            </div>
        </div>
    </nav>