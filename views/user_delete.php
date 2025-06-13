<?php
if (isset($_GET['uid'])) {
    include 'config/koneksi.php';

    $username = mysqli_real_escape_string($koneksi, $_GET['uid']);

    $sql = "DELETE FROM user WHERE username = '$username'";
    $query = mysqli_query($koneksi, $sql) or die("SQL Hapus Error: " . mysqli_error($koneksi));

    if ($query) {
        echo "<script>window.location.assign('?page=user&actions=tampil');</script>";
    } else {
        echo "<script>alert('Data gagal dihapus!'); window.location.assign('?page=user&actions=tampil');</script>";
    }
} else {
    echo "<script>alert('Data tidak ditemukan!'); window.location.assign('?page=user&actions=tampil');</script>";
}
?>
