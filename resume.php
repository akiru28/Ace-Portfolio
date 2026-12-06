<?php
require_once __DIR__ . '/includes/data.php';
$resumeSummary = 'A motivated 3rd-year Bachelor of Science in Information Technology student at Camarines Sur Polytechnic Colleges, College of Computer Studies. Adaptable and hardworking, with a strong sense of responsibility and a willingness to learn. Eager to gain professional experience, apply academic knowledge to practical work, and contribute reliably to a team.';
$resumeSkills = [
    'Continuous Learning',
    'Communication',
    'Teamwork & Collaboration',
    'Adaptability & Flexibility',
    'Positive attitude',
    'Basic AI Readiness',
    'Video editing',
    'Proficient in Microsoft Word',
];
$resumeCoursework = [
    'Information Assurance',
    'Cyber Security',
    'IT Security and Management',
    'Platform Security',
    'Web Application Development',
    'Web Systems and Technologies',
    'Information Management',
];
$resumeEducationAchievements = [
    'High Honors',
    'Best in CCS',
    'Best in Work Immersion',
];
$resumeExperience = [
    [
        'period' => '2024',
        'title' => 'Work Immersion',
        'organization' => 'Libon Private High School',
        'description' => 'Assist faculty members.',
    ],
    [
        'period' => '2024',
        'title' => 'Electric Wiring Assistant',
        'organization' => 'Libon Private High School',
        'description' => 'Assisted on wiring of the new faculty room.',
    ],
    [
        'period' => '2024',
        'title' => 'ID Printing Assistant',
        'organization' => 'Libon Private High School',
        'description' => 'Assisted on printing student IDs.',
    ],
];
$resumeLanguages = [
    'Filipino (Native) – C1',
    'English (Conversation) – B2',
];
$resumeHobbies = [
    'Watching anime',
    'Listening to music',
    'Online games',
    'Jogging',
    'Watching reels',
    'Learning tech and coding',
    'Playing Guitar',
];
$resumeCertificates = [
    'APNIC Academy course Cybersecurity Fundamentals',
    'Certificate of recognition for Outstanding Performance in Work Immersion',
    'LPHS Film Festival 2023 2nd Best editor',
    'LPHS Film Festival 2023 2nd Best Film',
    'Libon Private High School Service Award',
    'Libon Private High School Loyalty Award',
];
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

        <article class="resume-sheet" aria-label="Resume preview for <?= e($site['name']) ?>">
            <header class="resume-sheet-header">
                <div class="resume-header-copy">
                    <h2><?= e($site['name']) ?></h2>
                    <p class="resume-role">INFORMATION TECHNOLOGY STUDENT <span class="resume-separator">|</span> BSIT</p>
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

            <section class="resume-block">
                <h3>Education</h3>
                <article class="resume-entry">
                    <div class="resume-entry-heading">
                        <h4>Bachelor of Science in Information Technology</h4>
                        <span class="resume-period">2024 – Present</span>
                    </div>
                    <p>Camarines Sur Polytechnic Colleges <span class="resume-separator">|</span> College of Computer Studies</p>
                    <p class="resume-muted">Year level: 3rd year</p>
                    <p>Relevant coursework:</p>
                    <ul class="resume-detail-list">
                        <?php foreach ($resumeCoursework as $course): ?><li><?= e($course) ?></li><?php endforeach; ?>
                    </ul>
                </article>
                <article class="resume-entry">
                    <div class="resume-entry-heading">
                        <h4>Senior High School</h4>
                        <span class="resume-period">2022 – 2024</span>
                    </div>
                    <p>Libon Private High School</p>
                    <p>Strand/Track: Technical-Vocational-Livelihood Information and Communications Technology - Computer Systems Servicing (TVL – CSS)</p>
                    <p>Extracurricular activities and achievements:</p>
                    <ul class="resume-detail-list">
                        <?php foreach ($resumeEducationAchievements as $achievement): ?><li><?= e($achievement) ?></li><?php endforeach; ?>
                    </ul>
                </article>
                <article class="resume-entry">
                    <div class="resume-entry-heading">
                        <h4>Junior High School</h4>
                        <span class="resume-period">2018 – 2022</span>
                    </div>
                    <p>Libon Private High School</p>
                </article>
            </section>

            <section class="resume-block">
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
            </section>

            <section class="resume-block">
                <h3>Skills</h3>
                <ul class="resume-skills">
                    <?php foreach ($resumeSkills as $skill): ?><li><?= e($skill) ?></li><?php endforeach; ?>
                </ul>
            </section>

            <section class="resume-block">
                <h3>Languages</h3>
                <ul class="resume-detail-list">
                    <?php foreach ($resumeLanguages as $language): ?><li><?= e($language) ?></li><?php endforeach; ?>
                </ul>
            </section>

            <section class="resume-block">
                <h3>Hobbies and Interests</h3>
                <ul class="resume-skills">
                    <?php foreach ($resumeHobbies as $hobby): ?><li><?= e($hobby) ?></li><?php endforeach; ?>
                </ul>
            </section>

            <section class="resume-block">
                <h3>Certificates</h3>
                <ul class="resume-detail-list">
                    <?php foreach ($resumeCertificates as $certificate): ?><li><?= e($certificate) ?></li><?php endforeach; ?>
                </ul>
            </section>
        </article>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; require __DIR__ . '/includes/scripts.php'; ?>
</body></html>
