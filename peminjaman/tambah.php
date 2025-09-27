<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_anggota = $_POST['id_anggota'];
    $id_buku    = $_POST['id_buku'];
    $tgl_pinjam = $_POST['tanggal_pinjam'];

    // cek stok buku
    $stok = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT stok FROM buku WHERE id_buku=$id_buku"));
    if ($stok && $stok['stok'] > 0) {
        // insert peminjaman
        $sql = "INSERT INTO peminjaman (id_anggota,id_buku,tanggal_pinjam,status) VALUES ($id_anggota,$id_buku,'$tgl_pinjam','Dipinjam')";
        if (mysqli_query($koneksi, $sql)) {
            // kurangi stok buku
            mysqli_query($koneksi, "UPDATE buku SET stok=stok-1 WHERE id_buku=$id_buku");
            header('Location: index.php');
            exit;
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    } else {
        echo "<p style='color:red'>Stok buku habis!</p>";
    }
}

$anggota = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY nama");
$buku = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY judul");

include '../header.php';
?>
<div class="main-title"><h2>Tambah Peminjaman</h2></div>
<div class="card">
<form method="post">
  <div class="form-row">
    <select name="id_anggota" class="form-control" required>
      <option value="">-- Pilih Anggota --</option>
      <?php while($a = mysqli_fetch_assoc($anggota)): ?>
        <option value="<?=$a['id_anggota']?>"><?=htmlspecialchars($a['nama'])?></option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="form-row">
    <select name="id_buku" class="form-control" required>
      <option value="">-- Pilih Buku --</option>
      <?php while($b = mysqli_fetch_assoc($buku)): ?>
        <option value="<?=$b['id_buku']?>"><?=htmlspecialchars($b['judul'])?> (stok: <?=$b['stok']?>)</option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="form-row">
    <input type="date" name="tanggal_pinjam" class="form-control" value="<?=date('Y-m-d')?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="index.php" class="btn">Batal</a>
</form>
</div>
<?php include '../footer.php'; ?>
