<?php
require_once("parent.php");

class dosen extends orangtua {

    public function __construct(){
        parent::__construct();
    }

    public function insertDosen($npk, $nama, $foto_extension){
        $sql = "INSERT INTO dosen(npk,nama,foto_extension) VALUES(?,?,?)";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("sss", $npk, $nama, $foto_extension);
        $stmt->execute();
        return $stmt;
    }

    public function selectDosen($start="", $perpage=""){
        if($start === ""){
            $sql = "SELECT * FROM dosen";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $sql = "SELECT * FROM dosen LIMIT ?,?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ii", $start, $perpage);
            $stmt->execute();
            $result = $stmt->get_result();
        }
        return $result;
    }

    public function selectDosenByNpk($npk) {
        $sql = "SELECT * FROM dosen WHERE npk=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $npk);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateDosen($npk, $nama, $foto_extension){
        $sql = "UPDATE dosen SET nama=?, foto_extension=? WHERE npk=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("sss", $nama, $foto_extension, $npk);
        $stmt->execute();
        return $stmt;
    }

    public function updateNamaDosen($npk, $nama) {
        $sql = "UPDATE dosen SET nama=? WHERE npk=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("ss", $nama, $npk);
        return $stmt->execute();
    }

    public function deleteDosen($npk){
        $sql = "DELETE FROM dosen WHERE npk=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $npk);
        $stmt->execute();
        return $stmt;
    }
    
    public function insertAkunDosen($username, $password, $npk) {
        $hash_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO akun(username, password, npk_dosen, isadmin) VALUES (?, ?, ?, 0)";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("sss", $username, $hash_password, $npk);
        $stmt->execute();
        return $stmt;
    }
    public function deleteAkunDosen($npk) {
        $sql = "DELETE FROM akun WHERE npk_dosen=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $npk);
        $stmt->execute();
        return $stmt;
    }
}
?>
