<?php 
session_start();
// jika user belum login maka tendang kembali ke halaman login
if( !isset($_SESSION["login"]) ){
    header("Location: login.php");
    exit;   

}
require 'functions.php';
// panngil function query
$mahasiswa = query("SELECT * FROM mahasiswa");

// ketika tombol cari ditekan
if( isset($_POST["cari"]) ){
    $mahasiswa = cari($_POST["keyword"]);

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Admin</title>
</head>
<body>
    <h1>Tabel Mahasiswa</h1>
<a href="tambah.php">Tambah Data Mahasiswa</a>
<br><br>
<form action="" method="post">
    <input type="text" name="keyword" size="40" placeholder="Masukan Keyword Pencarian" 
    autocomplete="off" autofocus id="keyword">
    <button type="submit" name="cari" id="tombol-cari">Cari</button>
</form>
<br>
<div id="container">
    <table border = "1" cellpadding = "10" cellspacing = "0">
        <tr>
            <th>No.</th>
            <th>Aksi</th>
            <th>Gambar</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jurusan</th>
        </tr>
    <?php $id = 1; ?>
    <?php foreach ($mahasiswa as $row) : ?>
        <tr>
            <td><?= $id;?></td>
            <td><a href="update.php?id=<?= $row["id"];?>">Update</a> | 
                <a href="hapus.php?id=<?= $row["id"];?>" onclick = "
                return confirm('Apakah Anda Akan Menghapus Data Ini?')">Delete</a>
            </td>
            <td><img src="img/<?= $row["gambar"];?>" width="50"></td>
            <td><?= $row["nim"];?></td>
            <td><?= $row["nama"];?></td>
            <td><?= $row["email"];?></td>
            <td><?= $row["jurusan"];?></td>
        </tr>
    <?php $id++; ?>
    <?php endforeach; ?>

    </table>
</div>

    <a href="logout.php">Logout</a>

    <script src="js/script.js"></script>
</body>
</html>