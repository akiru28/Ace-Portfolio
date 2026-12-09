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

function admin_navigation_link(string $file, string $label, string $icon): void
{
    $icons = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>',
        'profile' => '<circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/>',
        'about' => '<path d="M12 7v14m0-14C9 4.5 6 4 3 5v14c3-1 6-.5 9 2m0-14c3-2.5 6-3 9-2v14c-3-1-6-.5-9 2"/>',
        'skills' => '<path d="m8 8-4 4 4 4m8-8 4 4-4 4m-3-9-2 10"/>',
        'projects' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18m-12 7 3-3-3-3"/>',
        'activities' => '<path d="M12 3v3m0 12v3M3 12h3m12 0h3"/><circle cx="12" cy="12" r="6"/><path d="m10 12 1.5 1.5L14 10"/>',
        'experience' => '<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m-13 5h18m-11 0v2h4v-2"/>',
        'certificates' => '<path d="M12 3 14.8 5l3.4-.1.7 3.3 2.1 2.7-1.6 3 .6 3.4-3.1 1.4-2 2.8-3.3-.9-3.3.9-2-2.8-3.1-1.4.6-3.4-1.6-3 2.1-2.7.7-3.3L9.2 5 12 3Z"/><path d="m9 12 2 2 4-4"/>',
        'achievements' => '<path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/>',
        'inbox' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 13h5l2 3h4l2-3h5"/>',
        'guestbook' => '<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/>',
        'resume' => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6m-11 5h6m-6 4h6"/>',
        'home' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-6v-7h-4v7H4a1 1 0 0 1-1-1V10Z"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.4 1.1-1.4 2.4-1.7-.7a8 8 0 0 1-1.6.9l-.3 1.8h-2.8l-.3-1.8a8 8 0 0 1-1.6-.9l-1.7.7-1.4-2.4L7.5 15a8 8 0 0 1 0-1.9l-1.4-1.2 1.4-2.4 1.7.7a8 8 0 0 1 1.6-.9l.3-1.8h2.8l.3 1.8a8 8 0 0 1 1.6.9l1.7-.7 1.4 2.4-1.4 1.2a8 8 0 0 1-.1 1.9Z"/>',
    ];
    $active = active_page($file);
    ?>
    <a class="admin-nav-link <?= e($active) ?>" href="<?= e($file) ?>"<?= $active !== '' ? ' aria-current="page"' : '' ?>>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $icons[$icon] ?? $icons['dashboard'] ?></svg>
        <span><?= e($label) ?></span>
    </a>
    <?php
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
        <title><?= e($title) ?> | Ace Portfolio Admin</title>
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
    <body class="admin-body<?= $loggedIn ? ' admin-app' : '' ?>">
    <?php if ($loggedIn): ?>
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Admin sidebar">
            <div class="admin-sidebar-brand-row">
                <a class="admin-brand" href="dashboard.php">
                    <img src="../assets/icons/AB%20logo.png" alt="" width="44" height="44">
                    <span>ACE <small>PORTFOLIO ADMIN</small></span>
                </a>
                <button class="admin-sidebar-close" type="button" data-admin-sidebar-close aria-label="Close navigation">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m18 6-12 12M6 6l12 12"/></svg>
                </button>
            </div>
            <nav class="admin-nav" aria-label="Admin navigation">
                <p class="admin-nav-caption">WORKSPACE</p>
                <?php admin_navigation_link('dashboard.php', 'Dashboard', 'dashboard'); ?>
                <p class="admin-nav-caption">PORTFOLIO CONTENT</p>
                <?php admin_navigation_link('manage_personal_info.php', 'Profile', 'profile'); ?>
                <?php admin_navigation_link('manage_about.php', 'About', 'about'); ?>
                <?php admin_navigation_link('manage_skills.php', 'Skills', 'skills'); ?>
                <?php admin_navigation_link('manage_projects.php', 'Projects', 'projects'); ?>
                <?php admin_navigation_link('manage_activities.php', 'Activities', 'activities'); ?>
                <?php admin_navigation_link('manage_experience.php', 'Experience', 'experience'); ?>
                <?php admin_navigation_link('manage_certificates.php', 'Certificates', 'certificates'); ?>
                <?php admin_navigation_link('manage_achievements.php', 'Achievements', 'achievements'); ?>
                <p class="admin-nav-caption">COMMUNITY & SETTINGS</p>
                <?php admin_navigation_link('manage_contact_messages.php', 'Contact inbox', 'inbox'); ?>
                <?php admin_navigation_link('manage_comments.php', 'Guestbook', 'guestbook'); ?>
                <?php admin_navigation_link('manage_resume.php', 'Resume content', 'resume'); ?>
                <?php admin_navigation_link('manage_site_content.php', 'Homepage content', 'home'); ?>
            </nav>
            <div class="admin-sidebar-footer">
                <div class="admin-sidebar-account">
                    <span class="admin-account-avatar" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></svg>
                    </span>
                    <span class="admin-account-copy"><small>SIGNED IN AS</small><strong><?= e((string) ($_SESSION['admin_username'] ?? 'Admin')) ?></strong></span>
                </div>
                <?php admin_navigation_link('change_password.php', 'Change password', 'settings'); ?>
                <form action="logout.php" method="post">
                    <?= admin_csrf_field() ?>
                    <button class="admin-logout" type="submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                        <span>Log out</span>
                    </button>
                </form>
            </div>
        </aside>
        <button class="admin-sidebar-backdrop" type="button" data-admin-sidebar-close aria-label="Close navigation"></button>
        <div class="admin-workspace">
            <header class="admin-topbar">
                <button class="admin-menu-toggle" type="button" data-admin-sidebar-toggle aria-controls="admin-sidebar" aria-expanded="false" aria-label="Open navigation">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="admin-topbar-title"><span>PORTFOLIO CMS</span><strong><?= e($title) ?></strong></div>
                <div class="admin-header-tools">
                    <a class="admin-public-link" href="<?= e($portfolioUrl) ?>" target="_blank" rel="noopener noreferrer">
                        <span>View portfolio</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3h7v7m-1-6-9 9"/><path d="M19 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6"/></svg>
                    </a>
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
            <main class="admin-main">
    <?php else: ?>
    <header class="admin-topbar admin-topbar-auth">
        <a class="admin-brand" href="login.php">
            <img src="../assets/icons/AB%20logo.png" alt="" width="44" height="44">
            <span>ACE <small>PORTFOLIO ADMIN</small></span>
        </a>
        <div class="admin-header-tools">
            <a class="admin-public-link" href="<?= e($portfolioUrl) ?>">Back to portfolio ↗</a>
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
    <main class="admin-main admin-main-auth">
    <?php
    endif;
}

