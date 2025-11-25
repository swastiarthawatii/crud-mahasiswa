<?php
$koneksi = mysqli_connect("localhost", "root", "", "mahasiswa");

if(!$koneksi){
    echo "Koneksi gagal: " . mysqli_connect_error();
}
?>
