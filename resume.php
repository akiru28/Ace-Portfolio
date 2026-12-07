<?php
require_once __DIR__ . '/includes/data.php';
$resumeContent = $pdo->query('SELECT * FROM resume_content WHERE id = 1')->fetch();
if ($resumeContent === false) {
    throw new RuntimeException('Resume content is missing. Import the current database schema.');
}
$resumeList = static fn (string $value): array => array_values(array_filter(
    array_map('trim', preg_split('/\R/u', $value) ?: []),
    static fn (string $item): bool => $item !== ''
));
$resumeSummary = (string) $resumeContent['summary'];
$resumeCoursework = $resumeList((string) $resumeContent['coursework']);
$resumeEducationAchievements = $resumeList((string) $resumeContent['education_achievements']);
$resumeSkills = $resumeList((string) $resumeContent['skills']);
$resumeLanguages = $resumeList((string) $resumeContent['languages']);
$resumeHobbies = $resumeList((string) $resumeContent['hobbies']);
$resumeEducation = $pdo->query(
    "SELECT period, title, organization, description
     FROM experience WHERE entry_type = 'education'
     ORDER BY sort_order ASC, id ASC"
)->fetchAll();
$resumeExperience = $pdo->query(
    "SELECT period, title, organization, description
     FROM experience WHERE entry_type = 'experience'
     ORDER BY sort_order ASC, id ASC"
)->fetchAll();
$resumeCertificates = $pdo->query(
    'SELECT title, issuer FROM certificates ORDER BY sort_order ASC, id ASC'
)->fetchAll();
$resumeAchievements = $pdo->query(
    'SELECT title, issuer, achievement_date FROM achievements
     WHERE is_published = 1 ORDER BY sort_order ASC, id ASC'
)->fetchAll();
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
            <?php if ($site['resume'] !== ''): ?><a class="button button-primary" href="<?= e($site['resume']) ?>" download>Download resume <?= icon('download') ?></a><?php endif; ?>
        </div>

        <article class="resume-sheet" aria-label="Resume preview for <?= e($site['name']) ?>">
            <header class="resume-sheet-header">
                <div class="resume-header-copy">
                    <h2><?= e($site['name']) ?></h2>
                    <p class="resume-role"><?= e(strtoupper($site['role'] !== '' ? $site['role'] : 'Information Technology Student')) ?><?= $site['course'] !== '' ? ' <span class="resume-separator">|</span> ' . e($site['course']) : '' ?></p>
                    <ul class="resume-contact">
                        <li><?= e($site['email'] !== '' ? $site['email'] : 'N/A') ?></li>
                        <li><?= e($site['phone'] !== '' ? $site['phone'] : 'N/A') ?></li>
                    </ul>
                </div>
                <img class="resume-portrait" src="<?= e($site['hero_image']) ?>" alt="Portrait of <?= e($site['name']) ?>">
            </header>

            <section class="resume-block">
                <h3>Professional Summary</h3>
                <p><?= e($resumeSummary) ?></p>
            </section>

            <?php if ($resumeEducation !== []): ?>
                <section class="resume-block">
                    <h3>Education</h3>
                    <?php foreach ($resumeEducation as $item): ?>
                        <article class="resume-entry">
                            <div class="resume-entry-heading">
                                <h4><?= e((string) $item['title']) ?></h4>
                                <span class="resume-period"><?= e((string) $item['period']) ?></span>
                            </div>
                            <?php if ((string) $item['organization'] !== ''): ?><p><?= e((string) $item['organization']) ?></p><?php endif; ?>
                            <?php if ((string) $item['description'] !== ''): ?><p><?= e((string) $item['description']) ?></p><?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                    <?php if ($resumeCoursework !== []): ?>
                        <p>Relevant coursework:</p>
                        <ul class="resume-detail-list"><?php foreach ($resumeCoursework as $course): ?><li><?= e($course) ?></li><?php endforeach; ?></ul>
                    <?php endif; ?>
                    <?php if ($resumeEducationAchievements !== []): ?>
                        <p>Education achievements:</p>
                        <ul class="resume-detail-list"><?php foreach ($resumeEducationAchievements as $achievement): ?><li><?= e($achievement) ?></li><?php endforeach; ?></ul>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <?php if ($resumeExperience !== []): ?><section class="resume-block">
                <h3>Work Experience</h3>
                <?php foreach ($resumeExperience as $item): ?>
                    <article class="resume-entry">
                        <div class="resume-entry-heading">
                            <h4><?= e($item['title']) ?></h4>
                            <span class="resume-period"><?= e($item['period']) ?></span>
                        </div>
                        <p><?= e($item['organization']) ?></p>
                        <p><?= e($item['description']) ?></p>
                    </article>
                <?php endforeach; ?>
            </section><?php endif; ?>

            <?php if ($resumeSkills !== []): ?><section class="resume-block">
                <h3>Skills</h3>
                <ul class="resume-skills">
                    <?php foreach ($resumeSkills as $skill): ?><li><?= e($skill) ?></li><?php endforeach; ?>
                </ul>
            </section><?php endif; ?>

            <?php if ($resumeLanguages !== []): ?><section class="resume-block">
                <h3>Languages</h3>
                <ul class="resume-detail-list">
                    <?php foreach ($resumeLanguages as $language): ?><li><?= e($language) ?></li><?php endforeach; ?>
                </ul>
            </section><?php endif; ?>

            <?php if ($resumeHobbies !== []): ?><section class="resume-block">
                <h3>Hobbies and Interests</h3>
                <ul class="resume-skills">
                    <?php foreach ($resumeHobbies as $hobby): ?><li><?= e($hobby) ?></li><?php endforeach; ?>
                </ul>
            </section><?php endif; ?>

            <?php if ($resumeCertificates !== [] || $resumeAchievements !== []): ?>
                <section class="resume-block">
                    <h3>Certificates &amp; achievements</h3>
                    <ul class="resume-detail-list">
                        <?php foreach ($resumeCertificates as $certificate): ?><li><?= e((string) $certificate['title']) ?><?= (string) $certificate['issuer'] !== '' ? ' — ' . e((string) $certificate['issuer']) : '' ?></li><?php endforeach; ?>
                        <?php foreach ($resumeAchievements as $achievement): ?><li><?= e((string) $achievement['title']) ?><?= (string) $achievement['issuer'] !== '' ? ' — ' . e((string) $achievement['issuer']) : '' ?><?= (string) $achievement['achievement_date'] !== '' ? ' (' . e((string) $achievement['achievement_date']) . ')' : '' ?></li><?php endforeach; ?>
                    </ul>
                </section>
            <?php endif; ?>
        </article>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; require __DIR__ . '/includes/scripts.php'; ?>
</body></html>
