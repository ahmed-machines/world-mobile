<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <form action="<?= url('/admin/products') ?>" method="GET" style="display:flex; gap:8px;">
        <input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="<?= e(__('search_phone_ph')) ?>" style="width:260px;">
        <button type="submit" class="btn btn-dark btn-sm"><?= e(__('search_btn')) ?></button>
    </form>
    <a href="<?= url('/admin/products/create') ?>" class="btn btn-primary"><?= e(__('add_new_phone')) ?></a>
</div>

<div class="panel table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th><?= e(__('col_image')) ?></th>
                <th><?= e(__('col_phone')) ?></th>
                <th><?= e(__('spec_brand')) ?></th>
                <th><?= e(__('col_price')) ?></th>
                <th><?= e(__('col_stock')) ?></th>
                <th><?= e(__('col_status')) ?></th>
                <th><?= e(__('col_actions')) ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><img src="<?= asset($p['image_path']) ?>" alt="<?= e($p['name']) ?>" style="width:48px; height:48px; object-fit:contain; background:#fff; border-radius:8px; padding:3px;"></td>
                    <td>
                        <strong><?= e($p['name']) ?></strong>
                        <div style="font-size:.8rem; color:var(--muted);"><?= e($p['ram']) ?> / <?= e($p['storage']) ?></div>
                    </td>
                    <td><?= e(product_brand_label($p)) ?></td>
                    <td>
                        <strong style="color:var(--gold);"><?= format_price($p['price']) ?></strong>
                        <?php if (!empty($p['old_price'])): ?>
                            <div style="font-size:.8rem; text-decoration:line-through; color:var(--muted);"><?= format_price($p['old_price']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td><?= (int) $p['stock'] ?></td>
                    <td>
                        <?= (int) $p['is_active'] ? '<span class="badge badge-success">' . e(__('status_visible')) . '</span>' : '<span class="badge badge-secondary">' . e(__('status_hidden')) . '</span>' ?>
                        <?= (int) $p['is_featured'] ? '<span class="badge badge-warning">' . e(__('status_featured')) . '</span>' : '' ?>
                    </td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="<?= url('/admin/products/' . (int) $p['id'] . '/edit') ?>" class="btn btn-outline btn-sm"><?= e(__('edit_btn')) ?></a>
                            <form action="<?= url('/admin/products/' . (int) $p['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('<?= e(__('confirm_delete_phone')) ?>');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm"><?= e(__('delete_btn')) ?></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
