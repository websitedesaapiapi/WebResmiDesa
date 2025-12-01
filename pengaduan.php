<?php require_once 'functions.php'; ?>

<?php
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO pengaduan (nama, isi) VALUES (?,?)");
    $stmt->execute([ $_POST['nama'] ?: 'Anonim', $_POST['isi'] ]);
    $msg = 'Pengaduan berhasil dikirim. Terima kasih atas partisipasi Anda.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Pengaduan Masyarakat Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h4 mb-3">Pengaduan Masyarakat</h1>
  <p class="text-muted">Sampaikan kritik, saran, atau laporan terkait pelayanan dan kondisi di desa.</p>

  <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg); ?></div><?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label>Nama (boleh dikosongkan / anonim)</label>
      <input type="text" name="nama" class="form-control">
    </div>
    <div class="mb-3">
      <label>Isi Pengaduan</label>
      <textarea name="isi" class="form-control" rows="5" required></textarea>
    </div>
    <button class="btn btn-danger">Kirim Pengaduan</button>
  </form>
</div>
</body>
</html>
