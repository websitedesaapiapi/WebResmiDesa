<?php include 'header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $foto_baru = upload_image('foto', __DIR__ . '/../uploads');
    if ($foto_baru) {
        $foto_simpan = $foto_baru;
    } else {
        $foto_simpan = $_POST['old_foto'] ?? null;
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE umkm SET nama_produk=?, pemilik=?, harga=?, kontak=?, foto=?, deskripsi=? WHERE id=?");
        $stmt->execute([
            $_POST['nama_produk'], $_POST['pemilik'], $_POST['harga'], $_POST['kontak'],
            $foto_simpan, $_POST['deskripsi'], $id
        ]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO umkm (nama_produk, pemilik, harga, kontak, foto, deskripsi) VALUES (?,?,?,?,?,?)");
        $stmt->execute([
            $_POST['nama_produk'], $_POST['pemilik'], $_POST['harga'], $_POST['kontak'],
            $foto_simpan, $_POST['deskripsi']
        ]);
    }
    redirect('umkm.php');
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("SELECT foto FROM umkm WHERE id=?");
    $stmt->execute([$id]);
    $u = $stmt->fetch();
    if ($u && $u['foto'] && file_exists(__DIR__ . '/../uploads/' . $u['foto'])) {
        unlink(__DIR__ . '/../uploads/' . $u['foto']);
    }
    $pdo->prepare("DELETE FROM umkm WHERE id=?")->execute([$id]);
    redirect('umkm.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM umkm WHERE id=?");
    $stmt->execute([(int) $_GET['edit']]);
    $edit = $stmt->fetch();
}

$stmt = $pdo->query("SELECT * FROM umkm ORDER BY created_at DESC");
$data = $stmt->fetchAll();
?>

<h3 class="mb-4">Produk UMKM Desa</h3>

<div class="row">
  <div class="col-md-4">
    <div class="card mb-4">
      <div class="card-body">
        <h5><?= $edit ? 'Edit Produk' : 'Tambah Produk'; ?></h5>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?= $edit['id'] ?? ''; ?>">
          <input type="hidden" name="old_foto" value="<?= $edit['foto'] ?? ''; ?>">
          <div class="mb-2"><label>Nama Produk</label><input type="text" name="nama_produk" class="form-control" required value="<?= htmlspecialchars($edit['nama_produk'] ?? ''); ?>"></div>
          <div class="mb-2"><label>Nama Pemilik</label><input type="text" name="pemilik" class="form-control" value="<?= htmlspecialchars($edit['pemilik'] ?? ''); ?>"></div>
          <div class="mb-2"><label>Harga (mis. Rp ...)</label><input type="text" name="harga" class="form-control" value="<?= htmlspecialchars($edit['harga'] ?? ''); ?>"></div>
          <div class="mb-2"><label>Kontak (WA/HP)</label><input type="text" name="kontak" class="form-control" value="<?= htmlspecialchars($edit['kontak'] ?? ''); ?>"></div>
          <div class="mb-2"><label>Foto</label><input type="file" name="foto" class="form-control"></div>
          <div class="mb-2"><label>Deskripsi</label><textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($edit['deskripsi'] ?? ''); ?></textarea></div>
          <button class="btn btn-primary mt-2">Simpan</button>
          <?php if ($edit): ?><a href="umkm.php" class="btn btn-secondary mt-2">Batal</a><?php endif; ?>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5>Daftar Produk</h5>
        <table class="table table-sm align-middle">
          <thead><tr><th>#</th><th>Produk</th><th>Pemilik</th><th>Harga</th><th>Foto</th><th>Aksi</th></tr></thead>
          <tbody>
          <?php foreach ($data as $i => $u): ?>
            <tr>
              <td><?= $i+1; ?></td>
              <td><?= htmlspecialchars($u['nama_produk']); ?></td>
              <td><?= htmlspecialchars($u['pemilik']); ?></td>
              <td><?= htmlspecialchars($u['harga']); ?></td>
              <td><?php if ($u['foto']): ?><img src="../uploads/<?= htmlspecialchars($u['foto']); ?>" style="height:40px;"><?php endif; ?></td>
              <td>
                <a href="umkm.php?edit=<?= $u['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                <a href="umkm.php?delete=<?= $u['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?');">Hapus</a>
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
