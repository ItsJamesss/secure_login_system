# Secure Login System (PHP + MySQL)

## Requirements
- PHP 8.0+ (tested design target: PHP 8.2)
- MySQL/MariaDB
- XAMPP

## Installation
1. Copy the `secure_login_system` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql`.
5. Check `config.php`. The default XAMPP MySQL settings are `root` with an empty password; change them if your setup differs.
6. Visit `http://localhost/secure_login_system/setup_admin.php` and create the first administrator account.
7. **Delete `setup_admin.php` immediately after creating the administrator.**
8. Visit `http://localhost/secure_login_system/login.php`.

## Administrator setup
The setup page works only while the users table is empty. It creates an administrator using `password_hash()`. Delete the setup file after use as an additional safeguard.

## Roles
- Public registration always creates a `resident` account.
- Only the first account created through `setup_admin.php` is an administrator.
- Protect admin pages with `require_role('admin')` and resident pages with `require_role('resident')`.

## Security notes
This starter includes PDO prepared statements, password hashing, CSRF tokens, session ID regeneration after login, HttpOnly/SameSite session cookies, role checks, output escaping, and database-backed login throttling. Use HTTPS in production, configure secure backups, keep PHP/MySQL updated, and add email verification/password reset before public deployment. Do not expose setup_admin.php after initial setup.
