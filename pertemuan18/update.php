<?php 
session_start();
// jika user belum login maka tendang kembali ke halaman login
if( !isset($_SESSION["login"]) ){
    header("Location: login.php");
    exit;   

}
require 'functions.php';

//  ambil data dari id
$id = $_GET["id"];
$mhs = query("SELECT * FROM mahasiswa WHERE id = $id")[0];

// cek apakah tombol submit sudah dipencet
if( (isset($_POST["submit"]))){
//  cek apakah data berhasil ditambahkan atau tidak
    if( ubah($_POST) > 0){
        echo "
            <script>
                alert('Data Berhasil DiUpdate');
                document.location.href = 'index.php';
            </script>
            ";
    }else{
        echo "
        <script>
            alert('Data Gagal DiUpdate');
            document.location.href = 'index.php';
        </script>
        ";
    }
    
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data Mahasiswa</title>
</head>
<body>
    <h1>Update Data Mahasiswa</h1>
    <form action="" method="post" enctype ="multipart/form-data">

                <input type="hidden" name="id" value ="<?= $mhs["id"];?>">
                <input type="hidden" name="gambarlama" value ="<?= $mhs["gambar"];?>" >
        <ul>
            <li>
                <label for="nim">NIM : </label>
                <input type="text" name="nim" id="nim" required value ="<?= $mhs["nim"];?>">
            </li>
            <li>
                <label for="nama">Nama : </label>
                <input type="text" name="nama" id="nama" required value ="<?= $mhs["nama"];?>">
            </li>
            <li>
                <label for="email">Email : </label>
                <input type="email" name="email" id="email" required value ="<?= $mhs["email"];?>">
            </li>
            <li>
                <label for="jurusan">Jurusan : </label>
                <input type="text" name="jurusan" id="jurusan" required value ="<?= $mhs["jurusan"];?>">
            </li>
            <li>
                <label for="gambar">Gambar : </label>
                <img src="img/<?=  $mhs["gambar"];?>" width="40"> <br>
                <input type="file" name="gambar" id="gambar" >
            </li>
            <li>
                <button class="submit" name="submit">Update Data</button>
            </li>
        </ul>


    </form>
    <a href="index.php">Kembali</a>
</body>
</html>