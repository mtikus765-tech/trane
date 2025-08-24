<?php require_once __DIR__.'/config.php'; require_login(); ?>
<?php include __DIR__.'/header.php'; ?>
<?php echo file_get_contents(__DIR__.'/crud_helpers.php'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Pengumuman</h4>
  <a href="?add=1" class="btn btn-primary btn-sm">Tambah</a>
</div>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') { check_csrf();
  $aksi = $_POST['aksi'] ?? '';
  if ($aksi==='save') {
    $id   = intval($_POST['id'] ?? 0);
    $judul= post('judul'); $isi = post('isi'); $tanggal = post('tanggal');
    if ($id>0) {
      $stmt = $mysqli->prepare("UPDATE pengumuman SET judul=?, isi=?, tanggal=? WHERE id=?");
      $stmt->bind_param('sssi',$judul,$isi,$tanggal,$id);
    } else {
      $stmt = $mysqli->prepare("INSERT INTO pengumuman(judul,isi,tanggal) VALUES(?,?,?)");
      $stmt->bind_param('sss',$judul,$isi,$tanggal);
    }
    $stmt->execute();
  } elseif ($aksi==='delete') {
    $id = intval($_POST['id'] ?? 0);
    $stmt = $mysqli->prepare("DELETE FROM pengumuman WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute();
  }
  header('Location: pengumuman.php'); exit;
}
if (isset($_GET['add']) || isset($_GET['edit'])){
  $row = ['id'=>0,'judul'=>'','isi'=>'','tanggal'=>''];
  if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']); $stmt = $mysqli->prepare("SELECT * FROM pengumuman WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
  }
?>
  <div class="card mb-3"><div class="card-body">
    <form method="post">
      <?php csrf_field(); ?>
      <input type="hidden" name="aksi" value="save">
      <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Judul</label><input name="judul" class="form-control" value="<?php echo h($row['judul']); ?>" required></div>
        <div class="col-md-3"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?php echo h($row['tanggal']); ?>"></div>
        <div class="col-12"><label class="form-label">Isi</label><textarea name="isi" class="form-control" rows="5"><?php echo h($row['isi']); ?></textarea></div>
      </div>
      <div class="mt-3"><button class="btn btn-success">Simpan</button> <a class="btn btn-secondary" href="pengumuman.php">Batal</a></div>
    </form>
  </div></div>
<?php
} else {
  $res = $mysqli->query("SELECT * FROM pengumuman ORDER BY id DESC");
?>
  <div class="table-responsive">
  <table class="table table-bordered table-striped align-middle">
    <thead><tr><th>ID</th><th>Judul</th><th>Tanggal</th><th>Isi</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo (int)$r['id']; ?></td>
        <td><?php echo h($r['judul']); ?></td>
        <td><?php echo h($r['tanggal']); ?></td>
        <td><?php echo nl2br(h($r['isi'])); ?></td>
        <td>
          <a class="btn btn-sm btn-warning" href="?edit=<?php echo (int)$r['id']; ?>">Edit</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus pengumuman ini?')">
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
