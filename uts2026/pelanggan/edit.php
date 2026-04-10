<?php
$id = $_GET['id'];

// Ambil data pelanggan berdasarkan ID dari API
$response = file_get_contents("http://localhost/hotel-api/api.php?table=tamu&id=$id");
$data = json_decode($response, true);

if ($data['status'] === 'success') {
    $pelanggan = $data['data'];
} else {
    die('Data pelanggan tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];

    // Data yang akan dikirim ke API
    $data = [
        'id_tamu' => $id, // Sesuaikan dengan parameter yang diharapkan API
        'nama' => $nama,
        'email' => $email,
        'no_hp' => $no_hp
    ];

    // Kirim permintaan ke API menggunakan metode PUT
    $ch = curl_init("http://localhost/hotel-api/api.php?table=tamu");
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT'); // Gunakan metode PUT
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data)); // Kirim data
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);

    if ($response === false) {
        die('Error: ' . curl_error($ch));
    }

    curl_close($ch);

    // Redirect ke halaman pelanggan setelah update berhasil
    header('Location: http://localhost/pemanasan/uts2026/?page=pelanggan');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">
                            <div class="page-header">
                                <div class="page-block">
                                    <div class="row align-items-center">
                                        <div class="col-md-12">
                                            <div class="page-header-title">
                                                <h5>Edit Pelanggan</h5>
                                            </div>
                                            <ul class="breadcrumb">
                                                <li class="breadcrumb-item"><a href="index.php"><i class="feather icon-home"></i></a></li>
                                                <li class="breadcrumb-item"><a href="edit.php">Edit Pelanggan</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5>Form Edit Pelanggan</h5>
                                        </div>
                                        <div class="card-body">
                                            <form method="POST">
                                                <div class="form-group mb-3">
                                                    <label for="nama">Nama</label>
                                                    <input type="text" name="nama" id="nama" class="form-control" value="<?php echo $pelanggan['nama']; ?>" required>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="email">Email</label>
                                                    <input type="email" name="email" id="email" class="form-control" value="<?php echo $pelanggan['email']; ?>" required>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="no_hp">No HP</label>
                                                    <input type="text" name="no_hp" id="no_hp" class="form-control" value="<?php echo $pelanggan['no_hp']; ?>" required>
                                                </div>
                                                <button type="submit" class="btn btn-primary">Update</button>
                                                <a href="http://localhost/pemanasan/uts2026/?page=pelanggan" class="btn btn-secondary">Kembali</a>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>