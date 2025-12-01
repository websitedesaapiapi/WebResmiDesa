<?php require_once 'functions.php'; ?>

<?php
$data = [];
$stmt = $pdo->query("SELECT * FROM profil_desa");
foreach ($stmt as $r) {
    $data[$r['bagian']] = $r['isi'];
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Profil Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h4 mb-3">Profil Desa Api-Api</h1>

  <?php if (!empty($data['sejarah'])): ?>
    <h2 class="h5">Sejarah Desa</h2>
    <p><?= nl2br(htmlspecialchars($data['sejarah'])); ?></p>
  <?php endif; ?>

  <?php if (!empty($data['visi'])): ?>
    <h2 class="h5 mt-3">Visi</h2>
    <p><?= nl2br(htmlspecialchars($data['visi'])); ?></p>
  <?php endif; ?>

  <?php if (!empty($data['misi'])): ?>
    <h2 class="h5 mt-3">Misi</h2>
    <p><?= nl2br(htmlspecialchars($data['misi'])); ?></p>
  <?php endif; ?>

  <?php if (!empty($data['geografis'])): ?>
    <h2 class="h5 mt-3">Letak Geografis</h2>
    <p><?= nl2br(htmlspecialchars($data['geografis'])); ?></p>
  <?php endif; ?>
</div>
</body>
</html>
