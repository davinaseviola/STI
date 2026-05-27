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
    <title>Delete Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h2 {
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: inline-block;
            width: 120px;
        }

        input[type="text"] {
            padding: 5px;
            width: 200px;
            border: 1px solid #999;
            border-radius: 4px;
            background-color: #f9f9f9;
        }

        input[readonly] {
            background-color: #eee;
            color: #555;
        }

        input[type="submit"] {
            padding: 8px 16px;
            background-color: crimson;
            border: none;
            border-radius: 4px;
            color: white;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>
<?php
require_once("mahasiswa.php");

$nrp = $_GET['nrp'];

$objMhs = new mahasiswa();

$row = $objMhs->selectMahasiswaByNrp($nrp);

if ($row) {
    $nama = $row['nama'];
    $ext = $row['foto_extention'];
} else {
    die("Data mahasiswa tidak ditemukan.");
}

?>
<h2>Delete Mahasiswa</h2>
<form id="formDelMhs">
    <div class="form-group">
        <label>NRP :</label>
        <input type="text" value="<?=$nrp?>" readonly>
    </div>
    <div class="form-group">
        <label>Nama :</label>
        <input type="text" value="<?=$nama?>" readonly>
    </div>
    <input type="hidden" name="nrp" value="<?=$nrp?>">
    <input type="hidden" name="foto_ext" value="<?=$ext?>">
    <input type="submit" value="Delete Mahasiswa">
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$("#formDelMhs").submit(function(e){
    e.preventDefault();

    var formData = new FormData($("#formDelMhs")[0]);

    $.ajax({
        url: "delmahasiswa_proses.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(res){
            alert(res);
            window.location.href = "home.php?tipe=mahasiswa";
        }
    });
});
</script>
<br>
<a href="home.php?tipe=mahasiswa">Back to Home</a>
</body>
</html>