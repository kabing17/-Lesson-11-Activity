<?php $title = 'Payment Successful'; include dirname(__DIR__) . '/partials/header.php'; ?>

<h1>Payment Successful</h1>
<div class="notice">
  Thank you! Your order <strong>#<?= htmlspecialchars((string)$order_id) ?></strong> is confirmed.
</div>

<?php if(!empty($order)): ?>
  <div class="card" style="margin-top:12px">
    <div class="row" style="justify-content:space-between">
      <strong>Status</strong>
      <span class="price"><?= htmlspecialchars((string)$order['payment_status']) ?></span>
    </div>
    <div class="row" style="justify-content:space-between;margin-top:6px">
      <span class="muted">Total</span>
      <span class="price">₱<?= htmlspecialchars((string)$order['total_amount']) ?></span>
    </div>
    <div class="row" style="justify-content:space-between;margin-top:6px">
      <span class="muted">Date</span>
      <span><?= htmlspecialchars((string)$order['created_at']) ?></span>
    </div>
  </div>

  <?php if(!empty($items)): ?>
    <h3 style="margin-top:16px">Items</h3>
    <div class="grid">
      <?php foreach($items as $it): ?>
        <div class="card">
          <strong><?= htmlspecialchars((string)$it['name']) ?></strong>
          <div class="muted" style="margin-top:6px">Qty: <?= (int)$it['quantity'] ?></div>
          <div class="muted">Price: ₱<?= htmlspecialchars((string)$it['price']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
<?php endif; ?>

<div style="margin-top:14px">
  <a class="btn" href="<?= htmlspecialchars(url('/')) ?>">Continue shopping</a>
  <a class="btn btn--ghost" href="<?= htmlspecialchars(url('/cart')) ?>">Go to cart</a>
</div>

<?php include dirname(__DIR__) . '/partials/footer.php'; ?>
