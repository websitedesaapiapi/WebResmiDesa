<?php require_once 'functions.php'; ?>

<?php
$stmt = $pdo->query("SELECT * FROM umkm ORDER BY created_at DESC");
$data = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Produk UMKM Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h4 mb-3">Produk UMKM Desa Api-Api</h1>
  <div class="row g-3">
    <?php foreach ($data as $p): ?>
      <div class="col-6 col-md-3">
        <div class="card h-100">
          <?php if ($p['foto']): ?>
            <img src="uploads/<?= htmlspecialchars($p['foto']); ?>" class="card-img-top" alt="">
          <?php endif; ?>
          <div class="card-body p-2">
            <div class="fw-bold small"><?= htmlspecialchars($p['nama_produk']); ?></div>
            <div class="small text-muted"><?= htmlspecialchars($p['pemilik']); ?></div>
            <div class="small"><?= htmlspecialchars($p['harga']); ?></div>
            <?php if ($p['kontak']): ?>
              <div class="small mt-1">WA: <?= htmlspecialchars($p['kontak']); ?></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
