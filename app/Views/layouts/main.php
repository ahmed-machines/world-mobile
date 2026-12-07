<!DOCTYPE html>
<html lang="<?= e(lang()) ?>" dir="<?= e(lang_dir()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? __('site_title')) ?></title>
    <link rel="icon" href="<?= asset('assets/img/logo.png') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body>
    <?php require BASE_PATH . '/app/Views/partials/header.php'; ?>

    <main>
        <?php if ($msg = flash('success')): ?>
            <div class="container alerts-wrap">
                <div class="alert alert-success"><?= e($msg) ?></div>
            </div>
        <?php endif; ?>
        <?php if ($msg = flash('error')): ?>
            <div class="container alerts-wrap">
                <div class="alert alert-error"><?= e($msg) ?></div>
            </div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <?php require BASE_PATH . '/app/Views/partials/footer.php'; ?>

    <div id="wm-toast" class="toast" role="status" aria-live="polite"></div>
    <script src="<?= asset('assets/js/app.js') ?>"></script>
</body>
</html>
