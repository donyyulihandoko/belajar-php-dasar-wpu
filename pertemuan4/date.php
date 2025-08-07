<?php 
// date (untuk menampilkan tanggal dalam format terentu)
//    echo date("l,d-M-Y");

// time
// UNIX Timestamp / EPOCH time
 // detik yang sudah berlaku sejak 1 Januari 1970
// echo time();

// echo date("l, d M Y", time()- 60*60*24*103);

// mktime (membuat sendiri detik)
// memiliki 6 parameter
// mktime(0,0,0,0,0,0);
// jam, menit, detik, bulan, tanggal, tahun
// echo date("l", mktime(0,0,0,18,07,2000));

// strtotime
echo date("l",strtotime("18 jul 2000"));
?>