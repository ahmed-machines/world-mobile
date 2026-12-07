<div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:20px;">
    <?php
    $tabs = [
        ''          => __('all_btn'),
        'pending'   => __('status_pending'),
        'confirmed' => __('status_confirmed'),
        'shipped'   => __('status_shipped'),
        'delivered' => __('status_delivered'),
        'cancelled' => __('status_cancelled'),
    ];
    foreach ($tabs as $key => $label):
    ?>
        <a href="<?= url('/admin/orders' . ($key ? '?status=' . $key : '')) ?>" class="btn btn-sm <?= $status === $key ? 'btn-primary' : 'btn-outline' ?>">
            <?= e($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="panel table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th><?= e(__('col_order_no')) ?></th>
                <th><?= e(__('customer_label')) ?></th>
                <th><?= e(__('city')) ?></th>
                <th><?= e(__('col_products')) ?></th>
                <th><?= e(__('col_total')) ?></th>
                <th><?= e(__('col_status')) ?></th>
                <th><?= e(__('col_date')) ?></th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $o): $st = order_status_label($o['status']); ?>
                <tr>
                    <td><strong><?= e($o['order_number']) ?></strong></td>
                    <td>
                        <?= e($o['customer_name']) ?>
                        <div style="font-size:.8rem; color:var(--muted);"><?= e($o['customer_phone']) ?></div>
                    </td>
                    <td><?= e($o['shipping_city']) ?></td>
                    <td><?= (int) $o['items_count'] ?></td>
                    <td><strong style="color:var(--gold);"><?= format_price($o['total']) ?></strong></td>
                    <td><span class="badge <?= $st['class'] ?>"><?= e($st['text']) ?></span></td>
                    <td><?= e($o['created_at']) ?></td>
                    <td><a href="<?= url('/admin/orders/' . (int) $o['id']) ?>" class="btn btn-outline btn-sm"><?= e(__('view_invoice')) ?></a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
