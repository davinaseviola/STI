<?php
session_start();

// Buat cek login
if (!isset($_SESSION['username'])) {
    $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header("Location: index.php?urlbalik=" . urlencode($url));
    exit();
}

// Timeout session (2 menit untuk testing)
$timeout = 120; 
if (isset($_SESSION['last_login']) && (time() - $_SESSION['last_login']) > $timeout) {
    session_unset();
    session_destroy();
    echo "<p style='color:red'>Sesi Anda telah berakhir (lebih dari 2 menit). Silakan login kembali.</p>";
    echo "<a href='index.php'>Kembali ke Login</a>";
    exit();
}

// Update last activity
$_SESSION['last_login'] = time();
?>
