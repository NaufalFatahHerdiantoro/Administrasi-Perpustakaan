<div class="container">
    <div class="row">
        <div class="col-xs-12">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3 class="panel-title"><span class="fa fa-book"></span> Laporan Peminjaman Buku</h3>
                </div>
                <div class="panel-body">
                    <table id="deskripsi" class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Judul Buku</th>
                                <th>Nama Peminjam</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Lama Pinjam</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'config/koneksi.php';
                            $sql = "SELECT * FROM peminjaman";
                            $query = mysqli_query($koneksi, $sql) or die("SQL Anda Salah");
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
                                <td><?= $data['lama_pinjam'] ?> hari</td>
                                <td>
                                    <a href="report/peminjaman_satu.php?id=<?= $data['id'] ?>" target="_blank" class="btn btn-info btn-xs">
                                        <span class="fa fa-print"></span>
                                    </a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7">
                                    <a href="report/peminjaman_semua.php" target="_blank" class="btn btn-info btn-sm">
                                        <span class="fa fa-print"></span> Cetak Semua
                                    </a>
                                    <a href="#cetak_perbulan" class="btn btn-info btn-sm">
                                        <span class="fa fa-print"></span> Cetak Perbulan
                                    </a>
                                    <a href="#cetak_pertahun" class="btn btn-info btn-sm">
                                        <span class="fa fa-print"></span> Cetak Pertahun
                                    </a>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cetak Perbulan -->
<div id="cetak_perbulan" class="modalDialog">
    <div>
        <a href="#" title="Close" class="close">X</a>
        <form target="_blank" action="report/peminjaman_perbulan.php" method="post">
            <h4>Pilih Bulan</h4>
            <select name="bulan" class="form-control" required>
                <option value="">Pilih Bulan</option>
                <option value="01">Januari</option>
                <option value="02">Februari</option>
                <option value="03">Maret</option>
                <option value="04">April</option>
                <option value="05">Mei</option>
                <option value="06">Juni</option>
                <option value="07">Juli</option>
                <option value="08">Agustus</option>
                <option value="09">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
            </select>

            <h4>Pilih Tahun</h4>
            <select name="tahun" class="form-control" required>
                <option value="">Pilih Tahun</option>
                <?php
                for ($i = 2010; $i <= date("Y"); $i++) {
                    echo "<option value='$i'>$i</option>";
                }
                ?>
            </select>
            <br>
            <button type="submit" class="btn btn-primary">Cetak</button>
        </form>
    </div>
</div>

<!-- Modal Cetak Pertahun -->
<div id="cetak_pertahun" class="modalDialog">
    <div>
        <a href="#" title="Close" class="close">X</a>
        <form target="_blank" action="report/peminjaman_pertahun.php" method="post">
            <h4>Pilih Tahun</h4>
            <select name="tahun" class="form-control" required>
                <option value="">Pilih Tahun</option>
                <?php
                for ($i = 2010; $i <= date("Y"); $i++) {
                    echo "<option value='$i'>$i</option>";
                }
                ?>
            </select>
            <br>
            <button type="submit" class="btn btn-primary">Cetak</button>
        </form>
    </div>
</div>
