<?php
session_start();
require 'config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $Username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users where username = ?");
    mysqli_stmt_bind_param($stmt, "s", $Username);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($hasil);

    if($user && password_verify($password, $user['password'])){
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_id'] = $user['id'];

        header("location: admin_dashboard.php");
        exit;
    } else{
        header("location: login.php?error=1");
        exit;
    }
}
header("location: login.php");
exit;
?>