<?php
/**
 * includes/auth.php
 * Include this at the very top of any admin page that requires login.
 * Blocks access immediately if the visitor is not authenticated.
 */

require_once __DIR__ . '/session.php';

if (empty($_SESSION['admin_id'])) {
    redirect('login.php');
}

/**
 * Regenerate the session ID periodically to reduce session fixation risk.
 */
if (empty($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}
