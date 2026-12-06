# Ace Beralde — React + PHP Portfolio

This project includes a React portfolio frontend in `client/` and a PHP/MySQL portfolio site and JSON API. The React app uses Vite, Tailwind CSS, Framer Motion, and the existing PDO-backed API.

## Requirements
- PHP 8.2+
- XAMPP with Apache and MySQL/MariaDB
- Composer (for the PHP mailer dependency)
- Node.js 18+ and npm (for the React client)
- Internet connection for Google Fonts, Tailwind CDN, GSAP, and Lucide CDN

## Run with XAMPP
1. Extract this project folder.
2. Copy `Ace-Beralde-PHP-Portfolio` into your XAMPP `htdocs` directory.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Run `composer install` in the project folder.
5. Copy `.env.example` to `.env` and set your database and mail-provider values.
6. Import `database/schema.sql` in phpMyAdmin. It creates and seeds the separate `ace_portfolio_db` database.
7. Open `http://localhost/Ace-Beralde-PHP-Portfolio/` in your browser.
8. Visit `http://localhost/Ace-Beralde-PHP-Portfolio/admin/setup.php` to create the first admin account, then use `/admin/` to sign in.

### Run the React client
1. In a terminal, change to `client/`.
2. Run `npm install` once, then `npm run dev`.
3. Open `http://localhost:5173`. Vite proxies `/api` requests to the XAMPP PHP API.

The default Vite proxy assumes the project is at `/Ace-Beralde-PHP-Portfolio` under XAMPP. Set `VITE_PHP_APP_PATH` before starting Vite if the folder path differs. For a production deployment, set `VITE_API_BASE_URL` to the API URL and `VITE_ASSET_BASE_URL` to the PHP app's public asset base if they are not available at `/api` and `/`.

For cross-origin deployments, set `CORS_ALLOWED_ORIGINS` on PHP to a comma-separated allowlist of complete origins (for example, `https://portfolio.example.com`). The local development origins are allowed by default.

The existing `portfolio_db` database is not used or modified. `ace_portfolio_db` is the app's default so existing database content remains untouched.
If you already imported an earlier version of this project's schema, import the updated `database/schema.sql` again to create the guestbook and contact-message tables; the table statements use `IF NOT EXISTS`.

### Environment configuration
Copy `.env.example` to `.env` and set the values for your environment. The local XAMPP database defaults are `127.0.0.1:3306`, database `ace_portfolio_db`, username `root`, and an empty password. Keep `.env` private; it is ignored by Git and blocked from Apache requests. The loader reads `.env` on each PHP request, so no restart is needed for file changes. Restart Apache/PHP-FPM after changing process-level environment settings. If using Nginx, keep `.env` outside the public document root or configure Nginx to deny access to dotfiles.

### Email notification configuration
The contact form saves each message to `contact_messages` and sends an email notification through SMTP. Set these values in `.env` (or directly in the hosting provider's environment configuration):

- `SMTP_HOST`, `SMTP_PORT` (usually `587` for TLS or `465` for SSL)
- `SMTP_USERNAME`, `SMTP_PASSWORD`
- `SMTP_ENCRYPTION` (`tls` or `ssl`)
- `SMTP_FROM_EMAIL` (optional; defaults to `SMTP_USERNAME`)
- `SMTP_FROM_NAME` (optional; defaults to `Portfolio Contact`)
- `CONTACT_TO_EMAIL` (optional; defaults to the email in the portfolio profile)

For Gmail, use an App Password rather than your regular account password. Google displays it with spaces; keep the full value quoted in `.env`, and the mailer removes those display spaces before SMTP authentication. Quote any other values containing spaces or special characters. Keep credentials private and never commit them. If SMTP is unavailable, the form still saves the message, displays a notification warning, and clears the submitted form to prevent accidental duplicates.

## Project structure
```text
Ace-Beralde-PHP-Portfolio/
├── index.php
├── projects.php
├── contact.php
├── admin/
│   ├── setup.php
│   ├── login.php
│   ├── dashboard.php
│   └── manage_*.php
├── database/
│   └── schema.sql
├── includes/
│   ├── db.php
│   ├── data.php
│   ├── helpers.php
│   ├── header.php
│   ├── footer.php
│   └── scripts.php
├── sections/
│   ├── hero.php
│   ├── about.php
│   ├── skills.php
│   ├── projects-preview.php
│   ├── experience.php
│   ├── services.php
│   └── contact-cta.php
└── assets/
    ├── css/style.css
    ├── js/main.js
    ├── images/
    └── icons/
```

## Editing your content
- Use the protected admin pages to edit personal information, skills, projects, and experience. Changes are saved to the database and appear on the public pages; experience entries marked as work experience also appear in the resume preview.
- Skills may have an optional proficiency value for admin reference; percentages are intentionally not displayed on the public site.
- Photo and project images must already exist under `assets/images/`; the admin validates those paths and does not upload files.
- Replace the included resume file if it is not the current version you want to share.

## Contact form behavior
The React contact form posts to `api/contact.php`, which validates and saves submissions to the `contact_messages` table, then emails the configured recipient through SMTP. The guestbook uses `api/get_comments.php` and `api/post_comment.php`; avatar uploads are limited to JPEG, PNG, GIF, or WEBP images up to 2 MB.

## Notes
- No certificate or achievement dataset/API currently exists, so those portfolio tabs show an explanatory empty state rather than invented records. The tech-stack tab and project cards load from the existing skills and projects endpoints.
- Project entries without repository/demo URLs are shown without fake links.
- Tailwind is loaded from its CDN for convenient XAMPP use. For an offline or production deployment, install/build Tailwind locally and replace the CDN script with the compiled stylesheet.
- External font and animation CDNs require an internet connection. Scroll reveal falls back to IntersectionObserver if GSAP is unavailable.
