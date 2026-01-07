<?php 
session_start();
include '../koneksi.php'; 

// --- LOGIKA HAPUS PESAN ---
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $delete = mysqli_query($conn, "DELETE FROM pesan_kontak WHERE id='$id'");
    if ($delete) {
        header("Location: pesan_admin.php?status=deleted");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Syafiq Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        /* CSS Khusus Halaman Pesan */
        .message-card {
            background: #fff;
            border-bottom: 1px solid #f0f0f0;
            padding: 20px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            transition: 0.3s;
        }
        .message-card:hover { background: #f9faff; }
        .message-card:last-child { border-bottom: none; }

        .msg-info { flex: 1; }
        .msg-header { display: flex; align-items: center; gap: 10px; margin-bottom: 5px; }
        .msg-name { font-weight: 700; color: #333; font-size: 1rem; }
        .msg-time { font-size: 0.8rem; color: #999; }
        .msg-email { font-size: 0.85rem; color: #2952e3; font-weight: 500; }
        
        .msg-body { 
            color: #555; font-size: 0.95rem; line-height: 1.5; margin-top: 10px; 
            background: #f8f9fa; padding: 15px; border-radius: 10px; border-left: 4px solid #2952e3;
        }

        .msg-actions {
            display: flex; flex-direction: column; gap: 10px; margin-left: 20px;
        }
        .btn-wa {
            background: #25D366; color: white; border: none; padding: 8px 15px;
            border-radius: 8px; cursor: pointer; text-decoration: none; font-size: 0.85rem;
            display: flex; align-items: center; gap: 5px; transition: 0.3s;
        }
        .btn-wa:hover { background: #1ebc57; }
        
        .btn-del {
            background: #ff4d4d; color: white; border: none; padding: 8px 15px;
            border-radius: 8px; cursor: pointer; text-decoration: none; font-size: 0.85rem;
            display: flex; align-items: center; gap: 5px; transition: 0.3s;
        }
        .btn-del:hover { background: #d63030; }

        /* Badge Notifikasi Kosong */
        .empty-state { text-align: center; padding: 50px; color: #999; }
        .empty-icon { font-size: 4rem; color: #eee; margin-bottom: 20px; }
    </style>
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
                <li><a href="pesan_admin.php" class="active"><i class="fas fa-envelope"></i> Pesan Masuk</a></li>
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
                <h1>Inbox Pesan</h1>
                <span>Pesan dari pelanggan via Website</span>
            </div>
        </header>

        <div class="table-container" style="padding: 0;">
            
            <?php
            // Ambil data pesan dari database (Urutkan terbaru)
            $query = mysqli_query($conn, "SELECT * FROM pesan_kontak ORDER BY id DESC");
            
            // Cek jika kosong
            if (mysqli_num_rows($query) == 0) {
                echo '
                <div class="empty-state">
                    <i class="fas fa-inbox empty-icon"></i>
                    <h3>Belum ada pesan masuk.</h3>
                    <p>Pesan dari formulir kontak akan muncul di sini.</p>
                </div>';
            }

            while ($row = mysqli_fetch_assoc($query)) {
                // Format Tanggal (Contoh: 12 Jan 2025 - 14:30)
                $tanggal = date('d M Y - H:i', strtotime($row['tanggal']));
                
                // Format Nomor WA (Ubah 08... jadi 628...) untuk link WA
                $no_hp = $row['telepon'];
                if(substr($no_hp, 0, 1) == '0'){
                    $no_wa = '62' . substr($no_hp, 1);
                } else {
                    $no_wa = $no_hp;
                }
            ?>

            <div class="message-card">
                <div class="msg-info">
                    <div class="msg-header">
                        <span class="msg-name"><?php echo $row['nama']; ?></span>
                        <span class="msg-email">&lt;<?php echo $row['email']; ?>&gt;</span>
                        <span class="msg-time"><i class="far fa-clock"></i> <?php echo $tanggal; ?></span>
                    </div>
                    
                    <div style="font-size: 0.9rem; color: #666; margin-bottom: 5px;">
                        <i class="fas fa-phone-alt" style="margin-right: 5px;"></i> <?php echo $row['telepon']; ?>
                    </div>

                    <div class="msg-body">
                        <?php echo nl2br($row['pesan']); ?>
                    </div>
                </div>

                <div class="msg-actions">
                    <a href="https://wa.me/<?php echo $no_wa; ?>?text=Halo%20<?php echo $row['nama']; ?>,%20terima%20kasih%20sudah%20menghubungi%20kami..." 
                       target="_blank" class="btn-wa">
                        <i class="fab fa-whatsapp"></i> Balas WA
                    </a>
                    
                    <a href="pesan_admin.php?hapus=<?php echo $row['id']; ?>" 
                       onclick="return confirm('Yakin ingin menghapus pesan ini?')" 
                       class="btn-del">
                        <i class="fas fa-trash-alt"></i> Hapus
                    </a>
                </div>
            </div>

            <?php } ?>

        </div>
    </div>

</body>
</html>