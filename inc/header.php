<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'The Graduates' ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= assets_url('css/app.css') ?>">
    <link rel="stylesheet" href="<?= assets_url('css/sidebar.css') ?>">
</head>
<body>
<div class="layout">
    <?php require __DIR__ . '/../inc/sidebar.php'; ?>
    <main class="main-content">
        <?php if ($flash = get_flash('success')): ?>
            <div class="alert alert-success"><?= escape($flash) ?></div>
        <?php endif; ?>
        <?php if ($flash = get_flash('error')): ?>
            <div class="alert alert-error"><?= escape($flash) ?></div>
        <?php endif; ?>
