<?php 
require_once("parent.php");

class chat extends orangtua {

    public function __construct(){
        parent::__construct();
    }

   public function sendChat($idthread, $username, $isi){

    $cek = $this->con->prepare(
        "SELECT status FROM thread WHERE idthread=?"
    );
    $cek->bind_param("i", $idthread);
    $cek->execute();
    $row = $cek->get_result()->fetch_assoc();

    if (!$row || strtolower($row['status']) !== "open") {
        return false;
    }

    $sql = "INSERT INTO chat (idthread, username_pembuat, isi, tanggal_pembuatan)
            VALUES (?,?,?,NOW())";
    $stmt = $this->con->prepare($sql);
    $stmt->bind_param("iss", $idthread, $username, $isi);
    return $stmt->execute();
}


    public function getChat($idthread, $last_id){
        $sql = "SELECT 
                    c.idchat,
                    c.isi,
                    c.tanggal_pembuatan,
                    c.username_pembuat,
                    IFNULL(m.nama, d.nama) AS nama_pengirim
                FROM chat c
                JOIN akun a ON c.username_pembuat = a.username
                LEFT JOIN mahasiswa m ON a.nrp_mahasiswa = m.nrp
                LEFT JOIN dosen d ON a.npk_dosen = d.npk
                WHERE c.idthread=? AND c.idchat > ?
                ORDER BY c.idchat ASC";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("ii", $idthread, $last_id);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>
