<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h1><?= e(__('checkout_title')) ?></h1>
                <p><?= e(__('checkout_sub')) ?></p>
            </div>
        </div>

        <div class="shop-layout" style="grid-template-columns: 1fr 380px;">
            <div class="panel">
                <form action="<?= url('/checkout') ?>" method="POST">
                    <?= csrf_field() ?>
                    <h3 style="margin-top:0;"><?= e(__('customer_shipping_info')) ?></h3>

                    <div class="form-group">
                        <label class="form-label" for="customer_name"><?= e(__('full_name')) ?></label>
                        <input type="text" id="customer_name" name="customer_name" class="form-control" value="<?= old('customer_name', $user['full_name'] ?? '') ?>" required>
                        <?php if (!empty($errors['customer_name'])): ?><div class="field-error"><?= e($errors['customer_name']) ?></div><?php endif; ?>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px;">
                        <div class="form-group">
                            <label class="form-label" for="customer_email"><?= e(__('email')) ?></label>
                            <input type="email" id="customer_email" name="customer_email" class="form-control" value="<?= old('customer_email', $user['email'] ?? '') ?>" required>
                            <?php if (!empty($errors['customer_email'])): ?><div class="field-error"><?= e($errors['customer_email']) ?></div><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="customer_phone"><?= e(__('phone')) ?></label>
                            <input type="text" id="customer_phone" name="customer_phone" class="form-control" value="<?= old('customer_phone', $user['phone'] ?? '') ?>" placeholder="+967770000000" required>
                            <?php if (!empty($errors['customer_phone'])): ?><div class="field-error"><?= e($errors['customer_phone']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: 1fr 2fr; gap:14px;">
                        <div class="form-group">
                            <label class="form-label" for="shipping_city"><?= e(__('city')) ?></label>
                            <input type="text" id="shipping_city" name="shipping_city" class="form-control" value="<?= old('shipping_city') ?>" placeholder="<?= e(__('city_ph')) ?>" required>
                            <?php if (!empty($errors['shipping_city'])): ?><div class="field-error"><?= e($errors['shipping_city']) ?></div><?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="shipping_address"><?= e(__('address')) ?></label>
                            <input type="text" id="shipping_address" name="shipping_address" class="form-control" value="<?= old('shipping_address') ?>" placeholder="<?= e(__('address_ph')) ?>" required>
                            <?php if (!empty($errors['shipping_address'])): ?><div class="field-error"><?= e($errors['shipping_address']) ?></div><?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="payment_method"><?= e(__('payment_method')) ?></label>
                        <select id="payment_method" name="payment_method" class="form-control">
                            <option value="cash_on_delivery" <?= old('payment_method') === 'cash_on_delivery' ? 'selected' : '' ?>><?= e(__('pm_cod')) ?></option>
                            <option value="bank_transfer" <?= old('payment_method') === 'bank_transfer' ? 'selected' : '' ?>><?= e(__('pm_bank')) ?></option>
                            <option value="card" <?= old('payment_method') === 'card' ? 'selected' : '' ?>><?= e(__('pm_card')) ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="notes"><?= e(__('notes_optional')) ?></label>
                        <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="<?= e(__('notes_ph')) ?>"><?= old('notes') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block"><?= e(__('confirm_order_btn')) ?></button>
                </form>
            </div>

            <aside class="panel">
                <h3 style="margin-top:0;"><?= e(__('order_items_box')) ?></h3>
                <?php foreach ($cart['items'] as $item): ?>
                    <div style="display:flex; justify-content:space-between; gap:10px; padding:10px 0; border-bottom:1px solid var(--border);">
                        <div>
                            <div style="font-weight:700;"><?= e($item['name']) ?></div>
                            <small style="color:var(--muted);"><?= e(__('qty_short')) ?>: <?= (int) $item['quantity'] ?></small>
                        </div>
                        <strong><?= format_price($item['line_total']) ?></strong>
                    </div>
                <?php endforeach; ?>
                <div style="display:flex; justify-content:space-between; margin-top:16px; font-size:1.2rem;">
                    <strong><?= e(__('grand_total')) ?></strong>
                    <strong style="color:var(--gold);"><?= format_price($cart['subtotal']) ?></strong>
                </div>
            </aside>
        </div>
    </div>
</section>
