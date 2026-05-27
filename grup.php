<?php
require_once("parent.php");

class grup extends orangtua {

    public function __construct(){
        parent::__construct();
    }

    public function selectAllMahasiswa(){
        $sql = "SELECT nrp, nama FROM mahasiswa ORDER BY nama ASC";
        return $this->con->query($sql);
    }

    public function insertGrup($username_pembuat, $nama_grup, $kode){
        $sql = "INSERT INTO grup(username_pembuat, nama, deskripsi, tanggal_pembentukan, jenis, kode_pendaftaran)
                VALUES(?, ?, '', NOW(), 'Publik', ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("sss", $username_pembuat, $nama_grup, $kode);
        $stmt->execute();
        $insert_id = $this->con->insert_id;
        $stmt->close();
        return $insert_id;
    }

    public function selectGrup($idgrup){
        $sql = "SELECT * FROM grup WHERE idgrup=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res;
    }

    public function updateGrup($idgrup, $nama, $deskripsi, $jenis){
        $sql = "UPDATE grup SET nama=?, deskripsi=?, jenis=? WHERE idgrup=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("sssi", $nama, $deskripsi, $jenis, $idgrup);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteAllMember($idgrup){
        $sql = "DELETE FROM member_grup WHERE idgrup=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function insertMember($idgrup, $username){
        $sql = "INSERT INTO member_grup(idgrup, username) VALUES(?, ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("is", $idgrup, $username);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getUsernameMahasiswa($nrp){
        $sql = "SELECT username FROM akun WHERE nrp_mahasiswa=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $nrp);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res;
    }

    public function selectMember($idgrup){
        $sql = "SELECT a.nrp_mahasiswa AS nrp, m.nama
                FROM member_grup mg
                JOIN akun a ON mg.username = a.username
                JOIN mahasiswa m ON a.nrp_mahasiswa = m.nrp
                WHERE mg.idgrup = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function selectGrupByDosen($username_pembuat){
        $sql = "SELECT idgrup, nama, deskripsi, jenis, tanggal_pembentukan, kode_pendaftaran
                FROM grup WHERE username_pembuat = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $username_pembuat);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function selectGrupIkutMahasiswa($username){
        $sql = "SELECT g.idgrup, g.nama, g.jenis, g.kode_pendaftaran
                FROM member_grup mg
                JOIN grup g ON mg.idgrup = g.idgrup
                WHERE mg.username = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function selectGrupByKode($kode){
        $sql = "SELECT * FROM grup WHERE kode_pendaftaran=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $kode);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res;
    }

    public function checkJoin($idgrup, $username){
        $sql = "SELECT * FROM member_grup WHERE idgrup=? AND username=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("is", $idgrup, $username);
        $stmt->execute();
        $res = $stmt->get_result()->num_rows;
        $stmt->close();
        return $res > 0;
    }

    public function exitGrup($idgrup, $username){
        $sql = "DELETE FROM member_grup WHERE idgrup=? AND username=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("is", $idgrup, $username);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function selectMemberByGroup($idgrup){
        $sql = "SELECT mg.username, a.nrp_mahasiswa AS nrp, a.npk_dosen AS npk FROM member_grup mg JOIN akun a ON mg.username = a.username WHERE mg.idgrup = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function ambilIdGrupByKode($kode){
        $sql = "SELECT idgrup FROM grup WHERE kode_pendaftaran = ?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $kode);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($res) return $res['idgrup'];
        return null;
    }

    public function selectGrupPrivatMahasiswa($username) {
        $sql = "SELECT g.idgrup, g.nama, g.jenis 
                FROM grup g
                JOIN member_grup m ON g.idgrup = m.idgrup
                WHERE m.username = ?
                AND g.jenis = 'Privat'";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function selectGrupPublik() {
        $sql = "SELECT idgrup, nama, jenis, kode_pendaftaran 
                FROM grup 
                WHERE jenis = 'Publik'";
        return $this->con->query($sql);
    }

    public function selectGrupPublikBelumIkut($username){
        $sql = "SELECT g.idgrup, g.nama, g.jenis, g.kode_pendaftaran
                FROM grup g
                WHERE g.jenis = 'Publik'
                AND g.idgrup NOT IN (
                    SELECT idgrup FROM member_grup WHERE username = ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result();
    }

    //event
    public function insertEvent($idgrup, $judul, $slug, $tanggal, $keterangan, $jenis, $poster){
        $sql = "INSERT INTO event 
                (idgrup, judul, `judul-slug`, tanggal, keterangan, jenis, poster_extension)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("issssss", $idgrup, $judul, $slug, $tanggal, $keterangan, $jenis, $poster);
        $ok = $stmt->execute();

        if($ok){
            $id = $this->con->insert_id;  // ini buat ambil ID event asli
        } else {
            $id = false;
        }
        $stmt->close();
        return $id;   // kembalikan ke id
    }

    public function updateEvent($idevent, $judul, $slug, $tanggal, $keterangan, $jenis, $poster){
        $sql = "UPDATE event SET judul=?, `judul-slug`=?, tanggal=?, keterangan=?, jenis=?, poster_extension=?
                WHERE idevent=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("ssssssi", $judul, $slug, $tanggal, $keterangan, $jenis, $poster, $idevent);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function deleteEvent($idevent){
        $sql = "DELETE FROM event WHERE idevent=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idevent);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function selectEventByGrup($idgrup){
        $sql = "SELECT idevent,idgrup,judul, `judul-slug` AS judul_slug, tanggal, keterangan, jenis, poster_extension
            FROM event WHERE idgrup = ? ORDER BY tanggal DESC";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("i", $idgrup);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function selectEventByDosen($username){
        $sql = " SELECT e.idevent, e.judul, e.`judul-slug`, e.tanggal, e.keterangan, e.jenis AS jenis_event,
                e.poster_extension, g.idgrup, g.nama AS nama_grup
            FROM event e JOIN grup g ON e.idgrup = g.idgrup
            WHERE g.username_pembuat = ? ORDER BY e.tanggal DESC";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result();
    }

    //tambahan buat dosen

    public function selectAllDosen(){
        $sql = "SELECT npk, nama FROM dosen ORDER BY nama ASC";
        return $this->con->query($sql);
    }

    public function getUsernameDosen($npk){
        $sql = "SELECT username FROM akun WHERE npk_dosen=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $npk);
        $stmt->execute();
        $res = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $res;
    }
}
?>
