<?php
require_once __DIR__ . '/includes/data.php';
$resumeAdditionalSkills = ['R Programming Language', 'Virtual Assistance', 'UI Design', 'Communication', 'Typing'];
$pageTitle = 'Resume — ' . $site['name'];
require __DIR__ . '/includes/header.php';
?>
<section class="section resume-page">
    <div class="container">
        <div class="resume-page-heading">
            <div>
                <p class="eyebrow">CAREER PROFILE</p>
                <h1>Resume <span class="gradient-text">preview.</span></h1>
                <p>Take a look through my experience and skills before downloading.</p>
            </div>
            <a class="button button-primary" href="<?= e($site['resume']) ?>" download>Download DOCX <?= icon('download') ?></a>
        </div>

        <article class="resume-sheet" aria-label="Resume preview for Ace Beralde">
            <header class="resume-sheet-header">
                <div class="resume-header-copy">
                    <h2><?= e($site['name']) ?></h2>
                    <p class="resume-role">INFORMATION TECHNOLOGY STUDENT <span class="resume-separator">|</span> BSIT</p>
                    <ul class="resume-contact">
                        <li><?= e($site['email'] !== '' ? $site['email'] : 'N/A') ?></li>
                        <li><?= e($site['phone'] !== '' ? $site['phone'] : 'N/A') ?></li>
                        <li><?= e($site['location']) ?></li>
                        <?php if (!empty($site['socials']['LinkedIn'])): ?><li><a href="<?= e($site['socials']['LinkedIn']) ?>">LinkedIn profile</a></li><?php endif; ?>
                        <?php if (!empty($site['socials']['GitHub'])): ?><li><a href="<?= e($site['socials']['GitHub']) ?>">GitHub profile</a></li><?php endif; ?>
                    </ul>
                </div>
                <img class="resume-portrait" src="<?= e($site['hero_image']) ?>" alt="Portrait of <?= e($site['name']) ?>">
            </header>

            <section class="resume-block">
                <h3>Professional Summary</h3>
                <p><?= e($aboutContent['intro']) ?></p>
            </section>

            <section class="resume-block">
                <h3>Education</h3>
                <h4><?= e($site['course'] !== '' ? $site['course'] : 'N/A') ?></h4>
                <p>Camarines Sur Polytechnic Colleges <span class="resume-separator">|</span> College of Computer Studies</p>
                <p class="resume-muted">Second-year student <span class="resume-separator">|</span> Expected graduation: N/A</p>
            </section>

            <section class="resume-block">
                <h3>Work Experience</h3>
                <?php if ($workExperience === []): ?>
                    <p class="resume-placeholder">N/A</p>
                <?php else: ?>
                    <?php foreach ($workExperience as $item): ?>
                        <article class="resume-project">
                            <h4><?= e($item['title']) ?></h4>
                            <p><?= e($item['organization'] !== '' ? $item['organization'] : 'N/A') ?> <span class="resume-separator">|</span> <?= e($item['period']) ?></p>
                            <p><?= e($item['description']) ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

            <section class="resume-block">
                <h3>Selected Projects</h3>
                <div class="resume-project-list">
                    <?php foreach ($projects as $project): ?>
                        <article class="resume-project">
                            <h4><?= e($project['title']) ?></h4>
                            <p><?= e($project['description']) ?></p>
                            <p class="resume-project-tags"><?= e(implode(', ', $project['tags'])) ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="resume-block">
                <h3>Technical Skills</h3>
                <div class="resume-skill-groups">
                    <?php foreach ($skillGroups as $group => $skills): ?>
                        <div class="resume-skill-group">
                            <h4><?= e($group) ?></h4>
                            <ul class="resume-skills">
                                <?php foreach ($skills as $skill): ?><li><?= e($skill['name']) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="resume-skill-group resume-additional-skills">
                    <h4>Additional Skills</h4>
                    <ul class="resume-skills">
                        <?php foreach ($resumeAdditionalSkills as $skill): ?><li><?= e($skill) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            </section>

            <section class="resume-block">
                <h3>Languages</h3>
                <p>English <span class="resume-separator">&bull;</span> Proficiency: N/A</p>
                <p>Filipino <span class="resume-separator">&bull;</span> Proficiency: N/A</p>
            </section>

            <section class="resume-block">
                <h3>Licenses &amp; Certifications</h3>
                <p class="resume-placeholder">N/A</p>
            </section>

            <section class="resume-block">
                <h3>References</h3>
                <p class="resume-placeholder">N/A</p>
            </section>
        </article>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; require __DIR__ . '/includes/scripts.php'; ?>
</body></html>
