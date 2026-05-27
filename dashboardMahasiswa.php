<?php
    require_once("session.php");
    require_once("grup.php");

    if (!isset($_SESSION['username']) || $_SESSION['role'] != "mahasiswa") {
        header("Location: index.php");
        exit();
    }

    $obj = new grup();
    $username = $_SESSION['username'];

    if (isset($_POST['ajax']) && $_POST['ajax'] == "join") {
        $kode = trim($_POST['kode']);
        $grup = $obj->selectGrupByKode($kode);

        if ($grup == null) { 
            echo "Kode grup tidak valid!"; 
            exit; 
        }

        $idgrup = isset($grup['idgrup']) ? intval($grup['idgrup']) : 0;
        if ($idgrup <= 0) {
            echo "Kode grup tidak valid!";
            exit;
        }

        if ($obj->checkJoin($idgrup, $username)) { 
            echo "Kamu sudah tergabung di grup ini."; 
            exit; 
        }

        $obj->insertMember($idgrup, $username);
        echo "OK"; 
        exit;
    }

    if (isset($_POST['ajax']) && $_POST['ajax'] == "leave") {
        $id = intval($_POST['id']);
        if ($id <= 0) { echo "ID grup tidak valid!"; exit; }

        $obj->exitGrup($id, $username);
        echo "OK"; exit;
    }

    $listGrup = $obj->selectGrupIkutMahasiswa($username);
    $listPublik = $obj->selectGrupPublikBelumIkut($username);
?>

