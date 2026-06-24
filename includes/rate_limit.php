<?php
/**
 * includes/rate_limit.php
 * Simple file-based rate limiter (no external services required).
 * Tracks attempts per IP + action inside a local storage file.
 *
 * Suitable for a single-server site like this one. If traffic grows
 * significantly, swap the storage layer for Redis/Memcached without
 * changing the calling code (see rate_limit_check()'s signature).
 */

define('RATE_LIMIT_DIR', __DIR__ . '/../storage/rate_limits');

/**
 * Check whether the given action (e.g. "login", "contact_form") is allowed
 * for the current visitor's IP, and record this attempt.
 *
 * @param string $action     Unique action name, e.g. 'login'.
 * @param int    $maxAttempts Maximum attempts allowed within the window.
 * @param int    $windowSeconds Time window in seconds.
 * @return bool  true if allowed, false if rate limit exceeded.
 */
function rate_limit_check(string $action, int $maxAttempts, int $windowSeconds): bool
{
    if (!is_dir(RATE_LIMIT_DIR)) {
        mkdir(RATE_LIMIT_DIR, 0755, true);
    }

    $ip       = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $safeKey  = preg_replace('/[^a-zA-Z0-9_.]/', '_', $action . '_' . $ip);
    $file     = RATE_LIMIT_DIR . '/' . $safeKey . '.json';

    $now      = time();
    $attempts = [];

    if (is_file($file)) {
        $raw = file_get_contents($file);
        $attempts = json_decode($raw, true) ?: [];
    }

    // Drop attempts outside the current time window.
    $attempts = array_values(array_filter(
        $attempts,
        fn($timestamp) => ($now - $timestamp) < $windowSeconds
    ));

    if (count($attempts) >= $maxAttempts) {
        return false; // limit exceeded
    }

    $attempts[] = $now;
    file_put_contents($file, json_encode($attempts), LOCK_EX);

    return true;
}

/**
 * Seconds remaining until the oldest attempt expires (for user-facing messages).
 */
function rate_limit_retry_after(string $action, int $windowSeconds): int
{
    $ip      = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $safeKey = preg_replace('/[^a-zA-Z0-9_.]/', '_', $action . '_' . $ip);
    $file    = RATE_LIMIT_DIR . '/' . $safeKey . '.json';

    if (!is_file($file)) {
        return 0;
    }

    $attempts = json_decode(file_get_contents($file), true) ?: [];
    if (empty($attempts)) {
        return 0;
    }

    $oldest = min($attempts);
    $retryAfter = $windowSeconds - (time() - $oldest);

    return max(0, $retryAfter);
}
