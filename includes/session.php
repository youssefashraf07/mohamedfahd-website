<?php
/**
 * includes/session.php
 * Starts a secure session. Must be included BEFORE any HTML output.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,     // JS cannot read the cookie (XSS mitigation)
        'samesite' => 'Lax',    // basic CSRF mitigation
        // 'secure' => true,    // uncomment once the site runs on HTTPS
    ]);
    session_start();
}
