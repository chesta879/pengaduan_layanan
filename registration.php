<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$nama = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirmation = $_POST['password_confirmation'] ?? '';

    if ($nama === '') {
        $errors[] = 'Nama lengkap wajib diisi.';
    } elseif (mb_strlen($nama, 'UTF-8') < 2) {
        $errors[] = 'Nama lengkap minimal 2 karakter.';
    } elseif (mb_strlen($nama, 'UTF-8') > 100) {
        $errors[] = 'Nama lengkap maksimal 100 karakter.';
    }

    if ($username === '') {
        $errors[] = 'Username wajib diisi.';
    } elseif (strlen($username) < 3) {
        $errors[] = 'Username minimal 3 karakter.';
    } elseif (strlen($username) > 50) {
        $errors[] = 'Username maksimal 50 karakter.';
    } elseif (!preg_match('/^[A-Za-z0-9_.-]+$/', $username)) {
        $errors[] = 'Username hanya boleh memakai huruf, angka, titik, garis bawah, atau strip.';
    }

    if ($password === '') {
        $errors[] = 'Password wajib diisi.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter.';
    } elseif (strlen($password) > 72) {
        $errors[] = 'Password maksimal 72 karakter.';
    }

    if ($password_confirmation === '') {
        $errors[] = 'Konfirmasi password wajib diisi.';
    } elseif (!hash_equals($password, $password_confirmation)) {
        $errors[] = 'Konfirmasi password tidak sama.';
    }

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $check->execute([$username]);

        if ($check->fetch()) {
            $errors[] = 'Username sudah digunakan. Silakan pilih username lain.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)'
                );
                $stmt->execute([$nama, $username, $hashed_password, 'pelapor']);

                $user_id = (int) $pdo->lastInsertId();
                $_SESSION['user'] = [
                    'id' => $user_id,
                    'nama' => $nama,
                    'username' => $username,
                    'role' => 'pelapor',
                ];

                header('Location: dashboard.php');
                exit;
            } catch (PDOException $exception) {
                if (isset($exception->errorInfo[1]) && (int) $exception->errorInfo[1] === 1062) {
                    $errors[] = 'Username sudah digunakan. Silakan pilih username lain.';
                } else {
                    throw $exception;
                }
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buat Akun — Pengaduan Layanan Sekolah</title>
  <link href="assets/style.css" rel="stylesheet">
</head>
<body class="auth-page">
<header class="auth-masthead">
  <div class="container app-container auth-masthead-inner">
    <a class="navbar-brand portal-brand" href="index.php">
      <img class="portal-brand-mark" src="assets/logo-pengaduan.png" alt="">
      <span class="portal-brand-copy"><strong>Pengaduan Sekolah</strong><small>SMK PGRI 2 PONOROGO</small></span>
    </a>
    <a class="auth-home-link" href="index.php"><span aria-hidden="true">⌂</span> Masuk</a>
  </div>
</header>
<section class="auth-hero" aria-label="Tentang layanan pengaduan">
  <div class="container app-container auth-hero-inner">
    <div>
      <p class="eyebrow">Pendaftaran Pelapor</p>
      <h1>Buat Akun Baru</h1>
    </div>
    <p class="auth-hero-note">Buat akun Pelapor untuk menyampaikan laporan dan memantau perkembangan setiap pengaduan Anda.</p>
  </div>
</section>
<main class="auth-main">
    <div class="auth-form-wrap">
      <header class="form-heading">
        <p class="eyebrow">Pendaftaran Pelapor</p>
        <h2>Buat akun baru</h2>
        <p>Lengkapi data berikut untuk mulai menyampaikan laporan.</p>
      </header>

      <?php if ($errors): ?>
        <div class="auth-alert" role="alert">
          <?php foreach ($errors as $error): ?>
            <div><?= e($error) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="post" class="auth-form">
        <div class="field-group">
          <label for="nama">Nama Lengkap</label>
          <input id="nama" type="text" name="nama" value="<?= e($nama) ?>" maxlength="100" autocomplete="name" required autofocus>
        </div>
        <div class="field-group">
          <label for="username">Username</label>
          <input id="username" type="text" name="username" value="<?= e($username) ?>" maxlength="50" autocomplete="username" required>
        </div>
        <div class="field-group">
          <label for="password">Password</label>
          <input id="password" type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <div class="field-group">
          <label for="password_confirmation">Konfirmasi Password</label>
          <input id="password_confirmation" type="password" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
        </div>
        <button type="submit" class="auth-submit">
          <span>Buat Akun</span>
          <span class="submit-arrow" aria-hidden="true">→</span>
        </button>
      </form>

      <p class="auth-switch">Sudah punya akun? <a href="index.php">Masuk</a></p>
    </div>
</main>
<footer class="auth-footer">
  <div class="container app-container">
    <div class="auth-footer-brand">
      <img src="assets/logo-pengaduan.png" alt="">
      <span><strong>Pengaduan Sekolah</strong><small>SMK PGRI 2 PONOROGO</small></span>
    </div>
    <p>“Bersama Membangun Pelayanan Sekolah yang Lebih Baik”</p>
    <span class="auth-copyright">© <?= date('Y') ?> Pengaduan Sekolah. All rights reserved.</span>
  </div>
</footer>
</body>
</html>
