<?php require_once __DIR__.'/config.php'; ?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
      <a class="navbar-brand" href="dashboard.php">Admin Desa</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php if (is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="warga.php">Data Warga</a></li>
          <li class="nav-item"><a class="nav-link" href="surat.php">Surat</a></li>
          <li class="nav-item"><a class="nav-link" href="pengumuman.php">Pengumuman</a></li>
          <li class="nav-item"><a class="nav-link" href="keuangan.php">Keuangan</a></li>
          <?php if (current_user_role()==='admin'): ?>
          <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
          <?php endif; ?>
          <?php endif; ?>
        </ul>
        <ul class="navbar-nav">
          <?php if (is_logged_in()): ?>
            <li class="nav-item"><span class="navbar-text text-light me-3"><?php echo htmlspecialchars($_SESSION['nama']); ?></span></li>
            <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <div class="container">
