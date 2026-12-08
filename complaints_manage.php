<?php
require_once __DIR__ . '/includes/header.php';
require_role(['petugas', 'admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? 'Baru';
    if (in_array($status, ['Baru', 'Diproses', 'Selesai'], true)) {
        $stmt = $pdo->prepare('UPDATE complaints SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        flash('success', 'Status pengaduan diperbarui.');
    }
    header('Location: complaints_manage.php');
    exit;
}

$rows = $pdo->query('
    SELECT c.*, u.nama AS nama_pelapor, cat.nama_kategori
    FROM complaints c
    JOIN users u ON u.id = c.user_id
    JOIN categories cat ON cat.id = c.category_id
    ORDER BY c.id DESC
')->fetchAll();
$msg = flash('success');
?>
<div class="card">
  <div class="card-body p-4">
    <?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Pelapor</th>
            <th>Kategori</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="7" class="empty-state">Belum ada pengaduan yang perlu ditinjau.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= e($row['nomor_pengaduan']) ?></td>
              <td><?= e($row['nama_pelapor']) ?></td>
              <td><?= e($row['nama_kategori']) ?></td>
              <td><?= e($row['judul']) ?></td>
              <td style="max-width: 320px; white-space: normal;"><?= e($row['isi']) ?></td>
              <td><span class="status-badge <?= $row['status'] === 'Baru' ? 'status-baru' : ($row['status'] === 'Diproses' ? 'status-diproses' : 'status-selesai') ?>"><?= e($row['status']) ?></span></td>
              <td style="min-width: 180px;">
                <form method="post" class="d-flex gap-2">
                  <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                  <select name="status" class="form-select form-select-sm">
                    <option value="Baru" <?= $row['status'] === 'Baru' ? 'selected' : '' ?>>Baru</option>
                    <option value="Diproses" <?= $row['status'] === 'Diproses' ? 'selected' : '' ?>>Diproses</option>
                    <option value="Selesai" <?= $row['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                  </select>
                  <button class="btn btn-sm btn-primary">Simpan</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
