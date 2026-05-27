    <?php
session_start();
require_once("grup.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != "mahasiswa") {
    header("Location: index.php");
    exit();
}

$obj = new grup();
$username = $_SESSION['username'];

// PROSES JOIN GRUP
if (isset($_POST['join'])) {
    $kode = trim($_POST['kode']);
    $idgrup = $obj->ambilIdGrupByKode($kode);

    if ($idgrup == null) {
        header("Location: dashboardMahasiswa.php?msg=invalid");
        exit;
    }

    if ($obj->checkJoin($idgrup, $username)) {
        header("Location: dashboardMahasiswa.php?msg=already");
        exit;
    }

    $obj->insertMember($idgrup, $username);
    header("Location: dashboardMahasiswa.php?msg=success");
    exit;
}

// PROSES LEAVE GRUP
if (isset($_GET['leave'])) {
    $idg = intval($_GET['leave']);
    $obj->exitGrup($idg, $username);

    header("Location: dashboardMahasiswa.php?msg=left");
    exit;
}
?>
