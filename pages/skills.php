<?php
$categories = require __DIR__ . '/../data/skills.php';
$icons = require __DIR__ . '/../data/icons.php';
?>
<main id="main-content" tabindex="-1" class="skills-page">
    <header>
        <h1>Skills</h1>
        <p>Tools and technologies I use for data analysis, software development and security.</p>
    </header>
    <?php foreach ($categories as $category): ?>
    <section>
        <h2><span aria-hidden="true"><?= e($category['emoji']) ?></span> <?= e($category['title']) ?></h2>
        <div class="skills-grid">
            <?php foreach ($category['skills'] as $skill):
                $level = max(0, min(100, (int)$skill['percentage']));
            ?>
            <article class="skill">
                <?= $icons[$skill['icon']] ?? '' ?>
                <div class="skill-details">
                    <h3><?= e($skill['name']) ?></h3>
                    <p><?= e($skill['description']) ?></p>
                </div>
                <div>
                    <div class="rating">
                        <span>Proficiency</span>
                        <span><?= e($skill['displayProficiency'] ?? "$level%") ?></span>
                    </div>
                    <div class="track" aria-hidden="true">
                        <div class="meter" style="--level: <?= $level / 100 ?>"></div>
                    </div>
                </div>
            </article>
            <?php endforeach ?>
        </div>
    </section>
    <?php endforeach ?>
</main>
