<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
$user = current_user();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistem Pengaduan Layanan Sekolah</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/style.css" rel="stylesheet">
</head>
<body class="app-page">
<nav class="navbar navbar-expand-lg portal-masthead" aria-label="Navigasi utama">
  <div class="container app-container">
    <a class="navbar-brand portal-brand" href="dashboard.php" aria-label="Dashboard Pengaduan Sekolah">
      <img class="portal-brand-mark" src="assets/logo-pengaduan.png" alt="">
      <span class="portal-brand-copy"><strong>Pengaduan Sekolah</strong><small>SMK PGRI 2 PONOROGO</small></span>
    </a>
    <?php if ($user): ?>
      <?php $current = basename($_SERVER['PHP_SELF']); ?>
      <button class="navbar-toggler app-nav-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appNavigation" aria-controls="appNavigation" aria-expanded="false" aria-label="Buka navigasi">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="appNavigation">
        <ul class="navbar-nav app-nav-links">
          <li class="nav-item">
            <a class="nav-link <?= $current === 'dashboard.php' ? 'active' : '' ?>" <?= $current === 'dashboard.php' ? 'aria-current="page"' : '' ?> href="dashboard.php">Dashboard</a>
          </li>
          <?php if ($user['role'] === 'pelapor'): ?>
            <li class="nav-item"><a class="nav-link <?= $current === 'complaints_create.php' ? 'active' : '' ?>" <?= $current === 'complaints_create.php' ? 'aria-current="page"' : '' ?> href="complaints_create.php">Buat Pengaduan</a></li>
            <li class="nav-item"><a class="nav-link <?= $current === 'complaints_list.php' ? 'active' : '' ?>" <?= $current === 'complaints_list.php' ? 'aria-current="page"' : '' ?> href="complaints_list.php">Pengaduan Saya</a></li>
          <?php endif; ?>
          <?php if (in_array($user['role'], ['petugas', 'admin'], true)): ?>
            <li class="nav-item"><a class="nav-link <?= $current === 'complaints_manage.php' ? 'active' : '' ?>" <?= $current === 'complaints_manage.php' ? 'aria-current="page"' : '' ?> href="complaints_manage.php">Kelola Pengaduan</a></li>
          <?php endif; ?>
          <?php if ($user['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link <?= $current === 'users_manage.php' ? 'active' : '' ?>" <?= $current === 'users_manage.php' ? 'aria-current="page"' : '' ?> href="users_manage.php">Kelola Akun</a></li>
          <?php endif; ?>
        </ul>
        <div class="app-account">
          <div class="app-account-copy">
            <strong><?= e($user['nama']) ?></strong>
            <span><?= e(ucfirst($user['role'])) ?></span>
          </div>
          <a class="app-logout" href="logout.php">Keluar</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</nav>
<?php
$current = basename($_SERVER['PHP_SELF']);
$pageMeta = [
  'dashboard.php' => ['Dashboard', 'Ringkasan Layanan'],
  'complaints_create.php' => ['Buat Pengaduan', 'Laporan Baru'],
  'complaints_list.php' => ['Pengaduan Saya', 'Riwayat Laporan'],
  'complaints_manage.php' => ['Kelola Pengaduan', 'Penanganan Laporan'],
  'users_manage.php' => ['Kelola Akun', 'Administrasi Pengguna'],
];
$title = $pageMeta[$current][0] ?? 'Pengaduan Sekolah';
$eyebrow = $pageMeta[$current][1] ?? 'Portal Sekolah';
?>
<header class="portal-hero">
  <div class="container app-container">
    <nav class="portal-breadcrumb" aria-label="Breadcrumb">
      <a href="dashboard.php">Beranda</a>
      <span aria-hidden="true">/</span>
      <span aria-current="page"><?= e($title) ?></span>
    </nav>
    <div class="portal-hero-copy">
      <p><?= e($eyebrow) ?></p>
      <h1><?= e($title) ?></h1>
    </div>
  </div>
</header>
<main class="container app-container app-main">
