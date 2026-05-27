<?php
session_start();
if(!isset($_SESSION['username'])) exit("Login dulu");

$idthread = intval($_GET['idthread']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Chat Thread</title>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<style>

:root{
    --bg:#f2f2f2;
    --card:#ffffff;
    --card-soft:#fafafa;
    --text:#000;
    --border:#e0e0e0;

    --me:#dcf8c6;
    --other:#eaeaea;

    --input:#ffffff;
    --btn:#4CAF50;
}

@media (prefers-color-scheme: dark){
    :root{
        --bg:#121212;
        --card:#1e1e1e;
        --card-soft:#181818;
        --text:#f1f1f1;
        --border:#2f2f2f;

        --me:#2e7d32;
        --other:#2a2a2a;

        --input:#2a2a2a;
        --btn:#43a047;
    }

    a{ color:#90caf9; }
}

body{
    font-family: Arial, sans-serif;
    background:var(--bg);
    margin:0;
    padding:0;
    color:var(--text);
}

.chat-card{
    background:var(--card);
    height:100vh;
    display:flex;
    flex-direction:column;
}

.chat-header{
    padding:14px 20px;
    border-bottom:1px solid var(--border);
    display:flex;
    align-items:center;
    gap:12px;
    background:var(--card);
}

.back-btn{
    text-decoration:none;
    font-size:20px;
    color:var(--text);
}

.chat-title{
    font-size:17px;
    font-weight:bold;
}

#box{
    flex:1;
    overflow-y:auto;
    padding:20px;
    background:var(--card-soft);
}

.bubble{
    padding:10px 12px;
    border-radius:12px;
    width:60%;
    margin-bottom:10px;
    font-size:14px;
    border:1px solid var(--border);
}

.me{
    background:var(--me);
    margin-left:auto;
}

.other{
    background:var(--other);
}

.chat-input{
    border-top:1px solid var(--border);
    padding:12px 16px;
    display:flex;
    gap:10px;
    background:var(--card);
}

.chat-input input{
    flex:1;
    padding:12px;
    border-radius:10px;
    border:1px solid var(--border);
    font-size:14px;
    background:var(--input);
    color:var(--text);
}

.chat-input input::placeholder{
    color:#888;
}

.chat-input button{
    padding:12px 18px;
    border:none;
    border-radius:10px;
    background:var(--btn);
    color:white;
    font-size:14px;
    cursor:pointer;
}

.chat-input button:hover{
    opacity:0.9;
}

small{
    color:#999;
    font-size:11px;
}
</style>

</head>

<body>

<div class="chat-card">

    <div class="chat-header">
        <a href="javascript:history.back()" class="back-btn">⬅</a>
        <div class="chat-title">Diskusi Thread</div>
    </div>

    <div id="box"></div>
    <div class="chat-input">
        <input type="text" id="isi" placeholder="Ketik pesan...">
        <button onclick="kirim()">Kirim</button>
    </div>

</div>

<script>
let lastId = 0;

function loadChat(){
    $.post("chat_thread_proses.php", {
        ajax: "load",
        idthread: <?= $idthread ?>,
        last_id: lastId
    }, function(res){

        if(res.trim() !== ""){
            $("#box").append(res);

            // update lastId TERBESAR
            $("#box .bubble").each(function(){
                let id = $(this).data("id");
                if(id > lastId) lastId = id;
            });

            $("#box").scrollTop($("#box")[0].scrollHeight);
        }
    });
}
loadChat();
setInterval(loadChat, 2000);

function kirim(){
    let isi = $("#isi").val().trim();
    if(isi === "") return;

    $.post("chat_thread_proses.php", {
        ajax: "send",
        idthread: <?= $idthread ?>,
        isi: isi
    }, function(res){
        if(res === "OK"){
            $("#isi").val("");
            loadChat(); // refresh langsung setelah kirim
        }
    });
}
</script>



</body>
</html>
