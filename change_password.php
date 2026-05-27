<?php
require_once("session.php");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Change Password</title>
    <style>
        body {
        font-family: Arial, sans-serif;
        background-color: #f2f2f2;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 350px;
        background: #fff;
        margin: 80px auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 6px;
    }

    h2 {
        margin-bottom: 20px;
        color: #333;
        text-align: left;
        margin-left: 70px;
    }

    .form-group {
        margin-bottom: 10px;
    }

    label {
        display: inline-block;
        width: 130px;
        font-size: 14px;
        color: #333;
        margin-left: 10px;
        font-weight: bold;
    }

    input[type="text"],
    input[type="password"],
    select {
        width: 180px;
        padding: 5px;
        margin: 4px 0;
        border: 1px solid #aaa;
        border-radius: 4px;
        font-size: 13px;
    }

    input[type="submit"] {
        width: 21%;
        padding: 8px;
        margin-top: 10px;
        margin-left: 10px;
        background-color: #4CAF50;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }

    a {
		display: block;
		margin-top: 10px;
		margin-left: 110px;
		font-size: 13px;
		color: #007bff;
		text-decoration: none;
	}

	a:hover {
		text-decoration: underline;
	}

    .message {
        margin-bottom: 15px;
        color: green;
    }

    .error {
        color: red;
    }
    </style>
</head>
<body>
<h2>Change Password</h2>

<?php
if (isset($_GET['msg'])) {
    echo "<p class='message'>" . htmlspecialchars($_GET['msg']) . "</p>";
}
if (isset($_GET['error'])) {
    echo "<p class='error'>" . htmlspecialchars($_GET['error']) . "</p>";
}
?>

<form method="post" action="change_password_proses.php">
    <div class="form-group">
        <label for="old_pass">Password Lama:</label>
        <input type="password" name="old_pass" id="old_pass" required>
    </div>

    <div class="form-group">
        <label for="new_pass">Password Baru:</label>
        <input type="password" name="new_pass" id="new_pass" required>
    </div>

    <div class="form-group">
        <label for="confirm_pass">RePassword:</label>
        <input type="password" name="confirm_pass" id="confirm_pass" required>
    </div>

    <input type="submit" value="Ganti Password">
</form>
<a href = "dashboard.php"> Back To Dashboard </a>
</body>
</html>
