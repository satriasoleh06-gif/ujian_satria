<?php
require "config.php";
$data = mysqli_query($conn, "SELECT * FROM siswa");
?>
<link rel="stylesheet" href="style.css">

<h2>Data Siswa</h2>
<a href="add.php" class="btn">+ Tambah Siswa</a>
<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>NISN</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) : ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['kelas']; ?></td>
        <td><?= $row['nisn']; ?></td>
        <td><?= $row['jurusan']; ?></td>
        <td>
            <a class="btn" href="edit.php?id=<?= $row['id']; ?>">Edit</a>
            <a class="btn-danger" href="delete.php?id=<?= $row['id']; ?>"
               onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
