<?php
$effects = [];
if ($settings['animations']) {
    if ($page === 'skills') $effects[] = 'animate-skills';
    foreach (['pageTransitions', 'popupMotion', 'staggerProjects', 'portraitHover', 'circularTheme'] as $effect) {
        if ($settings[$effect]) $effects[] = $effect;
    }
} else {
    $effects[] = 'motion-off';
}
?>
<!DOCTYPE html>
<html lang="en" class="<?= implode(' ', $effects) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($meta['title']) ?></title>
    <meta name="description" content="<?= e($meta['description']) ?>">
    <meta name="theme-color" content="#ffffff">
    <?php if ($page !== 'error'): ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:title" content="<?= e($meta['social']) ?>">
    <meta property="og:description" content="<?= e($meta['description']) ?>">
    <meta property="og:image" content="<?= e($siteUrl) ?>/images/dev-pfp.webp">
    <meta name="twitter:card" content="summary">
    <?php else: ?>
    <meta name="robots" content="noindex">
    <?php endif ?>
    <link rel="icon" href="<?= $base ?>/favicon.ico">
    <script nonce="<?= $scriptNonce ?>"><?php require __DIR__ . '/../assets/theme.js'; ?></script>
    <link rel="stylesheet" href="<?= asset('base.css') ?>">
    <link rel="stylesheet" href="<?= asset('components.css') ?>">
    <link rel="stylesheet" href="<?= asset('site.css') ?>">
    <link rel="stylesheet" href="<?= asset('motion.css') ?>">
    <?php if ($page === 'projects'): ?>
    <script defer src="<?= asset('projects.js') ?>"></script>
    <?php endif ?>
    <script defer src="<?= asset('main.js') ?>"></script>
</head>
<body class="page-<?= e($page) ?>">
    <?php if ($settings['scrollProgress']): ?>
    <div class="scroll-progress" aria-hidden="true" hidden></div>
    <?php endif ?>
    <?php require __DIR__ . '/navigation.php'; ?>
    <?php require __DIR__ . "/../pages/$page.php"; ?>
</body>
</html>
