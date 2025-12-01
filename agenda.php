<?php require_once 'functions.php'; ?>

<?php
$stmt = $pdo->query("SELECT * FROM agenda ORDER BY tanggal ASC");
$data = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Agenda Kegiatan Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h4 mb-3">Agenda Kegiatan Desa Api-Api</h1>
  <div class="list-group">
    <?php foreach ($data as $a): ?>
      <div class="list-group-item">
        <div class="d-flex justify-content-between">
          <h5 class="mb-1"><?= htmlspecialchars($a['judul']); ?></h5>
          <small><?= date('d M Y', strtotime($a['tanggal'])); ?></small>
        </div>
        <p class="mb-1 text-muted">Lokasi: <?= htmlspecialchars($a['lokasi']); ?></p>
        <p class="mb-0"><?= nl2br(htmlspecialchars($a['deskripsi'])); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</div>
</body>
</html>
