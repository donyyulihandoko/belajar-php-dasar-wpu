<?php 
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "phpdasar2");

// ambil data dari mahasiswa / query data
$result = mysqli_query($conn, "SELECT * FROM mahasiswa");
// ambil data mahasiswa dari object result
// mysqli_fetch_row() mengembalikan array numerik
// mysqli_fetch_assoc() mengembalikan ke array assosiativ
// mysqli_fetch_array() mengembalikan keduanya (lebih fleksibel kekurangan menampilkan data dobel)
// mysqli_fetch_object()

// while($mhs = mysqli_fetch_assoc($result)){
// var_dump([$mhs]);}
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
    <?php while($row = mysqli_fetch_assoc($result)) : ?>
        <tr>
            <td><?= $id;?></td>
            <td><a href="">Edit</a> | 
                <a href="">Delete</a>
            </td>
            <td><img src="img/<?= $row["gambar"];?>" width="50"></td>
            <td><?= $row["nim"];?></td>
            <td><?= $row["nama"];?></td>
            <td><?= $row["email"];?></td>
            <td><?= $row["jurusan"];?></td>
        </tr>
    <?php $id++; ?>
    <?php endwhile; ?>

    </table>
</body>
</html>