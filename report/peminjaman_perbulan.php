<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Peminjaman Buku Per Bulan</title>
    <link href="../Assets/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2, h3, h4 {
            text-align: center;
        }
        hr {
            border: 1px solid black;
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
        th, td {
            text-align: center;
        }
    </style>
</head>
<body onload="print()">
<?php
include '../config/koneksi.php';

// Ambil data dari form POST
$ambilbln = $_POST['bulan'] ?? '';
$ambilthn = $_POST['tahun'] ?? '';

// Konversi bulan ke nama Indonesia
$bulanIndo = [
    '01' => 'JANUARI', '02' => 'FEBRUARI', '03' => 'MARET', '04' => 'APRIL',
    '05' => 'MEI', '06' => 'JUNI', '07' => 'JULI', '08' => 'AGUSTUS',
    '09' => 'SEPTEMBER', '10' => 'OKTOBER', '11' => 'NOVEMBER', '12' => 'DESEMBER'
];

if (strlen($ambilbln) == 1) {
    $ambilbln = "0" . $ambilbln;
}

$bulanNama = $bulanIndo[$ambilbln] ?? 'BULAN TIDAK VALID';
?>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <h2>Sistem Informasi Perpustakaan SMK N 2 KRA</h2>
            <h4>
                Jl. Yos Sudarso, Jengglong, Bejen,<br>
                Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716
            </h4>
            <hr>
            <h3>DATA PEMINJAMAN BUKU BULAN <?= "$bulanNama $ambilthn" ?></h3>

            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Nama Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Lama Pinjam</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $nomor = 0;
                    $sql = "SELECT * FROM peminjaman WHERE DATE_FORMAT(tgl_pinjam, '%Y-%m') = '$ambilthn-$ambilbln'";
                    $query = mysqli_query($koneksi, $sql);

                    while ($data = mysqli_fetch_array($query)) {
                        $nomor++;
                        ?>
                        <tr>
                            <td><?= $nomor ?></td>
                            <td><?= $data['judul_buku'] ?></td>
                            <td><?= $data['peminjam'] ?></td>
                            <td><?= $data['tgl_pinjam'] ?></td>
                            <td><?= $data['tgl_kembali'] ?></td>
                            <td><?= $data['lama_pinjam'] ?></td>
                        </tr>
                    <?php } ?>

                    <?php if ($nomor === 0): ?>
                        <tr>
                            <td colspan="6" class="text-center"><em>Data tidak ditemukan untuk bulan <?= "$bulanNama $ambilthn" ?>.</em></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right">
                            Karanganyar, <?= date("d-m-Y") ?><br><br><br><br>
                            <u><strong>Kepala Perpustakaan</strong></u><br>
                            +62 822 7277 7466
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
</body>
</html>
