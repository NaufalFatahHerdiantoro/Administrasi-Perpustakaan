<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    include_once '../koneksi.php'; // Pastikan ini benar ke koneksi database kamu

    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $level    = $_POST['level'];
    $ket      = $_POST['ket'];
    $paswd    = $_POST['paswd'];

    // Enkripsi password (gunakan md5 atau lebih aman password_hash)
    $hashed = md5($paswd);

    // Cek duplikasi username
    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Username sudah digunakan!'); window.history.back();</script>";
        exit;
    }

    // Simpan ke database
    $sql = "INSERT INTO user (username, paswd, email, nama, level, ket)
            VALUES ('$username', '$hashed', '$email', '$nama', '$level', '$ket')";

    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        echo "<script>window.location.assign('?page=user&actions=tampil');</script>";
    } else {
        echo "<script>alert('Gagal menyimpan!'); window.history.back();</script>";
    }
}
?>
