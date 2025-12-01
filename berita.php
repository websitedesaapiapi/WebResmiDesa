<?php
require_once 'functions.php';

$stmt = $pdo->prepare("SELECT * FROM posts WHERE category = 'berita' ORDER BY created_at DESC");
$stmt->execute();
$berita = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Berita Desa - Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h3 mb-3">Berita Desa</h1>
  <div class="row">
    <?php if ($berita): ?>
      <?php foreach ($berita as $b): ?>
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
                <?= htmlspecialchars(mb_substr(strip_tags($b['content']), 0, 120)); ?>...
              </p>
              <a href="detail.php?slug=<?= urlencode($b['slug']); ?>" class="btn btn-sm btn-success">Baca</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>Belum ada berita.</p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
