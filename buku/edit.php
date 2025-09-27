<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? 0;
$res = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku=$id");
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Data buku tidak ditemukan.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul     = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($koneksi, $_POST['pengarang']);
    $penerbit  = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun     = $_POST['tahun'];
    $stok      = (int)$_POST['stok'];

    $sql = "UPDATE buku SET judul='$judul', pengarang='$pengarang', penerbit='$penerbit', tahun='$tahun', stok=$stok WHERE id_buku=$id";
    if (mysqli_query($koneksi, $sql)) {
        header('Location: index.php');
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}

include '../header.php';
?>
<div class="main-title"><h2>Edit Buku</h2></div>
<div class="card">
<form method="post">
  <div class="form-row">
    <input type="text" name="judul" class="form-control" value="<?=htmlspecialchars($data['judul'])?>" required>
  </div>
  <div class="form-row">
    <input type="text" name="pengarang" class="form-control" value="<?=htmlspecialchars($data['pengarang'])?>">
    <input type="text" name="penerbit" class="form-control" value="<?=htmlspecialchars($data['penerbit'])?>">
  </div>
  <div class="form-row">
    <input type="number" name="tahun" class="form-control" value="<?=$data['tahun']?>" min="1900" max="2099">
    <input type="number" name="stok" class="form-control" value="<?=$data['stok']?>" min="1">
  </div>
  <button type="submit" class="btn btn-primary">Update</button>
  <a href="index.php" class="btn">Batal</a>
</form>
</div>
<?php include '../footer.php'; ?>
