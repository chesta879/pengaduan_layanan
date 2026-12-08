<?php
require_once __DIR__ . '/includes/header.php';
require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = $_POST['role'] ?? 'pelapor';

    if ($nama !== '' && $username !== '' && $password !== '' && in_array($role, ['pelapor','petugas','admin'], true)) {
        $stmt = $pdo->prepare('INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT), $role]);
        flash('success', 'Akun berhasil ditambahkan.');
        header('Location: users_manage.php');
        exit;
    }
    flash('error', 'Semua field wajib diisi.');
    header('Location: users_manage.php');
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    if ($id !== (int)current_user()['id']) {
        $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
        $stmt->execute([$id]);
        flash('success', 'Akun berhasil dihapus.');
    }
    header('Location: users_manage.php');
    exit;
}

$rows = $pdo->query('SELECT id, nama, username, role, created_at FROM users ORDER BY id DESC')->fetchAll();
$msg = flash('success');
$err = flash('error');
?>
<div class="row g-3">
  <div class="col-lg-5">
    <div class="card">
      <div class="card-body p-4">
        <h4 class="mb-3">Tambah Akun</h4>
        <?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="text" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
              <option value="pelapor">Pelapor</option>
              <option value="petugas">Petugas</option>
              <option value="admin">Admin</option>
            </select>
          </div>
          <button class="btn btn-primary">Simpan</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card">
      <div class="card-body p-4">
        <h4 class="mb-3">Daftar Akun</h4>
        <div class="table-responsive">
          <table class="table table-bordered align-middle users-table">
            <thead class="table-light">
              <tr>
                <th>Nama</th><th>Username</th><th>Role</th><th>Dibuat</th><th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rows as $row): ?>
                <tr>
                  <td><?= e($row['nama']) ?></td>
                  <td><?= e($row['username']) ?></td>
                  <td><span class="role-badge"><?= e($row['role']) ?></span></td>
                  <td><?= e($row['created_at']) ?></td>
                  <td>
                    <?php if ((int)$row['id'] !== (int)current_user()['id']): ?>
                      <a class="btn btn-sm btn-outline-danger" href="users_manage.php?delete=<?= (int)$row['id'] ?>" onclick="return confirm('Hapus akun ini?')">Hapus</a>
                    <?php else: ?>
                      <span class="text-muted small">Akun aktif</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
