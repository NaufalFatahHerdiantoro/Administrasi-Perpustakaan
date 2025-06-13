<div class="container">
    <div class="row">
        <div class="col-xs-12">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3 class="panel-title">Tambah Data Pinjaman Buku</h3>
                </div>
                <div class="panel-body">
                    <!-- Form tambah data -->
                    <form class="form-horizontal" action="" method="post">
                        <!-- Dropdown untuk memilih judul buku -->
                        <div class="form-group">
                            <label for="judulbuku" class="col-sm-3 control-label">Judul Buku</label>
                            <div class="col-sm-9">
                                <select name="judulbuku" class="form-control" required>
                                    <option value="">-- Pilih Judul Buku --</option>
                                    <?php
                                    $sqlBuku = mysqli_query($koneksi, "SELECT judul_buku FROM buku WHERE status != 'Dipinjam'");
                                    while ($buku = mysqli_fetch_array($sqlBuku)) {
                                        echo "<option value='{$buku['judul_buku']}'>{$buku['judul_buku']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>

                        <!-- Input Nama Peminjam -->
                        <div class="form-group">
                            <label for="peminjam" class="col-sm-3 control-label">Nama Peminjam</label>
                            <div class="col-sm-9">
                                <input type="text" name="peminjam" class="form-control" placeholder="Nama Peminjam" required>
                            </div>
                        </div>

                        <!-- Input Tanggal Pinjam -->
                        <div class="form-group">
                            <label for="tglPinjam" class="col-sm-3 control-label">Tanggal Pinjam</label>
                            <div class="col-sm-3">
                                <input type="date" name="tglPinjam" class="form-control" required>
                            </div>
                        </div>

                        <!-- Tombol Simpan -->
                        <div class="form-group">
                            <div class="col-sm-offset-3 col-sm-9">
                                <button type="submit" class="btn btn-success">
                                    <span class="fa fa-save"></span> Simpan Peminjaman
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="panel-footer">
                    <a href="?page=buku&actions=tampil" class="btn btn-danger btn-sm">Kembali Ke Data Buku</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if ($_POST) {
    $judulbuku = $_POST['judulbuku'];
    $peminjam = $_POST['peminjam'];
    $tglPinjam = $_POST['tglPinjam'];

    // Validasi apakah buku benar-benar tersedia di database
    $cekJudul = mysqli_query($koneksi, "SELECT * FROM buku WHERE judul_buku='$judulbuku'");
    if (mysqli_num_rows($cekJudul) == 0) {
        echo "<script>alert('Judul buku tidak tersedia di database!'); window.history.back();</script>";
        exit;
    }

    // Simpan ke tabel peminjaman
    $sql = "INSERT INTO peminjaman (judul_buku, peminjam, tgl_pinjam, tgl_kembali, lama_pinjam, keterangan, id) 
            VALUES ('$judulbuku', '$peminjam', '$tglPinjam', 'Belum Kembali', '', '', '')";
    $query = mysqli_query($koneksi, $sql) or die("SQL Simpan Peminjaman Error");

    // Update status buku jadi "Dipinjam"
    $sqlBuku = "UPDATE buku SET status='Dipinjam' WHERE judul_buku='$judulbuku'";
    $queryBuku = mysqli_query($koneksi, $sqlBuku) or die("SQL Update Buku Error");

    if ($query && $queryBuku) {
        echo "<script>window.location.assign('?page=peminjaman&actions=tampil');</script>";
    } else {
        echo "<script>alert('Simpan Data Gagal');</script>";
    }
}
?>
