<?php
$password_baru = $_GET['password']?? 'admin123  ';
$hash = password_hash($password_baru, PASSWORD_DEFAULT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <input type="text" name="password" value="<?= htmlspecialchars($password_baru) ?>">
  <input type="text" name="password" value="<?= htmlspecialchars($hash) ?>">
  
</body>
</html>