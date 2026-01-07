<?php
session_start(); 
include '../koneksi.php'; 

// --- LOGIKA MENGHITUNG DATA (Statistik) ---
// 1. Hitung Total Produk
$q1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk");
$total_produk = mysqli_fetch_assoc($q1)['total'];

// 2. Hitung Produk Promo
$q2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE kategori='promo'");
$promo = mysqli_fetch_assoc($q2)['total'];

// 3. Hitung Produk Bestseller
$q3 = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE kategori='bestseller'");
$bestseller = mysqli_fetch_assoc($q3)['total'];

// --- Hitung Produk Biasa ---
$q_biasa = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE kategori='biasa'");
$biasa = mysqli_fetch_assoc($q_biasa)['total'];
// ------------------------------------------

// 4. Hitung Pesan Masuk (Dari Contact Us)
// Kita gunakan '@' agar tidak error jika tabel pesan_kontak belum dibuat
$q4 = @mysqli_query($conn, "SELECT COUNT(*) as total FROM pesan_kontak");
$pesan = ($q4) ? mysqli_fetch_assoc($q4)['total'] : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Syafiq Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="sidebar">
    <div class="logo-admin"> Admin</div>

    <div class="menu">
        <ul>
            <li><a href="dashboard.php" class="active"><i class="fas fa-th-large"></i> Dashboard</a></li>
            
            <?php if(isset($_SESSION['admin_email']) && $_SESSION['admin_email'] == 'syafiq@gmail.com'): ?>
            <li><a href="data_admin.php"><i class="fas fa-users-cog"></i> Data Admin</a></li>
            <?php endif; ?>

            <li><a href="produk_admin.php"><i class="fas fa-box"></i> Produk</a></li>
            <!-- <li><a href="statistik.php"><i class="fas fa-chart-line"></i> Statistik</a></li> -->
            <li><a href="pesan_admin.php"><i class="fas fa-envelope"></i> Pesan Masuk</a></li>
            <li><a href="album_admin.php"><i class="fas fa-images"></i> Album</a></li> <li><a href="../produk.php" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a></li>                      
            <li>
                <a href="logout.php" class="logout-link" onclick="return confirm('Yakin ingin keluar dari Admin?')">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </a>
            </li>
        </ul>
        </div>

        <!-- <div class="sidebar-footer">
            <a href="logout.php" class="logout-link" onclick="return confirm('Yakin ingin keluar dari Admin?')">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </a>
        </div> -->
    </div>

    <div class="main-content">
        <header>
            <div>
                <h1>Dashboard Overview</h1>
                <span>Ringkasan data toko herbal Anda hari ini.</span>
            </div>
        </header>

        <div class="stats-grid">
            
            <div class="stat-card">
                <div class="stat-info">
                    <p>Total Produk</p>
                    <h3><?php echo $total_produk; ?></h3>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Produk Promo</p>
                    <h3><?php echo $promo; ?></h3>
                </div>
                <div class="stat-icon red">
                    <i class="fas fa-tags"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Bestseller</p>
                    <h3><?php echo $bestseller; ?></h3>
                </div>
                <div class="stat-icon orange">
                    <i class="fas fa-medal"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Produk Biasa</p>
                    <h3><?php echo $biasa; ?></h3>
                </div>
                <div class="stat-icon purple" style="background: #f3e5f5; color: #9c27b0;">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-info">
                    <p>Pesan Masuk</p>
                    <h3><?php echo $pesan; ?></h3>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>

        </div>

        <div class="recent-section">
            <h2 style="margin-bottom: 20px; font-size: 1.2rem; color: #333;">Produk Baru Ditambahkan</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Ambil 5 produk terakhir
                        $recent = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC LIMIT 5");
                        while ($row = mysqli_fetch_assoc($recent)) {
                        ?>
                        <tr>
                            <td>
                                <img src="uploads/<?php echo $row['gambar']; ?>" class="img-thumb" onerror="this.src='https://via.placeholder.com/50'">
                            </td>
                            <td style="font-weight: 500;"><?php echo $row['nama_produk']; ?></td>
                            <td>
                                <span class="badge <?php echo $row['kategori']; ?>">
                                    <?php echo ucfirst($row['kategori']); ?>
                                </span>
                            </td>
                            <td style="font-weight: 600;">Rp <?php echo number_format($row['harga_asli']); ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>