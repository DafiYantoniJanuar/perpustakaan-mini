<?php
include '../config/koneksi.php';
include '../header.php';


$res = mysqli_query($koneksi, 'SELECT * FROM anggota ORDER BY created_at DESC');
?>
<div class="main-title">
<h2>Daftar Anggota</h2>
<div><a class="btn btn-primary" href="tambah.php">+ Tambah Anggota</a></div>
</div>
<div class="card">
<table class="table">
<thead><tr><th>#</th><th>NIS</th><th>Nama</th><th>JK</th><th>Alamat</th><th>Aksi</th></tr></thead>
<tbody>
<?php $no=1; while($row = mysqli_fetch_assoc($res)) : ?>
<tr>
<td><?=$no++?></td>
<td><?=htmlspecialchars($row['nis'])?></td>
<td><?=htmlspecialchars($row['nama'])?></td>
<td><?=($row['jenis_kelamin']=='L')? 'L' : 'P'?></td>
<td><?=nl2br(htmlspecialchars($row['alamat']))?></td>
<td class="actions">
<a class="btn btn-warning" href="edit.php?id=<?=$row['id_anggota']?>">Edit</a>
<a class="btn btn-danger" href="hapus.php?id=<?=$row['id_anggota']?>" onclick="return confirm('Hapus anggota?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
<?php include '../footer.php'; ?>