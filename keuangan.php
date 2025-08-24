<?php require_once __DIR__.'/config.php'; require_login(); ?>
<?php include __DIR__.'/header.php'; ?>
<?php echo file_get_contents(__DIR__.'/crud_helpers.php'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Laporan Keuangan</h4>
  <a href="?add=1" class="btn btn-primary btn-sm">Tambah</a>
</div>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') { check_csrf();
  $aksi = $_POST['aksi'] ?? '';
  if ($aksi==='save') {
    $id   = intval($_POST['id'] ?? 0);
    $bulan= intval($_POST['bulan'] ?? 1); $tahun = intval($_POST['tahun'] ?? date('Y'));
    $pemasukan = floatval($_POST['pemasukan'] ?? 0); $pengeluaran = floatval($_POST['pengeluaran'] ?? 0);
    $saldo = $pemasukan - $pengeluaran;
    if ($id>0) {
      $stmt = $mysqli->prepare("UPDATE keuangan SET bulan=?, tahun=?, pemasukan=?, pengeluaran=?, saldo=? WHERE id=?");
      $stmt->bind_param('iidddi',$bulan,$tahun,$pemasukan,$pengeluaran,$saldo,$id);
    } else {
      $stmt = $mysqli->prepare("INSERT INTO keuangan(bulan,tahun,pemasukan,pengeluaran,saldo) VALUES(?,?,?,?,?)");
      $stmt->bind_param('iiddi',$bulan,$tahun,$pemasukan,$pengeluaran,$saldo);
    }
    $stmt->execute();
  } elseif ($aksi==='delete') {
    $id = intval($_POST['id'] ?? 0);
    $stmt = $mysqli->prepare("DELETE FROM keuangan WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute();
  }
  header('Location: keuangan.php'); exit;
}
if (isset($_GET['add']) || isset($_GET['edit'])){
  $row = ['id'=>0,'bulan'=>1,'tahun'=>date('Y'),'pemasukan'=>0,'pengeluaran'=>0];
  if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']); $stmt = $mysqli->prepare("SELECT * FROM keuangan WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
  }
?>
  <div class="card mb-3"><div class="card-body">
    <form method="post">
      <?php csrf_field(); ?>
      <input type="hidden" name="aksi" value="save">
      <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
      <div class="row g-3">
        <div class="col-md-3"><label class="form-label">Bulan (1-12)</label><input type="number" min="1" max="12" name="bulan" class="form-control" value="<?php echo (int)$row['bulan']; ?>"></div>
        <div class="col-md-3"><label class="form-label">Tahun</label><input type="number" name="tahun" class="form-control" value="<?php echo (int)$row['tahun']; ?>"></div>
        <div class="col-md-3"><label class="form-label">Pemasukan</label><input type="number" step="0.01" name="pemasukan" class="form-control" value="<?php echo (float)$row['pemasukan']; ?>"></div>
        <div class="col-md-3"><label class="form-label">Pengeluaran</label><input type="number" step="0.01" name="pengeluaran" class="form-control" value="<?php echo (float)$row['pengeluaran']; ?>"></div>
      </div>
      <div class="mt-3"><button class="btn btn-success">Simpan</button> <a class="btn btn-secondary" href="keuangan.php">Batal</a></div>
    </form>
  </div></div>
<?php
} else {
  $res = $mysqli->query("SELECT * FROM keuangan ORDER BY tahun DESC, bulan DESC");
?>
  <div class="table-responsive">
  <table class="table table-bordered table-striped align-middle">
    <thead><tr><th>ID</th><th>Bulan</th><th>Tahun</th><th>Pemasukan</th><th>Pengeluaran</th><th>Saldo</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo (int)$r['id']; ?></td>
        <td><?php echo (int)$r['bulan']; ?></td>
        <td><?php echo (int)$r['tahun']; ?></td>
        <td><?php echo number_format((float)$r['pemasukan'],2,',','.'); ?></td>
        <td><?php echo number_format((float)$r['pengeluaran'],2,',','.'); ?></td>
        <td><?php echo number_format((float)$r['saldo'],2,',','.'); ?></td>
        <td>
          <a class="btn btn-sm btn-warning" href="?edit=<?php echo (int)$r['id']; ?>">Edit</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
            <?php csrf_field(); ?>
            <input type="hidden" name="aksi" value="delete">
            <input type="hidden" name="id" value="<?php echo (int)$r['id']; ?>">
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
  </div>
<?php } ?>
<?php include __DIR__.'/footer.php'; ?>
