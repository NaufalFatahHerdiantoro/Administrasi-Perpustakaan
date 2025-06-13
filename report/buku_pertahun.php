<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Buku Pertahun</title>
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
        .text-danger {
            color: red;
            font-weight: bold;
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
include '../config/koneksi.php';

// Mengambil tahun dari POST dan mengamankan input
$ambilthn = isset($_POST['tahun']) ? intval($_POST['tahun']) : 0;

if ($ambilthn <= 0) {
    echo "<script>alert('Tahun belum dipilih atau tidak valid!'); window.close();</script>";
    exit;
}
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
            <h3>DATA BUKU TAHUN <?= htmlspecialchars($ambilthn); ?></h3>

            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Judul Buku</th>
                        <th>Nama Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th>Loker Buku</th>
                        <th>Nomor<br>(Rak-Laci-Boks)</th>
                        <th>Penerima Buku</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM buku WHERE YEAR(tahun_terbit) = '$ambilthn'";
                    $query = mysqli_query($koneksi, $sql) or die("Query salah: " . mysqli_error($koneksi));
                    $nomor = 0;
                    while ($data = mysqli_fetch_array($query)) {
                        $nomor++;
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
                    }

                    if ($nomor === 0) {
                        echo "<tr><td colspan='8' class='text-danger'>Data buku tahun $ambilthn tidak ditemukan.</td></tr>";
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="8" class="text-right">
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
