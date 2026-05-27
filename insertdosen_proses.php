<?php
    require_once("dosen.php");

    $npk  = $_POST['npk'];
    $nama = $_POST['nama'];
    $pass = $_POST['password'];
    $repass = $_POST['repassword'];
    $foto = $_FILES['foto'];

    if($pass !== $repass){
    echo "<p style='color:red'>Password dan RePassword tidak sama.</p>";
    echo '<a href="insertdosen.php">Kembali ke Form</a>';
    exit();
}
    $ext = pathinfo($foto['name'], PATHINFO_EXTENSION);

    $objDosen = new dosen();
    $stmt = $objDosen->insertDosen($npk, $nama, $ext);

    if ($stmt) {
        echo "Insert Dosen Berhasil!<br>";
        

        // buat simpan file foto
        $dst = "foto_dosen/" . $nama . "_" . $npk . "." . $ext;
        move_uploaded_file($foto['tmp_name'], $dst);
        echo "Foto tersimpan di $dst<br>";

        $stmt2 = $objDosen->insertAkunDosen($nama, $pass, $npk);
        if ($stmt2) {
            echo "Akun dosen berhasil dibuat.<br>";
        } else {
            echo "Gagal membuat akun dosen.<br>";
        }
    } else {
        echo "Insert gagal.<br>";
    }
?>
