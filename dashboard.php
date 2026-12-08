<?php
require_once __DIR__ . '/includes/header.php';
require_login();

$user = current_user();
$role = $user['role'];

$counts = [
    'complaints' => 0,
    'users' => 0,
    'new' => 0,
    'processed' => 0,
    'done' => 0,
];

if ($role === 'pelapor') {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM complaints WHERE user_id = ?');
    $stmt->execute([$user['id']]);
    $counts['complaints'] = (int) $stmt->fetchColumn();
} else {
    $counts['complaints'] = (int) $pdo->query('SELECT COUNT(*) FROM complaints')->fetchColumn();
    $counts['new'] = (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status='Baru'")->fetchColumn();
    $counts['processed'] = (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status='Diproses'")->fetchColumn();
    $counts['done'] = (int) $pdo->query("SELECT COUNT(*) FROM complaints WHERE status='Selesai'")->fetchColumn();
    if ($role === 'admin') {
        $counts['users'] = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
?>
<div class="dashboard-welcome">
  Selamat datang, <strong><?= e($user['nama']) ?></strong>. Anda masuk sebagai <strong><?= e(ucfirst($role)) ?></strong>.
</div>
<div class="row g-3">
  <div class="col-md-4">
    <div class="card metric-card"><div class="card-body">
      <div class="metric-label">Total Pengaduan</div>
      <div class="metric-value"><?= $counts['complaints'] ?></div>
    </div></div>
  </div>

  <?php if ($role !== 'pelapor'): ?>
  <div class="col-md-4">
    <div class="card metric-card"><div class="card-body">
      <div class="metric-label">Status Baru</div>
      <div class="metric-value"><?= $counts['new'] ?></div>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card metric-card"><div class="card-body">
      <div class="metric-label">Diproses / Selesai</div>
      <div class="metric-value"><?= $counts['processed'] + $counts['done'] ?></div>
    </div></div>
  </div>
  <?php endif; ?>

  <?php if ($role === 'admin'): ?>
  <div class="col-md-4">
    <div class="card metric-card"><div class="card-body">
      <div class="metric-label">Total Pengguna</div>
      <div class="metric-value"><?= $counts['users'] ?></div>
    </div></div>
  </div>
  <?php endif; ?>

  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <h5 class="mb-3">Menu Akses Cepat</h5>
        <div class="d-flex flex-wrap gap-2">
          <?php if ($role === 'pelapor'): ?>
            <a class="btn btn-primary" href="complaints_create.php">Buat Pengaduan</a>
            <a class="btn btn-outline-primary" href="complaints_list.php">Pengaduan Saya</a>
          <?php elseif ($role === 'petugas'): ?>
            <a class="btn btn-primary" href="complaints_manage.php">Kelola Pengaduan</a>
          <?php else: ?>
            <a class="btn btn-primary" href="users_manage.php">Kelola Akun</a>
            <a class="btn btn-outline-primary" href="complaints_manage.php">Lihat Pengaduan</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
