# Tazhib-art-gallery
A multilingual Persian illumination art gallery built with PHP and MySQL

# About the Project
TAZHIB is a dynamic web application designed to present Persian illumination artworks across different historical periods.
The project provides a multilingual experience in Persian, English, and German. It includes a public art gallery, user authentication, a favorites system, and an administrative dashboard for managing artworks and historical periods.
The application is developed using PHP and MySQL, with a focus on database-driven content management, security practices, and responsive user interfaces.

## Features

### Public Website
- Multilingual interface (Persian, English, and German).
- Dynamic artwork gallery with 20 sample artworks.
- Historical periods, including Seljuk, Timurid, Safavid, Qajar, and Contemporary.
- Artwork detail pages with multiple images.
- Search, filtering, and pagination.
- Artwork descriptions and historical information.
- Image source and licensing information.

### User Management
- User registration and login.
- Secure password hashing.
- User logout and session management.
- Personal favorites list.
- Add and remove artworks from favorites.

### Admin Dashboard
- Secure administrator authentication.
- Artwork management (Create, Read, Update, Delete).
- Historical period management.
- Multilingual artwork descriptions.
- Rich-text description editor with:
  - Bold and italic formatting.
  - Underlined text.
  - Font selection.
  - Font size adjustment.
  - Text color selection.
- Password visibility controls.
- Administrator password management.
- Image upload and management.
- Visitor statistics and analytics.
- Contact message management.

### Security
- PDO prepared statements.
- CSRF protection for administrative actions.
- Password hashing and verification.
- Session security improvements.
- Basic login attempt throttling.
- Input validation and output escaping.
- Basic image upload validation.
- Protection against script execution in the uploads directory.

## Technologies Used
- PHP 8+
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- PDO
- Apache / XAMPP

## Database
The application uses MySQL for storing:
- Artwork information and translations.
- Historical periods and translations.
- User accounts.
- Administrator accounts.
- User favorites.
- Contact messages.
- Visitor analytics.

Database documentation and entity relationships are available in `ERD.md`.

## Installation

### Requirements
- PHP 8.0 or higher.
- MySQL 8 or compatible MariaDB.
- Apache web server.
- XAMPP (recommended for local development).

### Setup
1. Clone or download this repository.
2. Move the project folder into the XAMPP `htdocs` directory.
3. Start Apache and MySQL.
4. Create a database named `tazhib_db` using phpMyAdmin.
5. Import `database.sql`.
6. Configure the database connection in `config.php`.
7. Apply the required database migrations in the documented order. Do not execute migrations that have already been applied.
8. Open the application in your browser:

   `http://localhost/tazhib_dynamic/`

### Admin Dashboard
Access the administrator panel at:
`http://localhost/tazhib_dynamic/admin/login.php`

## Project Structure
- `admin/` – Administrative dashboard and management pages.
- `assets/` – JavaScript enhancements and frontend assets.
- `image/` – Website images and visual assets.
- `uploads/` – Uploaded artwork images.
- `tests/` – Basic database smoke tests.
- `database.sql` – Initial database schema and seed data.
- `database_migration_*.sql` – Database migrations.
- `functions.php` – Shared application functions.
- `lang.php` – Multilingual content and language handling.
- `config.php` – Database connection configuration.
- `ARCHITECTURE.md` – Architecture and security documentation.
- `ERD.md` – Entity Relationship Diagram documentation.
- `IMAGE_SOURCES.md` – Image sources and licensing notes.
- `TEST_PLAN_FA.md` – Testing documentation.

## Testing
A basic database smoke test is included.
Run it from the project root:
```bash
php tests/smoke_test.php
```

This test checks database connectivity and the existence of required tables. Full browser-based functional testing is still required.

## Documentation
- `ARCHITECTURE.md` – Application architecture and security.
- `ERD.md` – Database relationships.
- `IMAGE_SOURCES.md` – Artwork sources and licensing.
- `TEST_PLAN_FA.md` – Testing plan.
