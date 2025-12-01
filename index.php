<?php
require_once 'functions.php';

// Ambil 3 berita terbaru
$stmt = $pdo->prepare("SELECT * FROM posts WHERE category = 'berita' ORDER BY created_at DESC LIMIT 3");
$stmt->execute();
$berita_terbaru = $stmt->fetchAll();

// Ambil 6 foto galeri
$stmt = $pdo->prepare("SELECT * FROM posts WHERE category = 'galeri' ORDER BY created_at DESC LIMIT 6");
$stmt->execute();
$galeri = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Desa Api-Api - Website Resmi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<!-- Hero -->
<section class="py-5 bg-light">
  <div class="container text-center">
    <h1 class="fw-bold">Website Resmi Desa Api-Api</h1>
    <p class="lead">Sumber informasi terbaru tentang pemerintahan dan kegiatan di Desa Api-Api.</p>
  </div>
</section>

<!-- Sekilas Profil -->
<section class="py-4">
  <div class="container">
    <h2 class="h4 mb-3">Profil Singkat Desa</h2>
    <p>
      Desa Api-Api merupakan desa yang memiliki potensi di bidang pertanian, perikanan, dan pariwisata.
      Melalui portal ini, warga dapat mengakses informasi pemerintahan, berita desa, potensi desa,
      dan berbagai layanan informasi lainnya.
    </p>
  </div>
</section>

<!-- Berita Terbaru -->
<section class="py-4 bg-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h4 mb-0">Berita Desa Terbaru</h2>
      <a href="berita.php" class="btn btn-sm btn-outline-success">Lihat Semua</a>
    </div>
    <div class="row">
      <?php if ($berita_terbaru): ?>
        <?php foreach ($berita_terbaru as $b): ?>
          <div class="col-md-4 mb-3">
            <div class="card h-100">
              <?php if ($b['image']): ?>
                <img src="uploads/<?= htmlspecialchars($b['image']); ?>" class="card-img-top" alt="">
              <?php endif; ?>
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($b['title']); ?></h5>
                <p class="card-text small text-muted">
                  <?= date('d M Y', strtotime($b['created_at'])); ?>
                </p>
                <p class="card-text">
                  <?= htmlspecialchars(mb_substr(strip_tags($b['content']), 0, 100)); ?>...
                </p>
                <a href="detail.php?slug=<?= urlencode($b['slug']); ?>" class="btn btn-sm btn-success">Baca Selengkapnya</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>Belum ada berita yang diterbitkan.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Galeri -->
<section class="py-4">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h4 mb-0">Galeri Desa</h2>
      <a href="galeri.php" class="btn btn-sm btn-outline-success">Lihat Semua Foto</a>
    </div>
    <div class="row g-2">
      <?php if ($galeri): ?>
        <?php foreach ($galeri as $g): ?>
          <div class="col-6 col-md-2">
            <div class="border rounded overflow-hidden">
              <?php if ($g['image']): ?>
                <img src="uploads/<?= htmlspecialchars($g['image']); ?>" class="img-fluid" alt="">
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>Belum ada foto galeri.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<footer class="py-4 bg-success text-white">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h5>Desa Api-Api</h5>
        <p class="mb-1">Kecamatan ..., Kabupaten ..., Provinsi ...</p>
        <p class="mb-0">Jam Pelayanan: 07.30 - 15.30</p>
      </div>
      <div class="col-md-6">
        <h5>Kontak</h5>
        <p class="mb-1">Telp/WA: 08xxxxxxxxxx</p>
        <p class="mb-0">Email: desaapiapi@example.com</p>
      </div>
    </div>
    <div class="text-center mt-3 small">
      &copy; <?= date('Y'); ?> Pemerintah Desa Api-Api
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
