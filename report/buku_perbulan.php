<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Buku Perbulan</title>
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
            margin: 10px 0;
        }
        table {
            width: 100%;
            margin-top: 20px;
            font-size: 14px;
        }
        th, td {
            text-align: center;
            vertical-align: middle;
        }
        @media print {
            @page {
                size: landscape;
            }
        }
    </style>
</head>
<body onload="print()">

<?php
include_once __DIR__ . '/../config/koneksi.php';

if (!isset($koneksi)) {
    die("Koneksi tidak terdefinisi!");
}

$ambilbln = $_POST['bulan'];
$ambilthn = $_POST['tahun'];

$bulanNama = "";
$namaBulan = [
    1 => "JANUARI", 2 => "FEBRUARI", 3 => "MARET", 4 => "APRIL",
    5 => "MEI", 6 => "JUNI", 7 => "JULI", 8 => "AGUSTUS",
    9 => "SEPTEMBER", 10 => "OKTOBER", 11 => "NOVEMBER", 12 => "DESEMBER"
];
$bulanNama = $namaBulan[(int)$ambilbln] ?? "BULAN TIDAK VALID";
?>

<div class="container">
    <div class='row'>
        <div class="col-sm-12">
            <h2>Sistem Informasi Perpustakaan SMK N 2 KRA</h2>
            <h4>
                Jl. Yos Sudarso, Jengglong, Bejen,<br>
                Kec. Karanganyar, Kabupaten Karanganyar, Jawa Tengah 57716
            </h4>
            <hr>
            <h3>DATA BUKU BULAN <?= "$bulanNama $ambilthn"; ?></h3>

            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th width="17%">Judul Buku</th>
                        <th>Nama Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th width="10%">Loker Buku</th>
                        <th width="14%">Nomor<br>(Rak-Laci-Boks)</th>
                        <th>Penerima Buku</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $nomor = 1;
                    // Jika `tahun_terbit` berupa tanggal lengkap
                    $sql = "SELECT * FROM buku 
                            WHERE MONTH(tahun_terbit) = '$ambilbln' 
                              AND YEAR(tahun_terbit) = '$ambilthn'";
                    $query = mysqli_query($koneksi, $sql) or die("SQL Error: " . mysqli_error($koneksi));

                    if (mysqli_num_rows($query) > 0) {
                        while ($data = mysqli_fetch_array($query)) {
                            echo "<tr>
                                <td>{$nomor}</td>
                                <td>{$data['judul_buku']}</td>
                                <td>{$data['nama_pengarang']}</td>
                                <td>{$data['penerbit']}</td>
                                <td>{$data['tahun_terbit']}</td>
                                <td>{$data['loker_buku']}</td>
                                <td>{$data['no_rak']} - {$data['no_laci']} - {$data['no_boks']}</td>
                                <td>{$data['penerima']}</td>
                            </tr>";
                            $nomor++;
                        }
                    } else {
                        echo "<tr><td colspan='8'><em>Data buku bulan $bulanNama $ambilthn tidak ditemukan.</em></td></tr>";
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="8" class="text-right">
                            Karanganyar, <?= date("d-m-Y") ?>
                            <br><br><br><br>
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
