<?php require_once 'functions.php'; ?>

<?php
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO surat_permohonan (nama, nik, jenis_surat, keperluan) VALUES (?,?,?,?)");
    $stmt->execute([
        $_POST['nama'],
        $_POST['nik'],
        $_POST['jenis_surat'],
        $_POST['keperluan'],
    ]);
    $msg = 'Permohonan surat berhasil dikirim. Silakan datang ke kantor desa untuk proses lebih lanjut.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Layanan Surat Desa Api-Api</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'navbar.php'; ?>
<div class="container py-4">
  <h1 class="h4 mb-3">Layanan Permohonan Surat</h1>
  <p class="text-muted">Isi formulir berikut untuk mengajukan permohonan surat keterangan.</p>

  <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg); ?></div><?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label>Nama Lengkap</label>
      <input type="text" name="nama" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>NIK</label>
      <input type="text" name="nik" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Jenis Surat</label>
      <select name="jenis_surat" class="form-select" required>
        <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
        <option value="Surat Keterangan Usaha">Surat Keterangan Usaha</option>
        <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu</option>
        <option value="Lainnya">Lainnya</option>
      </select>
    </div>
    <div class="mb-3">
      <label>Keperluan</label>
      <textarea name="keperluan" class="form-control" rows="4" required></textarea>
    </div>
    <button class="btn btn-success">Kirim Permohonan</button>
  </form>
</div>
</body>
</html>
