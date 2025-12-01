<?php include 'header.php'; ?>

<?php
// insert
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO apbdes (tahun, pendapatan, belanja, pembiayaan) VALUES (?, ?, ?, ?)");
    $stmt->execute([
        $_POST['tahun'],
        $_POST['pendapatan'],
        $_POST['belanja'],
        $_POST['pembiayaan']
    ]);
    redirect('apbdes.php');
}

// get list
$stmt = $pdo->query("SELECT * FROM apbdes ORDER BY tahun DESC");
$data = $stmt->fetchAll();
?>

<h3 class="mb-4">APBDes</h3>

<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5>Tambah Data APBDes</h5>
        <form method="post">
          <div class="mb-2">
            <label>Tahun</label>
            <input type="number" name="tahun" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>Pendapatan</label>
            <input type="number" name="pendapatan" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>Belanja</label>
            <input type="number" name="belanja" class="form-control" required>
          </div>
          <div class="mb-2">
            <label>Pembiayaan</label>
            <input type="number" name="pembiayaan" class="form-control" required>
          </div>
          <button class="btn btn-primary w-100">Simpan</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5>Data APBDes</h5>
        <table class="table table-bordered table-sm">
          <tr>
            <th>Tahun</th>
            <th>Pendapatan</th>
            <th>Belanja</th>
            <th>Pembiayaan</th>
          </tr>
          <?php foreach ($data as $a): ?>
          <tr>
            <td><?= $a['tahun'] ?></td>
            <td><?= number_format($a['pendapatan']) ?></td>
            <td><?= number_format($a['belanja']) ?></td>
            <td><?= number_format($a['pembiayaan']) ?></td>
          </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </div>
</div>

</div></body></html>
