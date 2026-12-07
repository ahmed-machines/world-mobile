<?php $switchTo = is_rtl() ? 'en' : 'ar'; ?>
<!DOCTYPE html>
<html lang="<?= e(lang()) ?>" dir="<?= e(lang_dir()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? __('admin_title')) ?></title>
    <link rel="icon" href="<?= asset('assets/img/logo.png') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>">
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a href="<?= url('/admin') ?>" class="brand-logo">
                <img src="<?= asset('assets/img/logo.png') ?>" alt="World Mobile">
                <div>World <span>Admin</span></div>
            </a>

            <ul class="admin-nav">
                <li><a href="<?= url('/admin') ?>" class="<?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">📊 <?= e(__('admin_menu_dashboard')) ?></a></li>
                <li><a href="<?= url('/admin/products') ?>" class="<?= ($activeMenu ?? '') === 'products' ? 'active' : '' ?>">📱 <?= e(__('admin_menu_products')) ?></a></li>
                <li><a href="<?= url('/admin/brands') ?>" class="<?= ($activeMenu ?? '') === 'brands' ? 'active' : '' ?>">🏷️ <?= e(__('admin_menu_brands')) ?></a></li>
                <li><a href="<?= url('/admin/orders') ?>" class="<?= ($activeMenu ?? '') === 'orders' ? 'active' : '' ?>">📦 <?= e(__('admin_menu_orders')) ?></a></li>
                <li><a href="<?= url('/admin/users') ?>" class="<?= ($activeMenu ?? '') === 'users' ? 'active' : '' ?>">👥 <?= e(__('admin_menu_users')) ?></a></li>
                <li><a href="<?= url('/admin/messages') ?>" class="<?= ($activeMenu ?? '') === 'messages' ? 'active' : '' ?>">✉️ <?= e(__('admin_menu_messages')) ?></a></li>
            </ul>

            <div style="margin-top:auto; display:flex; flex-direction:column; gap:8px;">
                <a href="<?= url('/') ?>" class="btn btn-outline btn-sm" style="color:#fff; border-color:rgba(255,255,255,0.2);"><?= e(__('view_store')) ?> ↗</a>
                <form action="<?= url('/logout') ?>" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm btn-block"><?= e(__('logout_btn')) ?></button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <strong><?= e($pageTitle ?? __('admin_menu_dashboard')) ?></strong>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span style="color:var(--muted); font-size:.9rem;"><?= e(__('admin_greeting', ['name' => $authUser['full_name'] ?? 'Admin'])) ?></span>
                    <a href="<?= url('/lang/' . $switchTo) ?>" class="btn btn-outline btn-sm">🌐 <?= e(__('switch_lang_label')) ?></a>
                    <button type="button" class="btn btn-outline btn-sm" id="theme-toggle">🌙</button>
                </div>
            </header>

            <div class="admin-content">
                <?php if ($msg = flash('success')): ?>
                    <div class="alert alert-success"><?= e($msg) ?></div>
                <?php endif; ?>
                <?php if ($msg = flash('error')): ?>
                    <div class="alert alert-error"><?= e($msg) ?></div>
                <?php endif; ?>

                <?= $content ?>
            </div>
        </div>
    </div>

    <script src="<?= asset('assets/js/app.js') ?>"></script>
</body>
</html>
