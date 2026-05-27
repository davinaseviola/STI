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
    <title>Edit Mahasiswa</title>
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
        input[type="file"] {
            padding: 4px;
            width: 200px;
        }

        input[readonly] {
            background-color: #f0f0f0;
        }

        input[type="submit"] {
            margin-top: 10px;
            padding: 5px 10px;
        }

        #preview {
            display: block;
            width: 115px;
            height: 150px;
            border: 1px solid #aaa;
            margin-top: 5px;
        }

        #nama_file_lama, #nama_file_baru {
            font-size: 13px;
            color: #555;
            margin-top: 5px;
        }
    </style>

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function(){
        $("#foto").change(function(){
            var fileName = $(this).val();
            $("#nama_file_baru").text("Foto baru dipilih: " + fileName);
        });

        $("#formEditMhs").submit(function(e){
            e.preventDefault();

            var formData = new FormData($("#formEditMhs")[0]);

            $.ajax({
                url: "editmahasiswa_proses.php",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(data_server){
                    alert(data_server);
                    window.location.href = "home.php?tipe=mahasiswa";
                }
            });
        });
    });
    </script>
</head>
<body>
<?php
    require_once("mahasiswa.php");

    $nrp = $_GET['nrp'];
    $objMhs = new mahasiswa();
    $row = $objMhs->selectMahasiswaByNrp($nrp);

    if ($row) {
        $nama  = $row['nama'];
        $gender = $row['gender'];
        $tgl_lahir = $row['tanggal_lahir'];
        $angkatan = $row['angkatan'];
        $foto_ext = $row['foto_extention'];
        $nama_file_lama = $nrp . "." . $foto_ext;
        $foto_path = "foto_mahasiswa/" . $nama_file_lama;
    } else {
        die("Data mahasiswa tidak ditemukan.");
    }
?>
<h2>Edit Data Mahasiswa</h2>
<form id="formEditMhs" enctype="multipart/form-data">
    <div class="form-group">
        <label for="nrp">NRP </label>
        <input type="text" name="nrp" id="nrp" value="<?=$nrp?>" readonly>
    </div>

    <div class="form-group">
        <label for="nama">Nama </label>
        <input type="text" name="nama" id="nama" value="<?=$nama?>">
    </div>

    <div class="form-group">
        <label>Gender :</label>
        <input type="radio" name="gender" value="Pria" <?php if($gender=="Pria") echo "checked"; ?>>Pria
        <input type="radio" name="gender" value="Wanita" <?php if($gender=="Wanita") echo "checked"; ?>>Wanita
    </div>

    <div class="form-group">
        <label for="tanggal_lahir">Tanggal Lahir </label>
        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?=$tgl_lahir?>">
    </div>

    <div class="form-group">
        <label for="angkatan">Angkatan </label>
        <input type="text" name="angkatan" id="angkatan" value="<?=$angkatan?>">
    </div>

    <div class="form-group">
        <label for="foto">Foto Baru </label>
        <input type="file" name="foto" id="foto" accept="image/*"><br>
        <img id="preview" src="<?=$foto_path?>" alt="Preview Foto">
        <div id="nama_file_lama">File lama: <?=$nama_file_lama?></div>
        <div id="nama_file_baru"></div>
    </div>

    <input type="hidden" name="old_ext" value="<?=$foto_ext?>">
    <button type="submit">Edit Mahasiswa</button>
</form>
<br>
<a href="home.php?tipe=mahasiswa">Back to Home</a>
</body>
</html>