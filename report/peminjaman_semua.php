<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Semua Peminjaman Arsip</title>
    <link href="../Assets/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <style>
        body {
            font-family: Arial;
            font-size: 14px;
        }
        .text-center h2, .text-center h3 {
            margin-bottom: 0;
        }
        hr {
            margin-top: 5px;
            margin-bottom: 20px;
        }
        table {
            margin-top: 20px;
        }
        tfoot {
            margin-top: 40px;
        }
    </style>
</head>
<body onload="print()">

<?php include '../config/koneksi.php'; ?>

<div class="container">
    <div class="row">
        <div class="col-sm-12">
            <div class="text-center">
                <h2>Sistem Informasi Perpustakaan SMK N 2 KRA</h2>
                <h4>
                Jl. Yos Sudarso, Jengglong, Bejen,<br>
                Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716
                </h4>
                <hr>
                <h3>DATA SELURUH PEMINJAMAN BUKU</h3>
            </div>

            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th width="18%">Judul Buku</th>
                        <th>Nama Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Lama Pinjam</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM peminjaman";
                    $query = mysqli_query($koneksi, $sql) or die("SQL Anda Salah");
                    $nomor = 1;
                    while ($data = mysqli_fetch_array($query)) {
                    ?>
                    <tr>
                        <td><?= $nomor++ ?></td>
                        <td><?= $data['judul_buku'] ?></td>
                        <td><?= $data['peminjam'] ?></td>
                        <td><?= $data['tgl_pinjam'] ?></td>
                        <td><?= $data['tgl_kembali'] ?></td>
                        <td><?= $data['lama_pinjam'] ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-right">
                            Karanganyar, <?= date("d-m-Y") ?><br><br><br>
                            <strong><u>Kepala Perpustakaan</u></strong><br>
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
