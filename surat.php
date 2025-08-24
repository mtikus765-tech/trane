<?php require_once __DIR__.'/config.php'; require_login(); ?>
<?php include __DIR__.'/header.php'; ?>
<?php echo file_get_contents(__DIR__.'/crud_helpers.php'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Surat</h4>
  <a href="?add=1" class="btn btn-primary btn-sm">Tambah</a>
</div>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') { check_csrf();
  $aksi = $_POST['aksi'] ?? '';
  if ($aksi==='save') {
    $id   = intval($_POST['id'] ?? 0);
    $jenis= post('jenis_surat'); $tanggal = post('tanggal'); $warga_id = intval($_POST['warga_id'] ?? 0); $ket = post('keterangan');
    if ($id>0) {
      $stmt = $mysqli->prepare("UPDATE surat SET jenis_surat=?, tanggal=?, warga_id=?, keterangan=? WHERE id=?");
      $stmt->bind_param('ssisi',$jenis,$tanggal,$warga_id,$ket,$id);
    } else {
      $stmt = $mysqli->prepare("INSERT INTO surat(jenis_surat,tanggal,warga_id,keterangan) VALUES(?,?,?,?)");
      $stmt->bind_param('ssis',$jenis,$tanggal,$warga_id,$ket);
    }
    $stmt->execute();
  } elseif ($aksi==='delete') {
    $id = intval($_POST['id'] ?? 0);
    $stmt = $mysqli->prepare("DELETE FROM surat WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute();
  }
  header('Location: surat.php'); exit;
}
if (isset($_GET['add']) || isset($_GET['edit'])){
  $row = ['id'=>0,'jenis_surat'=>'','tanggal'=>'','warga_id'=>0,'keterangan'=>''];
  if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']); $stmt = $mysqli->prepare("SELECT * FROM surat WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
  }
  $warga = $mysqli->query("SELECT id,nama FROM warga ORDER BY nama ASC");
?>
  <div class="card mb-3"><div class="card-body">
    <form method="post">
      <?php csrf_field(); ?>
      <input type="hidden" name="aksi" value="save">
      <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Jenis Surat</label><input name="jenis_surat" class="form-control" value="<?php echo h($row['jenis_surat']); ?>" required></div>
        <div class="col-md-4"><label class="form-label">Tanggal</label><input type="date" name="tanggal" class="form-control" value="<?php echo h($row['tanggal']); ?>"></div>
        <div class="col-md-4"><label class="form-label">Warga</label>
          <select name="warga_id" class="form-select">
            <?php while($w = $warga->fetch_assoc()): ?>
              <option value="<?php echo (int)$w['id']; ?>" <?php echo ((int)$row['warga_id']===(int)$w['id']?'selected':''); ?>><?php echo h($w['nama']); ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="col-12"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control"><?php echo h($row['keterangan']); ?></textarea></div>
      </div>
      <div class="mt-3"><button class="btn btn-success">Simpan</button> <a class="btn btn-secondary" href="surat.php">Batal</a></div>
    </form>
  </div></div>
<?php
} else {
  $res = $mysqli->query("SELECT s.*, w.nama as warga_nama FROM surat s LEFT JOIN warga w ON w.id=s.warga_id ORDER BY s.id DESC");
?>
  <div class="table-responsive">
  <table class="table table-bordered table-striped align-middle">
    <thead><tr><th>ID</th><th>Jenis</th><th>Tanggal</th><th>Warga</th><th>Keterangan</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo (int)$r['id']; ?></td>
        <td><?php echo h($r['jenis_surat']); ?></td>
        <td><?php echo h($r['tanggal']); ?></td>
        <td><?php echo h($r['warga_nama']); ?></td>
        <td><?php echo h($r['keterangan']); ?></td>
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
