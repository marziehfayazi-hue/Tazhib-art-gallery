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
Homepage:
<img width="2520" height="1334" alt="Homepage" src="https://github.com/user-attachments/assets/a3872ab7-ef94-4858-bd02-799bfdeae92f" />

Admin dashboard (contact messages):
<img width="2560" height="1339" alt="Admin_dashboard_Contact_messages" src="https://github.com/user-attachments/assets/9b5b1017-fe9c-4924-8117-f14460fd4587" />

Admin dashboard (Manage artworks)
<img width="2530" height="1342" alt="Admin_dashboard_Manage_artworks" src="https://github.com/user-attachments/assets/3bad5a6c-5508-42e3-a89b-26c733b35728" />

Admin dashboard (analysis)
<img width="2530" height="1345" alt="Admin_dashboard_Analysis" src="https://github.com/user-attachments/assets/c149dd9b-53a7-46bd-a14c-3b62bb6d2fa1" />

Gallery page:
<img width="2534" height="1340" alt="Gallery page" src="https://github.com/user-attachments/assets/c094c4a1-72f8-41bc-a318-6c632be9297e" />

Messages (German language)
<img width="2531" height="1343" alt="Message (German la)" src="https://github.com/user-attachments/assets/417556f7-3a88-44e9-be3c-24b245396fac" />

creating an account:
<img width="2541" height="1345" alt="Account (Persian la)" src="https://github.com/user-attachments/assets/46d42891-89a8-48f6-84d7-39cba7620e9f" />




Admin 

## Author
Marzieh Fayazi
