# Ace Beralde — React + PHP Portfolio

This project includes a React portfolio frontend in `client/` and a PHP/MySQL portfolio site and JSON API. The React app uses Vite, Tailwind CSS, Framer Motion, and the existing PDO-backed API.

## Requirements
- PHP 8.2+
- XAMPP with Apache and MySQL/MariaDB
- Composer (for the PHP mailer and Cloudinary upload dependencies)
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
For an existing database that already has admin management enabled, run `database/migrations/20261209_activities.sql` if the Activities table is not present. The PHP runtime adds the About section columns automatically; to prepare a database manually before deployment, run `database/migrations/20261209_about_content.sql` once. For an older database without admin management tables, run the admin-management, activities, and About migrations in chronological order.

### Environment configuration
Copy `.env.example` to `.env` and set the values for your environment. The local XAMPP database defaults are `127.0.0.1:3306`, database `ace_portfolio_db`, username `root`, and an empty password. Keep `.env` private; it is ignored by Git and blocked from Apache requests. The loader reads `.env` on each PHP request, so no restart is needed for file changes. Restart Apache/PHP-FPM after changing process-level environment settings. If using Nginx, keep `.env` outside the public document root or configure Nginx to deny access to dotfiles.

### Email notification configuration
The contact form saves each message to `contact_messages` and then sends an email notification. When `RESEND_API_KEY` is configured, notifications use Resend's HTTPS API; otherwise, the app uses SMTP. Set the applicable values in `.env` (or directly in the hosting provider's environment configuration):

- `RESEND_API_KEY` and `RESEND_FROM_EMAIL` (the sender address must be verified with Resend)
- `CONTACT_TO_EMAIL` (optional; defaults to the email in the portfolio profile)
- `SMTP_HOST`, `SMTP_PORT` (usually `587` for TLS or `465` for SSL)
- `SMTP_USERNAME`, `SMTP_PASSWORD`
- `SMTP_ENCRYPTION` (`tls` or `ssl`)
- `SMTP_FROM_EMAIL` (optional; defaults to `SMTP_USERNAME`)
- `SMTP_FROM_NAME` (optional; defaults to `Portfolio Contact`)

For Gmail, use an App Password rather than your regular account password. Google displays it with spaces; keep the full value quoted in `.env`, and the mailer removes those display spaces before SMTP authentication. Quote any other values containing spaces or special characters. Keep credentials private and never commit them. If SMTP is unavailable, the form still saves the message, displays a notification warning, and clears the submitted form to prevent accidental duplicates.

Render Free web services block outbound connections on SMTP ports `25`, `465`, and `587`. For a Free service, configure `RESEND_API_KEY` and a verified `RESEND_FROM_EMAIL` in Render to send through HTTPS. SMTP requires a Render service plan that permits outbound SMTP connections.

## Deploy on Render with TiDB Cloud

The project is configured as a Docker web service for Render. The supplied `render.yaml` uses Render's free web-service plan, which can sleep when idle and has an ephemeral filesystem. TiDB stores database content; Cloudinary stores files uploaded through admin and the guestbook so those files survive Render restarts and deploys.

