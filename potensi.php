<?php require_once 'functions.php'; ?>

<?php
$stmt = $pdo->prepare("SELECT * FROM posts WHERE category='potensi' ORDER BY created_at DESC");
$stmt->execute();
$potensi = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Potensi Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h4 mb-3">Potensi Desa Api-Api</h1>
  <div class="row">
    <?php foreach ($potensi as $p): ?>
      <div class="col-md-4 mb-3">
        <div class="card h-100">
          <?php if ($p['image']): ?>
            <img src="uploads/<?= htmlspecialchars($p['image']); ?>" class="card-img-top" alt="">
          <?php endif; ?>
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($p['title']); ?></h5>
            <p class="card-text"><?= htmlspecialchars(mb_substr(strip_tags($p['content']), 0, 120)); ?>...</p>
            <a href="detail.php?slug=<?= urlencode($p['slug']); ?>" class="btn btn-sm btn-success">Detail</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
