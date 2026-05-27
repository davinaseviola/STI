<?php
session_start();
require_once("grup.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != "mahasiswa") {
    header("Location: index.php");
    exit();
}

header("Location: dashboardMahasiswa.php");
exit;
?>
