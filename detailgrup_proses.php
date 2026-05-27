<?php
require_once("grup.php");
$gr = new grup(); 

$idgrup = isset($_POST['idgrup']) ? intval($_POST['idgrup']) : 0;
$nama   = $_POST['nama'] ?? '';
$desk   = $_POST['deskripsi'] ?? '';
$jenis  = $_POST['jenis'] ?? '';

if($idgrup > 0 && $nama !== ''){
    $gr->updateGrup($idgrup,$nama,$desk,$jenis);
}

$gr->deleteAllMember($idgrup);

// buat simpan mahasiswa
if(isset($_POST['member'])){
    foreach($_POST['member'] as $nrp){
        $res = $gr->getUsernameMahasiswa($nrp);
        if($res){
            $gr->insertMember($idgrup, $res['username']);
        }
    }
}

// buat simpan dosen
if(isset($_POST['dosen'])){
    foreach($_POST['dosen'] as $npk){
        $res = $gr->getUsernameDosen($npk);
        if($res){
            $gr->insertMember($idgrup, $res['username']);
        }
    }
}

if(!empty($_POST['event_action'])){

    $poster_ext = "";

    if(isset($_FILES['poster']) && $_FILES['poster']['error']==0){
        $foto = $_FILES['poster'];
        $poster_ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
    }

    $action = $_POST['event_action'];

    if($action=="tambah"){
        $idevent = $gr->insertEvent($idgrup, $_POST['judul'], $_POST['judul_slug'], $_POST['tanggal'], $_POST['keterangan'], $_POST['jenis_event'], $poster_ext);

        if($poster_ext!="" && $idevent){
            $dst = "poster_event/".$idevent.".".$poster_ext;
            move_uploaded_file($_FILES['poster']['tmp_name'],$dst);
        }
    }

    if($action=="edit"){
        $gr->updateEvent(
            intval($_POST['idevent']),$_POST['judul'],$_POST['judul_slug'],$_POST['tanggal'],$_POST['keterangan'],$_POST['jenis_event'],$poster_ext);

        if($poster_ext!=""){
            $dst = "poster_event/".$_POST['idevent'].".".$poster_ext;
            move_uploaded_file($_FILES['poster']['tmp_name'],$dst);
        }
    }

    //ini buat hapus event
    if($action=="hapus"){
        $gr->deleteEvent(intval($_POST['idevent']));
    }
}

echo "Berhasil disimpan!";
?>
