<?php
require_once 'functions.php';

$stmt = $pdo->prepare("SELECT * FROM posts WHERE category = 'galeri' ORDER BY created_at DESC");
$stmt->execute();
$galeri = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Galeri Desa - Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h3 mb-3">Galeri Desa</h1>
  <div class="row g-3">
    <?php if ($galeri): ?>
      <?php foreach ($galeri as $g): ?>
        <div class="col-6 col-md-3">
          <div class="card">
            <?php if ($g['image']): ?>
              <img src="uploads/<?= htmlspecialchars($g['image']); ?>" class="card-img-top" alt="">
            <?php endif; ?>
            <div class="card-body p-2">
              <p class="small mb-0"><?= htmlspecialchars($g['title']); ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada foto galeri.</p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
