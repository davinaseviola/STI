<?php
require_once("grup.php");
require_once("data.php");
require_once("session.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != "dosen") {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];

$gr = new grup();
$list = $gr->selectGrupByDosen($username);
$listEvent = $gr->selectEventByDosen($username);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <style>
        :root{
            --bg:#f7f7f7;
            --top-bar:#4CAF50;
            --top-bar-text:#fff;
            --container:#fff;
            --card-border:#ddd;
            --card-soft:#fafafa;
            --text:#000;
            --btn-detail-bg:#0275d8;
            --btn-detail-color:#fff;
            --btn-logout-bg:#d9534f;
            --btn-change-bg:#fff;
            --btn-change-color:#4CAF50;
            --table-border:#eee;
        }

        @media (prefers-color-scheme: dark){
            :root{
                --bg:#121212;
                --top-bar:#1f7a1f;
                --top-bar-text:#e0e0e0;
                --container:#1e1e1e;
                --card-border:#333;
                --card-soft:#181818;
                --text:#f1f1f1;
                --btn-detail-bg:#1e88e5;
                --btn-detail-color:#fff;
                --btn-logout-bg:#b71c1c;
                --btn-change-bg:#333;
                --btn-change-color:#4CAF50;
                --table-border:#555;
            }
        }

        body{
            font-family: Arial, sans-serif;
            margin:0;
            background:var(--bg);
            color:var(--text);
        }

        .top-bar{
            background:var(--top-bar);
            color:var(--top-bar-text);
            padding:18px 25px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:12px;
        }

        .welcome-box .name{
            font-size:26px;
            font-weight:700;
        }

        .actions{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .container{
            max-width:1200px;
            margin:30px auto;
            padding:0 15px;
        }

        .btn-detail{
            padding:12px 20px;
            background:var(--btn-detail-bg);
            color:var(--btn-detail-color);
            border-radius:6px;
            border:none;
            cursor:pointer;
            font-size:14px;
        }

        .btn-logout{
            background:var(--btn-logout-bg);
            color:white; 
        }

        .btn-change{
            background:var(--btn-change-bg);
            color:var(--btn-change-color);
        }

        .table-box{
            background:var(--container);
            padding:18px;
            border-radius:8px;
            margin-top:18px;
            border:1px solid var(--card-border);
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:700px;
        }

        th, td{
            padding:10px;
            border-bottom:1px solid var(--table-border);
            text-align:left;
            font-size:14px;
        }

        th{
            background:var(--card-soft);
            font-weight:600;
        }

        .btn-view{
            padding:6px 10px;
            background:var(--btn-detail-bg);
            color:var(--btn-detail-color);
            border-radius:6px;
            border:none;
            text-decoration:none;
            font-size:13px;
        }

        img{
            border-radius:6px;
            object-fit:cover;
            max-width:100%;
        }

        @media (max-width: 768px){

            .welcome-box .name{
                font-size:20px;
            }

            .btn-detail{
                width:100%;
                text-align:center;
            }

            .actions{
                width:100%;
                justify-content:flex-start;
            }

            table{
                min-width:600px;
            }
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div class="welcome-box">
        <div class="name">Selamat datang, <?= htmlspecialchars($username) ?></div>
        <div class="role">Role: <?= htmlspecialchars($role) ?></div>
    </div>
    <div class="actions">
        <a href="change_password.php"><button class="btn-detail btn-change" >Change Password</button></a>
        <form action="logout.php" method="post" style="display:inline;"><button class="btn-detail btn-logout">Logout</button></form>
    </div>
</div>

<div class="container">
    <form action="detailgrup.php" method="get" style="display:inline;">
        <button class="btn-detail" type="submit" name="new" value="1">+ Buat Grup Baru</button>
    </form>

    <div class="table-box">
        <h3>Daftar Grup yang Anda Buat</h3>
        <table>
            <tr><th>Nama Grup</th><th>Deskripsi</th><th>Jenis</th><th>Tanggal Pembuatan</th><th>Kode Grup</th><th>Aksi</th></tr>
            <?php while ($r = $list->fetch_assoc()) { ?>
            <tr>
                <td><?= htmlspecialchars($r['nama']) ?></td>
                <td><?= htmlspecialchars($r['deskripsi']) ?></td>
                <td><?= htmlspecialchars($r['jenis']) ?></td>
                <td><?= htmlspecialchars($r['tanggal_pembentukan']) ?></td>
                <td><?= htmlspecialchars($r['kode_pendaftaran']) ?></td>
                <td><a class="btn-view" href="detailgrup.php?idgrup=<?= $r['idgrup'] ?>">Detail</a></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <div class="table-box">
        <h3>Daftar Event dari Grup Anda</h3>
        <table>
            <tr>
                <th>Poster</th>
                <th>Nama Grup</th>
                <th>Judul Event</th>
                <th>Tanggal</th>
                <th>Jenis Event</th>
            </tr>
            <?php while ($e = $listEvent->fetch_assoc()) { 
               
                $posterPath = "";
                if(!empty($e['poster_extension'])){
                    $file = "poster_event/".$e['idevent'].".".$e['poster_extension'];
                    if(file_exists($file)) $posterPath = $file . "?v=" . time();
                }
            ?>
            <tr>
                <td>
                    <?php if($posterPath!=""){ ?>
                        <img src="<?= $posterPath ?>" width="80" height="120">
                    <?php } else { echo "-"; } ?>
                </td>
                <td><?= htmlspecialchars($e['nama_grup']) ?></td>
                <td><?= htmlspecialchars($e['judul']) ?></td>
                <td><?= htmlspecialchars($e['tanggal']) ?></td>
                <td><?= htmlspecialchars($e['jenis_event']) ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>
</body>
</html>
