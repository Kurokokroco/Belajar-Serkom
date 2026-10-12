<?php
session_start();
require 'config.php';

$id = $_GET['id'] ?? null;

if($id){
    $stmt = mysqli_prepare($koneksi, "DELETE FROM komentar where id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("location: hapus_komentar.php");
    exit;
}
header("location:admin_dashboard.php");
exit;
?>

