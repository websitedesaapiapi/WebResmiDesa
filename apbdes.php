<?php require_once 'functions.php'; ?>

<?php
$stmt = $pdo->query("SELECT * FROM apbdes ORDER BY tahun DESC");
$data = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>APBDes Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container py-4">
  <h1 class="h4 mb-4">APBDes Desa Api-Api</h1>

  <table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Tahun</th>
        <th>Pendapatan</th>
        <th>Belanja</th>
        <th>Pembiayaan</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($data as $d): ?>
      <tr>
        <td><?= $d['tahun'] ?></td>
        <td><?= number_format($d['pendapatan']) ?></td>
        <td><?= number_format($d['belanja']) ?></td>
        <td><?= number_format($d['pembiayaan']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</body>
</html>
