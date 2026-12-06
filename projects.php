<?php
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Projects — ' . $site['name'];
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="container"><p class="eyebrow">SELECTED WORK / 2026</p><h1>Projects & <span class="gradient-text">experiments.</span></h1><p>Some of the things I've worked on, explored, and learned from.</p></div></section>
<section class="section"><div class="container"><div class="projects-grid projects-grid-full">
<?php foreach ($projects as $i => $project): ?>
<article class="project-card reveal"><div class="project-image"><img src="<?= e($project['image']) ?>" alt="<?= e($project['title']) ?> preview" loading="lazy"><span class="project-number">0<?= $i+1 ?></span></div><div class="project-content"><p class="project-type"><?= e($project['category'] !== '' ? strtoupper($project['category']) : 'PROJECT') ?> / 0<?= $i+1 ?></p><h3><?= e($project['title']) ?></h3><p><?= e($project['description']) ?></p><div class="tag-list"><?php foreach ($project['tags'] as $tag): ?><span><?= e($tag) ?></span><?php endforeach; ?></div><div class="project-links"><?php if ($project['github'] !== ''): ?><a href="<?= e($project['github']) ?>" target="_blank" rel="noopener noreferrer">GitHub <?= icon('arrow-up-right') ?></a><?php endif; ?><?php if ($project['demo'] !== ''): ?><a href="<?= e($project['demo']) ?>" target="_blank" rel="noopener noreferrer">Live demo <?= icon('arrow-up-right') ?></a><?php endif; ?><?php if ($project['github'] === '' && $project['demo'] === ''): ?><span class="muted-link">Links not provided</span><?php endif; ?></div></div></article>
<?php endforeach; ?>
</div></div></section>
<?php require __DIR__ . '/includes/footer.php'; require __DIR__ . '/includes/scripts.php'; ?>
</body></html>
