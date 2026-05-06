<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? APP_NAME) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-layout">
        <?php if (is_logged_in()): ?>
            <?php Flight::render('layouts/sidebar'); ?>
        <?php endif; ?>
        <main class="main-content <?= is_logged_in() ? '' : 'main-content--full' ?>">
            <?php if (is_logged_in()): ?>
                <?php Flight::render('layouts/header'); ?>
            <?php endif; ?>
            <div class="page-content">
