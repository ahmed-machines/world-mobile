<?php $st = order_status_label($order['status']); ?>
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div>
        <h2 style="margin:0;"><?= e(__('order_details_title', ['num' => $order['order_number']])) ?></h2>
        <small style="color:var(--muted);"><?= e(__('col_date')) ?>: <?= e($order['created_at']) ?></small>
    </div>
    <a href="<?= url('/admin/orders') ?>" class="btn btn-outline btn-sm"><?= e(__('back_to_orders')) ?></a>
</div>

<div style="display:grid; grid-template-columns: 1fr 340px; gap:22px; align-items:start;">
    <div class="panel table-wrap">
        <h3 style="margin-top:0;"><?= e(__('ordered_products')) ?></h3>
        <table class="data-table">
            <thead><tr><th><?= e(__('col_phone')) ?></th><th><?= e(__('col_price')) ?></th><th><?= e(__('col_qty')) ?></th><th><?= e(__('col_total')) ?></th></tr></thead>
            <tbody>
                <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td><strong><?= e($item['product_name']) ?></strong></td>
                        <td><?= format_price($item['unit_price']) ?></td>
                        <td><?= (int) $item['quantity'] ?></td>
                        <td><strong style="color:var(--gold);"><?= format_price($item['line_total']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="margin-top:16px; text-align:end; font-size:1.2rem;">
            <?= e(__('col_total')) ?>: <strong style="color:var(--gold);"><?= format_price($order['total']) ?></strong>
        </div>
    </div>

    <div class="panel">
        <h3 style="margin-top:0;"><?= e(__('customer_status_info')) ?></h3>
        <p><strong><?= e(__('customer_label')) ?>:</strong> <?= e($order['customer_name']) ?></p>
        <p><strong><?= e(__('email')) ?>:</strong> <?= e($order['customer_email']) ?></p>
        <p><strong><?= e(__('phone')) ?>:</strong> <?= e($order['customer_phone']) ?></p>
        <p><strong><?= e(__('address_label')) ?>:</strong> <?= e($order['shipping_city']) ?> - <?= e($order['shipping_address']) ?></p>
        <p><strong><?= e(__('payment_label')) ?>:</strong> <?= e(payment_method_label($order['payment_method'])) ?></p>
        <?php if (!empty($order['notes'])): ?>
            <p><strong><?= e(__('notes_optional')) ?>:</strong> <?= e($order['notes']) ?></p>
        <?php endif; ?>
        <p><strong><?= e(__('current_status')) ?>:</strong> <span class="badge <?= $st['class'] ?>"><?= e($st['text']) ?></span></p>

        <form action="<?= url('/admin/orders/' . (int) $order['id'] . '/status') ?>" method="POST" style="margin-top:16px;">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="status"><?= e(__('change_status')) ?></label>
                <select id="status" name="status" class="form-control">
                    <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>><?= e(__('status_pending')) ?></option>
                    <option value="confirmed" <?= $order['status'] === 'confirmed' ? 'selected' : '' ?>><?= e(__('status_confirmed')) ?></option>
                    <option value="shipped" <?= $order['status'] === 'shipped' ? 'selected' : '' ?>><?= e(__('status_shipped')) ?></option>
                    <option value="delivered" <?= $order['status'] === 'delivered' ? 'selected' : '' ?>><?= e(__('status_delivered')) ?></option>
                    <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>><?= e(__('cancel_restore_note')) ?></option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block"><?= e(__('update_status_btn')) ?></button>
        </form>
    </div>
</div>
