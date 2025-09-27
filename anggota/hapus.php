<?php
include '../config/koneksi.php';

$id = $_GET['id'];

// Cek apakah anggota masih punya peminjaman
$cek = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_anggota='$id'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>
        alert('Anggota tidak bisa dihapus karena masih memiliki data peminjaman!');
        window.location='index.php';
    </script>";
    exit;
}

// Jika tidak ada peminjaman, baru hapus
mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota='$id'");
header("Location: index.php");
