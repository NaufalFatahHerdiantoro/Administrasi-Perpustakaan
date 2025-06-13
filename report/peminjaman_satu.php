<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Peminjaman Buku</title>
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
    $sql = "SELECT * FROM peminjaman WHERE id='$id'";
    $query = mysqli_query($koneksi, $sql) or die("SQL Detail error");
    $data = mysqli_fetch_array($query);
} else {
    echo "<p style='color:red; text-align:center;'>ID peminjaman tidak ditemukan di URL.</p>";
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
    <h3>DATA PEMINJAMAN BUKU</h3>

    <table class="table table-bordered table-striped">
        <tbody>
            <tr>
                <td width="200">Judul Buku</td>
                <td><?= $data['judul_buku'] ?></td>
            </tr>
            <tr>
                <td>Nama Peminjam</td>
                <td><?= $data['peminjam'] ?></td>
            </tr>
            <tr>
                <td>Tanggal Pinjam</td>
                <td><?= date("d-m-Y", strtotime($data['tgl_pinjam'])) ?></td>
            </tr>
            <tr>
                <td>Tanggal Kembali</td>
                <td><?= date("d-m-Y", strtotime($data['tgl_kembali'])) ?></td>
            </tr>
            <tr>
                <td>Lama Pinjam</td>
                <td><?= $data['lama_pinjam'] ?> hari</td>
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
