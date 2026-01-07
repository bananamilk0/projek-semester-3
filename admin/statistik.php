<?php 
session_start();
include '../koneksi.php'; 

// --- 1. LOGIKA DATABASE (FOKUS 3 KATEGORI) ---

// Hitung Produk BIASA
$q1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE kategori='biasa'");
$biasa = mysqli_fetch_assoc($q1)['total'];

// Hitung Produk PROMO
$q2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE kategori='promo'");
$promo = mysqli_fetch_assoc($q2)['total'];

// Hitung Produk BESTSELLER
$q3 = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE kategori='bestseller'");
$best = mysqli_fetch_assoc($q3)['total'];

// Total Keseluruhan (Untuk Persentase)
$total_items = $biasa + $promo + $best;

// Hitung Persentase (Cegah error bagi 0)
if ($total_items > 0) {
    $p_biasa = round(($biasa / $total_items) * 100);
    $p_promo = round(($promo / $total_items) * 100);
    $p_best  = round(($best / $total_items) * 100);
} else {
    $p_biasa = 0; $p_promo = 0; $p_best = 0;
}

// Logic untuk Pie Chart CSS (Conic Gradient)
// Urutan: Biasa (Biru) -> Promo (Merah) -> Bestseller (Kuning)
$deg_biasa = $p_biasa;
$deg_promo = $p_biasa + $p_promo;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Statistik Produk - Syafiq Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="statistik.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* CSS Dinamis untuk Pie Chart sesuai data Database */
        .pie-chart {
            background: conic-gradient(
                #2952e3 0% <?php echo $deg_biasa; ?>%, 
                #f64e60 <?php echo $deg_biasa; ?>% <?php echo $deg_promo; ?>%, 
                #ffa800 <?php echo $deg_promo; ?>% 100%
            );
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="logo-admin">Syafiq Admin</div>
        <div class="menu">
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a></li>
                <li><a href="data_admin.php" class="active"><i class="fas fa-users-cog"></i> Data Admin</a></li>
                <li><a href="produk_admin.php"><i class="fas fa-box"></i> Produk</a></li>
                <li><a href="statistik.php" class="active"><i class="fas fa-chart-line"></i> Statistik</a></li>
                <li><a href="pesan_admin.php"><i class="fas fa-envelope"></i> Pesan Masuk</a></li>
                <li><a href="album_admin.php"><i class="fas fa-images"></i> Album</a></li>
                <li><a href="../produk.php" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a></li>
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
                <h1>Statistik Produk</h1>
                <span>Distribusi kategori produk di toko Anda</span>
            </div>
        </header>

        <div class="stats-dashboard">

            <div class="top-cards">
                
                <div class="mini-card card-biasa">
                    <div class="mini-info">
                        <h3 class="counter" data-target="<?php echo $biasa; ?>">0</h3>
                        <p>Produk Biasa</p>
                    </div>
                    <div class="progress-circle"><?php echo $p_biasa; ?>%</div>
                    <i class="fas fa-box-open bg-icon"></i>
                </div>

                <div class="mini-card card-promo">
                    <div class="mini-info">
                        <h3 class="counter" data-target="<?php echo $promo; ?>">0</h3>
                        <p>Sedang Promo</p>
                    </div>
                    <div class="progress-circle"><?php echo $p_promo; ?>%</div>
                    <i class="fas fa-tags bg-icon"></i>
                </div>

                <div class="mini-card card-best">
                    <div class="mini-info">
                        <h3 class="counter" data-target="<?php echo $best; ?>">0</h3>
                        <p>Bestseller</p>
                    </div>
                    <div class="progress-circle"><?php echo $p_best; ?>%</div>
                    <i class="fas fa-crown bg-icon"></i>
                </div>

            </div>

            <div class="chart-card" style="grid-column: 1 / 2;">
                <div class="chart-header">
                    <h3>Tren Input Produk</h3>
                    <button class="period-btn">Mingguan <i class="fas fa-chevron-down"></i></button>
                </div>
                <div class="svg-chart-container">
                    <svg viewBox="0 0 500 150" width="100%" height="100%" preserveAspectRatio="none">
                        <defs>
                            <linearGradient id="blueGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                                <stop offset="0%" style="stop-color:rgba(41, 82, 227, 0.4);stop-opacity:1" />
                                <stop offset="100%" style="stop-color:rgba(41, 82, 227, 0);stop-opacity:0" />
                            </linearGradient>
                        </defs>

                        <line x1="0" y1="30" x2="500" y2="30" class="svg-grid" />
                        <line x1="0" y1="70" x2="500" y2="70" class="svg-grid" />
                        <line x1="0" y1="110" x2="500" y2="110" class="svg-grid" />

                        <path d="M0,100 C120,100 180,20 250,50 S380,130 500,40 V150 H0 Z" fill="url(#blueGradient)" />
                        <path d="M0,100 C120,100 180,20 250,50 S380,130 500,40" fill="none" stroke="#2952e3" stroke-width="4" stroke-linecap="round" />
                        
                        <circle cx="250" cy="50" r="6" fill="#fff" stroke="#2952e3" stroke-width="3" />
                        <circle cx="500" cy="40" r="6" fill="#fff" stroke="#2952e3" stroke-width="3" />
                    </svg>
                </div>
            </div>

            <div class="chart-card" style="grid-column: 2 / 3;">
                <div class="chart-header"><h3>Proporsi Produk</h3></div>
                <div class="pie-wrapper">
                    <div class="pie-chart"></div>
                    <div class="pie-inner">
                        <h2 class="counter" data-target="<?php echo $total_items; ?>">0</h2>
                        <span>Total Items</span>
                    </div>
                </div>
                <div class="pie-legend">
                    <div class="legend-item"><div class="dot dot-biasa"></div> Biasa</div>
                    <div class="legend-item"><div class="dot dot-promo"></div> Promo</div>
                    <div class="legend-item"><div class="dot dot-best"></div> Best</div>
                </div>
            </div>

        </div> 
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Animasi Hitung Angka Naik
            const counters = document.querySelectorAll('.counter');
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                if(target === 0) { counter.innerText = 0; return; }
                
                const speed = 30; // Kecepatan animasi
                const updateCount = () => {
                    const count = +counter.innerText;
                    const inc = Math.ceil(target / speed);
                    if (count < target) {
                        counter.innerText = (count + inc > target) ? target : count + inc;
                        setTimeout(updateCount, 20);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
            });
        });
    </script>

</body>
</html>