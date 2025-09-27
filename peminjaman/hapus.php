<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    // jika status masih Dipinjam, kembalikan stok dulu
    $q = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman=$id");
    $p = mysqli_fetch_assoc($q);
    if ($p && $p['status']=='Dipinjam') {
        mysqli_query($koneksi, "UPDATE buku SET stok=stok+1 WHERE id_buku=".$p['id_buku']);
    }

    $sql = "DELETE FROM peminjaman WHERE id_peminjaman=$id";
    if (mysqli_query($koneksi, $sql)) {
        header('Location: index.php');
        exit;
    } else {
        echo "Gagal menghapus: " . mysqli_error($koneksi);
    }
}
