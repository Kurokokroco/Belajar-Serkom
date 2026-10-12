<?php
session_start();
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
  $nama = trim($_POST['nama'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $isi = trim($_POST['isi_komentar'] ?? '');

  if ($nama !== '' && $email !== '' && $isi !== '') {
    $stmt = mysqli_prepare($koneksi, "INSERT INTO komentar (nama,email, isi_komentar) values (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $isi);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
  }
  header("Location: admin_dashboard.php");
  exit;
}
$query = "SELECT * FROM komentar order by created_at desc";
$hasil = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard admin</title>
  <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>

<body>
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <span class="navbar-brand">Dashboard Admin</span>
      <div>
        <span class="text-light me-3">Halo, <?= htmlspecialchars($_SESSION['username']) ?></span>
        <a href="logout.php" class="btn btn-outline-light">Logout</a>
      </div>
    </div>
  </nav>

  <div class="container py-5">

    <div class="card mb-3">
      <div class="card-body">
        <h5 class="card-title">Tambah Komentar Manual</h5>

        <form action="admin_dashboard.php" class="row">
          <div class="col-md-3">
            <input type="text" class="form-control" name="nama" placeholder="Nama">
          </div>
          <div class="col-md-3">
            <input type="email" class="form-control" name="email" placeholder="Email">
          </div>
          <div class="col-md-3">
            <input type="text" class="form-control" name="isi_komentar" placeholder="Komentar">
          </div>
          <div class="col-md-2">
            <button class="btn btn-primary w-100" type="submit" name="tambah">Kirim</button>
          </div>
        </form>
      </div>
    </div>

    <div class="row g-4 mb-4">
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body d-flex flex-column justify-content-center">
            <h5 class="card-title mb-3">WhatsApp</h5>
            <div class="d-flex align-items-center gap-3 mb-3">
              <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                <img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/whatsapp.svg" alt="WhatsApp logo" width="28" height="28" style="filter: brightness(0) invert(1);">
              </div>
              <div>
                <h6 class="mb-1">Hubungi Kami</h6>
                <p class="text-muted mb-0">+62 812-3456-7890</p>
              </div>
            </div>
            <a href="https://wa.me/6281234567890" class="btn btn-success w-100" target="_blank" rel="noopener noreferrer">Chat via WhatsApp</a>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-3">Lokasi Kami</h5>
            <div class="ratio ratio-16x9">
              <iframe
                src="https://www.google.com/maps?q=Bandung%20Indonesia&output=embed"
                class="rounded border-0 w-100 h-100"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta lokasi">
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Daftar Komentar</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Komentar</th>
                <th>Tanggal</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php if(mysqli_num_rows($hasil) > 0): ?>
              <?php while($row = mysqli_fetch_assoc($hasil)): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($row['nama']) ?></td>
                  <td><?= htmlspecialchars($row['email']) ?></td>
                  <td><?= htmlspecialchars($row['isi_komentar']) ?></td>
                  <td><?= htmlspecialchars($row['created_at']) ?></td>
                  <td>
                    <a href="edit_komentar.php?id=<?=$row['id'] ?>" class="btn btn-warning">Edit</a>
                    <a href="hapus_komentar.php?id=<?=$row['id'] ?>" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus komentar ini?');">Hapus</a>
                  </td>
                </tr>
                <?php endwhile; ?>
                <?php else: ?>
                  <tr><td class="text-center text-muted" colspan="6"></td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</body>

</html>