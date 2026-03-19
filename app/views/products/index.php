<?php $title = 'Products'; include dirname(__DIR__) . '/partials/header.php'; ?>

<h1>Products</h1>

<?php if(empty($products)): ?>
  <div class="notice">No products yet. Add rows to the <code>products</code> table.</div>
<?php else: ?>
  <div class="grid">
    <?php foreach($products as $p): ?>
      <?php
        $imageFile = trim((string)($p['image'] ?? ''));
        $imageUrl = $imageFile !== '' ? url('/assets/images/' . $imageFile) : '';
        $projectRoot = dirname(__DIR__, 3);
        $imageExists = $imageFile !== '' && is_file($projectRoot . '/public/assets/images/' . $imageFile);
      ?>
      <div class="card">
        <?php if($imageExists): ?>
          <img class="product-img" src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
        <?php else: ?>
          <div class="product-img product-img--placeholder">No image</div>
        <?php endif; ?>
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <p class="muted"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
        <div class="row" style="justify-content:space-between">
          <span class="price">₱<?= htmlspecialchars($p['price']) ?></span>
        </div>
        <form class="row" action="<?= htmlspecialchars(url('/cart/add')) ?>" method="POST" style="margin-top:10px">
          <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
          <input type="number" name="quantity" value="1" min="1" required>
          <button type="submit">Add to Cart</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php include dirname(__DIR__) . '/partials/footer.php'; ?>
