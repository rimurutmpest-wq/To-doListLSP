<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "db_todolist";

$conn = mysqli_connect($root, $user, $pass, $db);

if(!$conn){
    die("Koneksi gagal" . mysqli_connect_error());
}
?>