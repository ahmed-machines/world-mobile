<section class="section">
    <div class="container">
        <div class="section-head">
            <div>
                <h1><?= e(__('shop_title')) ?></h1>
                <p><?= e(__('found_phones', ['count' => (int) $result['total']])) ?></p>
            </div>
            <a href="<?= url('/compare') ?>" class="btn btn-outline btn-sm"><?= e(__('compare_page_btn')) ?> ⚖</a>
        </div>

        <div class="shop-layout">
            <aside class="filter-box">
                <h3><?= e(__('filter_title')) ?></h3>
                <form action="<?= url('/shop') ?>" method="GET">
                    <div class="form-group">
                        <label class="form-label" for="q"><?= e(__('filter_search')) ?></label>
                        <input type="search" id="q" name="q" class="form-control" value="<?= e($filters['q']) ?>" placeholder="<?= e(__('filter_search_ph')) ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="brand"><?= e(__('filter_brand')) ?></label>
                        <select id="brand" name="brand" class="form-control">
                            <option value=""><?= e(__('all_brands')) ?></option>
                            <?php foreach ($brands as $b): ?>
                                <option value="<?= e($b['slug']) ?>" <?= $filters['brand'] === $b['slug'] ? 'selected' : '' ?>>
                                    <?= e(brand_name($b)) ?> (<?= (int) $b['product_count'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group" style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
                        <div>
                            <label class="form-label" for="min_price"><?= e(__('min_price')) ?></label>
                            <input type="number" id="min_price" name="min_price" class="form-control" value="<?= e($filters['min_price']) ?>" placeholder="100">
                        </div>
                        <div>
                            <label class="form-label" for="max_price"><?= e(__('max_price')) ?></label>
                            <input type="number" id="max_price" name="max_price" class="form-control" value="<?= e($filters['max_price']) ?>" placeholder="1500">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="sort"><?= e(__('sort_by')) ?></label>
                        <select id="sort" name="sort" class="form-control">
                            <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>><?= e(__('sort_newest')) ?></option>
                            <option value="featured" <?= $filters['sort'] === 'featured' ? 'selected' : '' ?>><?= e(__('sort_featured')) ?></option>
                            <option value="price_asc" <?= $filters['sort'] === 'price_asc' ? 'selected' : '' ?>><?= e(__('sort_price_asc')) ?></option>
                            <option value="price_desc" <?= $filters['sort'] === 'price_desc' ? 'selected' : '' ?>><?= e(__('sort_price_desc')) ?></option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                            <input type="checkbox" name="offers" value="1" <?= !empty($filters['offers']) ? 'checked' : '' ?>>
                            <span><?= e(__('offers_only')) ?></span>
                        </label>
                    </div>

                    <div class="form-group">
                        <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                            <input type="checkbox" name="in_stock" value="1" <?= !empty($filters['in_stock']) ? 'checked' : '' ?>>
                            <span><?= e(__('in_stock_only')) ?></span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block"><?= e(__('apply_filters')) ?></button>
                    <a href="<?= url('/shop') ?>" class="btn btn-outline btn-block" style="margin-top: 8px;"><?= e(__('reset_filters')) ?></a>
                </form>
            </aside>

            <div>
                <?php if (empty($result['items'])): ?>
                    <div class="panel" style="text-align: center; padding: 48px 24px;">
                        <h3><?= e(__('no_products_found')) ?></h3>
                        <p style="color: var(--muted);"><?= e(__('no_products_hint')) ?></p>
                        <a href="<?= url('/shop') ?>" class="btn btn-primary"><?= e(__('show_all_phones')) ?></a>
                    </div>
                <?php else: ?>
                    <div class="products-grid">
                        <?php foreach ($result['items'] as $product): ?>
                            <?php require BASE_PATH . '/app/Views/partials/product_card.php'; ?>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($result['total_pages'] > 1): ?>
                        <nav class="pagination" aria-label="Pagination">
                            <?php for ($p = 1; $p <= $result['total_pages']; $p++): ?>
                                <?php
                                $qParams = array_merge($filters, ['page' => $p]);
                                $qString = http_build_query(array_filter($qParams, fn($v) => $v !== '' && $v !== null));
                                ?>
                                <a href="<?= url('/shop?' . $qString) ?>" class="page-link <?= $p === $result['page'] ? 'active' : '' ?>">
                                    <?= $p ?>
                                </a>
                            <?php endfor; ?>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
