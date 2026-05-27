<?php
require_once("parent.php");

class mahasiswa extends orangtua {

    public function __construct(){
        parent::__construct();
    }

    public function insertMahasiswa($nrp, $nama, $gender, $tgl_lahir, $angkatan, $foto_extention){
        $sql = "INSERT INTO mahasiswa(nrp,nama,gender,tanggal_lahir,angkatan,foto_extention) 
                VALUES(?,?,?,?,?,?)";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("ssssss", $nrp, $nama, $gender, $tgl_lahir, $angkatan, $foto_extention);
        $stmt->execute(); 
        return $stmt;
    }

    public function selectMahasiswa($start="", $perpage=""){
        if($start === ""){
            $sql = "SELECT * FROM mahasiswa";
            $stmt = $this->con->prepare($sql);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $sql = "SELECT * FROM mahasiswa LIMIT ?,?";
            $stmt = $this->con->prepare($sql);
            $stmt->bind_param("ii", $start, $perpage);
            $stmt->execute();
            $result = $stmt->get_result();
        }
        return $result;
    }

    public function selectMahasiswaByNrp($nrp) {
        $sql = "SELECT * FROM mahasiswa WHERE nrp=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $nrp);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updateMahasiswa($nrp, $nama, $gender, $tgl_lahir, $angkatan, $foto_extention){
        $sql = "UPDATE mahasiswa 
                   SET nama=?, gender=?, tanggal_lahir=?, angkatan=?, foto_extention=? 
                 WHERE nrp=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("ssssss", $nama, $gender, $tgl_lahir, $angkatan, $foto_extention, $nrp);
        $stmt->execute();
        return $stmt;
    }

    public function updateMahasiswaTanpaFoto($nrp, $nama, $gender, $tgl_lahir, $angkatan){
    $sql = "UPDATE mahasiswa 
               SET nama=?, gender=?, tanggal_lahir=?, angkatan=? 
             WHERE nrp=?";
    $stmt = $this->con->prepare($sql);
    $stmt->bind_param("sssss", $nama, $gender, $tgl_lahir, $angkatan, $nrp);
    $stmt->execute();
    return $stmt;
    }

    public function deleteMahasiswa($nrp){
        $sql = "DELETE FROM mahasiswa WHERE nrp=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $nrp);
        $stmt->execute();
        return $stmt;
    }

    public function insertAkunMahasiswa($username, $password, $nrp) {
        $hash_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO akun(username, password, nrp_mahasiswa, isadmin) VALUES (?, ?, ?, 0)";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("sss", $username, $hash_password, $nrp);
        $stmt->execute();
        return $stmt;
    }

    public function deleteAkunMahasiswa($nrp) {
        $sql = "DELETE FROM akun WHERE nrp_mahasiswa=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $nrp);
        $stmt->execute();
        return $stmt;
    }

    public function cariMahasiswa($keyword) {
        $qsql = "%".$keyword."%";
        $sql = "SELECT nrp, nama FROM mahasiswa WHERE nrp LIKE ? OR nama LIKE ? ORDER BY nama ASC LIMIT 10";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("ss", $qsql, $qsql);
        $stmt->execute();
        return $stmt->get_result();
    }

}
?>
