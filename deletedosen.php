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
    <title>Delete Dosen</title>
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
    require_once("dosen.php");

    $npk = $_GET['npk'];

    $objDosen = new dosen();

    $row = $objDosen->selectDosenByNpk($npk);

    if ($row) {
        $nama = $row['nama'];
        $foto_ext = $row['foto_extension'];
    } else {
        die("Data dosen tidak ditemukan.");
    }

?>
<h2>Delete Dosen</h2>
<form id="formDelDosen">
    <div class="form-group">
        <label>NPK :</label>
        <input type="text" value="<?=$npk?>" readonly>
    </div>
    <div class="form-group">
        <label>Nama :</label>
        <input type="text" value="<?=$nama?>" readonly>
    </div>
    <input type="hidden" name="npk" value="<?=$npk?>">
    <input type="hidden" name="nama" value="<?=$nama?>">
    <input type="hidden" name="foto_ext" value="<?=$foto_ext?>">

    <input type="submit" value="Delete Dosen">
</form>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$("#formDelDosen").submit(function(e){
    e.preventDefault();

    var formData = new FormData($("#formDelDosen")[0]);

    $.ajax({
        url: "deldosen_proses.php",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(res){
            alert(res);
            window.location.href = "home.php?tipe=dosen";
        }
    });
});
</script>
<br>
<a href="home.php?tipe=dosen">Back to Home</a>
</body>
</html>