<?php
// Koneksi ke database MySQL
$koneksi = mysqli_connect("localhost", "root", "", "dbperpus");

// Cek koneksi berhasil atau tidak
if (!$koneksi) {
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}
?>
