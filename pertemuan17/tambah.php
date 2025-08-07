<?php 
session_start();
// jika user belum login maka tendang kembali ke halaman login
if( !isset($_SESSION["login"]) ){
    header("Location: login.php");
    exit;   

}
require 'functions.php';
// cek apakah tombol submit sudah dipencet
if( (isset($_POST["submit"]))){
   
//  cek apakah data berhasil ditambahkan atau tidak
    if( tambah($_POST) > 0){
        echo "
            <script>
                alert('Data Berhasil Ditambahkan');
                document.location.href = 'index.php';
            </script>
            ";
    }else{
        echo "
        <script>
            alert('Data Gagal Ditambahkan');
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
    <title>Tambah Data Mahasiswa</title>
</head>
<body>
    <h1>Tambah Data Mahasiswa</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <ul>
            <li>
                <label for="nim">NIM : </label>
                <input type="text" name="nim" id="nim" required>
            </li>
            <li>
                <label for="nama">Nama : </label>
                <input type="text" name="nama" id="nama" required >
            </li>
            <li>
                <label for="email">Email : </label>
                <input type="email" name="email" id="email" required>
            </li>
            <li>
                <label for="jurusan">Jurusan : </label>
                <input type="text" name="jurusan" id="jurusan" required>
            </li>
            <li>
                <label for="gambar">Gambar : </label>
                <input type="file" name="gambar" id="gambar" >
            </li>
            <li>
                <button class="submit" name="submit">Tambah Data</button>
            </li>
        </ul>


    </form>
    <a href="index.php">Kembali</a>
</body>
</html>