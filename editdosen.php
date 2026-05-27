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
    <title>Edit Dosen</title>
    <style>
        body {font-family: Arial, sans-serif;}

        h2 {margin-bottom: 15px;}

        .form-group {margin-bottom: 10px;}

        label {display: inline-block;width: 120px;}

        input[type="text"], input[type="file"] {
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
            // Ambil teks dari input file langsung
            var fileName = $(this).val();
            $("#nama_file_baru").text("Foto baru dipilih: " + fileName);
        });

        $("#formEditDosen").submit(function(e){
            e.preventDefault();

            var formData = new FormData($("#formEditDosen")[0]);

            $.ajax({
                url: "editdosen_proses.php",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(res){
                    alert(res);
                    window.location.href = "home.php?tipe=dosen";
                }
            });
        });
    });
    </script>
</head>
<body>
<?php
    require_once("dosen.php");

    $npk = $_GET['npk'];
    $objDosen = new dosen();
    $row = $objDosen->selectDosenByNpk($npk);

    if ($row) {
        $nama  = $row['nama'];
        $foto_ext = $row['foto_extension'];
        $nama_file_lama = $nama . "_" . $npk . "." . $foto_ext;
        $foto_path = "foto_dosen/" . $nama_file_lama;
    } else {
        die("Data dosen tidak ditemukan.");
    }
?>
<h2>Edit Data Dosen</h2>
<form id="formEditDosen" enctype="multipart/form-data">
    <div class="form-group">
        <label for="npk">NPK </label>
        <input type="text" name="npk" id="npk" value="<?=$npk?>" readonly>
    </div>

    <div class="form-group">
        <label for="nama">Nama </label>
        <input type="text" name="nama" id="nama" value="<?=$nama?>">
    </div>

    <div class="form-group">
        <label for="foto">Foto Baru </label>
        <input type="file" name="foto" id="foto" accept="image/*"><br>
        <img id="preview" src="<?=$foto_path?>" alt="Preview Foto">
        <div id="nama_file_lama">File lama: <?=$nama_file_lama?></div>
        <div id="nama_file_baru"></div> 
    </div>

    <input type="hidden" name="old_ext" value="<?=$foto_ext?>">
    <button type="submit">Edit Dosen</button>
</form>
<br>
<a href="home.php?tipe=dosen">Back to Home</a>
</body>
</html>