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

// membatasi halaman sesuai user login (menggunakan 'and' agar tidak salah menolak akses)
if ($_SESSION["level"] != 1 and $_SESSION["level"] != 2) {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

$title = 'Daftar Barang';
include 'layout2/header.php';

// mengambil data barang dari database
$data_barang = select("SELECT * FROM barang ORDER BY id_barang DESC");
?>

    <!-- Konten Utama -->
    <div class="container mt-4">
        <h2 class="fw-semibold mb-3">Data Barang</h2>
        <hr>
        <a href="tambah-barang.php" class="btn btn-primary mb-3">Tambah Data</a>
        
        <!-- Tabel Data Barang -->
        <table id="tabel_barang" class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th scope="col" style="width: 5%;">No</th>
                    <th scope="col" style="width: 25%;">Nama</th>
                    <th scope="col" style="width: 20%;">Jumlah</th>
                    <th scope="col" style="width: 20%;">Harga</th>
                    <th scope="col" style="width: 10%;">Barcode</th>
                    <th scope="col" style="width: 15%;">Tanggal</th>
                    <th scope="col" style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($data_barang as $barang) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $barang['nama']; ?></td>
                    <td><?= $barang['jumlah']; ?></td>
                    <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
                    <td class="text-center">
                        <?php $kodeBarcode = !empty($barang['barcode']) ? urlencode($barang['barcode']) : '0'; ?>
                        <img alt="barcode" src="barcode.php?codetype=Code128&size=15&text=<?= $kodeBarcode; ?>&print=true" />
                    </td>
                    <td><?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?></td>
                    <td class="text-center">
                        <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-success btn-sm mb-1">Ubah</a>
                        <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php include 'layout2/footer.php'; ?>