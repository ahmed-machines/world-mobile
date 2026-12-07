<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h1><?= e(__('my_orders_title')) ?></h1>
                <p><?= e(__('my_orders_sub')) ?></p>
            </div>
            <a href="<?= url('/account') ?>" class="btn btn-outline btn-sm"><?= e(__('back_to_account')) ?></a>
        </div>

        <?php if (empty($orders)): ?>
            <div class="panel" style="text-align:center; padding:48px;">
                <h3><?= e(__('no_orders_yet')) ?></h3>
                <a href="<?= url('/shop') ?>" class="btn btn-primary"><?= e(__('start_shopping')) ?></a>
            </div>
        <?php else: ?>
            <div class="panel table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><?= e(__('col_order_no')) ?></th>
                            <th><?= e(__('col_date')) ?></th>
                            <th><?= e(__('col_products')) ?></th>
                            <th><?= e(__('col_total')) ?></th>
                            <th><?= e(__('col_status')) ?></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): $st = order_status_label($o['status']); ?>
                            <tr>
                                <td><strong><?= e($o['order_number']) ?></strong></td>
                                <td><?= e($o['created_at']) ?></td>
                                <td><?= (int) $o['items_count'] ?></td>
                                <td><strong style="color:var(--gold);"><?= format_price($o['total']) ?></strong></td>
                                <td><span class="badge <?= $st['class'] ?>"><?= e($st['text']) ?></span></td>
                                <td><a href="<?= url('/account/orders/' . e($o['order_number'])) ?>" class="btn btn-outline btn-sm"><?= e(__('view_invoice')) ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
