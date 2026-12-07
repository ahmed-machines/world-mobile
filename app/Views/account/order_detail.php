<?php $st = order_status_label($order['status']); ?>
<section class="section">
    <div class="container">
        <div class="panel" style="max-width: 820px; margin: auto;">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
                <div>
                    <h1 style="margin:0;"><?= e(__('invoice_title', ['num' => $order['order_number']])) ?></h1>
                    <small style="color:var(--muted);"><?= e(__('col_date')) ?>: <?= e($order['created_at']) ?></small>
                </div>
                <span class="badge <?= $st['class'] ?>"><?= e($st['text']) ?></span>
            </div>

            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap:14px; background:var(--surface-2); padding:16px; border-radius:12px; margin-bottom:20px;">
                <div><small style="color:var(--muted);"><?= e(__('customer_label')) ?></small><div><strong><?= e($order['customer_name']) ?></strong></div></div>
                <div><small style="color:var(--muted);"><?= e(__('phone')) ?></small><div><strong><?= e($order['customer_phone']) ?></strong></div></div>
                <div><small style="color:var(--muted);"><?= e(__('address_label')) ?></small><div><strong><?= e($order['shipping_city']) ?> - <?= e($order['shipping_address']) ?></strong></div></div>
                <div><small style="color:var(--muted);"><?= e(__('payment_method')) ?></small><div><strong><?= e(payment_method_label($order['payment_method'])) ?></strong></div></div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th><?= e(__('col_phone')) ?></th><th><?= e(__('unit_price')) ?></th><th><?= e(__('col_qty')) ?></th><th><?= e(__('col_total')) ?></th></tr></thead>
                    <tbody>
                        <?php foreach ($order['items'] as $item): ?>
                            <tr>
                                <td><?= e($item['product_name']) ?></td>
                                <td><?= format_price($item['unit_price']) ?></td>
                                <td><?= (int) $item['quantity'] ?></td>
                                <td><strong><?= format_price($item['line_total']) ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px;">
                <div style="font-size:1.25rem;"><?= e(__('col_total')) ?>: <strong style="color:var(--gold);"><?= format_price($order['total']) ?></strong></div>
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="window.print()" class="btn btn-outline btn-sm"><?= e(__('print_invoice')) ?> 🖨</button>
                    <a href="<?= url('/account/orders') ?>" class="btn btn-primary btn-sm"><?= e(__('back_to_orders')) ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
