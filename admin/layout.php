<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/env.php';

function admin_portfolio_url(): string
{
    $configuredUrl = getenv('PORTFOLIO_FRONTEND_URL');
    if ($configuredUrl === false || trim($configuredUrl) === '') {
        return '../';
    }

    $configuredUrl = trim($configuredUrl);
    $scheme = strtolower((string) parse_url($configuredUrl, PHP_URL_SCHEME));
    if (filter_var($configuredUrl, FILTER_VALIDATE_URL) === false || !in_array($scheme, ['http', 'https'], true)) {
        throw new RuntimeException('PORTFOLIO_FRONTEND_URL must be a valid HTTP or HTTPS URL.');
    }

    return $configuredUrl;
}

function admin_header(string $title): void
{
    $loggedIn = !empty($_SESSION['admin_user_id']);
    $portfolioUrl = admin_portfolio_url();
    $cssVersion = is_file(__DIR__ . '/admin.css') ? (string) filemtime(__DIR__ . '/admin.css') : '1';
    ?>
    <!doctype html>
    <html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#080d18">
        <title>Admin</title>
        <link rel="icon" type="image/png" href="../assets/icons/AB%20logo.png">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Space+Grotesk:wght@400;500;600;700&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">
        <script>
            (() => {
                let savedTheme = null;
                try {
                    savedTheme = window.localStorage.getItem('ace-portfolio-theme');
                } catch (error) {
                    console.warn('Unable to read the saved portfolio theme preference', error);
                }

                const prefersDark = window.matchMedia?.('(prefers-color-scheme: dark)').matches ?? false;
                const theme = savedTheme === 'dark' || savedTheme === 'light'
                    ? savedTheme
                    : prefersDark ? 'dark' : 'light';
                document.documentElement.classList.toggle('dark', theme === 'dark');
                document.documentElement.style.colorScheme = theme;
                document.querySelector('meta[name="theme-color"]')?.setAttribute(
                    'content',
                    theme === 'dark' ? '#080a14' : '#f3f8ff'
                );
            })();
        </script>
        <link rel="stylesheet" href="admin.css?v=<?= e($cssVersion) ?>">
    </head>
    <body class="admin-body">
    <header class="admin-topbar">
        <a class="admin-brand" href="<?= $loggedIn ? 'dashboard.php' : 'login.php' ?>">
            <img src="../assets/icons/AB%20logo.png" alt="" width="44" height="44">
            <span>ACE <small>PORTFOLIO ADMIN</small></span>
        </a>
        <div class="admin-header-tools">
            <?php if ($loggedIn): ?>
                <nav class="admin-nav" aria-label="Admin navigation">
                    <a class="<?= e(active_page('dashboard.php')) ?>" href="dashboard.php">Dashboard</a>
                    <a class="<?= e(active_page('manage_personal_info.php')) ?>" href="manage_personal_info.php">Profile</a>
                    <a class="<?= e(active_page('manage_skills.php')) ?>" href="manage_skills.php">Skills</a>
                    <a class="<?= e(active_page('manage_projects.php')) ?>" href="manage_projects.php">Projects</a>
                    <a class="<?= e(active_page('manage_experience.php')) ?>" href="manage_experience.php">Experience</a>
                    <a class="<?= e(active_page('manage_certificates.php')) ?>" href="manage_certificates.php">Certificates</a>
                    <details class="admin-more-menu" <?= in_array(basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')), ['manage_achievements.php', 'manage_contact_messages.php', 'manage_comments.php', 'manage_resume.php', 'manage_site_content.php', 'change_password.php'], true) ? 'open' : '' ?>>
                        <summary class="<?= in_array(basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')), ['manage_achievements.php', 'manage_contact_messages.php', 'manage_comments.php', 'manage_resume.php', 'manage_site_content.php', 'change_password.php'], true) ? 'is-current' : '' ?>">More</summary>
                        <div class="admin-more-links">
                            <a class="<?= e(active_page('manage_achievements.php')) ?>" href="manage_achievements.php">Achievements</a>
                            <a class="<?= e(active_page('manage_contact_messages.php')) ?>" href="manage_contact_messages.php">Contact inbox</a>
                            <a class="<?= e(active_page('manage_comments.php')) ?>" href="manage_comments.php">Guestbook</a>
                            <a class="<?= e(active_page('manage_resume.php')) ?>" href="manage_resume.php">Resume content</a>
                            <a class="<?= e(active_page('manage_site_content.php')) ?>" href="manage_site_content.php">Homepage content</a>
                            <a class="<?= e(active_page('change_password.php')) ?>" href="change_password.php">Change password</a>
                        </div>
                    </details>
                    <a class="admin-public-link" href="<?= e($portfolioUrl) ?>" target="_blank" rel="noopener noreferrer">View site ↗</a>
                    <form action="logout.php" method="post">
                        <?= admin_csrf_field() ?>
                        <button class="admin-logout" type="submit">Log out</button>
                    </form>
                </nav>
            <?php else: ?>
                <a class="admin-public-link" href="<?= e($portfolioUrl) ?>">Back to portfolio ↗</a>
            <?php endif; ?>
            <button class="admin-theme-toggle" type="button" data-admin-theme-toggle aria-label="Toggle color theme" title="Toggle color theme">
                <svg class="admin-theme-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"></path>
                </svg>
                <svg class="admin-theme-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"></circle>
                    <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path>
                </svg>
            </button>
        </div>
    </header>
    <main class="admin-main<?= $loggedIn ? '' : ' admin-main-auth' ?>">
    <?php
}

function admin_footer(): void
{
    ?>
    </main>
    <footer class="admin-footer"><span>ACE BERALDE</span><span>Portfolio content management</span></footer>
    <script>
        const themeToggle = document.querySelector('[data-admin-theme-toggle]');
        const updateThemeToggle = () => {
            if (!themeToggle) return;
            const isDark = document.documentElement.classList.contains('dark');
            const label = isDark ? 'Switch to light mode' : 'Switch to dark mode';
            themeToggle.setAttribute('aria-label', label);
            themeToggle.setAttribute('title', label);
        };

        updateThemeToggle();
        themeToggle?.addEventListener('click', () => {
            const isDark = !document.documentElement.classList.contains('dark');
            const theme = isDark ? 'dark' : 'light';
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.style.colorScheme = theme;
            document.querySelector('meta[name="theme-color"]')?.setAttribute(
                'content',
                isDark ? '#080a14' : '#f3f8ff'
            );

            try {
                window.localStorage.setItem('ace-portfolio-theme', theme);
            } catch (error) {
                console.error('Unable to save the portfolio theme preference', error);
            }

            updateThemeToggle();
        });
    </script>
    </body>
    </html>
    <?php
}

function admin_flash_message(): void
{
    $flash = admin_flash_get();
    if ($flash === null) {
        return;
    }

    $class = $flash['type'] === 'success' ? 'notice-success' : 'notice-error';
    ?>
    <p class="admin-notice <?= e($class) ?>" role="status"><?= e((string) $flash['message']) ?></p>
    <?php
}
