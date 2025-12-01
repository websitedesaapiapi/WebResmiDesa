<?php
require_once 'functions.php';

$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM posts WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if (!$post) {
    http_response_code(404);
    echo "Artikel tidak ditemukan.";
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= htmlspecialchars($post['title']); ?> - Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h3 mb-3"><?= htmlspecialchars($post['title']); ?></h1>
  <p class="text-muted small">Diposting: <?= date('d M Y', strtotime($post['created_at'])); ?></p>
  <?php if ($post['image']): ?>
    <img src="uploads/<?= htmlspecialchars($post['image']); ?>" class="img-fluid mb-3" alt="">
  <?php endif; ?>
  <div>
    <?= nl2br($post['content']); ?>
  </div>
</div>
</body>
</html>
