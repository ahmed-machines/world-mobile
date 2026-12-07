<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h1><?= e(__('cart_title')) ?></h1>
                <p><?= e(__('cart_items_count', ['count' => (int) $cart['count']])) ?></p>
            </div>
            <?php if (!empty($cart['items'])): ?>
                <form action="<?= url('/cart/clear') ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm"><?= e(__('clear_cart')) ?></button>
                </form>
            <?php endif; ?>
        </div>

        <?php if (empty($cart['items'])): ?>
            <div class="panel" style="text-align: center; padding: 54px 24px;">
                <h2><?= e(__('cart_empty_title')) ?></h2>
                <p style="color: var(--muted);"><?= e(__('cart_empty_desc')) ?></p>
                <a href="<?= url('/shop') ?>" class="btn btn-primary"><?= e(__('browse_phones')) ?></a>
            </div>
        <?php else: ?>
            <div class="shop-layout" style="grid-template-columns: 1fr 340px;">
                <div class="panel table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th><?= e(__('col_phone')) ?></th>
                                <th><?= e(__('col_price')) ?></th>
                                <th><?= e(__('col_qty')) ?></th>
                                <th><?= e(__('col_total')) ?></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart['items'] as $item): ?>
                                <tr>
                                    <td>
                                        <div style="display:flex; align-items:center; gap:12px;">
                                            <img src="<?= asset($item['image_path']) ?>" alt="<?= e($item['name']) ?>" style="width:54px; height:54px; object-fit:contain; background:#fff; border-radius:8px; padding:4px;">
                                            <div>
                                                <a href="<?= url('/product/' . e($item['slug'])) ?>" style="font-weight:700;"><?= e($item['name']) ?></a>
                                                <div style="font-size:.82rem; color:var(--muted);"><?= e($item['brand']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?= format_price($item['price']) ?></td>
                                    <td>
                                        <form action="<?= url('/cart/update') ?>" method="POST" style="display:flex; gap:6px; align-items:center;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
                                            <input type="number" name="quantity" value="<?= (int) $item['quantity'] ?>" min="1" max="<?= (int) $item['stock'] ?>" class="form-control" style="width:74px;">
                                            <button type="submit" class="btn btn-outline btn-sm"><?= e(__('update_btn')) ?></button>
                                        </form>
                                    </td>
                                    <td style="font-weight:800; color:var(--gold);"><?= format_price($item['line_total']) ?></td>
                                    <td>
                                        <form action="<?= url('/cart/remove') ?>" method="POST">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="product_id" value="<?= (int) $item['id'] ?>">
                                            <button type="submit" class="btn btn-danger btn-sm"><?= e(__('delete_btn')) ?></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <aside class="panel">
                    <h3 style="margin-top:0;"><?= e(__('order_summary')) ?></h3>
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                        <span><?= e(__('items_count_label')) ?></span>
                        <strong><?= (int) $cart['count'] ?></strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                        <span><?= e(__('shipping_label')) ?></span>
                        <strong style="color:var(--success);"><?= e(__('shipping_free')) ?></strong>
                    </div>
                    <hr style="border:none; border-top:1px solid var(--border); margin:14px 0;">
                    <div style="display:flex; justify-content:space-between; font-size:1.2rem; margin-bottom:18px;">
                        <strong><?= e(__('grand_total')) ?></strong>
                        <strong style="color:var(--gold);"><?= format_price($cart['subtotal']) ?></strong>
                    </div>
                    <a href="<?= url('/checkout') ?>" class="btn btn-primary btn-block"><?= e(__('proceed_checkout')) ?></a>
                    <a href="<?= url('/shop') ?>" class="btn btn-outline btn-block" style="margin-top:8px;"><?= e(__('continue_shopping')) ?></a>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</section>
