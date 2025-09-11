<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "todolist";

// Fixed the variable name from $root to $host
$conn = mysqli_connect($host, $user, $pass, $db);

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}