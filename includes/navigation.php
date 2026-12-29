<?php
defined('PORTFOLIO') || exit;
$links = ['projects' => 'Projects', 'skills' => 'Skills'];
if ($jobs) $links['experience'] = 'Experience';
$links += ['cv' => 'CV', 'contact' => 'Contact'];
?>
<a class="skip-link" href="#<?= $page === 'home' ? 'about-section' : 'main-content' ?>">Skip to content</a>
<header class="site-header">
    <div class="site-nav" <?= $page === 'home' ? '' : 'role="navigation" aria-label="Main navigation"' ?>>
        <?php if ($page !== 'home') require __DIR__ . '/back-home.php'; ?>
        <div class="jump-slot"><?php require __DIR__ . '/back-top.php'; ?></div>
        <?php if ($page !== 'home'): ?>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="page-links" aria-label="Menu" hidden>
            <span></span><span></span>
        </button>
        <div id="page-links">
            <?php foreach ($links as $routeName => $label): ?>
            <a href="<?= $base ?>/<?= $routeName ?>" <?= $page === $routeName ? 'aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach ?>
        </div>
        <?php endif ?>
        <?php require __DIR__ . '/theme.php'; ?>
    </div>
</header>
