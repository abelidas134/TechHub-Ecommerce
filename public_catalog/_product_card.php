<?php

$inStock  = (int)$p['stock'] > 0;
$isLow    = $inStock && (int)$p['stock'] <= 5;
$discount = (!empty($p['old_price']) && $p['old_price'] > $p['price'])
          ? '-' . round(100 - ($p['price'] / $p['old_price'] * 100)) . '%'
          : null;

/* Normalise image: handle both absolute URLs and project-relative paths */
$__img = $p['image'] ?? '';
if ($__img !== '' && !preg_match('#^https?://#i', $__img)) {
    $__img = '../' . ltrim($__img, '/');
}
?>
<article class="product-card w-100">
  <div class="product-media">
    <a href="product.php?id=<?= (int)$p['id'] ?>">
      <?php if ($__img !== ''): ?>
        <img src="<?= htmlspecialchars($__img) ?>"
             alt="<?= htmlspecialchars($p['name']) ?>"
             style="width:100%;aspect-ratio:4/3;object-fit:cover;display:block">
      <?php else: ?>
        <div class="ph-img ph-4x3"></div>
      <?php endif; ?>
    </a>
    <div class="product-tags">
      <?php if ($discount): ?><span class="tag tag-sale"><?= $discount ?></span><?php endif; ?>
      <?php if (!empty($p['is_new_arrival'])): ?><span class="tag">New</span><?php endif; ?>
      <?php if (!empty($p['is_best_seller'])): ?><span class="tag tag-dark">Best Seller</span><?php endif; ?>
    </div>
    <button class="wish-btn" type="button" data-product-id="<?= (int)$p['id'] ?>" aria-label="Save">
    <i class="bi bi-heart"></i>
</button>
  </div>

  <div class="p-3 d-flex flex-column flex-grow-1">
    <span class="product-cat"><?= htmlspecialchars($p['category']) ?></span>
    <h3 class="product-name">
      <a href="product.php?id=<?= (int)$p['id'] ?>"><?= htmlspecialchars($p['name']) ?></a>
    </h3>
    <div class="stars">
      ★★★★★
      <span><?= number_format((float)($p['avg_rating'] ?? 4.8), 1) ?> (<?= (int)($p['sold'] ?? 0) ?>)</span>
    </div>
    <div class="product-price">
      ₱<?= number_format($p['price']) ?>
      <?php if (!empty($p['old_price'])): ?><s>₱<?= number_format($p['old_price']) ?></s><?php endif; ?>
    </div>

    <?php if (!$inStock): ?>
      <span class="stock stock-out">Out of stock</span>
    <?php elseif ($isLow): ?>
      <span class="stock stock-low">Low stock — only <?= (int)$p['stock'] ?> left</span>
    <?php else: ?>
      <span class="stock stock-in">In stock</span>
    <?php endif; ?>

    <div class="mt-auto pt-3">
	<?php $size = 'sm'; include __DIR__ . '/../shopping/_add_to_cart_form.php'; ?>    </div>
  </div>
</article>