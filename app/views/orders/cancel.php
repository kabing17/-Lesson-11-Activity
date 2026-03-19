<?php $title = 'Payment Cancelled'; include dirname(__DIR__) . '/partials/header.php'; ?>

<h1>Payment Cancelled</h1>
<div class="notice">
  Your order <strong>#<?= htmlspecialchars((string)$order_id) ?></strong> was cancelled/failed. No payment was completed.
</div>

<?php if(!empty($order)): ?>
  <div class="card" style="margin-top:12px">
    <div class="row" style="justify-content:space-between">
      <strong>What you can do next</strong>
    </div>
    <div class="muted" style="margin-top:8px">
      - You can try checkout again using GCash or Card.<br>
      - If you were charged, wait a few minutes then contact support (test mode usually won’t charge).
    </div>
    <div class="row" style="justify-content:space-between;margin-top:10px">
      <span class="muted">Total</span>
      <span class="price">₱<?= htmlspecialchars((string)$order['total_amount']) ?></span>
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
  <a class="btn" href="<?= htmlspecialchars(url('/cart')) ?>">Back to cart</a>
  <a class="btn btn--ghost" href="<?= htmlspecialchars(url('/')) ?>">Back to products</a>
</div>

<?php include dirname(__DIR__) . '/partials/footer.php'; ?>
