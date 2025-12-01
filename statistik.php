<?php require_once 'functions.php'; ?>

<?php
$stmt = $pdo->query("SELECT * FROM statistik ORDER BY tahun DESC");
$data = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Statistik Penduduk Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h4 mb-3">Statistik Penduduk Desa Api-Api</h1>
  <p class="text-muted">Data jumlah penduduk per tahun.</p>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Tahun</th>
        <th>Total</th>
        <th>Laki-laki</th>
        <th>Perempuan</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($data as $d): 
        $total = $d['laki'] + $d['perempuan']; ?>
      <tr>
        <td><?= $d['tahun']; ?></td>
        <td><?= $total; ?></td>
        <td><?= $d['laki']; ?></td>
        <td><?= $d['perempuan']; ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
