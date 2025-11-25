<?php
include 'koneksi.php';

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$tgl = $_POST['tgl_lahir'];

mysqli_query($koneksi, "UPDATE mahasiswa SET 
    nim='$nim', 
    nama='$nama', 
    tgl_lahir='$tgl' 
WHERE id=$id");

header("Location: tampil_data_mhs.php");
?>
