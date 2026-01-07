<?php
include '../koneksi.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// --- FUNGSI TAMBAH ---
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'];
    $kategori = $_POST['kategori'];
    
    // Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    
    if($gambar != "") {
        $ekstensi = explode('.', $gambar);
        $ekstensi = strtolower(end($ekstensi));
        $nama_baru = uniqid() . "." . $ekstensi; // Nama file unik agar tidak bentrok
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "uploads/" . $nama_baru);
    } else {
        $nama_baru = "";
    }

    $query = "INSERT INTO produk (nama_produk, deskripsi, harga_asli, harga_diskon, kategori, gambar) 
              VALUES ('$nama', '$deskripsi', '$harga', '$diskon', '$kategori', '$nama_baru')";
    
    if(mysqli_query($conn, $query)){
        header("Location: produk_admin.php?status=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// --- FUNGSI UPDATE ---
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $diskon = $_POST['diskon'];
    $kategori = $_POST['kategori'];

    // Cek apakah user upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $ekstensi = explode('.', $gambar);
        $ekstensi = strtolower(end($ekstensi));
        $nama_baru = uniqid() . "." . $ekstensi;

        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $nama_baru);
        
        $query = "UPDATE produk SET nama_produk='$nama', deskripsi='$deskripsi', harga_asli='$harga', harga_diskon='$diskon', kategori='$kategori', gambar='$nama_baru' WHERE id='$id'";
    } else {
        // Jika tidak ganti gambar, jangan update kolom gambar
        $query = "UPDATE produk SET nama_produk='$nama', deskripsi='$deskripsi', harga_asli='$harga', harga_diskon='$diskon', kategori='$kategori' WHERE id='$id'";
    }

    mysqli_query($conn, $query);
    header("Location: produk_admin.php?status=updated");
}

// --- FUNGSI HAPUS ---
if ($action == 'hapus') {
    $id = $_GET['id'];
    
    // Hapus file gambar dari folder dulu
    $q = mysqli_query($conn, "SELECT gambar FROM produk WHERE id='$id'");
    $row = mysqli_fetch_assoc($q);
    if($row['gambar'] != ""){
        unlink("uploads/" . $row['gambar']);
    }

    mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
    header("Location: produk_admin.php?status=deleted");
}

// --- 4. TOGGLE SLIDER (ON/OFF) ---
if ($action == 'toggle_slider') {
    $id = $_GET['id'];
    $current_status = $_GET['status']; // 1 jika aktif, 0 jika tidak
    
    // Jika mau mengaktifkan (status sekarang 0), cek dulu slotnya
    if ($current_status == 0) {
        $cek = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE in_slider=1");
        $total = mysqli_fetch_assoc($cek)['total'];
        
        if ($total >= 5) {
            // Jika sudah 5, tolak
            echo "<script>alert('Maksimal 5 produk di slider! Matikan salah satu dulu.'); window.location='produk_admin.php';</script>";
            exit();
        }
        $new_status = 1;
    } else {
        // Jika mau mematikan
        $new_status = 0;
    }

    $query = "UPDATE produk SET in_slider='$new_status' WHERE id='$id'";
    mysqli_query($conn, $query);
    header("Location: produk_admin.php");
}
?>
