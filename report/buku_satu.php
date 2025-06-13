<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Buku</title>
    <link href="../Assets/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2, h3, h4 {
            text-align: center;
        }
        table {
            width: 100%;
        }
        @media print {
            @page {
                size: A4;
                margin: 20mm;
            }
        }
    </style>
</head>
<body onload="window.print()">

<?php
include '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM buku WHERE id='$id'";
    $query = mysqli_query($koneksi, $sql) or die("SQL Detail error");
    $data = mysqli_fetch_array($query);
} else {
    echo "<p style='color:red; text-align:center;'>ID buku tidak ditemukan di URL.</p>";
    exit;
}
?>

<div class="container">
    <h2>Sistem Informasi Perpustakaan SMK N 2 KRA</h2>
    <h4>
        Jl. Yos Sudarso, Jengglong, Bejen,<br>
        Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716
    </h4>
    <hr>
    <h3>DATA BUKU</h3>

    <table class="table table-bordered table-striped">
        <tbody>
            <tr>
                <td width="200">Judul Buku</td>
                <td><?= $data['judul_buku'] ?></td>
            </tr>
            <tr>
                <td>Nama Pengarang</td>
                <td><?= $data['nama_pengarang'] ?></td>
            </tr>
            <tr>
                <td>Penerbit</td>
                <td><?= $data['penerbit'] ?></td>
            </tr>
            <tr>
                <td>Tahun Terbit</td>
                <td><?= $data['tahun_terbit'] ?></td>
            </tr>
            <tr>
                <td>Loker Buku</td>
                <td><?= $data['loker_buku'] ?></td>
            </tr>
            <tr>
                <td>Nomor (Rak - Laci - Boks)</td>
                <td><strong><?= $data['no_rak'] ?> - <?= $data['no_laci'] ?> - <?= $data['no_boks'] ?></strong></td>
            </tr>
            <tr>
                <td>Staff Penerima Buku</td>
                <td><?= $data['penerima'] ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2" class="text-right">
                    Karanganyar, <?= date("d-m-Y") ?>
                    <br><br><br><br>
                    <u>Kepala Perpustakaan</u><br>
                    +62 822 7277 7466
                </td>
            </tr>
        </tfoot>
    </table>
</div>

</body>
</html>
