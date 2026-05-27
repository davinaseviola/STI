<?php
    session_start();
    require_once("grup.php");
    require_once("data.php");
    require_once("thread.php");

    if (!isset($_SESSION['username'])) {
        header("Location: index.php");
        exit();
    }

    $username = $_SESSION['username'];
    $gr = new grup();

    $idgrup = isset($_GET['idgrup']) ? intval($_GET['idgrup']) : 0;

    if ($idgrup === 0 ) {
        $huruf = substr('ABCDEFGHIJKLMNOPQRSTUVWXYZ', rand(0, 25), 1);
        $kode  = $huruf . substr(rand(),0,5);

        $gr->insertMember($idgrup, $username);

        header("Location: detailgrup.php?idgrup=" . $idgrup);
        exit();
    }

    $grup = $gr->selectGrup($idgrup) ?: ["nama"=>"", "deskripsi"=>"", "jenis"=>"Publik", "kode_pendaftaran"=>""] ;
    $memberResult = $gr->selectMember($idgrup);
    $allMahasiswa = $gr->selectAllMahasiswa();
    $allDosen = $gr->selectAllDosen();
    $eventResult = $gr->selectEventByGrup($idgrup);

    $th = new thread();
    $listThread = $th->getThreadByGrup($idgrup);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Detail Grup</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<style>
:root{
    --bg:#f7f7f7;
    --card:#ffffff;
    --card-soft:#f2f2f2;
    --text:#000;
    --border:#ddd;
    --header:#f3f3f3;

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
        --header:#2c2c2c;

        --green:#2e7d32;
        --blue:#0d47a1;
        --red:#8e2424;
    }

    a{ color:#90caf9; }
}

*{ box-sizing:border-box; }

body{
    font-family:Arial, sans-serif;
    background:var(--bg);
    color:var(--text);
    margin:0;
    padding:20px;
}

h2,h3,h4{ margin:0 0 10px; }

label{
    font-weight:600;
    display:block;
    margin-top:12px;
}

.layout{
    display:flex;
    gap:20px;
    align-items:flex-start;
}

.left-col{ flex:3; }

.right-col{
    flex:1;
    position:sticky;
    top:20px;
}

/* tablet & mobile */
@media(max-width:1024px){
    .layout{ flex-direction:column; }
    .right-col{ position:static; }
}

/* desktop sempit */
@media (max-width:1100px){
    .left-col,
    .right-col{
        width:100%;
        flex:none;
    }

    .right-col .box{
        max-width:760px;
        margin-inline:auto;
    }
}

.box{
    background:var(--card);
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    border:1px solid var(--border);
}

.box-header{
    background:var(--header);
    border-bottom:1px solid var(--border);
    padding:12px 15px;
    font-weight:bold;
}

input[type=text],
input[type=datetime-local],
textarea,
select{
    width:100%;
    padding:8px;
    margin-top:6px;
    border-radius:6px;
    border:1px solid var(--border);
    background:var(--card-soft);
    color:var(--text);
}

textarea{ min-height:80px; }

input::placeholder,
textarea::placeholder{ color:#999; }

table{
    width:100%;
    border-collapse:collapse;
    margin-top:12px;
    background:var(--card);
}

th,td{
    padding:10px;
    border:1px solid var(--border);
    text-align:left;
}

th{ background:var(--header); }

button,
.btn{
    padding:7px 12px;
    border-radius:6px;
    border:none;
    cursor:pointer;
    font-size:13px;
    color:white;
}

.btnTambah,
.btn-green{ background:var(--green); }

.btnHapus,
.btn-red{ background:var(--red); }

.btn-blue{ background:var(--blue); }

.btn:hover,
button:hover{ opacity:0.9; }

.btnSimpan{
    width:100%;
    margin-top:20px;
    padding:12px;
    font-size:15px;
    border-radius:8px;
    background:var(--blue);
}

#hasilCari div{
    padding:6px;
    display:flex;
    justify-content:space-between;
    border-bottom:1px solid var(--border);
    background:var(--card);
}

.btnTambahCari{
    background:var(--green);
    font-size:12px;
    padding:4px 8px;
}

.thread-list{
    display:grid;
    gap:10px;
    max-width:520px;
    width:100%;
    margin-inline:auto;
    grid-template-columns:1fr;
}

.thread-card{
    background:var(--card-soft);
    padding:10px;
    border-radius:8px;
    border:1px solid var(--border);
    font-size:13px;
}

