<?php
session_start();

// 1. Hapus semua variabel session
$_SESSION = [];

// 2. Hapus session dari memori server
session_unset();

// 3. Hancurkan session sepenuhnya
session_destroy();

// 4. Redirect (lempar) kembali ke halaman Login
header("Location: login.php");
exit();
?>