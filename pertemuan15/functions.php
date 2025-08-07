<?php 
// koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "phpdasar2");

function query($query){
    global $conn;
    $result = mysqli_query($conn, $query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }

    return $rows;
}

function tambah($data){
    // variabel superglobal
    global $conn;
    // htmlspecialchars untuk mengamankan sistem dari penyalahgunaan scrpit html di dalam field
    $nim =  htmlspecialchars($data["nim"]);
    $nama =  htmlspecialchars($data["nama"]);
    $jurusan =  htmlspecialchars($data["jurusan"]);
    $email =  htmlspecialchars($data["email"]);

    // Upload gambar
    $gambar = upload();
    if(!$gambar){
        return false;
    };
    $query = "INSERT INTO mahasiswa 
            VALUES
        ('', '$nim', '$nama', '$jurusan', '$email', '$gambar')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function upload(){
    $namaFile = $_FILES['gambar']['name'];
    $ukuranGambar = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    // tempat penyimpanan sementara
    $tmpName = $_FILES['gambar']['tmp_name'];

    // cek apakah ada gambar yang di upload
    // angka 4 adalah pesan error jika tidak ada gambar yang diupload
    if($error === 4){
        echo "
            <script>
                alert('Gambar Belum diUpload');
            </script>
            ";
        return false;

    }

    // Cek apakah yang di Upload itu gambar
    $ektensiGambarVAlid = ['jpg', 'jpeg', 'png'];
    // explode adalah sebuah fungsi yang mengubah string menjadi array
    $ektensiGambar = explode('.', $namaFile);
    // fungsi end adalah funsi untuk mengambil array yang paling akhir
    // fungsi strtolower berfungsi untuk merubah menjadi huruf kecil
    $ektensiGambar = strtolower(end($ektensiGambar));

    if(!in_array($ektensiGambar, $ektensiGambarVAlid)){
        echo "
        <script>
            alert('Yang Anda Upload Bukan Gambar');
        </script>
        ";
        return false;
    }

    // cek ukuran gambar
    if($ukuranGambar > 2000000){
        echo "
        <script>
            alert('Ukuran Gambar Terlalu Besar');
        </script>
        ";
        return false;
    }

    // lolos pengecekan gambar siap diupload
    // generate nama baru
    // fungsi uniqid berfungsi untuk merubah nama file untuk menghindari terjadinya nama file yang sama
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ektensiGambar;
    // img adalah destinasi dimana file foto akan disimpan
    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;

}

function hapus($id){
    global  $conn;
    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id = $id");
    return mysqli_affected_rows($conn);
}

function ubah($data){
    // variabel superglobal
    global $conn;
    // htmlspecialchars untuk mengamankan sistem dari penyalahgunaan scrpit html di dalam field
    $id = $data["id"];
    $nim =  htmlspecialchars($data["nim"]);
    $nama =  htmlspecialchars($data["nama"]);
    $jurusan =  htmlspecialchars($data["jurusan"]);
    $email =  htmlspecialchars($data["email"]);
    $gambarLama = htmlspecialchars($data["gambarlama"]);
    
    // cek apakah user upload gambar baru atau tidak
    if($_FILES['gambar']['error'] === 4){
        $gambar = $gambarLama;
    }else{
        $gambar = upload();

    }

    $query = "UPDATE mahasiswa SET
                nim = '$nim',
                nama = '$nama',
                jurusan = '$jurusan',
                email = '$email', 
                gambar = '$gambar'  WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function cari($keyword){
    $query = "SELECT * FROM mahasiswa WHERE 
    nama LIKE '%$keyword%' or
    nim LIKE'%$keyword%' ";

    return query($query);

}

function registrasi($data){
    global $conn;

    $username = strtolower(stripslashes($data["username"]));
    $password = mysqli_real_escape_string($conn, $data["password"]);
    $konfirmasipassword = mysqli_real_escape_string($conn, $data["konfirmasipassword"]);

    // cek konfirmasi password
    if( $password !== $konfirmasipassword){
        echo "
        <script>
            alert('Konfirmasi Password Tidak Sesuai');
        </script>
       ";
       return false;
    }

    // cek apakah ada username yang sama 
    $result = mysqli_query($conn, "SELECT username FROM users WHERE username = '$username' ");

    if( mysqli_fetch_assoc($result) ){
        echo "
        <script>
            alert('Username Sudah Terdaftar');
        </script>
       ";
       return false;
    }

    // enkripsi password
    $password = password_hash($password, PASSWORD_DEFAULT);
   
    // insert ke database
    mysqli_query($conn, "INSERT INTO users VALUES ('', '$username', '$password')");
    
    return mysqli_affected_rows($conn); 

}

?>