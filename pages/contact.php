<?php
$methods = [
    ['LinkedIn', $contact['linkedin']['link'], 'linkedin', 'linkedin.com/', $contact['linkedin']['username']],
    ['GitHub', $contact['github']['link'], 'github', 'github.com/', $contact['github']['username']],
];
$email = $contact['email'];
?>
<main id="main-content" tabindex="-1" class="contact-page">
    <header>
        <h1>Let's work together.</h1>
        <p>Have a question, or interested in working together? I'd like to hear from you.</p>
    </header>
    <nav aria-label="Contact methods">
        <?php foreach ($methods as [$name, $link, $icon, $domain, $account]): ?>
        <a class="contact-card" href="<?= e($link) ?>" target="_blank" rel="noopener noreferrer">
            <span class="contact-name"><?= e($name) ?> <?= $art['external'] ?></span>
            <span class="contact-detail">
                <?= $art[$icon] ?>
                <span><?= e($domain) ?><wbr><?= e($account) ?></span>
            </span>
        </a>
        <?php endforeach ?>
        <div class="contact-card email-card">
            <div class="contact-name">
                Email
                <button type="button" class="copy-email" aria-label="Copy email address" hidden>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <g class="copy-symbol"><rect x="8" y="8" width="13" height="13" rx="2"/><path d="M16 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h1"/></g>
                        <path class="copy-check" d="m4 12 5 5L20 6"/>
                    </svg>
                    <span>Copy</span>
                </button>
            </div>
            <a class="contact-detail" href="mailto:<?= e($email) ?>">
                <?= $art['mail'] ?>
                <span><?= str_replace('@', '@<wbr>', e($email)) ?></span>
            </a>
        </div>
    </nav>
    <span class="sr-only" id="copy-status" role="status"></span>
    <label class="manual-copy" hidden>
        Automatic copying is unavailable. Copy the selected address below.
        <input readonly type="text" value="<?= e($email) ?>" aria-label="Email address">
    </label>
</main>
