<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= e(csrf_token()) ?>">
<title><?= e($title ?? 'Welcome') ?> | Restaurantly</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header class="top">
  <a class="brand" href="<?= url('home') ?>">Restaurantly</a>
  <button class="burger" aria-label="Menu" aria-expanded="false" id="burger">Menu</button>
  <nav id="nav" aria-label="Main navigation">
    <?php $currentPage = (string)($_GET['page'] ?? 'home'); ?>
    <a class="<?= $currentPage === 'home' ? 'active' : '' ?>" <?= $currentPage === 'home' ? 'aria-current="page"' : '' ?> href="<?= url('home') ?>">Home</a>
    <a class="<?= $currentPage === 'about' ? 'active' : '' ?>" <?= $currentPage === 'about' ? 'aria-current="page"' : '' ?> href="<?= url('about') ?>">About</a>
    <a class="<?= in_array($currentPage, ['menu', 'menu_items', 'menu_item_form'], true) ? 'active' : '' ?>" <?= in_array($currentPage, ['menu', 'menu_items', 'menu_item_form'], true) ? 'aria-current="page"' : '' ?> href="<?= url('menu') ?>">Menu</a>
    <a class="<?= in_array($currentPage, ['reserve', 'reservations', 'reservation_status'], true) ? 'active' : '' ?>" <?= in_array($currentPage, ['reserve', 'reservations', 'reservation_status'], true) ? 'aria-current="page"' : '' ?> href="<?= url('reserve') ?>">Reservations</a>
    <a class="<?= $currentPage === 'our_restaurants' ? 'active' : '' ?>" <?= $currentPage === 'our_restaurants' ? 'aria-current="page"' : '' ?> href="<?= url('our_restaurants') ?>">Our Restaurants</a>
    <a class="<?= $currentPage === 'contact' ? 'active' : '' ?>" <?= $currentPage === 'contact' ? 'aria-current="page"' : '' ?> href="<?= url('contact') ?>">Contact</a>
    <?php if (user()): ?>
      <a href="<?= url('reservations') ?>"><?= is_staff() ? 'All bookings' : 'My bookings' ?></a>
      <?php if (is_staff()): ?><a href="<?= url('dashboard') ?>">Dashboard</a><?php endif; ?>
      <form method="post" action="<?= url('logout') ?>" class="inline"><?= csrf_field() ?><button class="link" type="submit">Log out (<?= e(user()['username']) ?>)</button></form>
    <?php else: ?>
      <a href="<?= url('login') ?>">Login</a><a class="btn small" href="<?= url('register') ?>">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main>
<?php foreach ($_SESSION['flash'] ?? [] as [$t, $m]): ?><div class="flash <?= e($t) ?>" role="status"><?= e($m) ?></div><?php endforeach; unset($_SESSION['flash']); ?>
