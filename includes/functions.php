<?php
/**
 * includes/functions.php
 * Small reusable helpers used across the public site and admin panel.
 */

/**
 * Escape output for safe HTML display (XSS protection).
 */
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper.
 */
function redirect(string $path): never
{
    header("Location: {$path}");
    exit;
}

/**
 * Generate (or reuse) a CSRF token for the current session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate a submitted CSRF token against the session token.
 */
function csrf_verify(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash message helpers (one-time messages shown after redirect).
 */
function flash_set(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function flash_get(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Validate and securely move an uploaded project image.
 * Returns the generated filename on success, or null on failure.
 * Errors are pushed into $errors by reference.
 */
function handle_image_upload(array $file, array &$errors): ?string
{
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $allowedExt   = ['jpg', 'jpeg', 'png', 'webp'];
    $maxSizeBytes = 3 * 1024 * 1024; // 3MB

    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // no file submitted — not always an error (e.g. on edit)
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Image upload failed. Please try again.';
        return null;
    }

    if ($file['size'] > $maxSizeBytes) {
        $errors[] = 'Image is too large. Maximum size is 3MB.';
        return null;
    }

    // Verify the real MIME type (don't trust the client-provided one).
    $finfo    = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($file['tmp_name']);

    if (!in_array($mimeType, $allowedTypes, true)) {
        $errors[] = 'Invalid image type. Only JPG, PNG, and WEBP are allowed.';
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        $errors[] = 'Invalid file extension.';
        return null;
    }

    // Re-encode the image to strip any embedded malicious payloads
    // and guarantee the file is genuinely a valid image.
    $imageInfo = @getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        $errors[] = 'The uploaded file is not a valid image.';
        return null;
    }

    $newFilename = bin2hex(random_bytes(16)) . '.' . $ext;
    $destination = __DIR__ . '/../uploads/' . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $errors[] = 'Could not save the uploaded image.';
        return null;
    }

    return $newFilename;
}
