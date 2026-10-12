<?php
require 'config.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if($nama === '' || $email === '' || $isi === ''){
        die("Semua field wajib di isi. <a href='index.php'></a>");
    }

    $stmt = mysqli_prepare($koneksi, "INSERT INTO komentar (nama,email,isi_komentar) values (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $isi);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: index.php?sukses=1#komentar");
    exit;
}
header("Location: index.php");
exit;
?>

