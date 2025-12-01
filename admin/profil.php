<?php include 'header.php'; ?>

<?php
$bagian_list = ['sejarah','visi','misi','geografis'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($bagian_list as $b) {
        $isi = $_POST[$b] ?? '';
        $stmt = $pdo->prepare("SELECT id FROM profil_desa WHERE bagian=?");
        $stmt->execute([$b]);
        $row = $stmt->fetch();
        if ($row) {
            $pdo->prepare("UPDATE profil_desa SET isi=? WHERE bagian=?")->execute([$isi, $b]);
        } else {
            $pdo->prepare("INSERT INTO profil_desa (bagian, isi) VALUES (?,?)")->execute([$b, $isi]);
        }
    }
    $msg = 'Profil desa berhasil disimpan.';
}

$data = [];
$stmt = $pdo->query("SELECT * FROM profil_desa");
foreach ($stmt as $r) {
    $data[$r['bagian']] = $r['isi'];
}
?>

<h3 class="mb-4">Profil Desa Dinamis</h3>

<?php if (!empty($msg)): ?><div class="alert alert-success"><?= $msg; ?></div><?php endif; ?>

<form method="post">
  <div class="mb-3">
    <label>Sejarah Desa</label>
    <textarea name="sejarah" class="form-control" rows="4"><?= htmlspecialchars($data['sejarah'] ?? ''); ?></textarea>
  </div>
  <div class="mb-3">
    <label>Visi</label>
    <textarea name="visi" class="form-control" rows="3"><?= htmlspecialchars($data['visi'] ?? ''); ?></textarea>
  </div>
  <div class="mb-3">
    <label>Misi</label>
    <textarea name="misi" class="form-control" rows="4"><?= htmlspecialchars($data['misi'] ?? ''); ?></textarea>
  </div>
  <div class="mb-3">
    <label>Letak Geografis</label>
    <textarea name="geografis" class="form-control" rows="3"><?= htmlspecialchars($data['geografis'] ?? ''); ?></textarea>
  </div>
  <button class="btn btn-primary">Simpan Profil</button>
</form>

</div></body></html>