@media (min-width:600px) and (max-width:1024px){
    .thread-list{
        grid-template-columns:repeat(2,minmax(240px,1fr));
        max-width:760px;
    }
}

@media (max-width:599px){
    .thread-list{
        grid-template-columns:1fr;
        max-width:100%;
    }
}
</style>

</head>
<body>

<h2>Detail Grup</h2>
<p><b>ID:</b> <?= $idgrup ?> | <b>Kode:</b> <?= htmlspecialchars($grup['kode_pendaftaran']) ?></p>

<div class="layout">
    <div class="left-col">
        <div class="box">
            <label>Nama Grup</label>
            <input type="text" id="namaGrup" value="<?= htmlspecialchars($grup['nama']) ?>">

            <label>Deskripsi</label>
            <textarea id="deskripsiGrup"><?= htmlspecialchars($grup['deskripsi']) ?></textarea>

            <label>Jenis</label>
            <select id="jenisGrup">
                <option value="Publik" <?= ($grup['jenis']=="Publik") ? "selected":"" ?>>Publik</option>
                <option value="Privat" <?= ($grup['jenis']=="Privat") ? "selected":"" ?>>Privat</option>
            </select>
        </div>
    

    <div class="box">
        <h3>Pencarian Mahasiswa</h3>
        <input type="text" id="cariMahasiswa" placeholder="Cari NRP atau Nama...">
        <div id="hasilCari"></div>

        <h4>Daftar Seluruh Mahasiswa</h4>
        <table>
        <tr><th>NRP</th><th>Nama</th></tr>
        <?php while ($mhs = $allMahasiswa->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($mhs['nrp']) ?></td>
            <td><?= htmlspecialchars($mhs['nama']) ?></td>
        </tr>
        <?php } ?>
        </table>

        <h4>Daftar Member Grup</h4>
        <table id="tblMember">
        <tr><th>NRP</th><th>Nama</th><th>Aksi</th></tr>
        <?php while ($m = $memberResult->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($m['nrp']) ?></td>
            <td><?= htmlspecialchars($m['nama']) ?></td>
            <td>
            <button class="btnHapus">Hapus</button>
            <input type="hidden" name="member[]" value="<?= htmlspecialchars($m['nrp']) ?>">
            </td>
        </tr>
        <?php } ?>
        </table>

        <h4>Daftar Seluruh Dosen</h4>
        <table>
        <tr><th>NPK</th><th>Nama</th><th>Aksi</th></tr>
        <?php while ($dsn = $allDosen->fetch_assoc()) { ?>
        <tr>
            <td><?= htmlspecialchars($dsn['npk']) ?></td>
            <td><?= htmlspecialchars($dsn['nama']) ?></td>
            <td>
                <button type="button" class="btnTambah btnTambahDosen" data-npk="<?= htmlspecialchars($dsn['npk']) ?>"
                    data-nama="<?= htmlspecialchars($dsn['nama']) ?>">Tambah</button>
            </td>
        </tr>
        <?php } ?>
        </table>
    </div>

    <div class="box">
        <h3>Kelola Event</h3>

        <input type="hidden" id="idevent">

        <label>Judul</label>
        <input type="text" id="judul">

        <label>Judul Slug</label>
        <input type="text" id="judul_slug">

        <label>Tanggal</label>
        <input type="datetime-local" id="tanggal">

        <label>Keterangan</label>
        <textarea id="keterangan"></textarea>

        <label>Jenis</label>
        <select id="jenisEvent">
            <option value="Publik">Publik</option>
            <option value="Privat">Privat</option>
        </select>

        <label>Poster (upload gambar)</label>
        <input type="file" id="poster" name="poster" accept="image/*">

        <table>
        <tr><th>Judul</th><th>Tanggal</th><th>Jenis</th><th>Aksi</th></tr>
        <?php while($e = $eventResult->fetch_assoc()){ ?>
            <tr>
            <td><?= htmlspecialchars($e['judul']) ?></td>
            <td><?= $e['tanggal'] ?></td>
            <td><?= $e['jenis'] ?></td>
            <td>
        <button class="btnTambah btnEditEvent"
        data-id="<?= $e['idevent'] ?>"
        data-judul="<?= htmlspecialchars($e['judul']) ?>"
        data-slug="<?= htmlspecialchars($e['judul_slug']) ?>"
        data-tanggal="<?= $e['tanggal'] ?>"
        data-ket="<?= htmlspecialchars($e['keterangan']) ?>"
        data-jenis="<?= $e['jenis'] ?>"
        data-poster="<?= $e['poster_extension'] ?>">Edit</button>

        <button class="btnHapus btnHapusEvent" data-id="<?= $e['idevent'] ?>">Hapus</button>
        </td>
        </tr>
        <?php } ?>
        </table>
    </div>
    </div>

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

                    <?php if(strtolower($t['status'])=="open"){ ?>
                        <button class="btn btn-red">Close</button>
                    <?php }else{ ?>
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
<button class="btnSimpan" id="btnSimpanAll">Simpan</button>

<script>
$("#btnSimpanAll").click(function(){

    var anggota = [];
    $("input[name='member[]']").each(function(){ anggota.push($(this).val()); });

    var fd = new FormData();

    fd.append("idgrup", "<?= $idgrup ?>");
    fd.append("nama", $("#namaGrup").val());
    fd.append("deskripsi", $("#deskripsiGrup").val());
    fd.append("jenis", $("#jenisGrup").val());

    for(var i=0;i<anggota.length;i++){
        fd.append("member[]", anggota[i]);
    }

    var judulEvent = $("#judul").val().trim();
    var idevent = $("#idevent").val().trim();

    if(judulEvent !== ""){

        var action = (idevent !== "" ? "edit" : "tambah");

        fd.append("event_action", action);
        fd.append("idevent", idevent);
        fd.append("judul", judulEvent);
        fd.append("judul_slug", $("#judul_slug").val());
        fd.append("tanggal", $("#tanggal").val());
        fd.append("keterangan", $("#keterangan").val());
        fd.append("jenis_event", $("#jenisEvent").val());

        var posterInput = $("#poster")[0];
        if(posterInput && posterInput.files && posterInput.files.length > 0){
            fd.append("poster", posterInput.files[0]);
        }
    }

    // kirim via ajax (FormData)
    $.ajax({
        url: "detailgrup_proses.php",
        type: "POST",
        data: fd,
        processData: false,
        contentType: false,
        success: function(res){
            alert(res);
            window.location.reload();
        },
        error: function(res){
            alert("Server error: " + res.responseText);
        }
    });

});

$(".btnEditEvent").click(function(){
    $("#idevent").val($(this).data("id"));
    $("#judul").val($(this).data("judul"));
    $("#judul_slug").val($(this).data("slug"));
    $("#tanggal").val($(this).data("tanggal").replace(" ","T"));
    $("#keterangan").val($(this).data("ket"));
    $("#jenisEvent").val($(this).data("jenis"));
});

$(".btnHapusEvent").click(function(){
    if(!confirm("Hapus event ini?")) return;

$.post("detailgrup_proses.php",{event_action:"hapus",idevent:$(this).data("id")},
    function(res){ alert(res); location.reload(); });
});

$("#cariMahasiswa").on("input", function(){
    var val = $(this).val();
    if(val.length < 2) { $("#hasilCari").html(''); return; }
    $.get("cari_mahasiswa.php", {q: val}, function(data){
        $("#hasilCari").html(data);
    });
});

$(document).on("click", ".btnTambahCari", function(){
    var nrp = $(this).data("nrp");
    var nama = $(this).data("nama");

    var exists = false;
    $("#tblMember tr").each(function(){
        if ($(this).find("td:eq(0)").text() == nrp) exists = true;
    });
    if (exists) 
        return alert("Mahasiswa sudah ada.");

    $("#tblMember").append(`
        <tr>
            <td>${nrp}</td>
            <td>${nama}</td>
            <td><button class="btnHapus">Hapus</button></td>
            <input type="hidden" name="member[]" value="${nrp}">
        </tr>
    `);
});

$(document).on("click", ".btnTambahDosen", function(){
    var npk = $(this).data("npk");
    var nama = $(this).data("nama");

    var exists = false;
    $("#tblMember tr").each(function(){
        if ($(this).find("td:eq(0)").text() == npk) exists = true;
    });
    if (exists) return alert("Dosen sudah ada.");

    $("#tblMember").append(`
        <tr>
            <td>${npk}</td>
            <td>${nama}</td>
            <td><button class="btnHapus">Hapus</button></td>
            <input type="hidden" name="dosen[]" value="${npk}">
        </tr>
    `);
});

$(document).on("click", ".btnHapus", function(){
    $(this).closest("tr").remove();
});
</script>

<br><br>
<a href="dashboard.php">Back To Dashboard</a>

</body>
</html>
