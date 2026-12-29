<?php
$projects = require __DIR__ . '/../data/projects.php';

function publicLink(string $url): bool {
    return str_starts_with($url, 'https://') && filter_var($url, FILTER_VALIDATE_URL) !== false
        && !isset(parse_url($url)['user']) && !str_contains($url, '\\');
}

// A new project only needs a title and description. Fill in optional fields here.
foreach ($projects as $i => $project) {
    $projects[$i] += [
        'githubUrl' => '', 'liveUrl' => '', 'year' => '', 'status' => 'completed',
        'features' => [], 'fullDescription' => '', 'featured' => false, 'techStack' => [],
    ];
}
if ($settings['featuredFirst']) {
    usort($projects, static fn($a, $b) => $b['featured'] <=> $a['featured']);
}
$filters = ['all' => 'All', 'completed' => 'Completed', 'in-progress' => 'In progress'];
$status = $_GET['status'] ?? 'all';
if (!is_string($status) || !isset($filters[$status])) {
    $status = 'all';
}
$query = $settings['projectSearch'] ? ($_GET['q'] ?? '') : '';
if (!is_string($query) || !preg_match('/^.{0,120}$/usD', $query)) {
    $query = '';
}
$query = trim(preg_replace('/\s+/u', ' ', $query));
$terms = $query === '' ? [] : explode(' ', $query);

// Keep the same searchable fields and matching rules in PHP and the browser.
$visible = [];
foreach ($projects as $i => $project) {
    $visible[$i] = $status === 'all' || $status === $project['status'];
    if (!$visible[$i] || !$terms) continue;
    $text = implode(' ', [$project['title'], $project['description'], $project['year'], ...$project['techStack']]);
    if ($settings['projectDetails']) {
        $text .= ' ' . $project['fullDescription'] . ' ' . implode(' ', $project['features']);
    }
    foreach ($terms as $term) {
        if (!preg_match('~' . preg_quote($term, '~') . '~iu', $text)) {
            $visible[$i] = false;
            break;
        }
    }
}
$total = count($projects);
$count = count(array_filter($visible));
?>
<main id="main-content" tabindex="-1" class="projects-page">
    <header>
        <h1>Projects</h1>
        <p>Explore my work in machine learning, security and developer tools.</p>
        <form class="project-tools" action="<?= $base ?>/projects" method="get" aria-label="Filter projects" <?= $settings['projectSearch'] ? 'role="search"' : '' ?>>
            <?php if ($settings['projectSearch']): ?>
            <div class="project-search">
                <button class="search-go" type="submit" name="status" value="<?= $status ?>" aria-label="Search projects">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <circle cx="10.5" cy="10.5" r="7.5"/><path d="m16 16 5 5"/>
                    </svg>
                </button>
                <label for="project-query" class="sr-only">Search projects by name, description or technology</label>
                <input id="project-query" name="q" type="search" maxlength="120" autocomplete="off" spellcheck="false"
                    placeholder="Search name or tech" value="<?= e($query) ?>" aria-controls="results" enterkeyhint="search">
                <button class="clear-query" type="button" aria-label="Clear search" hidden>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="m6 6 12 12M18 6 6 18"/>
                    </svg>
                </button>
            </div>
            <?php endif ?>
            <div class="filters" role="group" aria-label="Filter by status">
                <?php foreach ($filters as $value => $label): ?>
                <button type="submit" name="status" value="<?= $value ?>" aria-controls="results" aria-pressed="<?= $value === $status ? 'true' : 'false' ?>"><?= $label ?></button>
                <?php endforeach ?>
            </div>
        </form>
        <p id="count" role="status" aria-atomic="true"><?= $count === $total ? '' : "$count of " ?><?= $total === 1 ? '1 project' : "$total projects" ?></p>
    </header>
    <section id="results" aria-label="Projects" <?= $count === 0 ? 'hidden' : '' ?>>
        <?php foreach ($projects as $i => $project): ?>
        <article data-status="<?= e($project['status']) ?>" <?= $visible[$i] ? '' : 'hidden' ?>>
            <div>
                <h2><?= e($project['title']) ?></h2>
                <span class="status"><?= e($filters[$project['status']] ?? 'In progress') ?></span>
                <?php if ($project['featured']): ?><span class="featured"><span aria-hidden="true">★</span> Featured</span><?php endif ?>
                <?php if ($project['year']): ?><span class="year"><?= e((string)$project['year']) ?></span><?php endif ?>
            </div>
            <div class="description">
                <p><?= e($project['description']) ?></p>
                <ul class="stack">
                    <?php foreach ($project['techStack'] as $tech): ?>
                    <li><?= e($tech) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
            <div class="project-actions">
                <?php if ($settings['projectDetails']): ?>
                <button class="details" type="button" hidden data-dialog="project-<?= $i ?>"
                    aria-label="Details for <?= e($project['title']) ?>">Details <span aria-hidden="true">↗</span></button>
                <?php elseif (publicLink($project['liveUrl'])): ?>
                <a class="details" href="<?= e($project['liveUrl']) ?>" target="_blank" rel="noopener noreferrer">Demo ↗</a>
                <?php endif ?>
                <?php if (publicLink($project['githubUrl'])): ?>
                <a class="btn" href="<?= e($project['githubUrl']) ?>" target="_blank" rel="noopener noreferrer" aria-label="View <?= e($project['title']) ?> source on GitHub">
                    <?= $art['github'] ?>
                </a>
                <?php endif ?>
            </div>
            <?php if ($settings['projectDetails']): ?>
            <details class="inline-info"><summary>Details</summary>
                <?php require __DIR__ . '/../includes/project-info.php'; ?>
            </details>
            <?php endif ?>
        </article>
        <?php endforeach ?>
    </section>
    <section id="empty" <?= $count ? 'hidden' : '' ?>>
        <?php if ($projects): ?>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="10" cy="10" r="8"/><path d="M16 16l6 6M7 7l6 6M13 7l-6 6"/>
        </svg>
        <h2>No matches</h2>
        <p>Try another search or change the status.</p>
        <form action="<?= $base ?>/projects"><button>Reset filters</button></form>
        <?php else: ?>
        <h2>No projects yet</h2>
        <p>No projects available yet.</p>
        <?php endif ?>
    </section>
</main>
<?php if ($settings['projectDetails']): ?>
<?php foreach ($projects as $i => $project): ?>
<dialog class="panel project-panel" id="project-<?= $i ?>" aria-labelledby="project-name-<?= $i ?>">
    <header>
        <h2 id="project-name-<?= $i ?>"><?= e($project['title']) ?></h2>
        <form method="dialog"><button class="close-button" aria-label="Close"><?= $art['close'] ?></button></form>
    </header>
</dialog>
<?php endforeach ?>
<?php endif ?>
