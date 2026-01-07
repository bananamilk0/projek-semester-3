<?php session_start();
include '../koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - Syafiq Admin</title>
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

                <li><a href="produk_admin.php" class="active"><i class="fas fa-box"></i> Produk</a></li>
                <!-- <li><a href="statistik.php"><i class="fas fa-chart-line"></i> Statistik</a></li> -->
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
                <h1>Manajemen Produk</h1>
                <span>Kelola semua produk promo dan bestseller di sini</span>
            </div>
            <div class="header-actions">
                <button class="btn-add" onclick="openModal('addModal')">
                    <i class="fas fa-plus"></i> Tambah Produk
                </button>
            </div>
        </header>

        <?php
        // Hitung berapa produk yang sedang aktif di slider
        $q_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk WHERE in_slider = 1");
        $slider_active = mysqli_fetch_assoc($q_count)['total'];
        $max_slider = 5;
        ?>

        <div style="background: #e3f2fd; padding: 15px; border-radius: 10px; margin-bottom: 20px; border-left: 5px solid #2196F3; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h4 style="margin: 0; color: #0d47a1;">Slot Slider Utama</h4>
                <span style="font-size: 0.9rem; color: #555;">Pilih maksimal 5 produk unggulan untuk ditampilkan di halaman depan.</span>
            </div>
            <div style="font-weight: bold; font-size: 1.2rem; color: #2196F3;">
                <?php echo $slider_active; ?> / <?php echo $max_slider; ?> Terpakai
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th style="text-align: center;">Tampil di Slider</th> <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    // Query mengambil data produk
                    $result = mysqli_query($conn, "SELECT * FROM produk ORDER BY in_slider DESC, id DESC");
                    
                    while ($row = mysqli_fetch_assoc($result)) {
                        $tanggal = date('d M Y', strtotime($row['created_at']));
                        
                        // Logika Tombol Slider
                        $inSlider = $row['in_slider'];
                        $sliderClass = $inSlider ? 'btn-slider-active' : 'btn-slider-inactive';
                        $sliderIcon  = $inSlider ? 'fa-check-circle' : 'fa-plus-circle';
                        $sliderTitle = $inSlider ? 'Hapus dari Slider' : 'Tampilkan di Slider';
                        
                        // Highlight baris slider
                        $rowStyle = $inSlider ? "style='background-color: #f0f7ff;'" : "";
                    ?>
                    <tr <?php echo $rowStyle; ?>>
                        <td>
                            <img src="uploads/<?php echo $row['gambar']; ?>" class="img-thumb" onerror="this.src='https://via.placeholder.com/50'">
                        </td>
                        <td style="font-weight: 500;">
                            <?php echo $row['nama_produk']; ?>
                            <?php if($inSlider) echo "<span style='font-size:0.7rem; background:#2196F3; color:white; padding:2px 6px; border-radius:4px; margin-left:5px;'>Slider</span>"; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo $row['kategori']; ?>">
                                <?php echo ucfirst($row['kategori']); ?>
                            </span>
                        </td>
                        <td style="font-weight: 600;">Rp <?php echo number_format($row['harga_asli']); ?></td>
                        <td style="color: #999; font-size: 0.85rem;"><?php echo $tanggal; ?></td>
                        
                        <td style="white-space: nowrap; width: 1%;">
                            <div style="display: flex; gap: 8px; align-items: center; justify-content: center;">
                                
                                <a href="proses_produk.php?action=toggle_slider&id=<?php echo $row['id']; ?>&status=<?php echo $inSlider; ?>" 
                                   class="action-btn slider-btn <?php echo $sliderClass; ?>" 
                                   title="<?php echo $sliderTitle; ?>">
                                    <i class="fas <?php echo $sliderIcon; ?>"></i>
                                </a>

                                <button class="action-btn" onclick='editProduct(<?php echo json_encode($row); ?>)' title="Edit">
                                    <i class="fas fa-pen"></i>
                                </button>
                                
                                <a href="proses_produk.php?action=hapus&id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus produk ini?')" title="Hapus">
                                    <button class="action-btn delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </a>

                            </div>
                        </td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>
        </div>

    </div>

    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle" style="margin-bottom: 20px;">Tambah Produk Baru</h2>
            
            <form action="proses_produk.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="prodId">
                
                <div class="form-group">
                    <label>Nama Produk</label>
                    <input type="text" name="nama" id="prodNama" required placeholder="Contoh: Madu Herbal">
                </div>
                
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="kategori" id="prodKategori">
                        <option value="biasa">Produk Biasa</option>
                        <option value="promo">Produk Promo</option>
                        <option value="bestseller">Produk Bestseller</option>
                    </select>
                </div>

                <div style="display: flex; gap: 15px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Harga Asli (Rp)</label>
                        <input type="number" name="harga" id="prodHarga" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Harga Diskon</label>
                        <input type="number" name="diskon" id="prodDiskon" value="0">
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" id="prodDeskripsi" rows="3"></textarea>
                </div>

                <div class="form-group">
                    <label>Upload Gambar</label>
                    <input type="file" name="gambar" id="prodGambar">
                </div>

                <button type="submit" name="simpan" id="btnSimpan" class="btn-save">Simpan Produk</button>
                <button type="submit" name="update" id="btnUpdate" class="btn-save" style="display:none; background: #ffa800;">Update Perubahan</button>
            </form>
        </div>
    </div>

    <script src="admin_script.js"></script>
</body>
</html>