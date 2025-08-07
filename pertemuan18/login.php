<?php 
session_start();
require 'functions.php';

// cek cookie
if( isset($_COOKIE['login']) ){
    if( isset($_COOKIE['key1']) && isset($_COOKIE['key2']) ){
        $key1 = $_COOKIE['key1'];
        $key2 = $_COOKIE['key2'];

        // ambil username berdasarkan id nya (key1)
        $result = mysqli_query($conn, "SELECT username FROM users WHERE id = $key1 ");
        $row = mysqli_fetch_assoc($result);

        // cek cookie dan username

        if( $key2 === hash('sha256', $row['username'])){
            $_SESSION['login']= true;

        }
    }

}

// jika user belum login maka tendang kembali ke halaman login
if( isset($_SESSION["login"]) ){
    header("Location: index.php");
    exit;   

}

if( isset($_POST['login']) ){

    $username = $_POST["username"];
    $password = $_POST["password"];

   $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");

//    cek username 
    if(mysqli_num_rows($result) === 1){
        // jika ada cek passwordnya
        $row = mysqli_fetch_assoc($result);
      if( password_verify($password, $row["password"]) ){

        // set session
        $_SESSION["login"] = true;

        // cek remember me
        if( isset($_POST['remember'])){
            // buat cookie
            setcookie('key1', $row['id'], time()+60);
            // untuk cookie username menggunakan enkripsi hash
            setcookie('key2', hash('sha256', $row['username']), time()+60);

        }

        header("Location: index.php");
        exit;
      }

    };
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        .turun {
            display: block;
        }
    </style>
</head>
<body>
    <h1>Halaman Login</h1>
<?php if(isset($error)) : ?>
    <p style ="color : red; font-style : italic;"> username/password salah</p>
<?php endif; ?>
    <form action="" method="post">
        <ul>
            <li>
                <label class="turun" for="username"> Username : </label>
                <input type="text" name="username" id="username">
            </li>
            <li>
                <label class="turun" for="password">Password : </label>
                <input type="password" name="password" id="password">
            </li>
            <li>
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember me</label>
                
            </li>
            <li>
                <button type="submit" name="login">Login</button>
            </li>
        </ul>
    </form>
</body>
</html>