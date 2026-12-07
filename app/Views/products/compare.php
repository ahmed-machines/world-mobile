<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h1><?= e(__('compare_title')) ?></h1>
                <p><?= e(__('compare_sub')) ?></p>
            </div>
            <a href="<?= url('/shop') ?>" class="btn btn-primary btn-sm"><?= e(__('add_phones_compare')) ?></a>
        </div>

        <?php if (empty($products)): ?>
            <div class="panel" style="text-align: center; padding: 48px;">
                <h3><?= e(__('compare_empty_title')) ?></h3>
                <p style="color: var(--muted);"><?= e(__('compare_empty_desc')) ?></p>
                <a href="<?= url('/shop') ?>" class="btn btn-primary"><?= e(__('browse_phones')) ?></a>
            </div>
        <?php else: ?>
            <div class="panel table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><?= e(__('spec_col')) ?></th>
                            <?php foreach ($products as $p): ?>
                                <th style="text-align: center; min-width: 220px;">
                                    <img src="<?= asset($p['image_path']) ?>" alt="<?= e($p['name']) ?>" style="height: 120px; margin: 0 auto 10px; object-fit: contain;">
                                    <a href="<?= url('/product/' . e($p['slug'])) ?>" style="color: var(--gold);"><?= e($p['name']) ?></a>
                                    <form action="<?= url('/compare/toggle') ?>" method="POST" style="margin-top: 8px;">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                                        <button type="submit" class="btn btn-outline btn-sm"><?= e(__('remove_btn')) ?> ✕</button>
                                    </form>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th><?= e(__('spec_brand')) ?></th>
                            <?php foreach ($products as $p): ?><td style="text-align:center;"><?= e(product_brand_label($p)) ?></td><?php endforeach; ?>
                        </tr>
                        <tr>
                            <th><?= e(__('spec_price')) ?></th>
                            <?php foreach ($products as $p): ?><td style="text-align:center; font-weight:800; color:var(--gold);"><?= format_price($p['price']) ?></td><?php endforeach; ?>
                        </tr>
                        <tr>
                            <th><?= e(__('spec_processor')) ?></th>
                            <?php foreach ($products as $p): ?><td style="text-align:center;"><?= e($p['processor']) ?></td><?php endforeach; ?>
                        </tr>
                        <tr>
                            <th><?= e(__('spec_ram')) ?></th>
                            <?php foreach ($products as $p): ?><td style="text-align:center;"><?= e($p['ram']) ?></td><?php endforeach; ?>
                        </tr>
                        <tr>
                            <th><?= e(__('spec_storage')) ?></th>
                            <?php foreach ($products as $p): ?><td style="text-align:center;"><?= e($p['storage']) ?></td><?php endforeach; ?>
                        </tr>
                        <tr>
                            <th><?= e(__('spec_screen')) ?></th>
                            <?php foreach ($products as $p): ?><td style="text-align:center;"><?= e($p['screen']) ?></td><?php endforeach; ?>
                        </tr>
                        <tr>
                            <th><?= e(__('spec_camera')) ?></th>
                            <?php foreach ($products as $p): ?><td style="text-align:center;"><?= e($p['camera']) ?></td><?php endforeach; ?>
                        </tr>
                        <tr>
                            <th><?= e(__('spec_battery')) ?></th>
                            <?php foreach ($products as $p): ?><td style="text-align:center;"><?= e($p['battery']) ?></td><?php endforeach; ?>
                        </tr>
                        <tr>
                            <th><?= e(__('spec_availability')) ?></th>
                            <?php foreach ($products as $p): ?>
                                <td style="text-align:center;">
                                    <?= (int) $p['stock'] > 0
                                        ? '<span class="badge badge-success">' . e(__('in_stock_count', ['count' => (int) $p['stock']])) . '</span>'
                                        : '<span class="badge badge-danger">' . e(__('out_of_stock')) . '</span>' ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
