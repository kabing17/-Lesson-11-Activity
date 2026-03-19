<?php
  $title = $title ?? 'Online Store';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= htmlspecialchars($title) ?></title>
  <link rel="stylesheet" href="<?= htmlspecialchars(url('/assets/style.css')) ?>" />
</head>
<body>
  <header class="topbar">
    <div class="container topbar__inner">
      <a class="brand" href="<?= htmlspecialchars(url('/')) ?>">Online Store</a>
      <nav class="nav">
        <a href="<?= htmlspecialchars(url('/')) ?>">Products</a>
        <a href="<?= htmlspecialchars(url('/cart')) ?>">Cart</a>
        <?php if(!empty($_SESSION['user_id'])): ?>
          <span class="muted" style="margin-left:14px">Hi, <?= htmlspecialchars((string)($_SESSION['user_name'] ?? 'User')) ?></span>
          <a href="<?= htmlspecialchars(url('/logout')) ?>">Logout</a>
        <?php else: ?>
          <a href="<?= htmlspecialchars(url('/login')) ?>">Login</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container">