function admin_footer(): void
{
    $loggedIn = !empty($_SESSION['admin_user_id']);
    ?>
    </main>
    <footer class="admin-footer"><span>ACE BERALDE</span><span>Portfolio content management</span></footer>
    <?php if ($loggedIn): ?>
        </div>
    </div>
    <?php endif; ?>
    <script>
        const themeToggle = document.querySelector('[data-admin-theme-toggle]');
        const sidebar = document.querySelector('#admin-sidebar');
        const sidebarToggle = document.querySelector('[data-admin-sidebar-toggle]');
        const setSidebarOpen = (isOpen) => {
            if (!sidebar || !sidebarToggle) return;
            document.body.classList.toggle('admin-sidebar-open', isOpen);
            sidebarToggle.setAttribute('aria-expanded', String(isOpen));
            sidebarToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
            if (isOpen) {
                sidebar.querySelector('.admin-nav-link.is-current')?.focus();
            } else if (document.activeElement instanceof HTMLElement && sidebar.contains(document.activeElement)) {
                sidebarToggle.focus();
            }
        };

        sidebarToggle?.addEventListener('click', () => {
            setSidebarOpen(sidebarToggle.getAttribute('aria-expanded') !== 'true');
        });
        document.querySelectorAll('[data-admin-sidebar-close]').forEach((button) => {
            button.addEventListener('click', () => setSidebarOpen(false));
        });
        sidebar?.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setSidebarOpen(false));
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setSidebarOpen(false);
        });
        sidebar?.addEventListener('keydown', (event) => {
            if (event.key !== 'Tab' || !document.body.classList.contains('admin-sidebar-open')) return;
            const focusable = Array.from(sidebar.querySelectorAll('a[href], button:not(:disabled)'))
                .filter((element) => element.getClientRects().length > 0);
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last?.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first?.focus();
            }
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth > 900) setSidebarOpen(false);
        });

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
