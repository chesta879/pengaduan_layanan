<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        unset($user['password']);
        $_SESSION['user'] = $user;
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Username atau password salah.';
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk — Pengaduan Layanan Sekolah</title>
  <link href="assets/style.css" rel="stylesheet">
</head>
<body class="auth-page">
<header class="auth-masthead">
  <div class="container app-container auth-masthead-inner">
    <a class="navbar-brand portal-brand" href="index.php">
      <img class="portal-brand-mark" src="assets/logo-pengaduan.png" alt="">
      <span class="portal-brand-copy"><strong>Pengaduan Sekolah</strong><small>SMK PGRI 2 PONOROGO</small></span>
    </a>
    <a class="auth-home-link" href="index.php"><span aria-hidden="true">⌂</span> Beranda</a>
  </div>
</header>
<section class="auth-hero" aria-label="Tentang layanan pengaduan">
  <div class="container app-container auth-hero-inner">
    <div>
      <p class="eyebrow">Layanan Aspirasi</p>
      <h1>Masuk ke <em>Portal</em></h1>
      <p class="auth-hero-note">Sampaikan kendala dan aspirasi Anda melalui satu ruang yang teratur, aman, dan mudah ditindaklanjuti.</p>
    </div>
    <div class="hero-service-icon" aria-hidden="true"><span>•••</span><i></i></div>
  </div>
</section>
<main class="auth-main">
    <div class="auth-form-wrap auth-login-card">
      <header class="form-heading auth-card-heading">
        <span class="auth-user-icon" aria-hidden="true"></span>
        <div>
          <h2>Masuk ke Akun</h2>
          <p>Gunakan username dan kata sandi Anda.</p>
        </div>
      </header>

      <?php if ($error): ?>
        <div class="auth-alert" role="alert"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" class="auth-form">
        <label class="auth-input-wrap" for="username">
          <span class="auth-field-icon auth-user-icon" aria-hidden="true"></span>
          <input id="username" type="text" name="username" value="<?= e(trim($_POST['username'] ?? '')) ?>" placeholder="Username" autocomplete="username" required autofocus aria-label="Username">
        </label>
        <label class="auth-input-wrap" for="password">
          <span class="auth-field-icon auth-lock-icon" aria-hidden="true"></span>
          <input id="password" type="password" name="password" placeholder="Password" autocomplete="current-password" required aria-label="Password">
          <button type="button" class="password-toggle" aria-label="Tampilkan password" aria-pressed="false"><span class="auth-eye-icon" aria-hidden="true"></span></button>
        </label>
        <button type="submit" class="auth-submit auth-login-submit">
          <span aria-hidden="true">↪</span>
          <span>Masuk</span>
        </button>
      </form>

      <p class="auth-switch"><span>Belum punya akun?</span> <a href="registration.php">Buat akun</a></p>
    </div>
</main>
<footer class="auth-footer">
  <div class="container app-container auth-footer-inner">
    <div class="auth-footer-brand">
      <img src="assets/logo-pengaduan.png" alt="">
      <span><strong>Pengaduan Sekolah</strong><small>SMK PGRI 2 PONOROGO</small></span>
    </div>
    <p>“Bersama Membangun Pelayanan Sekolah yang Lebih Baik”</p>
    <span class="auth-copyright">© <?= date('Y') ?> Pengaduan Sekolah. All rights reserved.</span>
  </div>
</footer>
<script>
  document.querySelector('.password-toggle').addEventListener('click', function () {
    const password = document.getElementById('password');
    const visible = password.type === 'password';
    password.type = visible ? 'text' : 'password';
    this.setAttribute('aria-pressed', visible ? 'true' : 'false');
    this.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
  });
</script>
</body>
</html>
