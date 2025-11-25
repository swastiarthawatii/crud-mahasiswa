<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <h3>Form Mahasiswa</h3>
        </div>
        <div class="card-body">

            <form action="simpan_data_mhs.php" method="POST">
                <label>NIM</label>
                <input type="text" name="nim" class="form-control mb-3" required>

                <label>Nama</label>
                <input type="text" name="nama" class="form-control mb-3" required>

                <label>Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control mb-3" required>

                <button class="btn btn-primary">Submit</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>
