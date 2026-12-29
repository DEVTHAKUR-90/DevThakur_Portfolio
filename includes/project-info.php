<?php defined('PORTFOLIO') || exit; ?>
<div class="project-info">
    <p><?= e($project['fullDescription'] ?: $project['description']) ?></p>
    <?php if ($project['features']): ?>
    <h3>Features</h3>
    <ul class="feature-list">
        <?php foreach ($project['features'] as $feature): ?>
        <li><?= e($feature) ?></li>
        <?php endforeach ?>
    </ul>
    <?php endif ?>
    <?php if ($project['techStack']): ?>
    <ul class="stack" aria-label="Technologies">
        <?php foreach ($project['techStack'] as $tech): ?>
        <li><?= e($tech) ?></li>
        <?php endforeach ?>
    </ul>
    <?php endif ?>
    <?php if (publicLink($project['githubUrl']) || publicLink($project['liveUrl'])): ?>
    <footer>
        <?php if (publicLink($project['githubUrl'])): ?>
        <a href="<?= e(rtrim($project['githubUrl'], '/')) ?>#readme" target="_blank" rel="noopener noreferrer">Read README ↗</a>
        <?php endif ?>
        <?php if (publicLink($project['liveUrl'])): ?>
        <a href="<?= e($project['liveUrl']) ?>" target="_blank" rel="noopener noreferrer">Live demo ↗</a>
        <?php endif ?>
    </footer>
    <?php endif ?>
</div>
