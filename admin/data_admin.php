<?php 
session_start();
include '../koneksi.php'; 

// 1. CEK LOGIN & AKSES
if(!isset($_SESSION['admin_status'])){
    header("Location: login.php");
    exit();
}

$email_owner = 'syafiq@gmail.com'; 
if($_SESSION['admin_email'] != $email_owner){
    echo "<script>alert('Akses Ditolak! Halaman ini hanya untuk Owner.'); window.location='dashboard.php';</script>";
    exit();
}

// Ambil data admin yang sedang login untuk mengisi variabel $profil_saya
$email_saya = $_SESSION['admin_email'];
$query_profil = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email_saya'");
$profil_saya = mysqli_fetch_assoc($query_profil);
// ---------------------------------
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Super Admin - Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="data_admin.css">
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
                <li><a href="album_admin.php"><i class="fas fa-images"></i>Album</a></li>               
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
                <h1>Super Admin Area</h1>
                <span>Kelola tim dan pantau aktivitas login</span>
            </div>
        </header>

        <div class="profile-card">
            <div class="profile-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="profile-info">
                <h2>Halo, <?php echo $profil_saya['nama_lengkap']; ?>!</h2>
                <p><i class="fas fa-envelope"></i> <?php echo $profil_saya['email']; ?></p>
                <p style="font-size: 0.8rem; margin-top: 5px; opacity: 0.7;">Akun Anda sedang aktif.</p>
            </div>
            <button onclick='editAdmin(<?php echo json_encode($profil_saya); ?>)' class="btn-edit-profile">
                <i class="fas fa-pen"></i> Edit Profil Saya
            </button>
        </div>


        <div class="admin-layout">
            
            <div>
                <div class="section-header">
                    <h3>Daftar Admin</h3>
                    <button class="btn-new" onclick="openModal()">
                        <i class="fas fa-plus"></i> Baru
                    </button>
                </div>

                <?php
                $admins = mysqli_query($conn, "SELECT * FROM admin ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($admins)){
                    $is_me = ($row['email'] == $_SESSION['admin_email']);
                    $cardClass = $is_me ? 'is-me' : '';
                ?>
                <div class="admin-card <?php echo $cardClass; ?>">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; background: #f0f0f0; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; color: #555;">
                            <?php echo strtoupper(substr($row['nama_lengkap'], 0, 1)); ?>
                        </div>
                        
                        <div class="admin-info">
                            <h4>
                                <?php echo $row['nama_lengkap']; ?>
                                <?php if($is_me) echo "<span class='badge-me'>You</span>"; ?>
                            </h4>
                            <p><?php echo $row['email']; ?></p>
                        </div>
                    </div>

                    <div style="display: flex;">
                        <button class="action-circle" onclick='editAdmin(<?php echo json_encode($row); ?>)' title="Edit">
                            <i class="fas fa-pen" style="font-size: 0.8rem;"></i>
                        </button>
                        
                        <?php if(!$is_me): ?>
                        <a href="proses_admin.php?action=hapus&id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus admin ini?')" title="Hapus">
                            <button class="action-circle del">
                                <i class="fas fa-trash" style="font-size: 0.8rem;"></i>
                            </button>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php } ?>
            </div>

            <div>
                <div class="section-header">
                    <h3>Riwayat Login Terakhir</h3>
                    <span style="font-size: 0.8rem; background: #e1f0ff; color: #2952e3; padding: 4px 8px; border-radius: 5px;">Realtime</span>
                </div>

                <div class="log-container">
                    <?php
                    $logQ = mysqli_query($conn, "
                        SELECT riwayat_login.*, admin.nama_lengkap 
                        FROM riwayat_login 
                        JOIN admin ON riwayat_login.admin_id = admin.id 
                        ORDER BY riwayat_login.id DESC LIMIT 8
                    ");
                    
                    while($log = mysqli_fetch_assoc($logQ)){
                        $waktu = date('d M H:i', strtotime($log['waktu_login']));
                        $iconColor = ($log['nama_lengkap'] == 'Syafiq Owner') ? '#2952e3' : '#999';
                    ?>
                    <div class="log-item">
                        <div class="log-user">
                            <div class="user-avatar" style="color: <?php echo $iconColor; ?>;">
                                <i class="fas fa-user"></i>
                            </div>
                            <span class="log-name"><?php echo $log['nama_lengkap']; ?></span>
                        </div>
                        <span class="log-time"><?php echo $waktu; ?></span>
                    </div>
                    <?php } ?>
                </div>
            </div>

        </div> </div>

    <div id="adminModal" class="modal">
        <div class="modal-content" style="width: 450px;">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle" style="margin-bottom: 20px;">Tambah Admin</h2>
            
            <form action="proses_admin.php" method="POST">
                <input type="hidden" name="id" id="adminId">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" id="adminNama" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" id="adminEmail" required>
                </div>
                <div class="form-group">
                    <label id="lblPass">Password</label>
                    <input type="text" name="password" id="adminPass">
                    <small id="passNote" style="display:none; color:#999; font-size:0.8rem;">* Kosongkan jika tidak ingin mengganti password</small>
                </div>
                <button type="submit" name="simpan" id="btnSimpan" class="btn-save">Simpan Data</button>
                <button type="submit" name="update" id="btnUpdate" class="btn-save" style="display:none; background: #ffa800;">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById("adminModal");
        const title = document.getElementById("modalTitle");
        const btnSimpan = document.getElementById("btnSimpan");
        const btnUpdate = document.getElementById("btnUpdate");
        const passNote = document.getElementById("passNote");

        function openModal() {
            modal.style.display = "block";
            document.querySelector('form').reset();
            title.innerText = "Tambah Admin Baru";
            document.getElementById("lblPass").innerText = "Password";
            document.getElementById("adminPass").required = true; 
            passNote.style.display = "none";
            btnSimpan.style.display = "block";
            btnUpdate.style.display = "none";
        }

        function editAdmin(data) {
            modal.style.display = "block";
            title.innerText = "Edit Data Admin";
            document.getElementById('adminId').value = data.id;
            document.getElementById('adminNama').value = data.nama_lengkap;
            document.getElementById('adminEmail').value = data.email;
            
            document.getElementById("lblPass").innerText = "Password Baru";
            document.getElementById("adminPass").required = false; 
            passNote.style.display = "block";

            btnSimpan.style.display = "none";
            btnUpdate.style.display = "block";
        }

        function closeModal() { modal.style.display = "none"; }
        window.onclick = function(e) { if(e.target == modal) closeModal(); }
    </script>

</body>
</html>