<?php
require_once("session.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== "admin") {

    echo "<h3 style='color:red'>Akses ditolak! Halaman ini hanya untuk admin.</h3>";

    if (isset($_SESSION['role'])) {
        if ($_SESSION['role'] === "dosen") {
            echo "<a href='dashboard.php'>Kembali ke Dashboard Dosen</a>";
        } elseif ($_SESSION['role'] === "mahasiswa") {
            echo "<a href='dashboardMahasiswa.php'>Kembali ke Dashboard Mahasiswa</a>";
        }
    } else {
        echo "<a href='index.php'>Kembali ke Login</a>";
    }

    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Insert Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        h2 {
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 10px;
        }

        label {
            display: inline-block;
            width: 120px;
        }

        input[type="text"],
        input[type="date"],
        input[type="password"] {
            padding: 4px;
            width: 200px;
        }

        #btnInsert {
            margin-top: 10px;
            padding: 5px 10px;
        }
    </style>
</head>
 <h2>Insert Data Mahasiswa</h2>

<form id="formInsertMhs" enctype="multipart/form-data">
    <div class="form-group">
        <label for="nrp">NRP :</label>
        <input type="text" name="nrp" id="nrp" required>
    </div>

    <div class="form-group">
        <label for="nama">Nama :</label>
        <input type="text" name="nama" id="nama" required>
    </div>

    <div class="form-group">
        <label>Gender :</label>
        <input type="radio" name="gender" value="Pria" required>Pria
        <input type="radio" name="gender" value="Wanita" required>Wanita
    </div>

    <div class="form-group">
        <label for="tanggal_lahir">Tanggal Lahir :</label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir" required>
    </div>

    <div class="form-group">
        <label for="angkatan">Angkatan :</label>
        <input type="text" name="angkatan" id="angkatan" required>
    </div>

    <div class="form-group">
        <label for="password">Password :</label>
        <input type="password" name="password" id="password" required>
    </div>

    <div class="form-group">
        <label for="repassword">RePassword :</label>
        <input type="password" name="repassword" id="repassword" required>
    </div>

    <div class="form-group">
        <label for="foto">Foto :</label>
        <input type="file" name="foto" id="foto" accept="image/*" required>
    </div>

    <button type="submit" id="btnInsert">Insert Mahasiswa</button>
</form>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$("#formInsertMhs").submit(function(event){
    event.preventDefault();   // cegah reload

    var formData = new FormData($("#formInsertMhs")[0]);

    $.ajax({
        url: "insertmahasiswa_proses.php",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(data_server){
            alert(data_server); // tampilkan pesan dari PHP
            window.location.href = "home.php?tipe=mahasiswa";
        }
    });
});
</script>
<br>
<a href="home.php?tipe=mahasiswa">Back to Home</a>
</body>
</html>