<!DOCTYPE html>
<html>
<head> 
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Mahasiswa</title>
    <style>
        :root{
            --bg:#f7f7f7;
            --top-bar:#4CAF50;
            --top-bar-text:#fff;
            --container:#fff;
            --card-border:#ccc;
            --card-soft:#f9f9f9;
            --text:#000;
            --btn-logout-bg:#d9534f;
            --btn-detail-bg:#0275d8;
            --btn-detail-color:#fff;
            --btn-leave-bg:#d9534f;
            --btn-join-bg:#5cb85c;
            --btn-change-bg:#fff;
            --btn-change-color:#4CAF50;
            --input-bg:#fff;
            --input-border:#ccc;
        }

        /* ===== DARK MODE ===== */
        @media (prefers-color-scheme: dark){
            :root{
                --bg:#121212;
                --top-bar:#1f7a1f;
                --top-bar-text:#e0e0e0;
                --container:#1e1e1e;
                --card-border:#333;
                --card-soft:#181818;
                --text:#f1f1f1;
                --btn-logout-bg:#b71c1c;
                --btn-detail-bg:#1e88e5;
                --btn-detail-color:#fff;
                --btn-leave-bg:#b71c1c;
                --btn-join-bg:#2e7d32;
                --btn-change-bg:#333;
                --btn-change-color:#4CAF50;
                --input-bg:#2a2a2a;
                --input-border:#555;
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

        .actions button{
            padding:12px 20px;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-size:14px;
        }

        .btn-change{ 
            background:var(--btn-change-bg); 
            color:var(--btn-change-color); 
        }

        .btn-logout{ 
            background:var(--btn-logout-bg); 
            color:white; 
        }

        .btn-detail{
            padding:6px 12px;
            background:var(--btn-detail-bg);
            color:var(--btn-detail-color);
            border-radius:6px;
            text-decoration:none;
            border:none;
            font-size:13px;
        }

        .btn-leave{
            padding:6px 12px;
            background:var(--btn-leave-bg);
            color:white;
            border:none;
            border-radius:6px;
            cursor:pointer;
            margin-left:6px;
            font-size:13px;
        }

        .btn-join{
            background:var(--btn-join-bg);
            padding:10px 16px;
            color:white;
            border-radius:6px;
            border:none;
            cursor:pointer;
            margin-top:10px;
            font-size:14px;
        }

        .container{
            max-width:1200px;
            margin:30px auto;
            padding:0 15px;
        }

        .row-simple .box{
            flex:1;
            min-width:320px;
        }

        .box{
            background:var(--container);
            padding:18px;
            border-radius:8px;
            box-shadow:0 2px 6px rgba(0,0,0,.06);
            margin-top:18px;
        }

        .card-grup{
            background:var(--card-soft);
            border:1px solid var(--card-border);
            padding:15px;
            border-radius:8px;
            margin-bottom:12px;
        }

        .card-grup .title{
            font-size:18px;
            font-weight:bold;
            margin-bottom:6px;
        }

        .card-grup .item{
            margin-bottom:4px;
            font-size:14px;
        }

        .card-grup .aksi{
            margin-top:10px;
        }

        input[type=text]{
            padding:10px;
            width:100%;
            max-width:350px;
            border:1px solid var(--input-border);
            border-radius:6px;
            margin-top:6px;
            font-size:14px;
            background:var(--input-bg);
            color:var(--text);
        }

        @media (max-width: 900px){
            .welcome-box .name{
                font-size:20px;
            }

            .row-simple{
                flex-direction:column;
            }

            .row-simple .box{
                width:100%;
            }

            input[type=text]{
                max-width:100%;
            }

            .actions{
                width:100%;
            }

            .actions button{
                width:100%;
            }
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<div class="top-bar">
    <div class="welcome-box">
        <div class="name">Selamat datang, <?= htmlspecialchars($username) ?></div>
        <div class="role">Role: Mahasiswa</div>
    </div>

    <div class="actions">
        <a href="change_password.php"><button class="btn-change">Change Password</button></a>
        <form action="logout.php" method="post" style="display:inline;">
            <button class="btn-logout">Logout</button>
        </form>
    </div>
</div>

<div class="container">

    <div class="row-simple">

        <div class="box">
            <h3>Daftar Grup Yang Diikuti</h3>
            <?php
                if ($listGrup->num_rows == 0) {
                    echo "<p>Kamu belum bergabung pada grup manapun.</p>";
                } else {
                    while ($row = $listGrup->fetch_assoc()) {
                        echo "<div class='card-grup'>
                            <div class='title'>{$row['nama']}</div>
                            <div class='item'>Jenis: {$row['jenis']}</div>
                            <div class='item'><b>Kode:</b> {$row['kode_pendaftaran']}</div>
                            <div class='aksi'>
                                <a href='detailGrupMahasiswa.php?id={$row['idgrup']}' class='btn-detail'>Detail</a>
                                <button class='btn-leave btnLeave' data-id='{$row['idgrup']}'>Keluar</button>
                            </div>
                        </div>";
                    }
                }
            ?>
        </div>

        <div class="box">
            <h3>Gabung Grup</h3>

            <div id="msgJoin" style="margin-bottom:8px;"></div>

            <form id="formJoin">
                <label>Masukkan Kode Pendaftaran:</label><br>
                <input type="text" name="kode" required><br>
                <button class="btn-join" type="submit">Join</button>
            </form>

            <hr style="margin:20px 0;">

            <h4>Daftar Grup Publik Yang Belum Diikuti</h4>

            <?php
                if ($listPublik->num_rows == 0) {
                    echo "<p>Tidak ada grup publik yang tersedia.</p>";
                } else {
                    while ($p = $listPublik->fetch_assoc()) {
                        echo "
                        <div class='card-grup'>
                            <div class='title'>".htmlspecialchars($p['nama'])."</div>
                            <div class='item'>Jenis: ".htmlspecialchars($p['jenis'])."</div>
                            <div class='item'><b>Kode:</b> ".htmlspecialchars($p['kode_pendaftaran'])."</div>
                        </div>";
                    }
                }
            ?>
        </div>

    </div>
</div>

<script>
$("#formJoin").on("submit", function(e){
    e.preventDefault();

    $.post("dashboardMahasiswa.php", {
        ajax:"join",
        kode:$("input[name='kode']").val()
    }, function(res){
        if(res === "OK"){
            alert("Berhasil bergabung!");
            location.reload();
        } else {
            $("#msgJoin").html("<span style='color:red;'>"+res+"</span>");
        }
    });
});

$(document).on("click", ".btnLeave", function(){
    if(!confirm("Yakin ingin keluar dari grup?")) return;

    var id = $(this).data("id");

    $.post("dashboardMahasiswa.php", { ajax:"leave", id:id }, function(res){
        if(res === "OK"){ alert("Berhasil keluar."); location.reload(); }
        else { alert(res); }
    });
});

$(document).on("click", ".btnJoinPublic", function(){
    var kode = $(this).data("kode");

    $.post("dashboardMahasiswa.php", { ajax:"join", kode:kode }, function(res){
        if (res === "OK") { alert("Berhasil bergabung!"); location.reload(); }
        else { alert(res); }
    });
});
</script>
</body>
</html>
