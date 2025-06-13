<?php

$page = isset($_GET['page']) ? $_GET['page'] : '';
$aksi = isset($_GET['actions']) ? $_GET['actions'] : '';

// Jika tidak ada page, arahkan ke beranda
if (empty($page)) {
    require 'beranda.php';
} else {
    // Gabungkan nama file dari folder views
    $file = "views/" . $page . "_" . $aksi . ".php";

    // Cek apakah file ada
    if (file_exists($file)) {
        require $file;
    } else {
        echo "<div class='alert alert-danger'>Halaman tidak ditemukan!</div>";
        require 'beranda.php';
    }
}
