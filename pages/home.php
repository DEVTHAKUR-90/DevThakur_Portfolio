<main id="about-section" tabindex="-1">
    <section class="intro" aria-labelledby="name">
        <div class="portrait">
            <div class="portrait-frame"><div>
                <img src="<?= $base ?>/images/dev-pfp.webp" alt="Dev Thakur" width="216" height="216" fetchpriority="high">
            </div></div>
            <a class="buttonpro" href="<?= $base ?>/skills" aria-label="Skills">
                <span>Skills</span>
            </a>
        </div>
        <div class="bio">
            <div class="intro-heading">
                <h1 id="name">Dev Thakur</h1>
                <?php if ($settings['showAvailability'] && $contact['availability'] !== ''): ?>
                <a class="availability" data-tone="<?= e($contact['availabilityTone']) ?>" href="<?= $base ?>/contact">
                    <span class="availability-dot" aria-hidden="true"></span>
                    <?= e($contact['availability']) ?>
                </a>
                <?php endif ?>
            </div>
            <p class="specialty">Cybersecurity <span aria-hidden="true">/</span> Data Analytics <span class="last-divider" aria-hidden="true">/</span> <strong>Software Development</strong></p>
            <p class="intro-copy">I’m a technology enthusiast who writes clean code to solve practical problems. I build secure applications that protect file transfers and help developers spot exposed secrets. I also analyze data to uncover patterns and turn them into insights that guide decisions.</p>
            <nav aria-label="Quick links">
                <a class="Projects-Button" href="<?= $base ?>/projects">
                    <span class="gears"><?= $art['gear-ring'], $art['gear'] ?></span>
                    Projects
                </a>
                <a class="github-button" href="<?= e($contact['github']['link']) ?>" rel="noopener noreferrer" target="_blank">
                    <?= $art['github'] ?> GitHub
                </a>
                <?php if ($jobs): ?>
                <a class="work-link" href="<?= $base ?>/experience">
                    <?= $art['briefcase'] ?> Experience
                </a>
                <?php endif ?>
                <a class="contact-button" href="<?= $base ?>/contact">
                    <span class="contact-disc"><?= $art['arrow'] ?></span>
                    <span class="contact-label">Contact</span>
                    <span class="contact-disc contact-end"><?= $art['arrow'] ?></span>
                </a>
                <a class="bubble-button" href="<?= $base ?>/cv">
                    <?= $art['file'] ?> CV
                </a>
            </nav>
        </div>
    </section>
</main>
