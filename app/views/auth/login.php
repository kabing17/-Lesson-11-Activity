<?php include dirname(__DIR__) . '/partials/header.php'; ?>

<h1>Login</h1>

<?php if(!empty($error)): ?>
  <div class="notice notice--error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card auth-card">
  <form action="<?= htmlspecialchars(url('/login')) ?>" method="POST" class="stack">
    <div class="stack" style="gap:6px">
      <label class="muted">Email</label>
      <input type="email" name="email" required autocomplete="email">
    </div>
    <div class="stack" style="gap:6px">
      <label class="muted">Password</label>
      <input type="password" name="password" required autocomplete="current-password">
    </div>
    <div class="row" style="margin-top:2px">
      <button type="submit">Login</button>
      <a class="btn" href="<?= htmlspecialchars(url('/register')) ?>">Create account</a>
    </div>
  </form>
</div>

<?php include dirname(__DIR__) . '/partials/footer.php'; ?>

