<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Delete Mahasiswa Proses</title>
</head>
<body>
<?php
require_once("mahasiswa.php");

$objMhs = new mahasiswa();

$nrp = $_POST['nrp'];
$ext = $_POST['foto_ext'];

$stmt = $objMhs->deleteMahasiswa($nrp);

if ($stmt) {
    echo "Delete mahasiswa sukses.<br>";
    
    // hapus foto juga
    if ($ext) {
        $file = "foto_mahasiswa/" . $nrp . "." . $ext;
        if (file_exists($file)) {
            unlink($file);
            echo "Foto di $file berhasil dihapus.<br>";
        }
    }
    $stmt2 = $objMhs->deleteAkunMahasiswa($nrp);
    if ($stmt2) {
        echo "Akun mahasiswa berhasil dihapus.<br>";
    } else {
        echo "Gagal menghapus akun mahasiswa.<br>";
    }

} else {
    echo "Delete mahasiswa gagal.<br>";
}

?>
</body>
</html>