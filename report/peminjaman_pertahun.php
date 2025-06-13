<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Peminjaman Buku Pertahun</title>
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
    $ambilthn = isset($_POST['tahun']) ? $_POST['tahun'] : date("Y");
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
                <h3>DATA PEMINJAMAN BUKU TAHUN <?= $ambilthn ?></h3>

                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Buku</th>
                            <th>Peminjam</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Lama Pinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM peminjaman WHERE SUBSTR(tgl_pinjam, 1, 4) = '$ambilthn'";
                        $query = mysqli_query($koneksi, $sql);
                        $nomor = 0;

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
                                <td colspan="6"><em>Tidak ada data peminjaman untuk tahun <?= $ambilthn ?>.</em></td>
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
