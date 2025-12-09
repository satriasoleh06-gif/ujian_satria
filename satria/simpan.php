<?php
include "config.php";

$nama = $_POST['nama_lengkap'];
$nis = $_POST['nis'];
$kelas = $_POST['kelas'];
$jurusan = $_POST['jurusan'];

mysqli_query($conn, "INSERT INTO siswa (nama_lengkap, nis, kelas, jurusan) VALUES ('$nama', '$nis', '$kelas', '$jurusan')");

header("Location: index.php");
?>