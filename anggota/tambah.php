<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nis = $_POST['nis'];
  $nama = $_POST['nama'];
  $jk = $_POST['jenis_kelamin'];
  $alamat = $_POST['alamat'];

  $q = "INSERT INTO anggota (nis,nama,jenis_kelamin,alamat) VALUES ('$nis','$nama','$jk','$alamat')";
  if (mysqli_query($koneksi, $q)) {
    header("Location: index.php");
    exit;
  } else {
    $error = "Gagal tambah anggota: " . mysqli_error($koneksi);
  }
}

include '../header.php';
?>
<h2>Tambah Anggota</h2>
<div class="card">
  <?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>
  <form method="post">
    <div class="form-row">
      <input class="form-control" type="text" name="nis" placeholder="NIS" required>
      <input class="form-control" type="text" name="nama" placeholder="Nama" required>
    </div>
    <div class="form-row">
      <select class="form-control" name="jenis_kelamin" required>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select>
      <textarea class="form-control" name="alamat" placeholder="Alamat"></textarea>
    </div>
    <button class="btn btn-primary" type="submit">Simpan</button>
    <a href="index.php" class="btn">Batal</a>
  </form>
</div>
<?php include '../footer.php'; ?>
