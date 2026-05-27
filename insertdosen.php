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
    <title>Insert Dosen</title>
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
            width: 100px;
        }

        input[type="text"],
        input[type="file"] {
            padding: 4px;
            width: 200px;
        }
        #btnInsert {
            margin-top: 10px;
            padding: 5px 10px;
        }

        /* kotak hasil dari server */
        #hasil {
            margin-top: 20px;
            padding: 10px;
            border: 1px solid #666;
            background: #f0f0f0;
        }
    </style>
</head>
<body>
<h2>Insert Data Dosen</h2>

<form id="formInsert" enctype="multipart/form-data">
    <div class="form-group">
        <label for="npk">NPK :</label>
        <input type="text" name="npk" id="npk" required>
    </div>

    <div class="form-group">
        <label for="nama">Nama :</label>
        <input type="text" name="nama" id="nama" required>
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

   <button type="submit" id="btnInsert">Insert Dosen</button>
</form>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script type="text/javascript">
    $("#formInsert").submit(function(event){
        event.preventDefault(); // nahan submit biar tidak reload

        var formData = new FormData($("#formInsert")[0]);

        $.ajax({
            url: "insertdosen_proses.php",
            type: "POST",
            data: formData,
            async: false,
            cache: false,
            contentType: false,
            processData: false,
            success: function(data_server){
                alert(data_server); // tampilkan hasil dari backend
                window.location.href = "home.php?tipe=dosen";
            }
        });

    });
</script>
<br>
<a href="home.php?tipe=dosen">Back to Home</a>
</body>
</html>