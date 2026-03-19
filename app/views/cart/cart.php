<?php $title = 'Your Cart'; include dirname(__DIR__) . '/partials/header.php'; ?>

<h1>Your Cart</h1>

<?php if(!empty($items)): ?>
<div style="display:grid;grid-template-columns:1fr 320px;gap:28px;align-items:start">

  <!-- Items list -->
  <div style="display:flex;flex-direction:column;gap:14px">
    <?php foreach($items as $row):
      $product  = $row['product'];
      $id       = $row['id'];
      $qty      = $row['qty'];
      $subtotal = $row['subtotal'];
      $imageFile   = trim((string)($product['image'] ?? ''));
      $projectRoot = dirname(__DIR__, 3);
      $imageExists = $imageFile !== '' && is_file($projectRoot . '/public/assets/images/' . $imageFile);
      $imageUrl    = $imageExists ? url('/assets/images/' . $imageFile) : '';
    ?>
    <div class="cart-item">
      <div class="cart-item__img">
        <?php if($imageExists): ?>
          <img src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <?php else: ?>
          <div class="cart-item__img-placeholder">No image</div>
        <?php endif; ?>
      </div>
      <div class="cart-item__info">
        <h3><?= htmlspecialchars($product['name']) ?></h3>
        <p class="muted">₱<?= htmlspecialchars($product['price']) ?> &times; <?= (int)$qty ?> item<?= $qty > 1 ? 's' : '' ?></p>
      </div>
      <div class="cart-item__right">
        <span class="price">₱<?= htmlspecialchars((string)$subtotal) ?></span>
        <a class="btn btn--danger btn--sm" href="<?= htmlspecialchars(url('/cart/remove')) ?>?product_id=<?= (int)$id ?>">Remove</a>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Order Summary sidebar -->
  <div class="cart-summary">
    <h3 class="cart-summary__heading">Order Summary</h3>
    <div class="cart-summary__row">
      <span class="muted">Items (<?= count($items) ?>)</span>
      <span class="price">₱<?= htmlspecialchars((string)$total) ?></span>
    </div>
    <div class="cart-summary__divider"></div>
    <div class="cart-summary__row">
      <strong>Total</strong>
      <span class="price cart-summary__total">₱<?= htmlspecialchars((string)$total) ?></span>
    </div>
    <form class="cart-summary__actions" action="<?= htmlspecialchars(url('/checkout/process')) ?>" method="POST">
      <button type="submit" class="btn--checkout">Checkout (PayMongo)</button>
      <a class="btn--continue" href="<?= htmlspecialchars(url('/')) ?>">← Continue shopping</a>
    </form>
  </div>

</div>
<?php else: ?>
  <div class="notice">Cart is empty. <a href="<?= htmlspecialchars(url('/')) ?>">Go to products</a>.</div>
<?php endif; ?>

<?php include dirname(__DIR__) . '/partials/footer.php'; ?>
