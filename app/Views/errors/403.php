<!DOCTYPE html>
<html lang="<?= e(lang()) ?>" dir="<?= e(lang_dir()) ?>">
<head>
    <meta charset="UTF-8">
    <title>403 | <?= e(__('err_403_title')) ?></title>
    <link rel="stylesheet" href="<?= asset('assets/css/app.css') ?>">
</head>
<body>
    <div class="container" style="padding: 90px 0; text-align: center;">
        <div class="panel" style="max-width: 520px; margin: auto;">
            <h1 style="font-size: 4rem; margin: 0; color: var(--danger);">403</h1>
            <h2><?= e(__('err_403_title')) ?></h2>
            <p style="color: var(--muted);"><?= e(__('err_403_desc')) ?></p>
            <a href="<?= url('/') ?>" class="btn btn-primary"><?= e(__('back_home')) ?></a>
        </div>
    </div>
</body>
</html>
