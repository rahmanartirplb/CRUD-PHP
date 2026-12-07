<?php
session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('harap login terlebih dahulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// membatasi halaman sesuai user login
if ($_SESSION["level"] != 1 && $_SESSION["level"] != 3) {
    echo "<script>
            alert('anda tidak punya hak akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

require 'config/app.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;

$spreadsheet = new Spreadsheet();
$activeWorksheet = $spreadsheet->getActiveSheet();

// Header kolom
$activeWorksheet->setCellValue('A1', 'No');
$activeWorksheet->setCellValue('B1', 'Nama');
$activeWorksheet->setCellValue('C1', 'Program Studi');
$activeWorksheet->setCellValue('D1', 'Jenis Kelamin');
$activeWorksheet->setCellValue('E1', 'Telepon');
$activeWorksheet->setCellValue('F1', 'Email');
$activeWorksheet->setCellValue('G1', 'Foto');

$data_mahasiswa = select("SELECT * FROM mahasiswa");

$no = 1;
$start = 2;

foreach ($data_mahasiswa as $mahasiswa) {
    $activeWorksheet->setCellValue('A' . $start, $no++);
    $activeWorksheet->setCellValue('B' . $start, $mahasiswa['nama']);
    $activeWorksheet->setCellValue('C' . $start, $mahasiswa['prodi']);
    $activeWorksheet->setCellValue('D' . $start, $mahasiswa['jk']);
    $activeWorksheet->setCellValue('E' . $start, $mahasiswa['telepon']);
    $activeWorksheet->setCellValue('F' . $start, $mahasiswa['email']);
    $activeWorksheet->setCellValue('G' . $start, 'http://localhost/crud-php/assets/img/' . $mahasiswa['foto']);

    $start++;
}

// Auto size kolom
foreach (range('A', 'G') as $col) {
    $activeWorksheet->getColumnDimension($col)->setAutoSize(true);
}

// Border excel
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
        ],
    ],
];

$borderEnd = $start - 1;
$activeWorksheet->getStyle('A1:G' . $borderEnd)->applyFromArray($styleArray);

$filename = 'Laporan Data Mahasiswa.xlsx';
$writer = new Xlsx($spreadsheet);
$writer->save($filename);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . basename($filename) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filename));
readfile($filename);

// Hapus file sementara setelah terunduh
if (file_exists($filename)) {
    unlink($filename);
}
exit;