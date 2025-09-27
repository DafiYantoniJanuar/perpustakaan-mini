<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $sql = "DELETE FROM buku WHERE id_buku=$id";
    if (mysqli_query($koneksi, $sql)) {
        header('Location: index.php');
        exit;
    } else {
        echo "Gagal menghapus: " . mysqli_error($koneksi);
    }
}
