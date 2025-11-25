<?php
include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$tgl = $_POST['tgl_lahir'];

mysqli_query($koneksi, "INSERT INTO mahasiswa(nim, nama, tgl_lahir) 
VALUES('$nim', '$nama', '$tgl')");

header("Location: tampil_data_mhs.php");
?>
