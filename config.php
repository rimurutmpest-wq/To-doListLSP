<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "todolist";

$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Set charset untuk mendukung karakter Indonesia
mysqli_set_charset($conn, "utf8");
?>