<?php
	require_once ("session.php");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title></title>
</head>
<body>
	<?php
		if (isset($_GET['submit'])) {
			$nama = $_GET['nama'];

			if (isset($_SESSION['nama'])) {
				$selisih = strtotime("now") - $_SESSION['lastsubmit'];


				if ($selisih <= 60) {
					echo "$nama ditolak.<br><br>";
				}
				else {
					$_SESSION['nama'] = $nama;
					$_SESSION['lastsubmit'] = strtotime("now");

					echo "$nama berhasil di submit.<br><br>";
				}
			}
			else {
				$_SESSION['nama'] = $nama;
				$_SESSION['lastsubmit'] = strtotime("now");

				echo "$nama berhasil di submit.<br><br>";
			}
		}
	?>
	<form method="get" action="">
		<input type="text" name="nama">
		<input type="submit" name="submit" value="Kirim">		
	</form>
</body>
</html>