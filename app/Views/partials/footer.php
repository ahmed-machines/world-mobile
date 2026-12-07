<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="<?= url('/') ?>" class="brand-logo" style="margin-bottom: 12px;">
                    <img src="<?= asset('assets/img/logo.png') ?>" alt="World Mobile">
                    <div>World <span>Mobile</span></div>
                </a>
                <p><?= e(__('footer_desc')) ?></p>
            </div>

            <div>
                <h3><?= e(__('footer_brands')) ?></h3>
                <ul class="footer-links">
                    <?php foreach (($sharedBrands ?? []) as $brand): ?>
                        <li><a href="<?= url('/shop?brand=' . e($brand['slug'])) ?>"><?= e(__('footer_brand_phones', ['brand' => brand_name($brand)])) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h3><?= e(__('footer_quick_links')) ?></h3>
                <ul class="footer-links">
                    <li><a href="<?= url('/shop') ?>"><?= e(__('footer_all_phones')) ?></a></li>
                    <li><a href="<?= url('/shop?offers=1') ?>"><?= e(__('footer_offers')) ?></a></li>
                    <li><a href="<?= url('/compare') ?>"><?= e(__('compare_page_btn')) ?></a></li>
                    <li><a href="<?= url('/about') ?>"><?= e(__('footer_about_team')) ?></a></li>
                    <li><a href="<?= url('/contact') ?>"><?= e(__('nav_contact')) ?></a></li>
                </ul>
            </div>

            <div>
                <h3><?= e(__('footer_your_account')) ?></h3>
                <ul class="footer-links">
                    <?php if (!empty($authUser)): ?>
                        <li><a href="<?= url('/account') ?>"><?= e(__('footer_profile')) ?></a></li>
                        <li><a href="<?= url('/account/orders') ?>"><?= e(__('my_orders_title')) ?></a></li>
                        <?php if ($authUser['role'] === 'admin'): ?>
                            <li><a href="<?= url('/admin') ?>"><?= e(__('nav_admin')) ?></a></li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li><a href="<?= url('/login') ?>"><?= e(__('login_title')) ?></a></li>
                        <li><a href="<?= url('/register') ?>"><?= e(__('register_title')) ?></a></li>
                    <?php endif; ?>
                    <li><a href="<?= url('/cart') ?>"><?= e(__('cart_title')) ?></a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span><?= e(__('footer_copyright', ['year' => date('Y')])) ?></span>
            <span><?= e(__('footer_team_credit')) ?></span>
        </div>
    </div>
</footer>
