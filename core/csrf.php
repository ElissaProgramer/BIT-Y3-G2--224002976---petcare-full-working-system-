<?php
/**
 * PetCare — CSRF Protection
 */

/**
 * Generate a CSRF token and store it in the session.
 */
function csrf_generate(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Output the hidden input field for forms.
 */
function csrf_field(): string
{
    $token = csrf_generate();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}

/**
 * Verify the submitted token.
 */
function csrf_verify(): void
{
    $submitted = $_POST['csrf_token'] ?? '';
    $stored    = $_SESSION['csrf_token'] ?? '';
    
    if (!is_string($submitted) || !is_string($stored) || $stored === '' || !hash_equals($stored, $submitted)) {
        http_response_code(403);
        exit("<h2>403 Forbidden</h2><p>Form security check failed. Please return to the previous page and try again.</p>");
    }
}
