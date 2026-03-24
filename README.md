# Event Management System

This is a PHP-based Event Management System for managing event proposals, guests, sponsors, locations, users, and related master data.

## Stack
- PHP
- MySQL / phpMyAdmin
- HTML, CSS, JavaScript
- Bootstrap

## Database
- Database name: `event`
- SQL setup file: `database.sql`

## How to run
1. Copy the project into XAMPP `htdocs`
2. Start Apache and MySQL from XAMPP
3. Import `database.sql` into phpMyAdmin
4. Open the app in the browser

## Notes
- `db.php` now defaults to `root` with blank password, which matches a common XAMPP setup
- You can override DB settings with environment variables: `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`
- The remarks feature now uses MySQL instead of MongoDB, so phpMyAdmin is enough for the full project


