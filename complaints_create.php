<?php
require_once __DIR__ . '/includes/header.php';
require_role(['pelapor']);

$user = current_user();
$categories = $pdo->query('SELECT * FROM categories ORDER BY nama_kategori')->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = (int)($_POST['category_id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if ($category_id > 0 && $judul !== '' && $isi !== '') {
        $nomor = complaint_number();
        $stmt = $pdo->prepare('INSERT INTO complaints (nomor_pengaduan, user_id, category_id, judul, isi, tanggal, status) VALUES (?, ?, ?, ?, ?, CURDATE(), "Baru")');
        $stmt->execute([$nomor, $user['id'], $category_id, $judul, $isi]);
        flash('success', 'Pengaduan berhasil dikirim.');
        header('Location: complaints_list.php');
        exit;
    }
    $error = 'Semua bidang harus diisi.';
}
?>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body p-4">
        <h4 class="mb-3">Buat Pengaduan</h4>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select" required>
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= (int)$cat['id'] ?>"><?= e($cat['nama_kategori']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Isi Pengaduan</label>
            <textarea name="isi" class="form-control" required></textarea>
          </div>
          <button class="btn btn-primary">Simpan</button>
          <a class="btn btn-outline-secondary" href="dashboard.php">Kembali</a>
        </form>
      </div>
    </div>
    <div class="col-lg-4">
      <aside class="card" aria-label="Informasi pengaduan">
        <div class="card-body">
          <h4 class="mb-3">Informasi Laporan</h4>
          <p class="context-copy">Tuliskan data yang jelas agar pengaduan dapat ditinjau dan ditindaklanjuti dengan tepat.</p>
          <div class="context-statuses">
            <span class="status-badge status-baru">Baru</span>
            <span class="status-badge status-diproses">Diproses</span>
            <span class="status-badge status-selesai">Selesai</span>
          </div>
        </div>
      </aside>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
