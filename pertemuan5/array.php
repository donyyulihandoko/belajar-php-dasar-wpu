<?php 
// array
// variabel yang dapat memiliki banyak nilai
// array adalah pasangan key dan value
// key adalah index yang dimulai dari 0
// membuat array
// cara lama
$hari = array("Senin", "Selasa", "Rabu");
// cara baru
$bulan = ["Januari", "Februari"];
// element pada array boleh beda tipe data
$arr1 = ["tulisan" , 123, false]; 

// cara menampilkan array
// var_dumb() / print_r()
// var_dump($bulan);
// echo "<br>";
// print_r($hari);
// echo "<br>";
// // menampilkan 1 element pada arry
// echo $arr1[1];

// menambahkan element baru pada array (ditengah coding)
$hari[] = "Kamis";
$hari[] = "Jum'at";
var_dump($hari);
?>