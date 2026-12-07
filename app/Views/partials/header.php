<?php
$currentPath = (new \App\Core\Request())->path();
$switchTo = is_rtl() ? 'en' : 'ar';
?>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= url('/') ?>" class="brand-logo">
            <img src="<?= asset('assets/img/logo.png') ?>" alt="World Mobile">
            <div>World <span>Mobile</span></div>
        </a>

        <ul class="nav-links" id="nav-links">
            <li><a href="<?= url('/') ?>" class="<?= $currentPath === '/' ? 'active' : '' ?>"><?= e(__('nav_home')) ?></a></li>
            <li><a href="<?= url('/shop') ?>" class="<?= str_starts_with($currentPath, '/shop') ? 'active' : '' ?>"><?= e(__('nav_shop')) ?></a></li>
            <li><a href="<?= url('/compare') ?>" class="<?= $currentPath === '/compare' ? 'active' : '' ?>"><?= e(__('nav_compare')) ?></a></li>
            <li><a href="<?= url('/about') ?>" class="<?= $currentPath === '/about' ? 'active' : '' ?>"><?= e(__('nav_about')) ?></a></li>
            <li><a href="<?= url('/contact') ?>" class="<?= $currentPath === '/contact' ? 'active' : '' ?>"><?= e(__('nav_contact')) ?></a></li>
            <?php if (!empty($authUser) && $authUser['role'] === 'admin'): ?>
                <li><a href="<?= url('/admin') ?>" style="color: var(--gold);"><?= e(__('nav_admin')) ?></a></li>
            <?php endif; ?>
        </ul>

        <div class="header-actions">
            <a href="<?= url('/compare') ?>" class="icon-btn" title="<?= e(__('nav_compare')) ?>">
                <span><?= e(__('nav_compare')) ?></span>
                <span class="count-badge" id="compare-count-badge"><?= count($compareIds ?? []) ?></span>
            </a>

            <a href="<?= url('/cart') ?>" class="icon-btn" title="<?= e(__('nav_cart')) ?>">
                <span><?= e(__('nav_cart')) ?></span>
                <span class="count-badge" id="cart-count-badge"><?= (int) ($cartCount ?? 0) ?></span>
            </a>

            <?php if (!empty($authUser)): ?>
                <a href="<?= url('/account') ?>" class="icon-btn" title="<?= e(__('nav_account')) ?>">
                    <span><?= e(mb_substr($authUser['full_name'], 0, 14)) ?></span>
                </a>
            <?php else: ?>
                <a href="<?= url('/login') ?>" class="icon-btn"><?= e(__('nav_login')) ?></a>
            <?php endif; ?>

            <a href="<?= url('/lang/' . $switchTo) ?>" class="icon-btn lang-btn" title="Switch Language">
                🌐 <?= e(__('switch_lang_label')) ?>
            </a>

            <button type="button" class="icon-btn" id="theme-toggle" title="<?= e(__('toggle_theme')) ?>">🌙</button>
            <button type="button" class="icon-btn mobile-menu-btn" id="mobile-menu-btn" aria-label="Menu">☰</button>
        </div>
    </div>
</header>
