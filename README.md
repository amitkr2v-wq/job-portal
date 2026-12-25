# Job Portal Website

A PHP + MySQL job portal with public job listings, student applications and a simple admin panel.

## Requirements
- PHP 8.0+ with PDO MySQL enabled
- MySQL 8+ or MariaDB
- Apache/Nginx or PHP built-in development server

## Setup
1. Start MySQL.
2. Import `schema.sql` using phpMyAdmin or:
   `mysql -u root -p < schema.sql`
3. Configure database variables in `config.php` or environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
4. Set environment variable `ADMIN_PASSWORD` to a strong unique value.
5. From this folder run:
   `php -S localhost:8000`
6. Open http://localhost:8000.

## Demo note
The simple session-based admin password is for a local learning demo. Before production, add CSRF protection, secure password hashing and user accounts, login rate limiting, input validation, email verification, file upload scanning (if uploads are added), HTTPS, privacy policy and role-based access control. The portal currently accepts a resume URL rather than uploading a file.
