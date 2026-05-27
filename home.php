<?php
    require_once("session.php");
    require_once("dosen.php");
    require_once("mahasiswa.php");

    if (!isset($_SESSION['isadmin']) || $_SESSION['isadmin'] != 1) {
        echo "<p style='color:red'>Akses ditolak! Halaman ini hanya untuk admin.</p>";
        echo "<a href='dashboard.php'>Kembali ke Dashboard</a>";
        exit();
    }

    $objDosen = new dosen();
    $objMhs   = new mahasiswa();

    $tipe = isset($_GET['tipe']) ? $_GET['tipe'] : 'dosen';
    $tipe = ($tipe === 'mahasiswa') ? 'mahasiswa' : 'dosen';

    $perpage = isset($_GET['cbopage']) ? $_GET['cbopage'] : 3;
    $page = isset($_GET['p']) ? $_GET['p'] : 1;
    $start = ($page - 1) * $perpage;

    if ($tipe == "dosen") {
        $resultAll = $objDosen->selectDosen();
    } else {
        $resultAll = $objMhs->selectMahasiswa();
    }
    $totaldata = $resultAll->num_rows;

    if ($tipe == "dosen") {
        $result = $objDosen->selectDosen($start, $perpage);
    } else {
        $result = $objMhs->selectMahasiswa($start, $perpage);
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin - Data</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        h1, h2, h3 {
            color: #333;
        }

        form {
            margin-bottom: 20px;
        }

        label {
            display: inline-block;
            width: 120px;
        }

        select, input[type="submit"] {
            padding: 5px;
            margin-top: 5px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: center;
        }

        th {
            background-color: #87dbfa;
        }

        img {
            border-radius: 5px;
            object-fit: cover;
        }

        a {
            text-decoration: none;
            color: blue;
        }

        a:hover {
            text-decoration: underline;
        }

        .pagination {
            margin: 15px 0;
        }

        .pagination a {
            margin: 0 3px;
            color: darkblue;
        }
    </style>
</head>
<body>
<h1>Welcome, Admin</h1>

<form method="get" action="">
    Pilih Data :
    <select name="tipe">
        <option value="dosen" <?php if ($tipe == "dosen") echo "selected"; ?>>Data Dosen</option>
        <option value="mahasiswa" <?php if ($tipe == "mahasiswa") echo "selected"; ?>>Data Mahasiswa</option>
    </select>
    <br>
    Total Per Page :
    <select name="cbopage">
        <option value="3" <?php if ($perpage==3) echo "selected"; ?>>3</option>
        <option value="4" <?php if ($perpage==4) echo "selected"; ?>>4</option>
        <option value="5" <?php if ($perpage==5) echo "selected"; ?>>5</option>
    </select>
    <input type="submit" value="Tampilkan">
</form>

<?php
$jumlahpage = ceil($totaldata / $perpage);

echo "<div class='pagination'>";
echo "<a href='?p=1&cbopage=$perpage&tipe=$tipe'>First</a> ";
if ($page == 1) {
    echo "Prev ";
} else {
    $x = $page - 1;
    echo "<a href='?p=$x&cbopage=$perpage&tipe=$tipe'>Prev</a> ";
}
for ($i=1; $i<=$jumlahpage; $i++) {
    echo "<a href='?p=$i&cbopage=$perpage&tipe=$tipe'>$i</a> ";
}
if ($page == $jumlahpage) {
    echo "Next ";
} else {
    $x = $page + 1;
    echo "<a href='?p=$x&cbopage=$perpage&tipe=$tipe'>Next</a> ";
}
echo "<a href='?p=$jumlahpage&cbopage=$perpage&tipe=$tipe'>Last</a> ";
echo "</div>";

if ($tipe == "dosen") {
    echo "<h3>Data Dosen</h3>";
    echo "<table>";
    echo "<tr><th>NPK</th><th>Nama</th><th>Foto</th><th colspan='2'>Aksi</th></tr>";

    while ($row = $result->fetch_assoc()) {
        $npk  = $row['npk'];
        $nama = $row['nama'];
        $foto = "foto_dosen/" . $nama . "_" . $npk . "." . $row['foto_extension'];
        $foto_with_time = $foto . "?v=" . time();

        echo "<tr>";
        echo "<td>$npk</td>";
        echo "<td>$nama</td>";
        echo "<td><img src='$foto_with_time' width='100' height='150'></td>";
        echo "<td><a href='editdosen.php?npk=$npk'>Edit</a></td>";
        echo "<td><a href='deletedosen.php?npk=$npk'>Delete</a></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<h3>Data Mahasiswa</h3>";
    echo "<table>";
    echo "<tr>
            <th>NRP</th>
            <th>Nama</th>
            <th>Gender</th>
            <th>Tanggal Lahir</th>
            <th>Angkatan</th>
            <th>Foto</th>
            <th colspan='2'>Aksi</th>
          </tr>";

    while ($row = $result->fetch_assoc()) {
        $nrp       = $row['nrp'];
        $nama      = $row['nama'];
        $gender    = $row['gender'];
        $tgl_lahir = $row['tanggal_lahir'];
        $angkatan  = $row['angkatan'];
        $foto      = "foto_mahasiswa/" . $nrp . "." . $row['foto_extention'];
        $foto_with_time = $foto . "?v=" . time();

        echo "<tr>";
        echo "<td>$nrp</td>";
        echo "<td>$nama</td>";
        echo "<td>$gender</td>";
        echo "<td>$tgl_lahir</td>";
        echo "<td>$angkatan</td>";
        echo "<td><img src='$foto_with_time' width='100' height='150'></td>";
        echo "<td><a href='editmahasiswa.php?nrp=$nrp'>Edit</a></td>";
        echo "<td><a href='delmahasiswa.php?nrp=$nrp'>Delete</a></td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>
<br>
<h2>Input New Data</h2>
<?php
    if ($tipe == "dosen") {
        echo '<a href="insertDosen.php">Insert Data Dosen Terbaru</a>';
    } else {
        echo '<a href="insertMahasiswa.php">Insert Data Mahasiswa Terbaru</a>';
    }
?>
<br><br>
<form action="logout.php" method="post" class="logout-btn">
    <button type="submit">Logout</button>
</form>
</body>
</html>
