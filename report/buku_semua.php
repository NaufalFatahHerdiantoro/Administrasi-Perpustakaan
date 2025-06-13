<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Seluruh Buku</title>
    <link href="../Assets/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid black !important;
        }
        th, td {
            padding: 6px;
            text-align: center;
        }
        @media print {
            body {
                margin: 10mm;
            }
        }
    </style>
</head>
<body onload="window.print()">

<?php include '../config/koneksi.php'; ?>

<div style="text-align: center;">
    <h2>Sistem Informasi Perpustakaan Zahira Kisaran</h2>
    <h4>
        Jl. Yos Sudarso, Jengglong, Bejen,<br>
        Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716
    </h4>
    <hr>
    <h3>DATA SELURUH BUKU</h3>
</div>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Judul Buku</th>
            <th>Nama Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun Terbit</th>
            <th>Loker Buku</th>
            <th>Nomor (Rak-Laci-Boks)</th>
            <th>Penerima Buku</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT * FROM buku";
        $query = mysqli_query($koneksi, $sql);
        $no = 1;
        while ($row = mysqli_fetch_assoc($query)) {
            echo "<tr>
                <td>{$no}</td>
                <td>{$row['judul_buku']}</td>
                <td>{$row['nama_pengarang']}</td>
                <td>{$row['penerbit']}</td>
                <td>{$row['tahun_terbit']}</td>
                <td>{$row['loker_buku']}</td>
                <td>{$row['no_rak']} - {$row['no_laci']} - {$row['no_boks']}</td>
                <td>{$row['penerima']}</td>
            </tr>";
            $no++;
        }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="8" style="text-align: right;">
                Kisaran <?= date("d-m-Y") ?><br><br><br><br>
                <u>Kepala Perpustakaan</u><br>
                +62 822 7277 7466
            </td>
        </tr>
    </tfoot>
</table>

</body>
</html>
