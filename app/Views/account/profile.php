<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h1><?= e(__('welcome_user', ['name' => $user['full_name']])) ?></h1>
                <p><?= e(__('account_sub')) ?></p>
            </div>
            <div style="display:flex; gap:10px;">
                <a href="<?= url('/account/orders') ?>" class="btn btn-outline btn-sm"><?= e(__('order_history_btn', ['count' => count($orders)])) ?></a>
                <form action="<?= url('/logout') ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm"><?= e(__('logout_btn')) ?></button>
                </form>
            </div>
        </div>

        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:24px;">
            <div class="panel">
                <h3 style="margin-top:0;"><?= e(__('personal_info')) ?></h3>
                <form action="<?= url('/account/profile') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label"><?= e(__('email')) ?></label>
                        <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="full_name"><?= e(__('full_name')) ?></label>
                        <input type="text" id="full_name" name="full_name" class="form-control" value="<?= e($user['full_name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone"><?= e(__('phone')) ?></label>
                        <input type="text" id="phone" name="phone" class="form-control" value="<?= e($user['phone'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn btn-primary"><?= e(__('save_changes')) ?></button>
                </form>
            </div>

            <div class="panel">
                <h3 style="margin-top:0;"><?= e(__('change_password')) ?></h3>
                <form action="<?= url('/account/password') ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label" for="current_password"><?= e(__('current_password')) ?></label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password"><?= e(__('new_password')) ?></label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation"><?= e(__('confirm_new_password')) ?></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark"><?= e(__('update_password_btn')) ?></button>
                </form>
            </div>
        </div>
    </div>
</section>
