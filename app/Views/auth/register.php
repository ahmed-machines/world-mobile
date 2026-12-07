<section class="section">
    <div class="container">
        <div class="auth-wrap">
            <div class="panel">
                <h1 style="margin-top:0; text-align:center;"><?= e(__('register_title')) ?></h1>
                <p style="color:var(--muted); text-align:center;"><?= e(__('register_sub')) ?></p>

                <form action="<?= url('/register') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label" for="full_name"><?= e(__('full_name')) ?></label>
                        <input type="text" id="full_name" name="full_name" class="form-control" value="<?= old('full_name') ?>" required>
                        <?php if (!empty($errors['full_name'])): ?><div class="field-error"><?= e($errors['full_name']) ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email"><?= e(__('email')) ?></label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                        <?php if (!empty($errors['email'])): ?><div class="field-error"><?= e($errors['email']) ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone"><?= e(__('phone_optional')) ?></label>
                        <input type="text" id="phone" name="phone" class="form-control" value="<?= old('phone') ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password"><?= e(__('password_min')) ?></label>
                        <input type="password" id="password" name="password" class="form-control" required>
                        <?php if (!empty($errors['password'])): ?><div class="field-error"><?= e($errors['password']) ?></div><?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation"><?= e(__('password_confirm')) ?></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block"><?= e(__('register_btn')) ?></button>
                </form>

                <p style="text-align:center; margin-bottom:0; margin-top:16px;">
                    <?= e(__('already_have_account')) ?> <a href="<?= url('/login') ?>" style="color:var(--gold); font-weight:700;"><?= e(__('login_btn')) ?></a>
                </p>
            </div>
        </div>
    </div>
</section>
