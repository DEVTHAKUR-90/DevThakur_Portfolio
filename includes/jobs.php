<?php defined('PORTFOLIO') || exit; ?>
<?php foreach ($jobs as $job): ?>
<article class="job">
    <div class="job-heading">
        <div>
            <?php if ($page === 'experience'): ?>
            <h2><?= e($job['role']) ?></h2>
            <?php else: ?>
            <h3><?= e($job['role']) ?></h3>
            <?php endif ?>
            <p class="job-company"><?= e($job['company']) ?></p>
        </div>
        <p class="job-dates"><?= e($job['dates']) ?></p>
    </div>
    <?php if ($page === 'experience'): ?>
    <h3 class="job-label">Key responsibilities</h3>
    <?php else: ?>
    <h4 class="job-label">Key responsibilities</h4>
    <?php endif ?>
    <ul class="job-duties" role="list">
        <?php foreach ($job['responsibilities'] as $responsibility): ?>
        <li><?= e($responsibility) ?></li>
        <?php endforeach ?>
    </ul>
</article>
<?php endforeach ?>
