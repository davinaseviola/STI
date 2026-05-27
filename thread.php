<?php
require_once("parent.php");

class thread extends orangtua {

    public function __construct(){
        parent::__construct();
    }

    public function createThread($idgrup, $username){
        $sql = "INSERT INTO thread (idgrup, username_pembuat, status, tanggal_pembuatan)
                VALUES (?, ?, 'open', NOW())";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("is", $idgrup, $username);
        return $stmt->execute();
    }

    public function getThreadByGrup($idgrup){
        $sql = "SELECT * FROM thread
                WHERE idgrup=?
                ORDER BY tanggal_pembuatan DESC";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getThreadById($idthread){
        $sql = "SELECT * FROM thread WHERE idthread=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idthread);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /* ================= TAMBAHAN ================= */

    public function getStatusThread($idthread){
        $sql = "SELECT status FROM thread WHERE idthread=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idthread);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row['status'];
    }

    public function openThread($idthread, $username){
        $sql = "UPDATE thread
                SET status='open'
                WHERE idthread=? AND username_pembuat=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("is", $idthread, $username);
        return $stmt->execute();
    }

    public function closeThread($idthread, $username){
        $sql = "UPDATE thread
                SET status='close'
                WHERE idthread=? AND username_pembuat=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("is", $idthread, $username);
        return $stmt->execute();
    }
}
?>
