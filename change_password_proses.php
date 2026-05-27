<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Change Password Proses</title>
</head>
<body>
<?php
    require_once("session.php"); 
    require_once("akun.php"); 

    $akun = new akun();
    $status = $akun->changePassword(
    $_SESSION['username'],
    $_POST['old_pass'],
    $_POST['new_pass'],
    $_POST['confirm_pass']);

    if ($status === "Password baru & konfirmasi tidak sama") {
        echo "<p style='color:red'>$status</p>";
        echo '<a href="change_password.php">Back</a>';
    } 
    elseif ($status === "Password lama salah") {
        echo "<p style='color:red'>$status</p>";
        echo '<a href="change_password.php">Back</a>';
    } 
    elseif ($status === "Password berhasil diubah") {
        echo "<p style='color:green'>$status</p>";
    } 
    else {
        echo "<p style='color:red'>$status</p>";
    }
?>

<br><br>
<a href="index.php">Back to Dashboard</a>
</body>
</html>
