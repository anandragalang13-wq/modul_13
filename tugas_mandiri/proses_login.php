<!-- proses_login.php -->

<?php

$username = $_POST['username'];
$password = $_POST['password'];

if($username == "admin" && $password == "123"){
    header("Location: form_ekskul.php");
}else{
    echo "
    <h2>Login Gagal</h2>
    <a href='login.php'>Kembali</a>
    ";
}

?>