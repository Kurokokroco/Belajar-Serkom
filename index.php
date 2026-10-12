<?php
require 'config.php';
$sukses = isset($_GET['sukses'])? true : false;
$query = "SELECT * FROM komentar order by created_at desc";
$hasil = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda</title>
  <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container">
      <a href="index.php" class="navbar-brand fw-bold">SMKN 3 KENDAL</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item mb-2">
            <a href="index.php" class="nav-link active">Beranda</a>
          </li>
          <li class="nav-item mb-2">
            <a href="#komentar" class="nav-link active">Komentar</a>
          </li>
          <li class="nav-item mb-2">
            <a href="login.php" class="btn btn-outline-light px-3">Login</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="text-white text-center justify-content-center pb-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/background.png') center/cover no-repeat;">
    <div class="container py-5">
      <h5 class="fw-bold display-5">SMKN 3 KENDAL</h5>
      <p class="lead">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Laudantium provident nemo consequatur expedita exercitationem rerum corporis dolore minima adipisci officiis aspernatur, repellat ea tempore ratione ipsam! Voluptatibus est corporis omnis!</p>
      <p class="fw-bold">Lorem ipsum</p>

      <div class="row g-3 justify-content-center">
        <div class="col-md-4">
          <div class="p-3 rounded-3 bg-dark bg-opacity-50 border border-primary h-100">
            <h5 class="text-white">lorem</h5>
            <p class="text-muted-50 small ">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nihil nulla ipsam eaque mollitia voluptatem temporibus totam quo aperiam numquam nam voluptates sunt earum modi, nemo reiciendis iusto nisi culpa dolorum.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-3 rounded-3 bg-dark bg-opacity-50 border border-primary h-100">
            <h5 class="text-white">lorem</h5>
            <p class="text-muted-50 small ">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nihil nulla ipsam eaque mollitia voluptatem temporibus totam quo aperiam numquam nam voluptates sunt earum modi, nemo reiciendis iusto nisi culpa dolorum.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-3 rounded-3 bg-dark bg-opacity-50 border border-primary h-100">
            <h5 class="text-white">lorem</h5>
            <p class="text-muted-50 small ">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nihil nulla ipsam eaque mollitia voluptatem temporibus totam quo aperiam numquam nam voluptates sunt earum modi, nemo reiciendis iusto nisi culpa dolorum.</p>
          </div>
        </div>
      </div>
    </div>
  </header>

  <section class="bg-light mb-3">
    <div class="container py-5">
      <h4 class="text-center">Buku Tamu</h4>

      <div class="row">
        <div class="col-md-4">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title mb-3">Tinggalkan Sebuah Komentar</h5>

              <?php if($sukses): ?>
                <div class="alert alert-success">Komentar Berhasil Terkirim</div>
              <?php endif; ?>

              <form action="proses_komentar.php" method="post">
                <div class="mb-3">
                  <label for="" class="form-label">Nama</label>
                  <input type="text" class="form-control" name="nama" required>
                </div>
                <div class="mb-3">
                  <label for="" class="form-label">Email</label>
                  <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                  <label for="" class="form-label">komentar</label>
                  <textarea type="text" class="form-control" name="isi_komentar" rows="4" required></textarea>
                </div>
                <button class="btn btn-primary w-100" type="submit">Kirim</button>
              </form> 
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <?php if(mysqli_num_rows($hasil) > 0): ?>
          <?php while($row = mysqli_fetch_assoc($hasil)): ?>
          <div class="card mb-3">
            <div class="card-body">
              <h6 class="card-title"><?= htmlspecialchars($row['email']) ?></h6>
              <p class="text-muted small "><?= htmlspecialchars($row['created_at']) ?></p>
              <p class="card-text"><?= nl2br(htmlspecialchars($row['isi_komentar'])) ?></p>
            </div>
          </div>
          <?php endwhile; ?>
          <?php else: ?>
            <div class="text-muted mb-3 text-center">Belum ada Komentar Jadilah Yang pertama</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

 <footer class="bg-dark text-white text-center py-4">
  <div class="container">
    <p class="fw-bold mb-3">&copy; SMKN 3 Kendal</p>
    
    <div class="d-flex justify-content-center gap-3">
      <!-- Tombol WhatsApp -->
      <a href="https://wa.me/6285875058272" target="_blank" class="btn btn-outline-light btn-sm rounded-pill px-3 d-inline-flex align-items-center">
        <!-- Ganti 'wa-logo.png' dengan nama file gambar WhatsApp Anda -->
        <img src="wa-logo.png" alt="WhatsApp" width="18" height="18" class="me-2">
        WhatsApp
      </a>
      
      <!-- Tombol Maps -->
      <a href="https://maps.app.goo.gl/dD971Z5HuNjEniko9" target="_blank" class="btn btn-outline-light btn-sm rounded-pill px-3 d-inline-flex align-items-center">
        <!-- Ganti 'maps-logo.png' dengan nama file gambar Maps Anda -->
        <img src="maps-logo.png" alt="Maps" width="18" height="18" class="me-2">
        Maps
      </a>
    </div>
  </div>
</footer>
  
</body>
</html>