<?php 

// komentar
// komentar banyak 
// baris
// komentar digunakan untuk ......

// Standar Output
// 1. echo, print
// 2. print_r , var_dumb (dipakai untuk tahap development / debbunging)

// echo "Dony Yuli Handoko";
// print "Dony Yuli Handoko";
// print_r ("Dony Yuli Handoko");
// var_dump ("Dony Yuli Handoko");

// Penulisan sintaks php
// 1. PHP dalam HTML
// 2. HTML dalam PHP

// variabel dan tipe data
// variabel
$nama = "YUDA";
$nama1 = "Dony_AE";

// operator 
// 1. Operator aritmatika
echo 1 + 1;

// 2. Operator Penggabung String / concatenation / concat (.)
echo $nama." ".$nama1;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar PHP</title>
</head>
<body>
    <!-- contoh php di dalam tag html -->
   <h1>Halo, Selamat Datang <?php echo $nama; ?></h1>
   <p>Ini adalah <?= $nama1; ?></p>
   <br>
   <!-- Contoh html di dalam tag php -->
   <!-- penulisan sepeerti ini tidak disarankan -->
   <?php echo "<h1>Hallo, Selamat Datang Dony</h1>"
    ?>
</body>
</html>