<?php include 'header.php'; ?>

<?php
if (isset($_POST['id'], $_POST['status'])) {
    $stmt = $pdo->prepare("UPDATE surat_permohonan SET status=? WHERE id=?");
    $stmt->execute([$_POST['status'], $_POST['id']]);
    redirect('surat.php');
}

$stmt = $pdo->query("SELECT * FROM surat_permohonan ORDER BY created_at DESC");
$data = $stmt->fetchAll();
?>

<h3 class="mb-4">Permohonan Surat</h3>

<div class="card">
  <div class="card-body">
    <table class="table table-sm table-bordered align-middle">
      <thead>
        <tr>
          <th>Tanggal</th>
          <th>Nama</th>
          <th>NIK</th>
          <th>Jenis</th>
          <th>Keperluan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($data as $s): ?>
        <tr>
          <td><?= $s['created_at']; ?></td>
          <td><?= htmlspecialchars($s['nama']); ?></td>
          <td><?= htmlspecialchars($s['nik']); ?></td>
          <td><?= htmlspecialchars($s['jenis_surat']); ?></td>
          <td><?= nl2br(htmlspecialchars($s['keperluan'])); ?></td>
          <td><?= $s['status']; ?></td>
          <td>
            <form method="post" class="d-flex gap-1">
              <input type="hidden" name="id" value="<?= $s['id']; ?>">
              <select name="status" class="form-select form-select-sm">
                <option value="diajukan" <?= $s['status']=='diajukan'?'selected':''; ?>>Diajukan</option>
                <option value="diproses" <?= $s['status']=='diproses'?'selected':''; ?>>Diproses</option>
                <option value="selesai" <?= $s['status']=='selesai'?'selected':''; ?>>Selesai</option>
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
