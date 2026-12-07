<?php
$hasOffer = !empty($product['old_price']) && (float) $product['old_price'] > (float) $product['price'];
$discountPct = $hasOffer ? (int) round((1 - ((float) $product['price'] / (float) $product['old_price'])) * 100) : 0;
$inStock = (int) $product['stock'] > 0;
?>
<article class="product-card">
    <a href="<?= url('/product/' . e($product['slug'])) ?>" class="product-thumb">
        <?php if ($hasOffer): ?>
            <span class="badge-offer"><?= e(__('discount_pct', ['pct' => $discountPct])) ?></span>
        <?php endif; ?>
        <span class="badge-brand"><?= e($product['brand_name'] ?? '') ?></span>
        <img src="<?= asset($product['image_path']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
    </a>

    <div class="product-body">
        <a href="<?= url('/product/' . e($product['slug'])) ?>">
            <h3 class="product-title"><?= e($product['name']) ?></h3>
        </a>
        <p class="product-desc"><?= e(product_short_desc($product)) ?></p>

        <div class="product-specs-mini">
            <span class="spec-pill"><?= e($product['ram']) ?> RAM</span>
            <span class="spec-pill"><?= e($product['storage']) ?></span>
            <span class="spec-pill"><?= e($product['battery']) ?></span>
        </div>

        <div class="product-price-row">
            <div>
                <span class="price-now"><?= format_price($product['price']) ?></span>
                <?php if ($hasOffer): ?>
                    <span class="price-old"><?= format_price($product['old_price']) ?></span>
                <?php endif; ?>
            </div>
            <span class="stock-text <?= $inStock ? 'stock-ok' : 'stock-out' ?>">
                <?= $inStock ? e(__('in_stock_count', ['count' => (int) $product['stock']])) : e(__('out_of_stock')) ?>
            </span>
        </div>

        <div class="product-actions">
            <form action="<?= url('/cart/add') ?>" method="POST" class="js-add-cart-form">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <button type="submit" class="btn btn-primary btn-sm btn-block" <?= !$inStock ? 'disabled' : '' ?>>
                    <?= $inStock ? e(__('add_to_cart')) : e(__('unavailable')) ?>
                </button>
            </form>

            <form action="<?= url('/compare/toggle') ?>" method="POST" class="js-compare-form">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <button type="submit" class="btn btn-outline btn-sm" title="<?= e(__('compare_btn')) ?>">⚖ <?= e(__('compare_btn')) ?></button>
            </form>
        </div>
    </div>
</article>
