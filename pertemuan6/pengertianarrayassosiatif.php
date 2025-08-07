<?php 
// array assosiative
// pengertian sama dengan array numerik, kecuali
// key-nya adalah string dan kita buat sendiri 
// contoh

$mahasiswa = [
    [
    "nama" => "Dony Yuli Handoko",
    "nrp" => "2055201073",
    "jurusan" => "Teknik Informatika",
    "email" => "dony@gmail.com",
    
    ],
    [
        "nama" => "Rijal Abdurrahman",
        "nrp" => "2055201074",
        "jurusan" => "Teknik Informatika",
        "email" => "rijal@gmail.com",
        
    ],
    [
        "nama" => "Ali Abdullah",
        "nrp" => "2055201075",
        "jurusan" => "Teknik Informatika",
        "email" => "ali@gmail.com",
        
    ],

];
// cara menampilkan
echo $mahasiswa[2]["nama"];
?>