<?php include 'header.php'; ?>

<?php
if (isset($_POST['id'], $_POST['status'])) {
    $stmt = $pdo->prepare("UPDATE pengaduan SET status=? WHERE id=?");
    $stmt->execute([$_POST['status'], $_POST['id']]);
    redirect('pengaduan.php');
}

$stmt = $pdo->query("SELECT * FROM pengaduan ORDER BY created_at DESC");
$data = $stmt->fetchAll();
?>

<h3 class="mb-4">Pengaduan Masyarakat</h3>

<div class="card">
  <div class="card-body">
    <table class="table table-sm table-bordered">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Nama</th>
          <th>Isi</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($data as $p): ?>
        <tr>
          <td><?= $p['created_at']; ?></td>
          <td><?= htmlspecialchars($p['nama']); ?></td>
          <td><?= nl2br(htmlspecialchars($p['isi'])); ?></td>
          <td><?= $p['status']; ?></td>
          <td>
            <form method="post" class="d-flex gap-1">
              <input type="hidden" name="id" value="<?= $p['id']; ?>">
              <select name="status" class="form-select form-select-sm">
                <option value="baru" <?= $p['status']=='baru'?'selected':''; ?>>Baru</option>
                <option value="diproses" <?= $p['status']=='diproses'?'selected':''; ?>>Diproses</option>
                <option value="selesai" <?= $p['status']=='selesai'?'selected':''; ?>>Selesai</option>
              </select>
              <button class="btn btn-sm btn-primary">Simpan</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

</div></body></html>
