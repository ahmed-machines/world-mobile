<section class="hero">
    <div class="container">
        <div class="hero-content">
            <span class="hero-tag"><?= e(__('hero_tag')) ?></span>
            <h1><?= e(__('hero_title_pre')) ?><span><?= e(__('hero_title_brand')) ?></span><?= e(__('hero_title_post')) ?></h1>
            <p><?= e(__('hero_subtitle')) ?></p>

            <form action="<?= url('/shop') ?>" method="GET" class="hero-search">
                <input type="search" name="q" placeholder="<?= e(__('hero_search_placeholder')) ?>">
                <button type="submit" class="btn btn-primary"><?= e(__('search_btn')) ?></button>
            </form>

            <div class="hero-stats">
                <div class="hero-stat">
                    <strong>21+</strong>
                    <span><?= e(__('stat_phones')) ?></span>
                </div>
                <div class="hero-stat">
                    <strong>6</strong>
                    <span><?= e(__('stat_brands')) ?></span>
                </div>
                <div class="hero-stat">
                    <strong>100%</strong>
                    <span><?= e(__('stat_security')) ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h2><?= e(__('browse_by_brand')) ?></h2>
                <p><?= e(__('browse_by_brand_sub')) ?></p>
            </div>
            <a href="<?= url('/shop') ?>" class="btn btn-outline btn-sm"><?= e(__('all_phones')) ?></a>
        </div>

        <div class="brands-grid">
            <?php foreach ($brands as $brand): ?>
                <a href="<?= url('/shop?brand=' . e($brand['slug'])) ?>" class="brand-card">
                    <?php if (!empty($brand['logo_path'])): ?>
                        <img src="<?= asset($brand['logo_path']) ?>" alt="<?= e($brand['name']) ?>">
                    <?php endif; ?>
                    <h3><?= e(brand_name($brand)) ?></h3>
                    <span><?= e(__('phones_count', ['count' => (int) $brand['product_count']])) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" style="padding-top: 10px;">
    <div class="container">
        <div class="section-head">
            <div>
                <h2><?= e(__('featured_offers')) ?></h2>
                <p><?= e(__('featured_offers_sub')) ?></p>
            </div>
            <a href="<?= url('/shop?offers=1') ?>" class="btn btn-primary btn-sm"><?= e(__('all_offers')) ?></a>
        </div>

        <div class="products-grid">
            <?php foreach ($featured as $product): ?>
                <?php require BASE_PATH . '/app/Views/partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h2><?= e(__('why_us_title')) ?></h2>
                <p><?= e(__('why_us_sub')) ?></p>
            </div>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <h3><?= e(__('feat_security_title')) ?></h3>
                <p><?= e(__('feat_security_desc')) ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3><?= e(__('feat_variety_title')) ?></h3>
                <p><?= e(__('feat_variety_desc')) ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚖️</div>
                <h3><?= e(__('feat_compare_title')) ?></h3>
                <p><?= e(__('feat_compare_desc')) ?></p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🚚</div>
                <h3><?= e(__('feat_delivery_title')) ?></h3>
                <p><?= e(__('feat_delivery_desc')) ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top: 10px;">
    <div class="container">
        <div class="section-head">
            <div>
                <h2><?= e(__('new_arrivals')) ?></h2>
                <p><?= e(__('new_arrivals_sub')) ?></p>
            </div>
            <a href="<?= url('/shop') ?>" class="btn btn-outline btn-sm"><?= e(__('explore_store')) ?></a>
        </div>

        <div class="products-grid">
            <?php foreach ($latest as $product): ?>
                <?php require BASE_PATH . '/app/Views/partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($highlights)): ?>
<section class="section" style="padding-top: 10px;">
    <div class="container">
        <div class="section-head">
            <div>
                <h2><?= e(__('customer_reviews')) ?></h2>
                <p><?= e(__('customer_reviews_sub')) ?></p>
            </div>
        </div>
        <div class="features-grid">
            <?php foreach ($highlights as $rev): ?>
                <div class="feature-card">
                    <div style="color: var(--gold); font-size: 1.1rem; margin-bottom: 8px;">
                        <?= str_repeat('★', (int) $rev['rating']) . str_repeat('☆', 5 - (int) $rev['rating']) ?>
                    </div>
                    <p style="color: var(--text); margin-bottom: 12px;">"<?= e($rev['comment']) ?>"</p>
                    <div style="font-size: .85rem; color: var(--muted);">
                        <strong><?= e($rev['full_name']) ?></strong> —
                        <a href="<?= url('/product/' . e($rev['product_slug'])) ?>" style="color: var(--gold);"><?= e($rev['product_name']) ?></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
