<?php
/**
 * includes/env.php
 * Minimal .env loader — no Composer dependency required.
 * Reads KEY=VALUE pairs from the project's .env file into getenv()/$_ENV,
 * so secrets never need to be hardcoded in source files.
 */

function load_env(string $path): void
{
    static $loaded = false;
    if ($loaded || !is_file($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        // Skip comments.
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = array_map('trim', explode('=', $line, 2));

        // Strip optional surrounding quotes.
        $value = trim($value, "\"'");

        if ($key !== '') {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
        }
    }

    $loaded = true;
}

load_env(__DIR__ . '/../.env');

/**
 * Convenience getter with an optional default.
 */
function env(string $key, ?string $default = null): ?string
{
    $value = getenv($key);
    return $value === false ? $default : $value;
}
