<?php
$isEdit = !empty($product);
$action = $isEdit ? url('/admin/products/' . (int) $product['id'] . '/update') : url('/admin/products');
$val = fn(string $k, mixed $def = '') => old($k, $product[$k] ?? $def);
?>
<div class="panel" style="max-width: 860px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="margin:0;"><?= e($isEdit ? __('edit_phone_title') : __('add_phone_title')) ?></h2>
        <a href="<?= url('/admin/products') ?>" class="btn btn-outline btn-sm"><?= e(__('back_to_list')) ?></a>
    </div>

    <form action="<?= $action ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px;">
            <div class="form-group">
                <label class="form-label" for="name"><?= e(__('phone_name')) ?></label>
                <input type="text" id="name" name="name" class="form-control" value="<?= e($val('name')) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="brand_id"><?= e(__('spec_brand')) ?></label>
                <select id="brand_id" name="brand_id" class="form-control" required>
                    <?php foreach ($brands as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= (int) $val('brand_id') === (int) $b['id'] ? 'selected' : '' ?>>
                            <?= e(brand_name($b)) ?> (<?= e($b['name']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px;">
            <div class="form-group">
                <label class="form-label" for="short_desc_en"><?= e(__('short_desc_en')) ?></label>
                <input type="text" id="short_desc_en" name="short_desc_en" class="form-control" value="<?= e($val('short_desc_en')) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="short_desc"><?= e(__('short_desc_ar')) ?></label>
                <input type="text" id="short_desc" name="short_desc" class="form-control" value="<?= e($val('short_desc')) ?>">
            </div>
        </div>

        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px;">
            <div class="form-group">
                <label class="form-label" for="description_en"><?= e(__('full_desc_en')) ?></label>
                <textarea id="description_en" name="description_en" rows="3" class="form-control"><?= e($val('description_en')) ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="description"><?= e(__('full_desc_ar')) ?></label>
                <textarea id="description" name="description" rows="3" class="form-control"><?= e($val('description')) ?></textarea>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap:14px;">
            <div class="form-group">
                <label class="form-label" for="price"><?= e(__('price_usd')) ?></label>
                <input type="number" step="0.01" id="price" name="price" class="form-control" value="<?= e($val('price')) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="old_price"><?= e(__('old_price')) ?></label>
                <input type="number" step="0.01" id="old_price" name="old_price" class="form-control" value="<?= e($val('old_price')) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="stock"><?= e(__('stock_qty')) ?></label>
                <input type="number" id="stock" name="stock" class="form-control" value="<?= e($val('stock', 10)) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="arrived_at"><?= e(__('arrived_at')) ?></label>
                <input type="date" id="arrived_at" name="arrived_at" class="form-control" value="<?= e($val('arrived_at', date('Y-m-d'))) ?>">
            </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
            <div class="form-group">
                <label class="form-label" for="ram"><?= e(__('spec_ram')) ?></label>
                <input type="text" id="ram" name="ram" class="form-control" value="<?= e($val('ram')) ?>" placeholder="8 GB" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="storage"><?= e(__('spec_storage')) ?></label>
                <input type="text" id="storage" name="storage" class="form-control" value="<?= e($val('storage')) ?>" placeholder="256 GB" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="processor"><?= e(__('spec_processor')) ?></label>
                <input type="text" id="processor" name="processor" class="form-control" value="<?= e($val('processor')) ?>" placeholder="Snapdragon 8 Gen 3" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="screen"><?= e(__('spec_screen')) ?></label>
                <input type="text" id="screen" name="screen" class="form-control" value="<?= e($val('screen')) ?>" placeholder='6.8" AMOLED 120Hz' required>
            </div>
            <div class="form-group">
                <label class="form-label" for="camera"><?= e(__('spec_camera')) ?></label>
                <input type="text" id="camera" name="camera" class="form-control" value="<?= e($val('camera')) ?>" placeholder="50 MP + 12 MP" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="battery"><?= e(__('spec_battery')) ?></label>
                <input type="text" id="battery" name="battery" class="form-control" value="<?= e($val('battery')) ?>" placeholder="5000 mAh" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="image"><?= e(__('phone_image')) ?></label>
            <input type="file" id="image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
            <?php if ($isEdit && !empty($product['image_path'])): ?>
                <img src="<?= asset($product['image_path']) ?>" alt="" style="height:80px; margin-top:10px; background:#fff; padding:4px; border-radius:8px;">
            <?php endif; ?>
        </div>

        <div style="display:flex; gap:20px; margin:16px 0;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                <input type="checkbox" name="is_featured" value="1" <?= !empty($product['is_featured']) ? 'checked' : '' ?>>
                <span><?= e(__('show_featured')) ?></span>
            </label>
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                <input type="checkbox" name="is_active" value="1" <?= !$isEdit || !empty($product['is_active']) ? 'checked' : '' ?>>
                <span><?= e(__('show_active')) ?></span>
            </label>
        </div>

        <button type="submit" class="btn btn-primary"><?= e($isEdit ? __('save_edits') : __('add_phone_btn')) ?></button>
    </form>
</div>
