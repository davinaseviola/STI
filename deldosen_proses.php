<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete Dosen Proses</title>
</head>
<body>
<?php
require_once("dosen.php"); 

$objDosen = new dosen(); 

$npk = $_POST['npk'];
$ext = $_POST['foto_ext'];
$nama = $_POST['nama'];

$stmt = $objDosen->deleteDosen($npk); 

if ($stmt) {
    echo "Delete dosen sukses.<br>";

    // hapus foto
    if ($ext) {
        $file = "foto_dosen/" . $nama . "_" . $npk . "." . $ext;
        if (file_exists($file)) {
            unlink($file);
            echo "Foto $file berhasil dihapus.<br>";
        }
    }

    $stmt2 = $objDosen->deleteAkunDosen($npk);
    if ($stmt2) {
        echo "Akun dosen berhasil dihapus.<br>";
    } else {
        echo "Gagal menghapus akun dosen.<br>";
    }
    
} else {
    echo "Delete dosen gagal.<br>";
}
?>
</body>
</html>