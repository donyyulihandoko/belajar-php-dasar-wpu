<?php 
session_start();
// jika user belum login maka tendang kembali ke halaman login
if( !isset($_SESSION["login"]) ){
    header("Location: login.php");
    exit;   

}
require 'functions.php';

// pagination
// konfigurasi pagination
$JumlahDataPerHalaman = 2;
// function count untuk menghitung jumlah semua data
$JumlahData = count(query("SELECT * FROM mahasiswa"));
// funtion ceil untuk membulatkan angka pembagian ke atas
$JumlahHalaman = ceil($JumlahData / $JumlahDataPerHalaman);
// memakai operator ternary
$HalamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
// untuk mencari awal data
$AwalData = ($JumlahDataPerHalaman * $HalamanAktif) - $JumlahDataPerHalaman;

// panngil function query
$mahasiswa = query("SELECT * FROM mahasiswa LIMIT $AwalData, $JumlahDataPerHalaman");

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
    autocomplete="off" autofocus>
    <button type="submit" name="cari">Cari</button>
</form>

<!-- navigasi pagination -->

<!-- membuat tanda panah untuk previous halaman -->
    <?php if($HalamanAktif > 1) : ?>
        <a href="?halaman=<?= $HalamanAktif - 1  ?> ">&laquo</a>
    <?php endif; ?>

    <?php for($i=1; $i<=$JumlahHalaman; $i++) : ?>
        <!-- untuk pindah ke halaman yang sama dengan menggunakan operator tennary -->
        <!-- untuk memberi tanda halaman yang aktif -->
        <?php if($i == $HalamanAktif) : ?>
            <a href="?halaman= <?= $i;?> " style = "font-wight : bold; color : red;"><?=  $i;?></a>
        <?php else : ?>
            <a href="?halaman= <?= $i;?> "><?=  $i;?></a>
        <?php endif;?>
    <?php endfor; ?>

        <!-- membuat tanda panah untuk next halaman -->
    <?php if($HalamanAktif < $JumlahHalaman) : ?>
        <a href="?halaman=<?= $HalamanAktif + 1  ?> ">&raquo</a>
    <?php endif; ?>

<br>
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

    <a href="logout.php">Logout</a>
</body>
</html>