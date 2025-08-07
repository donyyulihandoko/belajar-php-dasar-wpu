<?php 
if(!isset($_GET["nama"]) ||
   !isset($_GET["nik"]) ||
   !isset($_GET["jeniskelamin"]) ||
   !isset($_GET["agama"]) ||
   !isset($_GET["foto"])
){
    // redirect
    header("Location: get.php");
    exit;


}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Penduduk</title>
</head>
<body>
    <h1>Profile Penduduk</h1>
    <ul>
        <li><img src="img/<?= $_GET["foto"];?>"></li>
        <li><?= $_GET["nik"]; ?></li>
        <li><?= $_GET["nama"]; ?></li>
        <li><?= $_GET["jeniskelamin"]; ?></li>
        <li><?= $_GET["agama"]; ?></li>
    </ul>

    <a href="get.php">Kembali Ke Halaman Sebelumya</a>
</body>
</html>