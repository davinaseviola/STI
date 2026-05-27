<?php
require_once("parent.php");

class akun extends orangtua {

	public function __construct(){
        parent::__construct();
    }
    public function login($username, $password) {

        $sql = "SELECT * FROM akun WHERE username=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        if (!$row) {
            return ["status" => "error", "msg" => "User tidak ditemukan"];
        }

        if (!password_verify($password, $row['password'])) {
            return ["status" => "error", "msg" => "Password salah"];
        }

        if ($row['isadmin'] == 1) {
            $role = "admin";
        }
        else if (!is_null($row['npk_dosen']) && $row['npk_dosen'] !== "") {
            $role = "dosen";
        }
        else if (!is_null($row['nrp_mahasiswa']) && $row['nrp_mahasiswa'] !== "") {
            $role = "mahasiswa";
        }
        else {
            $role = "";
        }

        return [
            "status" => "success",
            "data" => [
                "username" => $row['username'],
                "role" => $role,
                "isadmin" => $row['isadmin'],
                "npk_dosen" => $row['npk_dosen'],
                "nrp_mahasiswa" => $row['nrp_mahasiswa']
            ]
        ];
    }

    public function changePassword($username, $old_pass, $new_pass, $confirm_pass) {

    	if ($new_pass !== $confirm_pass) {
        	return "Password baru & konfirmasi tidak sama";
    	}

        // ambil password lama
        $sql = "SELECT password FROM akun WHERE username=?";
        $stmt = $this->con->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if (!$row) {
            return "User tidak ditemukan";
        }

        if (!password_verify($old_pass, $row['password'])) {
            return "Password lama salah";
        }

        $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $sql_update = "UPDATE akun SET password=? WHERE username=?";
        $stmt_update = $this->con->prepare($sql_update);
        $stmt_update->bind_param("ss", $new_hash, $username);

        if ($stmt_update->execute()) {
            return "Password berhasil diubah";
        } else {
            return "Gagal mengubah password";
        }
    }
}

?>