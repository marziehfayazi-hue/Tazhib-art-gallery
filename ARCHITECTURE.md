# TAZHIB – Architecture and security notes (v2)

## Overview
A small PHP 8+ / MySQL application using server-rendered pages. Bootstrap is used for presentation. PDO is the database access layer.

## Main layers
- **Presentation:** public PHP pages (`index.php`, `abouttazhib.php`, `gallery.php`, `artwork.php`, `contactus.php`) and admin pages under `admin/`.
- **Application/helpers:** `functions.php`, `lang.php`, and `admin/common.php` provide layout, escaping, language selection, admin authentication checks and CSRF helpers.
- **Persistence:** `config.php` creates a PDO connection; SQL schema is in `database.sql`; additive changes are in `database_migration_v2.sql`.
- **Media storage:** uploaded files are stored under `uploads/` using random names; script execution and directory listing are disabled by `.htaccess`.

## Data model
- `periods` 1-to-many `artworks`.
- `artworks` 1-to-many `artwork_translations` (one row per language).
- `contact_messages` stores public contact form submissions.
- `admin_users` stores password hashes, never plaintext passwords.
- `login_attempts` stores hashed IP identifiers and timestamps for basic login throttling.

## Request flows
1. Public gallery validates query parameters, uses parameterized SQL, returns published entries only, and paginates results.
2. Artwork detail selects one published record by integer ID and active language.
3. Admin pages call `require_admin()` before accessing management operations.
4. State-changing admin operations use POST and a session-bound CSRF token.
5. Uploads are checked for upload errors, size, MIME type and image dimensions, then assigned a cryptographically random filename.

## Security controls included
- PDO prepared statements for user-supplied values.
- HTML output escaping with `htmlspecialchars`.
- CSRF token verification on admin POST actions.
- Session strict mode, HttpOnly and SameSite cookies; Secure cookie when HTTPS is detected; session ID rotation after login.
- Password hashes via `password_hash` / `password_verify`; password-change workflow.
- Basic login attempt throttling by hashed remote IP.
- Upload extension is derived from detected MIME type, not the original filename; uploads directory blocks script execution.

## Important production hardening still required
This is an educational portfolio project, not a fully audited production service. Before public deployment: enforce HTTPS; set a strong unique database password and least-privilege DB user; move credentials outside the web root/environment variables; configure web-server rules for Apache/Nginx (the `.htaccess` rules only apply to Apache); add email-based account recovery or a documented admin reset process; add server-side image re-encoding with GD/Imagick; add automated tests, backups, monitoring and stricter rate limiting; review copyright and privacy obligations. Remove default credentials and seed content before deployment.

## Image provenance
Every historical artwork should record a trustworthy source URL and a clear rights/license note. Do not describe a generated or uncertain image as an authentic historical artifact. Confirm the image's reuse terms in the source institution or Commons file page before publishing.
