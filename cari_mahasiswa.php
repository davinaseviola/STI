<?php
  require_once("data.php");
  require_once("mahasiswa.php");

  $q = trim($_GET['q'] ?? '');
  if($q === '') exit;

  $mhs = new mahasiswa();
  $res = $mhs->cariMahasiswa($q);

  while($r = $res->fetch_assoc()){
      $nrp = htmlspecialchars($r['nrp']);
      $nama = htmlspecialchars($r['nama']);
      echo "<div><span>$nrp - $nama</span>
            <button class='btnTambahCari' data-nrp='$nrp' data-nama='$nama'>Tambah</button></div>";
  }
?>
