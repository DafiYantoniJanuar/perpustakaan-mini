<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($koneksi, $_POST['pengarang']);
    $penerbit  = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun     = $_POST['tahun'];
    $stok      = (int)$_POST['stok'];

    $sql = "INSERT INTO buku (judul,pengarang,penerbit,tahun,stok) VALUES ('$judul','$pengarang','$penerbit','$tahun',$stok)";
    if (mysqli_query($koneksi, $sql)) {
        header('Location: index.php');
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

include '../header.php';
?>
<div class="main-title"><h2>Tambah Buku</h2></div>
<div class="card">
<form method="post">
  <div class="form-row">
    <input type="text" name="judul" class="form-control" placeholder="Judul Buku" required>
  </div>
  <div class="form-row">
    <input type="text" name="pengarang" class="form-control" placeholder="Pengarang">
    <input type="text" name="penerbit" class="form-control" placeholder="Penerbit">
  </div>
  <div class="form-row">
    <input type="number" name="tahun" class="form-control" placeholder="Tahun" min="1900" max="2099">
    <input type="number" name="stok" class="form-control" placeholder="Stok" min="1" value="1">
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="index.php" class="btn">Batal</a>
</form>
</div>
<?php include '../footer.php'; ?>
