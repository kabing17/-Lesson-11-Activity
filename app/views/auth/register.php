<?php include dirname(__DIR__) . '/partials/header.php'; ?>

<h1>Register</h1>

<?php if(!empty($error)): ?>
  <div class="notice notice--error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="card auth-card">
  <form action="<?= htmlspecialchars(url('/register')) ?>" method="POST" class="stack">
    <div class="stack" style="gap:6px">
      <label class="muted">Name</label>
      <input type="text" name="name" required autocomplete="name">
    </div>
    <div class="stack" style="gap:6px">
      <label class="muted">Email</label>
      <input type="email" name="email" required autocomplete="email">
    </div>
    <div class="stack" style="gap:6px">
      <label class="muted">Password</label>
      <input type="password" name="password" required autocomplete="new-password">
    </div>
    <div class="row" style="margin-top:2px">
      <button type="submit">Create account</button>
      <a class="btn" href="<?= htmlspecialchars(url('/login')) ?>">I already have an account</a>
    </div>
  </form>
</div>

<?php include dirname(__DIR__) . '/partials/footer.php'; ?>

