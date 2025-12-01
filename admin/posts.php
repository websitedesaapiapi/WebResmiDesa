<?php
require_once 'header.php';

// Proses hapus
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $post = $stmt->fetch();
    if ($post) {
        if ($post['image'] && file_exists(__DIR__ . '/../uploads/' . $post['image'])) {
            unlink(__DIR__ . '/../uploads/' . $post['image']);
        }
        $pdo->prepare("DELETE FROM posts WHERE id = ?")->execute([$id]);
    }
    redirect('posts.php');
}

// Proses simpan (tambah / edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = $_POST['id'] ?? '';
    $title    = trim($_POST['title'] ?? '');
    $content  = trim($_POST['content'] ?? '');
    $category = $_POST['category'] ?? 'berita';

    $slug = make_slug($title);

    $image_name = upload_image('image', __DIR__ . '/../uploads');
    if ($image_name) {
        $image_to_save = $image_name;
    } else {
        $image_to_save = $_POST['old_image'] ?? null;
    }

    if ($id) {
        $stmt = $pdo->prepare("UPDATE posts SET title=?, slug=?, content=?, category=?, image=? WHERE id=?");
        $stmt->execute([$title, $slug, $content, $category, $image_to_save, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO posts (title, slug, content, category, image) VALUES (?,?,?,?,?)");
        $stmt->execute([$title, $slug, $content, $category, $image_to_save]);
    }

    redirect('posts.php');
}

// Ambil data untuk edit jika ada
$edit_post = null;
if (isset($_GET['edit'])) {
    $id = (int) $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
    $stmt->execute([$id]);
    $edit_post = $stmt->fetch();
}

// Ambil semua posts
$stmt = $pdo->prepare("SELECT * FROM posts ORDER BY created_at DESC");
$stmt->execute();
$posts = $stmt->fetchAll();
?>

<h1 class="h3 mb-4">Berita & Konten</h1>

<div class="row">
  <div class="col-md-4">
    <div class="card mb-4">
      <div class="card-body">
        <h5 class="card-title mb-3">
          <?= $edit_post ? 'Edit Konten' : 'Tambah Konten Baru'; ?>
        </h5>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="id" value="<?= $edit_post['id'] ?? ''; ?>">
          <input type="hidden" name="old_image" value="<?= $edit_post['image'] ?? ''; ?>">

          <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" required
                   value="<?= htmlspecialchars($edit_post['title'] ?? ''); ?>">
          </div>

          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category" class="form-select">
              <?php
              $categories = [
                'berita' => 'Berita',
                'galeri' => 'Galeri',
                'potensi' => 'Potensi',
                'wisata' => 'Wisata',
                'produk' => 'Produk'
              ];
              $current = $edit_post['category'] ?? 'berita';
              foreach ($categories as $key => $label): ?>
                <option value="<?= $key; ?>" <?= $current === $key ? 'selected' : ''; ?>>
                  <?= $label; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">Isi (teks lengkap)</label>
            <textarea name="content" rows="5" class="form-control" required><?= htmlspecialchars($edit_post['content'] ?? ''); ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Gambar (opsional)</label>
            <input type="file" name="image" class="form-control">
            <?php if (!empty($edit_post['image'])): ?>
              <small class="text-muted d-block mt-1">Gambar saat ini:
                <?= htmlspecialchars($edit_post['image']); ?></small>
            <?php endif; ?>
          </div>

          <button type="submit" class="btn btn-primary">
            Simpan
          </button>
          <?php if ($edit_post): ?>
            <a href="posts.php" class="btn btn-secondary">Batal</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title mb-3">Daftar Konten</h5>
        <div class="table-responsive">
          <table class="table table-striped table-sm align-middle">
            <thead>
              <tr>
                <th>#</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Gambar</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
            <?php if ($posts): ?>
              <?php foreach ($posts as $i => $p): ?>
                <tr>
                  <td><?= $i + 1; ?></td>
                  <td><?= htmlspecialchars($p['title']); ?></td>
                  <td><?= htmlspecialchars($p['category']); ?></td>
                  <td><?= date('d-m-Y', strtotime($p['created_at'])); ?></td>
                  <td>
                    <?php if ($p['image']): ?>
                      <img src="../uploads/<?= htmlspecialchars($p['image']); ?>" alt="" style="height:40px;">
                    <?php endif; ?>
                  </td>
                  <td>
                    <a href="posts.php?edit=<?= $p['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="posts.php?delete=<?= $p['id']; ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Yakin menghapus data ini?');">Hapus</a>
                    <?php if ($p['category'] === 'berita' || $p['category'] === 'potensi'): ?>
                      <a href="../detail.php?slug=<?= urlencode($p['slug']); ?>" target="_blank"
                         class="btn btn-sm btn-secondary">Lihat</a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6">Belum ada data.</td></tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

</div>
</body>
</html>
