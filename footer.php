</main>
<footer class="portal-footer">
  <div class="container app-container portal-footer-grid">
    <div class="portal-footer-brand">
      <div class="portal-footer-name">
        <img class="portal-brand-mark" src="assets/logo-pengaduan.png" alt="">
        <span class="portal-footer-copy"><strong>Pengaduan Sekolah</strong><small>SMK PGRI 2 PONOROGO</small></span>
      </div>
      <p>Satu layanan untuk menyampaikan aspirasi dan membantu tindak lanjut pengaduan sekolah.</p>
    </div>
    <nav aria-label="Navigasi portal">
      <h2>Portal</h2>
      <a href="dashboard.php">Dashboard</a>
      <?php if ($user): ?>
        <?php if ($user['role'] === 'pelapor'): ?>
          <a href="complaints_create.php">Buat Pengaduan</a>
          <a href="complaints_list.php">Pengaduan Saya</a>
        <?php elseif ($user['role'] === 'petugas'): ?>
          <a href="complaints_manage.php">Kelola Pengaduan</a>
        <?php else: ?>
          <a href="complaints_manage.php">Kelola Pengaduan</a>
          <a href="users_manage.php">Kelola Akun</a>
        <?php endif; ?>
      <?php endif; ?>
    </nav>
    <div>
      <h2>Akses</h2>
      <?php if ($user): ?>
        <span><?= e($user['nama']) ?></span>
        <span>Peran <?= e(ucfirst($user['role'])) ?></span>
        <a href="logout.php">Keluar</a>
      <?php else: ?>
        <a href="index.php">Masuk</a>
        <a href="registration.php">Daftar Pelapor</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="container app-container portal-footer-bottom">
    <span>&copy; <?= date('Y') ?> Pengaduan Sekolah</span>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
