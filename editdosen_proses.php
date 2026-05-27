<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Dosen Proses</title>
</head>
<body>
<?php
    require_once("dosen.php");

    $objDosen = new dosen();

    $npk      = $_POST['npk'];
    $nama     = $_POST['nama'];
    $old_ext  = $_POST['old_ext'];

    $foto     = $_FILES['foto'];
    $ext      = pathinfo($foto['name'], PATHINFO_EXTENSION);

    // buat upload foto baru
    if (!empty($foto['name'])) {
        $stmt = $objDosen->updateDosen($npk, $nama, $ext); 

    } else {
        $stmt = $objDosen->updateNamaDosen($npk, $nama); 
    }

    if ($stmt) {
        echo "Edit Dosen sukses.<br>";

        // upload foto baru semisal ada
        if (!empty($foto['name'])) {
            $dst = "foto_dosen/" . $nama . "_" . $npk . "." . $ext;
            move_uploaded_file($foto['tmp_name'], $dst);

            echo "Foto baru tersimpan di $dst<br>";
        }

    } else {
        echo "Edit Dosen gagal.<br>";
    }
?>
</body>
</html>


