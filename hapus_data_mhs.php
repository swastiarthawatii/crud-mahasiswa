<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id=$id");

header("Location: tampil_data_mhs.php");
?>
