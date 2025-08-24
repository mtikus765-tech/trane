<?php require_once __DIR__.'/config.php'; require_login(); ?>
<?php include __DIR__.'/header.php'; ?>
<?php echo file_get_contents(__DIR__.'/crud_helpers.php'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Data Warga</h4>
  <a href="?add=1" class="btn btn-primary btn-sm">Tambah</a>
</div>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') { check_csrf();
  $aksi = $_POST['aksi'] ?? '';
  if ($aksi==='save') {
    $id   = intval($_POST['id'] ?? 0);
    $nik  = post('nik'); $nama = post('nama'); $alamat = post('alamat');
    $tgl  = post('tgl_lahir'); $pekerjaan = post('pekerjaan');
    if ($id>0) {
      $stmt = $mysqli->prepare("UPDATE warga SET nik=?, nama=?, alamat=?, tgl_lahir=?, pekerjaan=? WHERE id=?");
      $stmt->bind_param('sssssi',$nik,$nama,$alamat,$tgl,$pekerjaan,$id);
    } else {
      $stmt = $mysqli->prepare("INSERT INTO warga(nik,nama,alamat,tgl_lahir,pekerjaan) VALUES(?,?,?,?,?)");
      $stmt->bind_param('sssss',$nik,$nama,$alamat,$tgl,$pekerjaan);
    }
    $stmt->execute();
  } elseif ($aksi==='delete') {
    $id = intval($_POST['id'] ?? 0);
    $stmt = $mysqli->prepare("DELETE FROM warga WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute();
  }
  header('Location: warga.php'); exit;
}
if (isset($_GET['add']) || isset($_GET['edit'])){
  $row = ['id'=>0,'nik'=>'','nama'=>'','alamat'=>'','tgl_lahir'=>'','pekerjaan'=>''];
  if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']); $stmt = $mysqli->prepare("SELECT * FROM warga WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
  }
?>
  <div class="card mb-3"><div class="card-body">
    <form method="post">
      <?php csrf_field(); ?>
      <input type="hidden" name="aksi" value="save">
      <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">NIK</label><input name="nik" class="form-control" value="<?php echo h($row['nik']); ?>" required></div>
        <div class="col-md-4"><label class="form-label">Nama</label><input name="nama" class="form-control" value="<?php echo h($row['nama']); ?>" required></div>
        <div class="col-md-4"><label class="form-label">Tanggal Lahir</label><input type="date" name="tgl_lahir" class="form-control" value="<?php echo h($row['tgl_lahir']); ?>"></div>
        <div class="col-md-6"><label class="form-label">Alamat</label><input name="alamat" class="form-control" value="<?php echo h($row['alamat']); ?>"></div>
        <div class="col-md-6"><label class="form-label">Pekerjaan</label><input name="pekerjaan" class="form-control" value="<?php echo h($row['pekerjaan']); ?>"></div>
      </div>
      <div class="mt-3"><button class="btn btn-success">Simpan</button> <a class="btn btn-secondary" href="warga.php">Batal</a></div>
    </form>
  </div></div>
<?php
} else {
  $res = $mysqli->query("SELECT * FROM warga ORDER BY id DESC");
?>
  <div class="table-responsive">
  <table class="table table-bordered table-striped align-middle">
    <thead><tr><th>ID</th><th>NIK</th><th>Nama</th><th>Alamat</th><th>Tgl Lahir</th><th>Pekerjaan</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo (int)$r['id']; ?></td>
        <td><?php echo h($r['nik']); ?></td>
        <td><?php echo h($r['nama']); ?></td>
        <td><?php echo h($r['alamat']); ?></td>
        <td><?php echo h($r['tgl_lahir']); ?></td>
        <td><?php echo h($r['pekerjaan']); ?></td>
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
