<?php
session_start();
require_once("chat.php");

if(!isset($_SESSION['username'])) exit;

$chat = new chat();

if(isset($_POST['ajax']) && $_POST['ajax'] === "load"){

    $idthread = intval($_POST['idthread'] ?? 0);
    $last_id  = intval($_POST['last_id'] ?? 0);

    $res = $chat->getChat($idthread, $last_id);

    while($c = $res->fetch_assoc()){
        $cls = ($c['username_pembuat'] == $_SESSION['username']) ? "me" : "other";

        echo "
        <div class='bubble $cls' data-id='{$c['idchat']}'>
            <b>".htmlspecialchars($c['nama_pengirim'])."</b><br>
            ".htmlspecialchars($c['isi'])."<br>
            <small>{$c['tanggal_pembuatan']}</small>
        </div>
        ";
    }
    exit;
}

if(isset($_POST['ajax']) && $_POST['ajax'] === "send"){

    $chat->sendChat(
        intval($_POST['idthread']?? 0),
        $_SESSION['username'],
        trim($_POST['isi']?? '')
    );
    echo "OK";
    exit;
}
