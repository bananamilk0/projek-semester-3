<?php
session_start();
include '../koneksi.php';

// Jika sudah login, langsung ke dashboard
if(isset($_SESSION['admin_status']) && $_SESSION['admin_status'] == 'login'){
    header("Location: dashboard.php");
    exit();
}

$error_msg = "";

// --- PROSES LOGIN ---
if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cek Email di Database
    $query = mysqli_query($conn, "SELECT * FROM admin WHERE email = '$email'");

    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query);
        
        // Cek Password
        if($password == $data['password']) {
            // Set Session
            $_SESSION['admin_status'] = 'login';
            $_SESSION['admin_id'] = $data['id'];
            $_SESSION['admin_nama'] = $data['nama_lengkap'];
            $_SESSION['admin_email'] = $data['email']; // TAMBAHAN: Simpan Email

            // --- TAMBAHAN: CATAT RIWAYAT LOGIN ---
            $id_admin = $data['id'];
            $ip = $_SERVER['REMOTE_ADDR']; // Ambil IP Address
            mysqli_query($conn, "INSERT INTO riwayat_login (admin_id, ip_address) VALUES ('$id_admin', '$ip')");
            // -------------------------------------
            
            header("Location: login.php");
            exit();
        } else {
            // Redirect error password
            header("Location: login.php?error=wrongpass");
            exit();
        }
    } else {
        // Redirect error akun tidak ada
        header("Location: login.php?error=notfound");
        exit();
    }
}

