<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? 0;
$res = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota=$id");
$anggota = mysqli_fetch_assoc($res);

if (!$anggota) {
  die("Anggota tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nis = $_POST['nis'];
  $nama = $_POST['nama'];
  $jk = $_POST['jenis_kelamin'];
  $alamat = $_POST['alamat'];

  $q = "UPDATE anggota SET nis='$nis', nama='$nama', jenis_kelamin='$jk', alamat='$alamat' WHERE id_anggota=$id";
  if (mysqli_query($koneksi, $q)) {
    header("Location: index.php");
    exit;
  } else {
    $error = "Gagal update: " . mysqli_error($koneksi);
  }
}

include '../header.php';
?>
<h2>Edit Anggota</h2>
<div class="card">
  <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
  <form method="post">
    <div class="form-row">
      <input class="form-control" type="text" name="nis" value="<?=$anggota['nis']?>" required>
      <input class="form-control" type="text" name="nama" value="<?=$anggota['nama']?>" required>
    </div>
    <div class="form-row">
      <select class="form-control" name="jenis_kelamin" required>
        <option value="L" <?=$anggota['jenis_kelamin']=='L'?'selected':''?>>Laki-laki</option>
        <option value="P" <?=$anggota['jenis_kelamin']=='P'?'selected':''?>>Perempuan</option>
      </select>
      <textarea class="form-control" name="alamat"><?=$anggota['alamat']?></textarea>
    </div>
    <button class="btn btn-primary" type="submit">Update</button>
    <a href="index.php" class="btn">Batal</a>
  </form>
</div>
<?php include '../footer.php'; ?>