1. Push the project to a GitHub repository. Do not commit `.env` or any service credentials.
2. Create a MySQL-compatible TiDB Cloud Starter or Essential instance. In TiDB's **Connect** dialog, select its public endpoint and copy the host, port, username, and password. Create `ace_portfolio_db` and import `database/schema.sql` into it. This initializes the schema and seed rows; it does not migrate your current XAMPP database content. Export the existing `ace_portfolio_db` data and migrate it to TiDB before launch. Add the Render service's outbound IP addresses to the TiDB public-endpoint IP access list.
3. In TiDB's public connection settings, use the TLS connection. The Render configuration points PDO at the Debian system CA bundle and verifies the server certificate. If your TiDB tier provides a separate CA certificate, set `DB_SSL_CA` to that certificate's path instead.
4. In Render, create a **Blueprint** from the GitHub repository (or create a Docker web service using the repository's `Dockerfile`). The service listens on Render's `PORT` and builds both the PHP app and React frontend.
5. Add the TiDB values as Render environment variables: `DB_HOST`, `DB_PORT`, `DB_NAME=ace_portfolio_db`, `DB_USER`, and `DB_PASSWORD`. Copy the TiDB username exactly, including any required account prefix.
6. Create a Cloudinary free account and add `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, and `CLOUDINARY_API_SECRET` in Render. The Blueprint sets `UPLOAD_STORAGE=cloudinary`. Cloudinary currently lists 25 monthly credits on its free plan; usage is quota-limited, so monitor it in the console. Project images, certificate PDFs, and guestbook avatars uploaded after deployment are public portfolio media and will be served from Cloudinary.
7. For contact email notifications on Render Free, set `RESEND_API_KEY` and a verified `RESEND_FROM_EMAIL` in the service's environment settings. Optionally set `CONTACT_TO_EMAIL`; otherwise, notifications go to the email in the portfolio profile. The app uses Resend when its API key is present. SMTP settings (`SMTP_HOST`, `SMTP_PORT`, `SMTP_USERNAME`, `SMTP_PASSWORD`, `SMTP_ENCRYPTION`, and optionally `SMTP_FROM_EMAIL`) are for deployments that allow outbound SMTP. Keep all credentials in Render's environment settings, not in source control.
8. After the first successful deploy, visit `/admin/setup.php` once to create the admin account, then sign in at `/admin/`.

The app's local XAMPP setup continues to store uploads under `assets/` by default. To use Cloudinary locally, set `UPLOAD_STORAGE=cloudinary` and the three Cloudinary credential variables in `.env`. TiDB Cloud Starter and Essential require TLS; local XAMPP can leave `DB_SSL_CA` empty.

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
│   ├── schema.sql
│   └── migrations/
│       └── 20260420_admin_management.sql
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
- Use the protected admin pages to edit personal information, About content, homepage content, resume sections, skills, projects, experience, certificates, and achievements. About copy, section headings, profile-card labels, the Projects highlight, and Spotify playlist are managed separately from personal/contact details.
- Changes are saved to the database and appear on the public pages; education/work experience entries are also used in the resume preview.
- Skills may have an optional proficiency value for admin reference; percentages are intentionally not displayed on the public site.
- The admin can upload profile and project images. On local XAMPP, uploaded files are stored under `assets/images/`; with `UPLOAD_STORAGE=cloudinary`, they are stored in Cloudinary.
- Activities can be added, edited, hidden, reordered, and deleted from the admin sidebar. ZIP uploads are limited to 25 MB and are stored under `assets/Activities/` locally or in Cloudinary when enabled.
- The admin inbox supports searching, pagination, read/unread status, and email replies. Guestbook posts remain hidden until approved in the admin.
- Change the admin password through the admin sidebar after signing in.
- Replace the included resume file if it is not the current version you want to share.

## Contact form behavior
The React contact form posts to `api/contact.php`, which validates and saves submissions to the `contact_messages` table, then emails the configured recipient through Resend's HTTPS API or SMTP. The guestbook uses `api/get_comments.php` and `api/post_comment.php`; new posts are held for admin approval before appearing publicly. Avatar uploads are limited to JPEG, PNG, GIF, or WEBP images up to 2 MB.

## Notes
- Certificate records and files are managed through the admin and loaded from the certificates API. Achievements, tech-stack entries, and project cards are loaded from their respective APIs.
- Project entries without repository/demo URLs are shown without fake links.
- Tailwind is loaded from its CDN for convenient XAMPP use. For an offline or production deployment, install/build Tailwind locally and replace the CDN script with the compiled stylesheet.
- External font and animation CDNs require an internet connection. Scroll reveal falls back to IntersectionObserver if GSAP is unavailable.
