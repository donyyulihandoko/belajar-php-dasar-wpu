<?php 
$studens = [
    [ 
        "nim" => "2055201073", 
        "jurusan" => "Teknik Informatika", 
        "email" => "dony@gmail.com",
        "nama" => "Dony Yuli Handoko",
        "gambar" => "dika.jpg"
    ],
    [
        "nama" => "Rijal Abdurrahman",
        "nim" => "2055201074", 
        "jurusan" => "Teknik Informatika", 
        "email" => "rijal@gmail.com",
        "gambar" => "paijo.jpg"
    ],
    [
        "nama" => "Ali Abdullah",
        "nim" => "2055201075", 
        "jurusan" => "Teknik Informatika", 
        "email" => "ali@gmail.com",
        "gambar" => "dony.jpg"
    ],
    [
        "nama" => "Mutiah Amaturrahman",
        "nim" => "2055201073", 
        "jurusan" => "Teknik Informatika", 
        "email" => "mutiah@gmail.com",
        "gambar" => "paijo.jpg"

    ],
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerapan Araay Multidimensi</title>
</head>
<body>
    <h1>Dafar Mahasiswa</h1>
    <?php foreach($studens as $studen) : ?>
    <ul>
        <li>
            <img src="img/<?= $studen["gambar"];?>">
        </li>
        <li><?= $studen["nama"];?></li>
        <li><?= $studen["nim"];?></li>
        <li><?= $studen["jurusan"];?></li>
        <li><?= $studen["email"];?></li>
    </ul>
    <?php endforeach; ?>
</body>
</html>