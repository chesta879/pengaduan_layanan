<?php
require_once __DIR__ . '/includes/header.php';
require_role(['pelapor']);

$user = current_user();
$stmt = $pdo->prepare('
    SELECT c.*, cat.nama_kategori
    FROM complaints c
    JOIN categories cat ON cat.id = c.category_id
    WHERE c.user_id = ?
    ORDER BY c.id DESC
');
$stmt->execute([$user['id']]);
$rows = $stmt->fetchAll();
$msg = flash('success');
?>
<div class="page-actions">
  <a class="btn btn-primary" href="complaints_create.php">Buat Pengaduan</a>
</div>
<div class="card">
  <div class="card-body p-4">
    <?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>

    <div class="table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kategori</th>
            <th>Judul</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows): ?>
            <tr><td colspan="5" class="empty-state">Belum ada pengaduan. Gunakan tombol Buat Pengaduan untuk mulai menyampaikan laporan.</td></tr>
          <?php endif; ?>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= e($row['nomor_pengaduan']) ?></td>
              <td><?= e($row['tanggal']) ?></td>
              <td><?= e($row['nama_kategori']) ?></td>
              <td><?= e($row['judul']) ?></td>
              <td>
                <span class="status-badge <?= $row['status'] === 'Baru' ? 'status-baru' : ($row['status'] === 'Diproses' ? 'status-diproses' : 'status-selesai') ?>">
                  <?= e($row['status']) ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
