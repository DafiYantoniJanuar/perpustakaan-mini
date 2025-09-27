<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $q = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE id_peminjaman=$id");
    $p = mysqli_fetch_assoc($q);

    if ($p && $p['status']=='Dipinjam') {
        // update status dan tgl kembali
        mysqli_query($koneksi, "UPDATE peminjaman SET status='Dikembalikan', tanggal_kembali=CURDATE() WHERE id_peminjaman=$id");
        // tambah stok buku
        mysqli_query($koneksi, "UPDATE buku SET stok=stok+1 WHERE id_buku=".$p['id_buku']);
    }
    header('Location: index.php');
    exit;
}
