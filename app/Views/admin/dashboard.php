<div class="kpi-grid">
    <div class="kpi-card">
        <small><?= e(__('kpi_revenue')) ?></small>
        <strong><?= format_price($stats['revenue']) ?></strong>
    </div>
    <div class="kpi-card">
        <small><?= e(__('kpi_orders')) ?></small>
        <strong><?= (int) $stats['total_orders'] ?></strong>
    </div>
    <div class="kpi-card">
        <small><?= e(__('kpi_pending')) ?></small>
        <strong><?= (int) $stats['pending_orders'] ?></strong>
    </div>
    <div class="kpi-card">
        <small><?= e(__('kpi_products')) ?></small>
        <strong><?= (int) $stats['products_count'] ?></strong>
    </div>
    <div class="kpi-card">
        <small><?= e(__('kpi_users')) ?></small>
        <strong><?= (int) $stats['users_count'] ?></strong>
    </div>
    <div class="kpi-card">
        <small><?= e(__('kpi_unread')) ?></small>
        <strong><?= (int) $stats['unread_messages'] ?></strong>
    </div>
</div>

<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:22px;">
    <div class="panel">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h3 style="margin:0;"><?= e(__('recent_orders')) ?></h3>
            <a href="<?= url('/admin/orders') ?>" class="btn btn-outline btn-sm"><?= e(__('all_btn')) ?></a>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th><?= e(__('col_order_no')) ?></th><th><?= e(__('customer_label')) ?></th><th><?= e(__('col_total')) ?></th><th><?= e(__('col_status')) ?></th></tr></thead>
                <tbody>
                    <?php foreach ($recentOrders as $o): $st = order_status_label($o['status']); ?>
                        <tr>
                            <td><a href="<?= url('/admin/orders/' . (int) $o['id']) ?>" style="color:var(--gold); font-weight:700;"><?= e($o['order_number']) ?></a></td>
                            <td><?= e($o['customer_name']) ?></td>
                            <td><?= format_price($o['total']) ?></td>
                            <td><span class="badge <?= $st['class'] ?>"><?= e($st['text']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <h3 style="margin-top:0;"><?= e(__('performance_by_brand')) ?></h3>
        <?php
        $maxRev = max(1, ...array_map(fn($b) => (float) $b['revenue'], $byBrand ?: [['revenue' => 1]]));
        foreach ($byBrand as $b):
            $pct = min(100, round(((float) $b['revenue'] / $maxRev) * 100));
        ?>
            <div class="bar-row">
                <div class="bar-meta">
                    <span><?= e(brand_name($b)) ?> (<?= e(__('phones_count', ['count' => (int) $b['phones']])) ?>)</span>
                    <span><?= format_price($b['revenue']) ?></span>
                </div>
                <div class="bar-track">
                    <div class="bar-fill" style="width: <?= $pct ?>%;"></div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php if (!empty($lowStock)): ?>
<div class="panel" style="margin-top:22px;">
    <h3 style="margin-top:0; color:var(--warning);"><?= e(__('low_stock_alert')) ?></h3>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th><?= e(__('col_phone')) ?></th><th><?= e(__('spec_brand')) ?></th><th><?= e(__('remaining_stock')) ?></th><th></th></tr></thead>
            <tbody>
                <?php foreach ($lowStock as $p): ?>
                    <tr>
                        <td><?= e($p['name']) ?></td>
                        <td><?= e(product_brand_label($p)) ?></td>
                        <td><span class="badge badge-danger"><?= (int) $p['stock'] ?></span></td>
                        <td><a href="<?= url('/admin/products/' . (int) $p['id'] . '/edit') ?>" class="btn btn-outline btn-sm"><?= e(__('update_stock')) ?></a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>
