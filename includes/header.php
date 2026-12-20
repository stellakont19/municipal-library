<?php
require_once __DIR__ . '/bootstrap.php';
$user = current_user();
?>
<!doctype html>
<html lang="el">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="/library/assets/css/style.css">
  <?php if (!empty($includeLeaflet)): ?>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <?php endif; ?>
</head>
<body>
<header class="site-header">
  <a class="brand" href="/library/index.php"><span class="brand-mark">Β</span><span><?= e(APP_NAME) ?><small>Γνώση για όλους</small></span></a>
  <button class="nav-toggle" aria-label="Άνοιγμα μενού" aria-expanded="false">☰</button>
  <nav class="main-nav">
    <a href="/library/index.php#about">Η βιβλιοθήκη</a>
    <a href="/library/index.php#services">Υπηρεσίες</a>
    <a href="/library/index.php#location">Τοποθεσία</a>
    <?php if ($user): ?>
      <a href="/library/dashboard.php">Dashboard</a>
      <form class="nav-form" method="post" action="/library/auth/logout.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <button class="nav-link" type="submit">Αποσύνδεση</button>
      </form>
    <?php else: ?>
      <a href="/library/auth/login.php">Σύνδεση</a>
      <a class="nav-cta" href="/library/auth/register.php">Εγγραφή</a>
    <?php endif; ?>
  </nav>
</header>
