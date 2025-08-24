<?php require_once __DIR__.'/config.php'; require_login(); ?>
<?php include __DIR__.'/header.php'; ?>
<h4 class="mb-4">Dashboard</h4>
<div class="row g-3">
  <?php
    $count = function($table) use ($mysqli) {
      $res = $mysqli->query("SELECT COUNT(*) c FROM $table");
      return $res ? $res->fetch_assoc()['c'] : 0;
    };
  ?>
  <div class="col-md-3"><div class="card text-bg-primary"><div class="card-body"><h6>Warga</h6><div class="display-6"><?php echo $count('warga'); ?></div></div></div></div>
  <div class="col-md-3"><div class="card text-bg-success"><div class="card-body"><h6>Surat</h6><div class="display-6"><?php echo $count('surat'); ?></div></div></div></div>
  <div class="col-md-3"><div class="card text-bg-warning"><div class="card-body"><h6>Pengumuman</h6><div class="display-6"><?php echo $count('pengumuman'); ?></div></div></div></div>
  <div class="col-md-3"><div class="card text-bg-danger"><div class="card-body"><h6>Transaksi</h6><div class="display-6"><?php echo $count('keuangan'); ?></div></div></div></div>
</div>
<?php include __DIR__.'/footer.php'; ?>
