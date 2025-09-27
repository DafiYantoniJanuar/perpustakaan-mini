<?php
include '../config/koneksi.php';
include '../header.php';

$sql = "SELECT p.*, a.nama, b.judul 
        FROM peminjaman p
        JOIN anggota a ON p.id_anggota = a.id_anggota
        JOIN buku b ON p.id_buku = b.id_buku
        ORDER BY p.created_at DESC";
$res = mysqli_query($koneksi, $sql);
?>
<div class="main-title">
  <h2>Daftar Peminjaman</h2>
  <div><a class="btn btn-primary" href="tambah.php">+ Tambah Peminjaman</a></div>
</div>
<div class="card">
  <table class="table">
    <thead>
      <tr>
        <th>#</th><th>Nama Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th>
      </tr>
    </thead>
    <tbody>
    <?php $no=1; while($row = mysqli_fetch_assoc($res)) : ?>
      <tr>
        <td><?=$no++?></td>
        <td><?=htmlspecialchars($row['nama'])?></td>
        <td><?=htmlspecialchars($row['judul'])?></td>
        <td><?=$row['tanggal_pinjam']?></td>
        <td><?=$row['tanggal_kembali'] ?: '-'?></td>
        <td><?=$row['status']?></td>
        <td class="actions">
          <?php if ($row['status']=='Dipinjam'): ?>
            <a class="btn btn-primary" href="kembali.php?id=<?=$row['id_peminjaman']?>">Kembalikan</a>
          <?php endif; ?>
          <a class="btn btn-danger" href="hapus.php?id=<?=$row['id_peminjaman']?>" onclick="return confirm('Hapus peminjaman?')">Hapus</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php include '../footer.php'; ?>
