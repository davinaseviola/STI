<?php
session_start();
require_once("thread.php");

if (!isset($_SESSION['username'])) exit;

$idgrup   = intval($_POST['idgrup']);
$username = $_SESSION['username'];

$th = new thread();
$th->createThread($idgrup, $username);

if ($_SESSION['role'] == "dosen") {
    header("Location: detailgrup.php?idgrup=" . $idgrup);
} else {
    header("Location: detailgrupMahasiswa.php?id=" . $idgrup);
}

exit;
