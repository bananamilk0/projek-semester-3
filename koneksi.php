<?php
$host = "localhost";
$user = "root";       // Username default XAMPP
$pass = "";           // Password default XAMPP (kosong)
$db   = "herbal"; // GANTI DENGAN NAMA DATABASE KAMU

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>