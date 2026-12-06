<?php
$pageTitle = $pageTitle ?? (($site['name'] ?? 'Ace Beralde') . ' — Developer Portfolio');
$pageDescription = $pageDescription ?? ('Personal portfolio of ' . ($site['name'] ?? 'Ace Beralde') . ', ' . ($site['role'] ?? 'developer') . '.');
require_once __DIR__ . '/helpers.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#050816">
    <title><?= e($pageTitle) ?></title>
    <link rel="icon" href="assets/icons/ace-logo.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600;700&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header" id="top">
    <div class="nav-shell">
        <a class="brand" href="index.php#home" aria-label="<?= e($site['name'] ?? 'Portfolio') ?> home"><span class="brand-mark"><?= e(strtoupper(substr((string) ($site['short_name'] ?? 'A'), 0, 1))) ?><span>.</span></span><span><?= e(strtoupper((string) ($site['short_name'] ?? 'PORTFOLIO'))) ?><span class="brand-muted"><?= e(strtoupper(str_replace((string) ($site['short_name'] ?? ''), '', (string) ($site['name'] ?? '')))) ?></span></span></a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Open navigation"><span></span><span></span><span></span></button>
        <nav class="primary-nav" id="primary-nav" aria-label="Main navigation">
            <?php foreach ($navLinks as $link): ?>
                <a href="<?= e($link['href']) ?>" class="<?= (str_contains($link['href'], basename($_SERVER['PHP_SELF'] ?? '')) && basename($_SERVER['PHP_SELF'] ?? '') !== 'index.php') ? 'is-current' : '' ?>"><?= e($link['label']) ?></a>
            <?php endforeach; ?>
            <a class="admin-link" href="admin/" aria-label="Open portfolio admin">Admin <span><?= icon('arrow-up-right') ?></span></a>
            <a class="nav-cta" href="contact.php">Let's talk <span><?= icon('arrow-up-right') ?></span></a>
        </nav>
    </div>
</header>
<main id="main">
