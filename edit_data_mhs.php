<?php
include 'koneksi.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan di URL!");
}

$id = (int) $_GET['id'];

// Ambil data mahasiswa
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id=$id");
$row  = mysqli_fetch_assoc($data);

// Jika data kosong
if (!$row) {
    die("Data mahasiswa tidak ditemukan!");
}

// Jika form disubmit (UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim   = $_POST['nim'];
    $nama  = $_POST['nama'];
    $tgl   = $_POST['tgl_lahir'];

    mysqli_query($koneksi, 
        "UPDATE mahasiswa SET 
            nim='$nim',
            nama='$nama',
            tgl_lahir='$tgl'
        WHERE id=$id"
    );

    echo "<script>
            alert('Data berhasil diupdate!');
            window.location='tampil_data_mhs.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <h4>Edit Data Mahasiswa</h4>
        </div>
        <div class="card-body">

            <form method="POST">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control mb-3" 
                       value="<?= $row['nim'] ?>" required>

                <label>Nama</label>
                <input type="text" name="nama" class="form-control mb-3" 
                       value="<?= $row['nama'] ?>" required>

                <label>Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control mb-3" 
                       value="<?= $row['tgl_lahir'] ?>" required>

                <button class="btn btn-primary">Update</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
