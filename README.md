# Tazhib — A Trilingual Gallery of Persian Illumination

[نسخه فارسی](README_FA.md)

A database-driven web application presenting *tazhib*, the Persian art of manuscript illumination, through a public gallery in Persian, English and German, with an administration panel for managing its content. Built with PHP and MySQL as an educational portfolio project.

## Features

**Public site**
- Trilingual interface with right-to-left support for Persian
- Gallery with search, period filtering, pagination and artwork detail pages
- Source and licence information for artworks
- User registration, login and personal favourites
- Contact form

**Administration panel**
- Create, edit and delete artworks, with multiple images and translations
- Manage historical periods
- Read contact messages and view visit statistics (no IP addresses stored with page views)

**Security measures**
- Passwords stored as hashes (`password_hash` / `password_verify`)
- PDO prepared statements for user input
- CSRF tokens on forms, session ID regeneration and login throttling
- Upload checks (type, size, dimensions), random filenames, script execution blocked in `uploads/`
- Allow-list sanitisation of rich-text descriptions

## Technology
PHP 8+, MySQL / MariaDB, PDO, HTML, CSS, JavaScript, Bootstrap 5, Apache.

## Installation (XAMPP)
1. Copy the project into `htdocs/tazhib_dynamic` and start Apache and MySQL.
2. Create your local configuration and adjust it if needed:

```bash
cp config.example.php config.php
```

3. In phpMyAdmin, import in this order: `database.sql`, then `database_migration_v2.sql`, `v3`, `v4` and `v5`.
4. From the project folder, create an administrator: `php scripts/create_admin.php`
5. Open `http://localhost/tazhib_dynamic/` (admin panel: `/admin/login.php`).

A basic database check is available: `php tests/smoke_test.php`.

## Documentation
[Architecture](ARCHITECTURE.md) · [Database ERD](ERD.md) · [Image sources](IMAGE_SOURCES.md) · [Test plan (Persian)](TEST_PLAN_FA.md)

## Limitations and possible improvements
- Not security-audited; not ready for production deployment as it stands.
- Automated testing is limited to a database smoke test.
- Gallery images from Wikimedia Commons and The Met need an internet connection; check each licence before reuse.
- Next steps: broader automated tests, image re-encoding on upload, environment-based configuration.

# screenshots
check screenshots folder.

## Author
Marzieh Fayazi