// Tangkap Pesan Error dari URL
if(isset($_GET['error'])){
    if($_GET['error'] == 'wrongpass') $error_msg = "Password yang Anda masukkan salah!";
    if($_GET['error'] == 'notfound') $error_msg = "Email tidak terdaftar!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - WIWIN MART</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            background: #eef2f5;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: radial-gradient(#2952e3 0.5px, transparent 0.5px), radial-gradient(#2952e3 0.5px, #eef2f5 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
        }

        .login-card {
            background: white;
            width: 400px;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            text-align: center;
        }

        .logo-icon {
            width: 70px; height: 70px; background: #e1f0ff; color: #2952e3;
            border-radius: 50%; font-size: 2rem; display: flex; 
            align-items: center; justify-content: center; margin: 0 auto 20px auto;
        }
        
        h2 { color: #333; font-weight: 700; margin-bottom: 5px; }
        p { color: #888; font-size: 0.9rem; margin-bottom: 30px; }

        /* Error Box */
        .error-box {
            background: #ffe2e5; color: #f64e60; padding: 12px;
            border-radius: 10px; font-size: 0.9rem; margin-bottom: 20px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            animation: shake 0.3s ease-in-out;
        }
        @keyframes shake { 0% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } 100% { transform: translateX(0); } }

        /* Form */
        .input-group { margin-bottom: 20px; text-align: left; position: relative; }
        .input-group label { display: block; font-size: 0.85rem; font-weight: 600; color: #555; margin-bottom: 8px; }
        
        .input-field {
            width: 100%; padding: 14px 15px 14px 45px; /* Padding kiri besar untuk ikon */
            border: 2px solid #eee; border-radius: 12px;
            font-size: 0.95rem; color: #333; outline: none; transition: 0.3s;
        }
        .input-field:focus { border-color: #2952e3; background: #f9fbff; }

        /* Ikon Input */
        .input-icon {
            position: absolute; left: 15px; top: 42px; /* Sesuaikan posisi vertikal */
            color: #aaa; font-size: 1.1rem;
        }
        .input-field:focus + .input-icon, .input-field:focus ~ .input-icon { color: #2952e3; }

        .btn-login {
            width: 100%; padding: 15px; background: #2952e3; color: white;
            border: none; border-radius: 12px; font-weight: 600; font-size: 1rem;
            cursor: pointer; transition: 0.3s; box-shadow: 0 8px 20px rgba(41, 82, 227, 0.25);
            margin-top: 10px;
        }
        .btn-login:hover { background: #1d3ec2; transform: translateY(-2px); }

        .forgot-pass { margin-top: 20px; font-size: 0.85rem; color: #888; }
        .forgot-pass a { color: #2952e3; text-decoration: none; font-weight: 600; cursor: pointer; }
        .forgot-pass a:hover { text-decoration: underline; }

        /* --- MODAL STYLE --- */
        .modal-overlay {
            display: none;
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5); /* Background Gelap */
            backdrop-filter: blur(5px); /* Efek Blur */
            z-index: 1000;
            justify-content: center; align-items: center;
            animation: fadeIn 0.3s ease;
        }

        .modal-box {
            background: white;
            width: 380px;
            padding: 35px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            position: relative;
            transform: scale(0.8); /* Mulai kecil untuk animasi */
            opacity: 0;
            transition: all 0.3s ease;
        }

        .modal-icon {
            font-size: 3.5rem; 
            color: #ff9900; /* Warna Oranye Gembok */
            margin-bottom: 15px;
        }

        .btn-wa-reset {
            background: #25D366; /* Hijau WA */
            color: white; border: none;
            padding: 10px 20px; border-radius: 8px; cursor: pointer;
            font-weight: 600; text-decoration: none;
            display: flex; align-items: center; gap: 8px;
            font-size: 0.9rem; transition: 0.3s;
        }
        .btn-wa-reset:hover { background: #1ebc57; transform: translateY(-2px); }

        .btn-close {
            background: #eee; color: #333; border: none;
            padding: 10px 20px; border-radius: 8px; cursor: pointer;
            font-weight: 600; font-size: 0.9rem; transition: 0.3s;
        }
        .btn-close:hover { background: #ddd; }
    </style>
</head>
<body>

    <div class="login-card">
        
        <div class="logo-icon"><i class="fas fa-lock"></i></div>
        <h2>Admin Login</h2>
        <p>Silakan masuk untuk mengelola toko.</p>

        <?php if($error_msg != ""): ?>
        <div class="error-box">
            <i class="fas fa-exclamation-triangle"></i> <?php echo $error_msg; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            
            <div class="input-group">
                <label>Alamat Email</label>
                <i class="fas fa-envelope input-icon" style="top: 38px;"></i>
                <input type="email" name="email" class="input-field" placeholder="syafiq@gmail.com" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <i class="fas fa-key input-icon" style="top: 38px;"></i>
                <input type="password" name="password" class="input-field" placeholder="Masukkan password" required>
            </div>

            <button type="submit" name="login" class="btn-login">
                Masuk Dashboard <i class="fas fa-arrow-right" style="margin-left:8px;"></i>
            </button>

        </form>

<div class="forgot-pass">
            <a onclick="openModal()">Lupa Password?</a>
        </div>

    </div> <div id="forgotModal" class="modal-overlay">
        <div class="modal-box">
            
            <div class="modal-icon">
                <i class="fas fa-lock-open"></i>
            </div>
            
            <h3 style="margin-bottom: 10px; color: #333; font-weight: 700;">Lupa Password?</h3>
            <p style="color: #666; font-size: 0.9rem; margin-bottom: 25px; line-height: 1.5;">
                Untuk keamanan, silakan hubungi Developer/IT Support untuk melakukan reset password akun Anda.
            </p>
            
            <div style="display: flex; gap: 10px; justify-content: center;">
                
                <a href="https://wa.me/6285777413707?text=Halo%20Developer,%20saya%20lupa%20password%20admin." 
                   target="_blank" class="btn-wa-reset">
                   <i class="fab fa-whatsapp"></i> Hubungi IT
                </a>
                
                <button class="btn-close" onclick="closeModal()">Tutup</button>
            
            </div>
        </div>
    </div>

    <script>
        // Script Bersihkan URL
        if (window.history.replaceState) {
            const url = new URL(window.location);
            if (url.searchParams.has('error')) {
                url.searchParams.delete('error');
                window.history.replaceState(null, null, url);
            }
        }

        // --- SCRIPT MODAL ---
        const modal = document.getElementById('forgotModal');

        function openModal() {
            modal.style.display = "flex";
            // Efek animasi masuk
            setTimeout(() => {
                document.querySelector('.modal-box').style.transform = "scale(1)";
                document.querySelector('.modal-box').style.opacity = "1";
            }, 10);
        }

        function closeModal() {
            modal.style.display = "none";
        }

        // Tutup jika klik di luar kotak
        window.onclick = function(e) {
            if(e.target == modal) {
                closeModal();
            }
        }
    </script>

</body>
</html>