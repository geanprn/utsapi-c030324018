<?php
$id = $_GET['id'] ?? null;

if (!$id) {
    die('ID tidak ditemukan.');
}

$ch = curl_init("http://localhost/hotel-api/api.php?table=tamu&id_tamu=$id");
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE'); // Gunakan metode DELETE
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);

if ($response === false) {
    die('Error: ' . curl_error($ch));
}

curl_close($ch);

// Redirect ke halaman pelanggan setelah delete berhasil
header('Location: http://localhost/pemanasan/uts2026/?page=pelanggan');
exit;
