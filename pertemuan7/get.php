<?php 
$residents = [
    [
      "nik" => "352118189060",
      "nama" => "Dony Yuli Handoko",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "dony.jpg"
    ]  ,
    [
      "nik" => "352118189061",
      "nama" => "Muhammad Ar Rijal Abdurrahman",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "rijal.jpg"
    ]  ,
    [
      "nik" => "352118189062",
      "nama" => "Muhammad Ali Abdullah",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "ali.jpg"
    ]  ,
    [
      "nik" => "352118189063",
      "nama" => "Zahrottusyita Amaturahman",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "zahro.jpg"
    ]  ,
    [
      "nik" => "352118189064",
      "nama" => "Mutiah Amaturrahman",
      "jeniskelamin" => "Perempuan",
      "agama" => "Islam",
      "foto" => "mutiah.jpg"
    ]  ,
    [
      "nik" => "352118189065",
      "nama" => "Yuda Istivarino",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "yuda.jpg"
    ]  ,
    [
      "nik" => "352118189060",
      "nama" => "Ahmad Dhani Prasetyo",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "dony.jpeg"
    ]  ,
    [
      "nik" => "352118189060",
      "nama" => "Muhammad Alwi Abdullah",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "paijo.jpg"
    ]  ,
    [
      "nik" => "352118189060",
      "nama" => "Muhammad Hasan Abdurrahman",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "dika.jpg"
    ] ,
    [
      "nik" => "352118189060",
      "nama" => "Muhammad Husein Abdullah",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "husein.jpg"
    ]  ,
    [
      "nik" => "352118189060",
      "nama" => "Ahmad Rijal RIfai",
      "jeniskelamin" => "Laki-laki",
      "agama" => "Islam",
      "foto" => "Ahmad.jpg"
    ]  
  ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GET</title>
</head>
<body>
    <h1>Daftar Penduduk</h1>
    <?php foreach($residents as $resident):?>
        <ul>
            <li>
               <a href="profile.php?nik=<?= $resident["nik"]; ?>&nama=<?= $resident["nama"]; ?>
               &jeniskelamin=<?= $resident["jeniskelamin"]; ?>&agama=<?= $resident["agama"]; ?>&foto=<?= $resident["foto"]; ?>"><?= $resident["nama"];?></a>
            </li>
        </ul>
    <?php endforeach; ?>

    
</body>
</html>