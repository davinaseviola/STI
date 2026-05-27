<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Mahasiswa Proses</title>
</head>
<body>
<?php
    require_once("mahasiswa.php");

    $objMhs = new mahasiswa();

    $nrp        = $_POST['nrp'];
    $nama       = $_POST['nama'];
    $gender     = $_POST['gender'];
    $tgl_lahir  = $_POST['tanggal_lahir'];
    $angkatan   = $_POST['angkatan'];
    $old_ext    = $_POST['old_ext'];

    $foto = $_FILES['foto'];
    $ext  = pathinfo($foto['name'], PATHINFO_EXTENSION);

    // kalau upload foto baru
    if (!empty($foto['name'])) {
        // update semua data termasuk foto
        $stmt = $objMhs->updateMahasiswa($nrp, $nama, $gender, $tgl_lahir, $angkatan, $ext);
    } else {
        // update tanpa ganti foto
        $stmt = $objMhs->updateMahasiswaTanpaFoto($nrp, $nama, $gender, $tgl_lahir, $angkatan);
    }

    if ($stmt) {
        echo "Edit Mahasiswa sukses.<br>";

        // upload foto baru jika ada
        if (!empty($foto['name'])) {
            $dst = "foto_mahasiswa/" . $nrp . "." . $ext;
            move_uploaded_file($foto['tmp_name'], $dst);

            echo "Foto baru tersimpan di $dst<br>";
        }
    } else {
        echo "Edit Mahasiswa gagal.<br>";
    }
?>
</body>
</html>