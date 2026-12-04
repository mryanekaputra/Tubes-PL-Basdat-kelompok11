<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars(($title ?? APP_NAME) . ' | ' . APP_NAME) ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= BASE_URL ?>/index.php?url=<?= !empty($_SESSION['user']) ? urlencode($this->homeRoute()) : 'auth/login' ?>"><?= APP_NAME ?></a>
  <?php if (!empty($_SESSION['user'])): ?>
    <div class="user">
      <?= $this->e($_SESSION['user']['nama']) ?>
      <span class="role-badge role-<?= $this->e($this->userRole()) ?>"><?= $this->e($this->roleLabel()) ?></span>
      <a href="<?= BASE_URL ?>/index.php?url=auth/logout">Logout</a>
    </div>
  <?php endif; ?>
</header>
<?php if (!empty($_SESSION['user'])):
  $currentUrl = trim($_GET['url'] ?? 'dashboard/index', '/');
  $activeSection = explode('/', $currentUrl)[0] ?? 'dashboard';
?>
<nav class="nav">
  <div class="sidebar-logos">
    <div class="logo-hmsi-bg">
      <img src="<?= BASE_URL ?>/assets/img/logo-hmsi.png" alt="Logo HMSI">
    </div>
    <img class="logo-dagri" src="<?= BASE_URL ?>/assets/img/logo-dagri.png" alt="Logo DAGRI">
  </div>
  <a class="<?= $activeSection === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?url=dashboard/index">Dashboard</a>
  <a class="<?= $activeSection === 'proker' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?url=proker/index">Program Kerja</a>
  <a class="<?= $activeSection === 'dokumen' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?url=dokumen/index">Arsip Dokumen</a>
  <a class="<?= $activeSection === 'rapat' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?url=rapat/index">Rapat</a>
  <?php if ($this->hasRole(['kepala_departemen'])): ?>
    <a class="<?= ($activeSection === 'pengurus' || $activeSection === 'divisi') ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php?url=pengurus/index">Pengurus &amp; Divisi</a>
  <?php endif; ?>
</nav>
<?php endif; ?>
<main class="container">
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="alert"><?= $this->e($_SESSION['flash']); unset($_SESSION['flash']); ?></div>
<?php endif; ?>
