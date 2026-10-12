<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbName = "db_sekolah_belajar";

$koneksi = mysqli_connect($host, $user, $pass, $dbName);
if(!$koneksi){
    die("Koneksi database gagal".mysqli_connect_error());
}

mysqli_set_charset($koneksi, "utf8mb4");
?>