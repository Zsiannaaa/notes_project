<?php

/**
 * Generate a CSRF token and store it in the session.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Output a hidden CSRF input field for forms.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

/**
 * Validate the CSRF token from a POST request.
 */
function csrf_verify(string $token): bool
{
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Redirect with a flash message.
 */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Get old form input value from the session.
 */
function old(string $key, string $default = ''): string
{
    return $_SESSION['old'][$key] ?? $default;
}

/**
 * Get a flash error message and clear it.
 */
function flash_error(): ?string
{
    $msg = $_SESSION['flash_error'] ?? null;
    unset($_SESSION['flash_error']);
    return $msg;
}

/**
 * Get a flash success message and clear it.
 */
function flash_success(): ?string
{
    $msg = $_SESSION['flash_success'] ?? null;
    unset($_SESSION['flash_success']);
    return $msg;
}

/**
 * Set a flash success message.
 */
function set_flash_success(string $msg): void
{
    $_SESSION['flash_success'] = $msg;
}

/**
 * Set a flash error message.
 */
function set_flash_error(string $msg): void
{
    $_SESSION['flash_error'] = $msg;
}

/**
 * Escape a string for safe HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Check if the current user is logged in.
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Get the current user ID.
 */
function current_user_id(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Check if the current user is an admin.
 */
function is_admin(): bool
{
    return ($_SESSION['user_role'] ?? '') === 'admin';
}

/**
 * Get the full URL for an asset path.
 */
function asset(string $path): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}
