<?php
$showJobs = $jobs && ($_GET['experience'] ?? null) === '1';
?>
<main id="main-content" tabindex="-1" class="cv-page">
    <h1>Curriculum Vitae</h1>
    <div class="cv-stage">
        <div class="tilt-card">
            <div class="cv-heading">
                <strong>DT</strong>
                <p>Data Analyst &amp; Developer</p>
            </div>
            <div class="cv-links">
                <a href="<?= $base ?>/cv.pdf" rel="noopener noreferrer" target="_blank">
                    <?= $art['eye'] ?> View CV
                </a>
                <a download="Dev-Thakur-CV.pdf" href="<?= $base ?>/cv.pdf">
                    <?= $art['download'] ?> Download CV
                </a>
            </div>
            <div class="cv-art"><?= $art['profile'], $art['profile'] ?></div>
        </div>
    </div>
    <div class="social">
        <p>Find me elsewhere</p>
        <nav aria-label="Social profiles">
            <?php foreach (['github' => 'GitHub', 'linkedin' => 'LinkedIn'] as $key => $name): ?>
            <a aria-label="<?= $name ?>" href="<?= e($contact[$key]['link']) ?>" target="_blank" rel="noopener noreferrer">
                <?= $art[$key] ?>
            </a>
            <?php endforeach ?>
        </nav>
        <?php if ($jobs): ?>
        <a data-dialog="experience" class="experience" href="<?= $base ?>/cv?experience=1#experience" aria-controls="experience">
            <?= $art['briefcase'] ?> Experience
        </a>
        <?php endif ?>
    </div>
</main>
<?php if ($jobs): ?>
<dialog id="experience" <?= $showJobs ? 'open' : '' ?> class="panel experience-panel" aria-labelledby="experience-title">
    <header>
        <h2 id="experience-title">Experience</h2>
        <?php if ($showJobs): ?>
        <a class="close-button" href="<?= $base ?>/cv" aria-label="Close"><?= $art['close'] ?></a>
        <?php else: ?>
        <form method="dialog">
            <button autofocus class="close-button" aria-label="Close"><?= $art['close'] ?></button>
        </form>
        <?php endif ?>
    </header>
    <?php require __DIR__ . '/../includes/jobs.php'; ?>
</dialog>
<?php endif ?>
