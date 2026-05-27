<?php
    session_start();
    require_once("grup.php");
    require_once("thread.php");

    if (!isset($_SESSION['username']) || $_SESSION['role'] != "mahasiswa") {
        header("Location: index.php");
        exit();
    }

    if (!isset($_GET['id'])) {
        header("Location: dashboardMahasiswa.php");
        exit;
    }

    $idgrup = intval($_GET['id']);

    $obj = new grup();
    $grup   = $obj->selectGrup($idgrup);
    $member = $obj->selectMemberByGroup($idgrup);
    $event  = $obj->selectEventByGrup($idgrup);

    $th = new thread();
    $listThread = $th->getThreadByGrup($idgrup);

    if (!$grup) {
        echo "Grup tidak ditemukan.";   
        exit;
    }
?>
<!DOCTYPE html>
<html>
<head>
<title>Detail Grup</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
:root{
    --bg:#f7f7f7;
    --card:#ffffff;
    --card-soft:#f2f2f2;
    --text:#000;
    --border:#ddd;
    --header:#eaeaea;

    /* button light */
    --green:#4CAF50;
    --blue:#0275d8;
    --red:#d9534f;
}

@media (prefers-color-scheme: dark){
    :root{
        --bg:#121212;
        --card:#1e1e1e;
        --card-soft:#2a2a2a;
        --text:#f1f1f1;
        --border:#2f2f2f;

        /* header dibuat lebih terang */
        --header:#2c2c2c;

        /* button dark (lebih deep) */
        --green:#2e7d32;
        --blue:#0d47a1;
        --red:#8e2424;
    }
}

body{
    font-family:Arial;
    background:var(--bg);
    color:var(--text);
    margin:0;
    padding:20px;
}

.layout{
    display:flex;
    gap:20px;
    align-items:flex-start;
}

.left-col{ flex:2; }
.right-col{ flex:1; position:sticky; top:20px; }

.box{
    background:var(--card);
    padding:15px;
    border-radius:10px;
    border:1px solid var(--border);
    margin-bottom:20px;
}
.member-item,
.event-item,
.thread-card{
    background:var(--card-soft);
    border:1px solid var(--border);
    border-radius:8px;
    padding:10px;
}

.box-header{
    background:var(--header);
    border-bottom:1px solid var(--border);
    padding:12px 15px;
    font-weight:bold;
    font-size:16px;
}

.title{
    font-size:20px;
    font-weight:bold;
}

.detail-item{ font-size:14px; margin-bottom:5px; }
.member-item{
    border-left:4px solid var(--green);
    margin-bottom:6px;
    font-size:14px;
}

.event-item{
    display:flex;
    gap:10px;
    margin-bottom:10px;
}
.event-item img{
    width:70px;
    height:100px;
    object-fit:cover;
    border-radius:6px;
}

.thread-list{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:12px;
}

.thread-card{
    font-size:13px;
}

.btn{
    display:inline-block;
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    color:white;
    font-size:12px;
    border:none;
    cursor:pointer;
}

.btn-green{ background:var(--green); }
.btn-blue{ background:var(--blue); }
.btn-red{ background:var(--red); }

.btn:hover{ opacity:0.9; }

@media(max-width:768px){
    .layout{ flex-direction:column; }
    .right-col{ position:static; }
}
</style>
</head>

<body>

<div class="layout">

<!-- LEFT -->
<div class="left-col">

    <div class="box">
        <div class="box-header">Detail Grup</div>
        <div style="padding:15px">
        <div class="detail-item"><b>Nama:</b> <?= htmlspecialchars($grup['nama']) ?></div>
        <div class="detail-item"><b>Jenis:</b> <?= htmlspecialchars($grup['jenis']) ?></div>
        <div class="detail-item"><b>Kode:</b> <?= htmlspecialchars($grup['kode_pendaftaran']) ?></div>
        </div>
    </div>

    <div class="box">
        <div class="box-header">Daftar Member</div>
        <?php if(!$member || $member->num_rows==0){ ?>
            <div class="member-item">Belum ada member</div>
        <?php }else{ while($m=$member->fetch_assoc()){ ?>
            <div class="member-item"><?= htmlspecialchars($m['username']) ?></div>
        <?php }} ?>
    </div>

    <div class="box">
        <div class="box-header">Daftar Event</div>
        <?php if(!$event || $event->num_rows==0){ ?>
            <div class="event-item">Belum ada event</div>
        <?php }else{ while($e=$event->fetch_assoc()){
            $poster = $e['poster_extension'] ? "poster_event/".$e['idevent'].".".$e['poster_extension'] : "";
        ?>
        <div class="event-item">
            <?php if($poster){ ?><img src="<?= $poster ?>"><?php } ?>
            <div>
                <b><?= htmlspecialchars($e['judul']) ?></b><br>
                <?= htmlspecialchars($e['tanggal']) ?><br>
                <?= htmlspecialchars($e['keterangan']) ?>
            </div>
        </div>
        <?php }} ?>
    </div>

</div>

<!-- RIGHT -->
<div class="right-col">

    <div class="box">
        <div class="box-header">Thread Diskusi</div>

        <form method="post" action="thread_proses.php" style="margin-bottom:10px;">
            <input type="hidden" name="idgrup" value="<?= $idgrup ?>">
            <button class="btn btn-green">+ Buat Thread</button>
        </form>

        <div class="thread-list">
        <?php while($t=$listThread->fetch_assoc()){ ?>
            <div class="thread-card">
                <b>#<?= $t['idthread'] ?></b><br>
                Oleh: <?= htmlspecialchars($t['username_pembuat']) ?><br>
                <small>Dibuat: <?= date("d M Y H:i",strtotime($t['tanggal_pembuatan'])) ?></small><br>
                Status: <b><?= $t['status'] ?></b><br><br>

                <?php if(strtolower($t['status'])=="open"){ ?>
                    <a class="btn btn-green" href="chat_thread.php?idthread=<?= $t['idthread'] ?>">Chat</a>
                <?php }else{ ?>
                    <small>Thread ditutup</small>
                <?php } ?>

                <?php if($t['username_pembuat']==$_SESSION['username']){ ?>
                <form method="post" action="thread_close.php" style="margin-top:6px;">
                <input type="hidden" name="idthread" value="<?= $t['idthread'] ?>">
                <input type="hidden" name="idgrup" value="<?= $idgrup ?>">

                <?php
                $status = strtolower($t['status']);
                ?>

                <?php if($status == "open"){ ?>
                    <button class="btn btn-red">Close</button>
                <?php } else { ?>
                    <button class="btn btn-blue">Open</button>
                <?php } ?>


            </form>

                <?php } ?>
            </div>
        <?php } ?>
        </div>
    </div>

</div>
</div>

<a href="dashboardMahasiswa.php" class="btn btn-blue">Kembali</a>

</body>
</html>
