<section class="section">
    <div class="container">
        <div class="panel" style="margin-bottom: 28px;">
            <h1 style="margin-top: 0;"><?= e(__('about_title')) ?></h1>
            <p><?= e(__('about_desc')) ?></p>
        </div>

        <h2 style="margin-bottom: 18px;"><?= e(__('team_title')) ?></h2>
        <div class="features-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));">
            <?php foreach (($appConfig['team'] ?? []) as $member): ?>
                <div class="feature-card">
                    <div class="feature-icon">👨‍💻</div>
                    <h3><?= e(is_rtl() ? $member['name_ar'] : $member['name']) ?></h3>
                    <p><?= e(is_rtl() ? $member['role_ar'] : $member['role_en']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
