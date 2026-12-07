<?php
$hasOffer = !empty($product['old_price']) && (float) $product['old_price'] > (float) $product['price'];
$inStock = (int) $product['stock'] > 0;
$brandLabel = product_brand_label($product);
?>
<section class="section">
    <div class="container">
        <div style="margin-bottom: 18px; color: var(--muted); font-size: .92rem;">
            <a href="<?= url('/') ?>"><?= e(__('nav_home')) ?></a> /
            <a href="<?= url('/shop') ?>"><?= e(__('nav_shop')) ?></a> /
            <a href="<?= url('/shop?brand=' . e($product['brand_slug'])) ?>"><?= e($brandLabel) ?></a> /
            <span><?= e($product['name']) ?></span>
        </div>

        <div class="product-detail-grid">
            <div class="detail-gallery">
                <img src="<?= asset($product['image_path']) ?>" alt="<?= e($product['name']) ?>">
            </div>

            <div class="panel">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px;">
                    <span class="badge badge-info"><?= e($brandLabel) ?></span>
                    <?php if (!empty($reviews)): ?>
                        <span style="color: var(--gold); font-weight:700;">★ <?= number_format($avgRating, 1) ?> (<?= e(__('reviews_count', ['count' => count($reviews)])) ?>)</span>
                    <?php endif; ?>
                </div>

                <h1 style="margin: 0 0 8px; font-size: 1.9rem;"><?= e($product['name']) ?></h1>
                <p style="color: var(--muted); margin-top: 0;"><?= e(product_short_desc($product)) ?></p>

                <div style="margin: 18px 0; display:flex; align-items:baseline; gap:12px;">
                    <span class="price-now" style="font-size: 2rem;"><?= format_price($product['price']) ?></span>
                    <?php if ($hasOffer): ?>
                        <span class="price-old" style="font-size: 1.15rem;"><?= format_price($product['old_price']) ?></span>
                    <?php endif; ?>
                    <span class="stock-text <?= $inStock ? 'stock-ok' : 'stock-out' ?>">
                        <?= $inStock ? e(__('in_stock_units', ['count' => (int) $product['stock']])) : e(__('out_of_stock')) ?>
                    </span>
                </div>

                <?php if ($fullDesc = product_desc($product)): ?>
                    <p style="line-height: 1.8;"><?= e($fullDesc) ?></p>
                <?php endif; ?>

                <div style="display:flex; flex-wrap:wrap; gap:10px; margin: 20px 0;">
                    <form action="<?= url('/cart/add') ?>" method="POST" style="display:flex; gap:10px; flex:1;" class="js-add-cart-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <input type="number" name="quantity" value="1" min="1" max="<?= max(1, (int) $product['stock']) ?>" class="form-control" style="width:90px;" <?= !$inStock ? 'disabled' : '' ?>>
                        <button type="submit" class="btn btn-primary" style="flex:1;" <?= !$inStock ? 'disabled' : '' ?>>
                            <?= $inStock ? e(__('add_to_cart')) . ' 🛒' : e(__('out_of_stock')) ?>
                        </button>
                    </form>

                    <form action="<?= url('/compare/toggle') ?>" method="POST" class="js-compare-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                        <button type="submit" class="btn btn-outline">⚖ <?= e(__('compare_btn')) ?></button>
                    </form>
                </div>

                <h3 style="margin-top: 24px;"><?= e(__('tech_specs')) ?></h3>
                <table class="specs-table">
                    <tr><th><?= e(__('spec_processor')) ?></th><td><?= e($product['processor']) ?></td></tr>
                    <tr><th><?= e(__('spec_ram')) ?></th><td><?= e($product['ram']) ?></td></tr>
                    <tr><th><?= e(__('spec_storage')) ?></th><td><?= e($product['storage']) ?></td></tr>
                    <tr><th><?= e(__('spec_screen')) ?></th><td><?= e($product['screen']) ?></td></tr>
                    <tr><th><?= e(__('spec_camera')) ?></th><td><?= e($product['camera']) ?></td></tr>
                    <tr><th><?= e(__('spec_battery')) ?></th><td><?= e($product['battery']) ?></td></tr>
                </table>
            </div>
        </div>

        <!-- Reviews -->
        <div class="panel" style="margin-top: 32px;">
            <h2 style="margin-top: 0;"><?= e(__('customer_reviews')) ?> (<?= count($reviews) ?>)</h2>
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:24px;">
                <div>
                    <?php if (empty($reviews)): ?>
                        <p style="color: var(--muted);"><?= e(__('no_reviews_yet')) ?></p>
                    <?php else: ?>
                        <?php foreach ($reviews as $rev): ?>
                            <div style="padding: 14px 0; border-bottom: 1px solid var(--border);">
                                <div style="display:flex; justify-content:space-between;">
                                    <strong><?= e($rev['full_name']) ?></strong>
                                    <span style="color: var(--gold);"><?= str_repeat('★', (int) $rev['rating']) ?></span>
                                </div>
                                <p style="margin: 6px 0 4px;"><?= e($rev['comment']) ?></p>
                                <small style="color: var(--muted);"><?= e($rev['created_at']) ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div>
                    <?php if (!empty($authUser)): ?>
                        <h3><?= e(__('add_review_title')) ?></h3>
                        <form action="<?= url('/product/' . (int) $product['id'] . '/review') ?>" method="POST">
                            <?= csrf_field() ?>
                            <div class="form-group">
                                <label class="form-label" for="rating"><?= e(__('rating_label')) ?></label>
                                <select id="rating" name="rating" class="form-control">
                                    <option value="5"><?= e(__('rating_5')) ?></option>
                                    <option value="4"><?= e(__('rating_4')) ?></option>
                                    <option value="3"><?= e(__('rating_3')) ?></option>
                                    <option value="2"><?= e(__('rating_2')) ?></option>
                                    <option value="1"><?= e(__('rating_1')) ?></option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="comment"><?= e(__('your_review')) ?></label>
                                <textarea id="comment" name="comment" rows="3" class="form-control" required placeholder="<?= e(__('your_review_ph')) ?>"><?= old('comment') ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary"><?= e(__('submit_review')) ?></button>
                        </form>
                    <?php else: ?>
                        <div style="background: var(--surface-2); padding: 20px; border-radius: 12px;">
                            <p style="margin-top:0;"><?= e(__('login_to_review')) ?></p>
                            <a href="<?= url('/login') ?>" class="btn btn-primary btn-sm"><?= e(__('login_title')) ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($related)): ?>
            <div style="margin-top: 40px;">
                <h2><?= e(__('related_phones', ['brand' => $brandLabel])) ?></h2>
                <div class="products-grid">
                    <?php foreach ($related as $product): ?>
                        <?php require BASE_PATH . '/app/Views/partials/product_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
