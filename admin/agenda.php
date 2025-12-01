<?php include 'header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    if ($id) {
        $stmt = $pdo->prepare("UPDATE agenda SET judul=?, tanggal=?, lokasi=?, deskripsi=? WHERE id=?");
        $stmt->execute([$_POST['judul'], $_POST['tanggal'], $_POST['lokasi'], $_POST['deskripsi'], $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO agenda (judul, tanggal, lokasi, deskripsi) VALUES (?,?,?,?)");
        $stmt->execute([$_POST['judul'], $_POST['tanggal'], $_POST['lokasi'], $_POST['deskripsi']]);
    }
    redirect('agenda.php');
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM agenda WHERE id=?")->execute([ (int) $_GET['delete'] ]);
    redirect('agenda.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM agenda WHERE id=?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM agenda ORDER BY tanggal DESC");
$data = $stmt->fetchAll();
?>

<h3 class="mb-4">Agenda Kegiatan</h3>

<div class="row">
  <div class="col-md-4">
    <div class="card mb-4">
      <div class="card-body">
        <h5><?= $edit ? 'Edit Agenda' : 'Tambah Agenda'; ?></h5>
        <form method="post">
          <input type="hidden" name="id" value="<?= $edit['id'] ?? ''; ?>">
          <div class="mb-2"><label>Judul</label><input type="text" name="judul" class="form-control" required value="<?= htmlspecialchars($edit['judul'] ?? ''); ?>"></div>
          <div class="mb-2"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" required value="<?= $edit['tanggal'] ?? ''; ?>"></div>
          <div class="mb-2"><label>Lokasi</label><input type="text" name="lokasi" class="form-control" required value="<?= htmlspecialchars($edit['lokasi'] ?? ''); ?>"></div>
          <div class="mb-2"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($edit['deskripsi'] ?? ''); ?></textarea></div>
          <button class="btn btn-primary mt-2">Simpan</button>
          <?php if ($edit): ?><a href="agenda.php" class="btn btn-secondary mt-2">Batal</a><?php endif; ?>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5>Daftar Agenda</h5>
        <table class="table table-sm table-bordered">
          <thead><tr><th>Tanggal</th><th>Judul</th><th>Lokasi</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($data as $a): ?>
            <tr>
              <td><?= date('d-m-Y', strtotime($a['tanggal'])); ?></td>
              <td><?= htmlspecialchars($a['judul']); ?></td>
              <td><?= htmlspecialchars($a['lokasi']); ?></td>
              <td>
                <a href="agenda.php?edit=<?= $a['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="agenda.php?delete=<?= $a['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus agenda ini?');">Hapus</a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

</div></body></html>
