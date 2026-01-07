<?php
include '../koneksi.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';

// 1. TAMBAH ADMIN
if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // Cek apakah email sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: data_admin.php?status=error_email");
        exit();
    }

    $query = "INSERT INTO admin (nama_lengkap, email, password) VALUES ('$nama', '$email', '$pass')";
    if (mysqli_query($conn, $query)) {
        header("Location: data_admin.php?status=success");
    }
}

// 2. UPDATE ADMIN
if (isset($_POST['update'])) {
    $id    = $_POST['id'];
    $nama  = $_POST['nama'];
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // Jika password diisi, update password juga. Jika kosong, biarkan password lama.
    if (!empty($pass)) {
        $query = "UPDATE admin SET nama_lengkap='$nama', email='$email', password='$pass' WHERE id='$id'";
    } else {
        $query = "UPDATE admin SET nama_lengkap='$nama', email='$email' WHERE id='$id'";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: data_admin.php?status=updated");
    }
}

// 3. HAPUS ADMIN
if ($action == 'hapus') {
    $id = $_GET['id'];
    // Mencegah menghapus diri sendiri (Opsional tapi disarankan)
    session_start();
    if ($id == $_SESSION['admin_id']) {
        echo "<script>alert('Anda tidak bisa menghapus akun yang sedang digunakan!'); window.location='data_admin.php';</script>";
        exit();
    }

    mysqli_query($conn, "DELETE FROM admin WHERE id='$id'");
    header("Location: data_admin.php?status=deleted");
}
?>