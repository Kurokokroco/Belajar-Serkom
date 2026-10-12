<?php
session_start();
require 'config.php';

if (isset($_SESSION['username'])) {
  header("location: admin_dashboard.php");
}

$error = isset($_GET['error']) ? true : false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>login</title>
  <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>

<body class="bg-light">
  <div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <h2 class="card-title text-center py-3">Login</h2>
          <div class="card-body">
            <?php if ($error):?>
              <div class="alert alert-danger">Username atau password salah</div>
            <?php endif; ?>
            <form action="proses_login.php" method="post">
              <div class="mb-3">
                <label for="" class="form-label">Username</label>
                <input type="text" class="form-control" name="username" required>
              </div>
              <div class="mb-3">
                <label for="" class="form-label">password</label>
                <input type="password" class="form-control" name="password" required>
              </div>
              <button class="btn btn-primary w-100" type="submit">Login</button>
              <div class="text-center py-3">
                <a href="index.php">&larr; Kembali</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>