<?php
header('Content-Type: application/json');
include 'koneksi.php';

// Ambil data JSON yang dikirim dari JS
$data = json_decode(file_get_contents("php://input"), true);

$nama    = $data['nama'];
$email   = $data['email'];
$telepon = $data['telepon'];
$pesan   = $data['pesan'];

// Masukkan ke Database (Prepared Statement agar aman)
$query = "INSERT INTO pesan_kontak (nama, email, telepon, pesan) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($query);
$stmt->bind_param("ssss", $nama, $email, $telepon, $pesan);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}
?>