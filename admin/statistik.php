<?php include 'header.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO statistik (
        tahun, laki, perempuan, usia_0_17, usia_18_40, usia_41_60, usia_60plus,
        pendidikan_sd, pendidikan_smp, pendidikan_sma, pendidikan_pt,
        pekerjaan_petani, pekerjaan_nelayan, pekerjaan_pns, pekerjaan_lain
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->execute([
        $_POST['tahun'],
        $_POST['laki'],
        $_POST['perempuan'],
        $_POST['usia_0_17'],
        $_POST['usia_18_40'],
        $_POST['usia_41_60'],
        $_POST['usia_60plus'],
        $_POST['pendidikan_sd'],
        $_POST['pendidikan_smp'],
        $_POST['pendidikan_sma'],
        $_POST['pendidikan_pt'],
        $_POST['pekerjaan_petani'],
        $_POST['pekerjaan_nelayan'],
        $_POST['pekerjaan_pns'],
        $_POST['pekerjaan_lain'],
    ]);

    redirect('statistik.php');
}

$stmt = $pdo->query("SELECT * FROM statistik ORDER BY tahun DESC");
$data = $stmt->fetchAll();
?>

<h3 class="mb-4">Statistik Penduduk</h3>

<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5>Input Data Tahun Baru</h5>
        <form method="post">
          <div class="mb-2"><label>Tahun</label><input type="number" name="tahun" class="form-control" required></div>
          <div class="mb-2"><label>Laki-laki</label><input type="number" name="laki" class="form-control" value="0"></div>
          <div class="mb-2"><label>Perempuan</label><input type="number" name="perempuan" class="form-control" value="0"></div>
          <div class="mb-2"><label>Usia 0-17</label><input type="number" name="usia_0_17" class="form-control" value="0"></div>
          <div class="mb-2"><label>Usia 18-40</label><input type="number" name="usia_18_40" class="form-control" value="0"></div>
          <div class="mb-2"><label>Usia 41-60</label><input type="number" name="usia_41_60" class="form-control" value="0"></div>
          <div class="mb-2"><label>Usia 60+</label><input type="number" name="usia_60plus" class="form-control" value="0"></div>
          <div class="mb-2"><label>Pendidikan SD</label><input type="number" name="pendidikan_sd" class="form-control" value="0"></div>
          <div class="mb-2"><label>Pendidikan SMP</label><input type="number" name="pendidikan_smp" class="form-control" value="0"></div>
          <div class="mb-2"><label>Pendidikan SMA</label><input type="number" name="pendidikan_sma" class="form-control" value="0"></div>
          <div class="mb-2"><label>Pendidikan PT</label><input type="number" name="pendidikan_pt" class="form-control" value="0"></div>
          <div class="mb-2"><label>Pekerjaan Petani</label><input type="number" name="pekerjaan_petani" class="form-control" value="0"></div>
          <div class="mb-2"><label>Pekerjaan Nelayan</label><input type="number" name="pekerjaan_nelayan" class="form-control" value="0"></div>
          <div class="mb-2"><label>Pekerjaan PNS</label><input type="number" name="pekerjaan_pns" class="form-control" value="0"></div>
          <div class="mb-2"><label>Pekerjaan Lain</label><input type="number" name="pekerjaan_lain" class="form-control" value="0"></div>
          <button class="btn btn-primary w-100 mt-2">Simpan</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <h5>Data Statistik</h5>
        <table class="table table-sm table-bordered">
          <thead>
            <tr>
              <th>Tahun</th>
              <th>Total Penduduk</th>
              <th>Laki</th>
              <th>Perempuan</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($data as $s): 
            $total = $s['laki'] + $s['perempuan']; ?>
            <tr>
              <td><?= $s['tahun']; ?></td>
              <td><?= $total; ?></td>
              <td><?= $s['laki']; ?></td>
              <td><?= $s['perempuan']; ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

</div></body></html>
