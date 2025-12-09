<?php
require "config.php";

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM siswa WHERE id=$id"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $nisn = $_POST['nisn'];
    $jurusan = $_POST['jurusan'];

    $query = "UPDATE siswa SET 
                nama='$nama',
                kelas='$kelas',
                nisn='$nisn',
                jurusan='$jurusan'
              WHERE id=$id";

    mysqli_query($conn, $query);

    header("Location: index.php");
}
?>

<link rel="stylesheet" href="style.css">
<h2>Edit Siswa</h2>

<form method="post">
    <input type="text" name="nama" value="<?= $data['nama']; ?>" required>
    <input type="text" name="kelas" value="<?= $data['kelas']; ?>" required>
    <input type="text" name="nisn" value="<?= $data['nisn']; ?>" required>
    <input type="text" name="jurusan" value="<?= $data['jurusan']; ?>" required>

    <button type="submit" name="update">Update</button>
</form>
