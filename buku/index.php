<?php
include '../config/koneksi.php';
include '../header.php';

$res = mysqli_query($koneksi, 'SELECT * FROM buku ORDER BY created_at DESC');
?>
<div class="main-title">
  <h2>Daftar Buku</h2>
  <div><a class="btn btn-primary" href="tambah.php">+ Tambah Buku</a></div>
</div>
<div class="card">
  <table class="table">
    <thead>
      <tr>
        <th>#</th><th>Judul</th><th>Pengarang</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php $no=1; while($row = mysqli_fetch_assoc($res)) : ?>
      <tr>
        <td><?=$no++?></td>
        <td><?=htmlspecialchars($row['judul'])?></td>
        <td><?=htmlspecialchars($row['pengarang'])?></td>
        <td><?=htmlspecialchars($row['penerbit'])?></td>
        <td><?=$row['tahun']?></td>
        <td><?=$row['stok']?></td>
        <td class="actions">
          <a class="btn btn-warning" href="edit.php?id=<?=$row['id_buku']?>">Edit</a>
          <a class="btn btn-danger" href="hapus.php?id=<?=$row['id_buku']?>" onclick="return confirm('Hapus buku?')">Hapus</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include '../footer.php'; ?>
