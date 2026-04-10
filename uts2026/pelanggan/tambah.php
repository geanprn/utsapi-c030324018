<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    $data = [
        'nama' => $nama,
        'email' => $email,
        'no_hp' => $no_hp
    ];

    $ch = curl_init('http://localhost/hotel-api/api.php?table=tamu');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    if ($response === false) {
        die('Error: ' . curl_error($ch));
    }

    curl_close($ch);

    // Redirect ke halaman pelanggan
    header('Location: http://localhost/pemanasan/uts2026/?page=pelanggan');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pelanggan</title>
    <!-- Tambahkan link ke file CSS atau framework -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">
                            <!-- [ breadcrumb ] start -->
                            <div class="page-header">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            <div class="page-header-title">
                                                <h5>Tambah Pelanggan</h5>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item"><a href="tambah.php">Tambah Pelanggan</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ breadcrumb ] end -->
                            <!-- [ Main Content ] start -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Form Tambah Pelanggan</h5>
                                        </div>
                                        <div class="card-body">
                                            <form method="POST">
                                                <div class="form-group mb-3">
                                                    <label for="nama">Nama</label>
                                                    <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan Nama" required>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="email">Email</label>
                                                    <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan Email" required>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="no_hp">No HP</label>
                                                    <input type="text" name="no_hp" id="no_hp" class="form-control" placeholder="Masukkan No HP" required>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Tambah</button>
                                                <a href="http://localhost/pemanasan/uts2026/?page=pelanggan" class="btn btn-secondary">Kembali</a>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- [ Main Content ] end -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>