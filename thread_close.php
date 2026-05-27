<?php
session_start();
require_once("thread.php");

if (!isset($_SESSION['username'])) {
    exit("Login dulu");
}

if (!isset($_POST['idthread']) || !isset($_POST['idgrup'])) {
    exit("Akses tidak valid");
}

$idthread = intval($_POST['idthread']);
$idgrup   = intval($_POST['idgrup']);

$th = new thread();

$currentStatus = $th->getStatusThread($idthread);

if (strtolower($currentStatus) == "open") {
    $th->closeThread($idthread, $_SESSION['username']);
} else {
    $th->openThread($idthread, $_SESSION['username']);
}

if ($_SESSION['role'] == "dosen") {
    header("Location: detailgrup.php?idgrup=" . $idgrup);
} else {
    header("Location: detailgrupMahasiswa.php?id=" . $idgrup);
}

exit;
