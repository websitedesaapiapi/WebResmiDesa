<?php include 'header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = $_POST['id'] ?? '';
    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');

    $foto_baru = upload_image('foto', __DIR__ . '/../uploads');
    if ($foto_baru) {
        $foto_simpan = $foto_baru;
    } else {
        $foto_simpan = $_POST['old_foto'] ?? null;
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE perangkat_desa SET nama=?, jabatan=?, foto=? WHERE id=?");
        $stmt->execute([$nama, $jabatan, $foto_simpan, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO perangkat_desa (nama, jabatan, foto) VALUES (?,?,?)");
        $stmt->execute([$nama, $jabatan, $foto_simpan]);
    }
    redirect('perangkat.php');
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("SELECT foto FROM perangkat_desa WHERE id=?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    if ($p && $p['foto'] && file_exists(__DIR__ . '/../uploads/' . $p['foto'])) {
        unlink(__DIR__ . '/../uploads/' . $p['foto']);
    }
    $pdo->prepare("DELETE FROM perangkat_desa WHERE id=?")->execute([$id]);
    redirect('perangkat.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM perangkat_desa WHERE id=?");
    $stmt->execute([$id]);
    $edit = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM perangkat_desa ORDER BY id ASC");
$data = $stmt->fetchAll();
?>

<h3 class="mb-4">Struktur Pemerintahan Desa</h3>

<div class="row">
  <div class="col-md-4">
    <div class="card mb-4">
      <div class="card-body">
        <h5><?= $edit ? 'Edit Perangkat' : 'Tambah Perangkat Desa'; ?></h5>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?= $edit['id'] ?? ''; ?>">
          <input type="hidden" name="old_foto" value="<?= $edit['foto'] ?? ''; ?>">
          <div class="mb-2">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required
                   value="<?= htmlspecialchars($edit['nama'] ?? ''); ?>">
          </div>
          <div class="mb-2">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" required
                   value="<?= htmlspecialchars($edit['jabatan'] ?? ''); ?>">
          </div>
          <div class="mb-2">
            <label>Foto (opsional)</label>
            <input type="file" name="foto" class="form-control">
            <?php if (!empty($edit['foto'])): ?>
              <small class="text-muted d-block mt-1">Foto saat ini: <?= htmlspecialchars($edit['foto']); ?></small>
            <?php endif; ?>
          </div>
          <button class="btn btn-primary mt-2">Simpan</button>
          <?php if ($edit): ?><a href="perangkat.php" class="btn btn-secondary mt-2">Batal</a><?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5>Daftar Perangkat</h5>
        <table class="table table-sm align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Jabatan</th>
              <th>Foto</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($data as $i => $p): ?>
            <tr>
              <td><?= $i+1; ?></td>
              <td><?= htmlspecialchars($p['nama']); ?></td>
              <td><?= htmlspecialchars($p['jabatan']); ?></td>
              <td><?php if ($p['foto']): ?><img src="../uploads/<?= htmlspecialchars($p['foto']); ?>" style="height:40px;"><?php endif; ?></td>
              <td>
                <a href="perangkat.php?edit=<?= $p['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="perangkat.php?delete=<?= $p['id']; ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Hapus perangkat ini?');">Hapus</a>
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
