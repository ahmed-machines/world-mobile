<div style="display:grid; grid-template-columns: 340px 1fr; gap:22px; align-items:start;">
    <div class="panel">
        <h3 style="margin-top:0;"><?= e(__('add_brand_title')) ?></h3>
        <form action="<?= url('/admin/brands') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label" for="name"><?= e(__('name_en')) ?></label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Google Pixel" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="name_ar"><?= e(__('name_ar')) ?></label>
                <input type="text" id="name_ar" name="name_ar" class="form-control" placeholder="جوجل بكسل" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="description"><?= e(__('short_bio')) ?></label>
                <input type="text" id="description" name="description" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary btn-block"><?= e(__('add_brand_btn')) ?></button>
        </form>
    </div>

    <div class="panel table-wrap">
        <h3 style="margin-top:0;"><?= e(__('registered_brands')) ?></h3>
        <table class="data-table">
            <thead><tr><th><?= e(__('col_logo')) ?></th><th><?= e(__('spec_brand')) ?></th><th><?= e(__('col_slug')) ?></th><th><?= e(__('admin_menu_products')) ?></th><th></th></tr></thead>
            <tbody>
                <?php foreach ($brands as $b): ?>
                    <tr>
                        <td>
                            <?php if (!empty($b['logo_path'])): ?>
                                <img src="<?= asset($b['logo_path']) ?>" alt="" style="height:32px; background:#fff; padding:3px; border-radius:6px;">
                            <?php endif; ?>
                        </td>
                        <td><strong><?= e(brand_name($b)) ?></strong> (<?= e(is_rtl() ? $b['name'] : $b['name_ar']) ?>)</td>
                        <td><code><?= e($b['slug']) ?></code></td>
                        <td><?= (int) $b['product_count'] ?></td>
                        <td>
                            <form action="<?= url('/admin/brands/' . (int) $b['id'] . '/delete') ?>" method="POST" onsubmit="return confirm('<?= e(__('confirm_delete_brand')) ?>');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm"><?= e(__('delete_btn')) ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
