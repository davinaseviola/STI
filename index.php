<?php
    session_start();
    require_once("akun.php");

// Jika user sudah login, redirect sesuai role
if (isset($_SESSION['username']) && isset($_SESSION['role'])) {

    if ($_SESSION['role'] == "admin") {
        header("Location: home.php");
        exit();
    }
    elseif ($_SESSION['role'] == "dosen") {
        header("Location: dashboard.php");
        exit();
    }
    elseif ($_SESSION['role'] == "mahasiswa") {
        header("Location: dashboardMahasiswa.php");
        exit();
    }
}

// Login proses
$err = "";
if (isset($_POST['submit'])) {
    $akun = new akun();
    $result = $akun->login(trim($_POST['user']), $_POST['pass']);

        if ($result['status'] == "success") {

            $_SESSION['username'] = $result['data']['username'];
            $_SESSION['role'] = $result['data']['role'];
            $_SESSION['isadmin'] = $result['data']['isadmin'];
            $_SESSION['npk_dosen'] = $result['data']['npk_dosen'];
            $_SESSION['nrp_mahasiswa'] = $result['data']['nrp_mahasiswa'];
            $_SESSION['last_login'] = time();

            // Redirect sesuai role
            if ($_SESSION['role'] == "admin") {
                header("Location: home.php");
                exit();
            }
            elseif ($_SESSION['role'] == "dosen") {
                header("Location: dashboard.php");
                exit();
            }
            elseif ($_SESSION['role'] == "mahasiswa") {
                header("Location: dashboardMahasiswa.php");
                exit();
            }

        } else {
            $err = $result['msg'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Sistem</title>

    <style>
        /* ===== THEME VARIABLES ===== */
        :root{
            --bg:#f2f2f2;
            --container-bg:#fff;
            --text-color:#000;
            --border-color:#ccc;
            --input-bg:#fff;
            --input-border:#aaa;
            --btn-bg:#4CAF50;
            --btn-hover:#45a049;
        }

        /* ===== DARK MODE ===== */
        @media (prefers-color-scheme: dark){
            :root{
                --bg:#121212;
                --container-bg:#1e1e1e;
                --text-color:#f1f1f1;
                --border-color:#555;
                --input-bg:#2a2a2a;
                --input-border:#666;
                --btn-bg:#1e7d1e;
                --btn-hover:#2e8b2e;
            }
        }

        /* ===== BASE STYLE ===== */
        body {
            font-family: Arial, sans-serif;
            background-color: var(--bg);
            color: var(--text-color);
            margin: 0;
            padding: 0;
        }

        .container {
            width: 300px;
            background: var(--container-bg);
            margin: 100px auto;
            padding: 20px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
        }

        h2 { 
            text-align:center; 
            margin-bottom:20px; 
        }

        label { 
            display:block; 
            margin-bottom:5px; 
            font-weight:bold; 
        }

        input[type="text"], input[type="password"] {
            width: 95%; 
            padding: 8px; 
            margin-bottom:15px;
            border:1px solid var(--input-border); 
            border-radius:4px;
            background: var(--input-bg);
            color: var(--text-color);
        }

        input[type="submit"] {
            width: 95%; 
            padding: 10px; 
            background: var(--btn-bg);
            border:none; 
            color:white; 
            border-radius:4px; 
            cursor:pointer;
        }

        input[type="submit"]:hover { 
            background: var(--btn-hover); 
        }

        .error { 
            color:red; 
            margin-bottom:15px; 
            text-align:center; 
        }

    </style>

</head>
<body>

<div class="container">
    <h2>LOGIN</h2>

    <form method="POST" action="">
        <label>Username</label>
        <input type="text" name="user" required>

        <label>Password</label>
        <input type="password" name="pass" required>

        <input type="submit" name="submit" value="Login">
    </form>
</div>

</body>
</html>
