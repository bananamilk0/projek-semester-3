<?php 
session_start();
include '../koneksi.php'; 

// --- PROSES TAMBAH FOTO ---
if(isset($_POST['upload'])) {
    $judul = $_POST['judul'];
    $kategori = $_POST['kategori'];
    
    // Upload Gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $nama_baru = uniqid() . "." . pathinfo($gambar, PATHINFO_EXTENSION);
    
    if(move_uploaded_file($tmp, "uploads/" . $nama_baru)) {
        mysqli_query($conn, "INSERT INTO album_galeri (judul, kategori, gambar) VALUES ('$judul', '$kategori', '$nama_baru')");
        header("Location: album_admin.php?status=success");
    }
}

// --- PROSES HAPUS FOTO ---
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $q = mysqli_query($conn, "SELECT gambar FROM album_galeri WHERE id='$id'");
    $img = mysqli_fetch_assoc($q)['gambar'];
    unlink("uploads/" . $img); // Hapus file fisik
    
    mysqli_query($conn, "DELETE FROM album_galeri WHERE id='$id'");
    header("Location: album_admin.php?status=deleted");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Album - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="sidebar">
        <div class="logo-admin">Admin</div>
        <div class="menu">
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
            
                <?php if(isset($_SESSION['admin_email']) && $_SESSION['admin_email'] == 'syafiq@gmail.com'): ?>
                <li><a href="data_admin.php"><i class="fas fa-users-cog"></i> Data Admin</a></li>
                <?php endif; ?>

                <li><a href="produk_admin.php"><i class="fas fa-box"></i> Produk</a></li>
                <!-- <li><a href="statistik.php"><i class="fas fa-chart-line"></i> Statistik</a></li> -->
                <li><a href="pesan_admin.php"><i class="fas fa-envelope"></i> Pesan Masuk</a></li>
                <li><a href="album_admin.php" class="active"><i class="fas fa-images"></i>Album</a></li>
                <li><a href="../index.php" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a></li>
                <li>
                    <a href="logout.php" class="logout-link" onclick="return confirm('Yakin ingin keluar dari Admin?')">
                        <i class="fas fa-sign-out-alt"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <header>
            <div>
                <h1>Kelola Album Galeri</h1>
                <span>Upload foto kegiatan atau dokumentasi produk</span>
            </div>
            <div class="header-actions">
                <button class="btn-add" onclick="document.getElementById('albumModal').style.display='block'">
                    + Upload Foto
                </button>
            </div>
        </header>

        <div class="gallery-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
            <?php
            $q = mysqli_query($conn, "SELECT * FROM album_galeri ORDER BY id DESC");
            while($row = mysqli_fetch_assoc($q)){
            ?>
            <div class="gallery-card" style="background: white; padding: 10px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <img src="uploads/<?php echo $row['gambar']; ?>" style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px;">
                <div style="margin-top: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h4 style="margin: 0; font-size: 0.9rem;"><?php echo $row['judul']; ?></h4>
                        <span style="font-size: 0.8rem; color: #888; background: #eee; padding: 2px 6px; border-radius: 4px;">
                            <?php echo $row['kategori']; ?>
                        </span>
                    </div>
                    <a href="album_admin.php?hapus=<?php echo $row['id']; ?>" onclick="return confirm('Hapus foto ini?')" style="color: #ff4d4d;">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <div id="albumModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('albumModal').style.display='none'">&times;</span>
            <h2>Upload Foto Baru</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Foto</label>
                    <input type="text" name="judul" required placeholder="Contoh: Gojo Satoru">
                </div>
                <div class="form-group">
                    <label>Kategori (Filter)</label>
                    <select name="kategori" required>
                        <option value="album">album</option>
                        <option value="gojo">Gojo</option>
                        <option value="tengen">Tengen</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>File Gambar</label>
                    <input type="file" name="gambar" required>
                </div>
                <button type="submit" name="upload" class="btn-save">Upload Sekarang</button>
            </form>
        </div>
    </div>

</body>
</html>