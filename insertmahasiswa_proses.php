<?php
    require_once("mahasiswa.php");

    $nrp        = $_POST['nrp'];
    $nama       = $_POST['nama'];
    $gender     = $_POST['gender'];
    $tgl_lahir  = $_POST['tanggal_lahir'];
    $angkatan   = $_POST['angkatan'];
    $pass       = $_POST['password'];
    $repass = $_POST['repassword'];

    $foto = $_FILES['foto'];

    if($pass !== $repass){
    echo "<p style='color:red'>Password dan RePassword tidak sama.</p>";
    echo '<a href="insertmahasiswa.php">Kembali ke Form</a>';
    exit();
}
    $ext  = pathinfo($foto['name'], PATHINFO_EXTENSION);

    $objMhs = new mahasiswa();
    $stmt = $objMhs->insertMahasiswa($nrp, $nama, $gender, $tgl_lahir, $angkatan, $ext);

    if ($stmt) {
        echo "Insert Mahasiswa sukses.<br>";

        // simpan file foto ke folder
        $dst = "foto_mahasiswa/$nrp.$ext";
        move_uploaded_file($foto['tmp_name'], $dst);
        echo "Foto tersimpan di $dst<br>";

        $stmt2 = $objMhs->insertAkunMahasiswa($nama, $pass, $nrp);
        if ($stmt2) {
            echo "Akun mahasiswa berhasil dibuat.<br>";
        } else {
            echo "Gagal membuat akun mahasiswa.<br>";
        }
    } else {
        echo "Insert Mahasiswa gagal.<br>";
    }
?>
