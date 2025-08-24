<?php require_once __DIR__.'/config.php'; require_login(); require_admin(); ?>
<?php include __DIR__.'/header.php'; ?>
<?php echo file_get_contents(__DIR__.'/crud_helpers.php'); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>Users</h4>
  <a href="?add=1" class="btn btn-primary btn-sm">Tambah</a>
</div>
<?php
if ($_SERVER['REQUEST_METHOD']==='POST') { check_csrf();
  $aksi = $_POST['aksi'] ?? '';
  if ($aksi==='save') {
    $id   = intval($_POST['id'] ?? 0);
    $nama = post('nama'); $email = post('email'); $role = post('role');
    $pass = post('password');
    if ($id>0) {
      if ($pass!=='') {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("UPDATE users SET nama=?, email=?, role=?, password_hash=? WHERE id=?");
        $stmt->bind_param('ssssi',$nama,$email,$role,$hash,$id);
      } else {
        $stmt = $mysqli->prepare("UPDATE users SET nama=?, email=?, role=? WHERE id=?");
        $stmt->bind_param('sssi',$nama,$email,$role,$id);
      }
    } else {
      $hash = password_hash($pass or 'admin123', PASSWORD_DEFAULT);
      $stmt = $mysqli->prepare("INSERT INTO users(nama,email,password_hash,role) VALUES(?,?,?,?)");
      $stmt->bind_param('ssss',$nama,$email,$hash,$role);
    }
    $stmt->execute();
  } elseif ($aksi==='delete') {
    $id = intval($_POST['id'] ?? 0);
    if ($id === (int)($_SESSION['user_id'])) { die('Tidak bisa hapus diri sendiri'); }
    $stmt = $mysqli->prepare("DELETE FROM users WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute();
  }
  header('Location: users.php'); exit;
}
if (isset($_GET['add']) || isset($_GET['edit'])){
  $row = ['id'=>0,'nama'=>'','email'=>'','role'=>'operator'];
  if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']); $stmt = $mysqli->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param('i',$id); $stmt->execute(); $row = $stmt->get_result()->fetch_assoc();
  }
?>
  <div class="card mb-3"><div class="card-body">
    <form method="post">
      <?php csrf_field(); ?>
      <input type="hidden" name="aksi" value="save">
      <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
      <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Nama</label><input name="nama" class="form-control" value="<?php echo h($row['nama']); ?>" required></div>
        <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?php echo h($row['email']); ?>" required></div>
        <div class="col-md-4"><label class="form-label">Role</label>
          <select name="role" class="form-select">
            <option value="admin" <?php echo ($row['role']==='admin'?'selected':''); ?>>Admin</option>
            <option value="operator" <?php echo ($row['role']==='operator'?'selected':''); ?>>Operator</option>
          </select>
        </div>
        <div class="col-md-4"><label class="form-label">Password (opsional)</label><input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ganti"></div>
      </div>
      <div class="mt-3"><button class="btn btn-success">Simpan</button> <a class="btn btn-secondary" href="users.php">Batal</a></div>
    </form>
  </div></div>
<?php
} else {
  $res = $mysqli->query("SELECT id,nama,email,role,created_at FROM users ORDER BY id DESC");
?>
  <div class="table-responsive">
  <table class="table table-bordered table-striped align-middle">
    <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Created</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php while($r = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo (int)$r['id']; ?></td>
        <td><?php echo h($r['nama']); ?></td>
        <td><?php echo h($r['email']); ?></td>
        <td><?php echo h($r['role']); ?></td>
        <td><?php echo h($r['created_at']); ?></td>
        <td>
          <a class="btn btn-sm btn-warning" href="?edit=<?php echo (int)$r['id']; ?>">Edit</a>
          <form method="post" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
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
