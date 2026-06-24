# Engineer Portfolio + Admin Panel

A PHP/MySQL engineering portfolio with a secure admin dashboard for managing
projects and contact messages.

## Requirements

- PHP 8.0+ with PDO MySQL extension
- MySQL / MariaDB
- Apache (XAMPP, WAMP, Laragon) or any standard PHP hosting

## Setup

1. **Create the database**
   Import `database.sql` into phpMyAdmin (or via CLI):
   ```
   mysql -u root -p < database.sql
   ```

2. **Configure the connection**
   Open `includes/db.php` and update `$DB_USER` / `$DB_PASS` if needed
   (defaults match a typical local XAMPP setup: user `root`, empty password).

3. **Create your admin account**
   Visit `setup_admin.php` in your browser, fill in a username and a
   password (8+ characters), and submit.
   **Delete `setup_admin.php` immediately afterward** — it should never
   stay on a live server.

4. **Log in**
   Go to `admin/login.php` and sign in with the account you just created.

5. **Add your first project**
   From the dashboard, go to Projects → Add Project.

## Folder Structure

```
engineer-portfolio/
├── index.php              Public homepage (dynamic projects + contact form)
├── setup_admin.php        One-time admin account creator (delete after use)
├── database.sql           Database schema
├── admin/
│   ├── login.php
│   ├── logout.php
│   ├── dashboard.php
│   ├── projects.php       List / delete projects
│   ├── project_form.php   Add / edit project (shared form)
│   └── messages.php       View / mark read / delete contact messages
├── includes/
│   ├── db.php             PDO database connection
│   ├── session.php        Secure session bootstrap
│   ├── auth.php           Login guard for admin pages
│   ├── functions.php      Helpers: escaping, CSRF, flash messages, uploads
│   ├── navbar.php         Public site navbar partial
│   ├── footer.php         Public site footer partial
│   └── admin_sidebar.php  Admin panel sidebar partial
├── assets/
│   ├── css/style.css
│   └── js/script.js
└── uploads/                Project images (protected by .htaccess)
```

## Security Notes

- All database queries use PDO prepared statements (no SQL injection).
- Passwords are hashed with bcrypt via `password_hash()` / `password_verify()`.
- All forms are protected with CSRF tokens.
- All output is escaped with `htmlspecialchars()` to prevent XSS.
- Uploaded images are validated by real MIME type (not just extension) and
  the uploads folder blocks script execution via `.htaccess`.
- Sessions use `httponly` and `SameSite=Lax` cookies, and regenerate
  periodically to reduce session fixation/hijacking risk.

## Going to Production

- Set `'secure' => true` in `includes/session.php` once you're on HTTPS.
- Move DB credentials to environment variables instead of hardcoding them.
- Set proper file permissions on `uploads/` (writable by the web server only).
- Enable HTTPS (e.g. via Let's Encrypt) on your hosting provider.
"# mohamedfahd-website" 
