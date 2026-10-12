<?php


<!-- <?php
session_start();
require 'config.php';

if(!isset($_SESSION['username'])){
  header("Location: login.php");
  exit;
}

$id = $_GET['id'] ?? null;

if(!$id){
  header("location: admin_dashboard.php");
  exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $nama = trim($_POST['nama'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $isi = trim($_POST['isi_komentar'] ?? '');
  $id= $_POST['id'];

  $stmt = mysqli_prepare($koneksi, "UPDATE komentar SET nama = ?, email = ?, isi_komentar = ? where id = ?");
  mysqli_stmt_bind_param($stmt, "sssi", $nama, $email, $isi, $id);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_close($stmt);

  header("Location: admin_dashboard.php");
  exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM komentar where id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if(!$data){
  header("Location: admin_dashboard.php");
  exit;
}
?> -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Komentar</title>
  <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h4 class="mb-3">Edit Komentar</h4>

            <form action="" method="post">
              <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>">

              <div class="mb-3">
                <label for="" class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>">
              </div>
              <div class="mb-3">
                <label for="" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>">
              </div>
              <div class="mb-3">
                <label for="" class="form-label">Isi Komentar</label>
                <input type="text" name="isi_komentar" class="form-control" value="<?= htmlspecialchars($data['isi_komentar']) ?>">
              </div>

              <button class="btn btn-warning" type="submit">Edit</button>
              <a href="admin_dashboard.php" class="btn btn-secondary">Kembali</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</body>
</html>