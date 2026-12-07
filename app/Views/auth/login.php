<section class="section">
    <div class="container">
        <div class="auth-wrap">
            <div class="panel">
                <h1 style="margin-top:0; text-align:center;"><?= e(__('login_title')) ?></h1>
                <p style="color:var(--muted); text-align:center;"><?= e(__('login_sub')) ?></p>

                <form action="<?= url('/login') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label" for="email"><?= e(__('email')) ?></label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                        <?php if (!empty($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password"><?= e(__('password')) ?></label>
                        <input type="password" id="password" name="password" class="form-control" required>
                        <?php if (!empty($errors['password'])): ?><div class="field-error"><?= e($errors['password']) ?></div><?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block"><?= e(__('login_btn')) ?></button>
                </form>

                <p style="text-align:center; margin-bottom:0; margin-top:16px;">
                    <?= e(__('no_account')) ?> <a href="<?= url('/register') ?>" style="color:var(--gold); font-weight:700;"><?= e(__('create_account_link')) ?></a>
                </p>

                <div style="margin-top:18px; padding:12px; border-radius:10px; background:var(--surface-2); font-size:.84rem;">
                    <strong><?= e(__('demo_accounts')) ?></strong><br>
                    <?= e(__('admin_role_label')) ?>: <code>admin@worldmobile.local</code> / <code>Admin@12345</code><br>
                    <?= e(__('customer_role_label')) ?>: <code>customer@worldmobile.local</code> / <code>Customer@123</code>
                </div>
            </div>
        </div>
    </div>
</section>
