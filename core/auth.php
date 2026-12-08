<?php
/**
 * PetCare — Authentication Helpers (V4 - Database)
 */

/**
 * Start a session with hardened cookie parameters.
 */
function init_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name(SESSION_NAME);
    $secureCookie = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && strtolower((string) $_SERVER['HTTPS']) !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Is anyone logged in?
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Get the current user array.
 */
function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    return [
        'user_id' => $_SESSION['user_id'],
        'name'    => $_SESSION['user_name']  ?? 'User',
        'email'   => $_SESSION['user_email'] ?? '',
        'role'    => $_SESSION['user_role']  ?? '',
    ];
}

/**
 * Get the current role.
 */
function current_role(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

/**
 * Attempt to authenticate against the database.
 */
function attempt_login(string $email, string $password): ?array
{
    $user = User::findActiveByEmail($email);
    
    // Verify the password hash
    if ($user && password_verify($password, $user['password_hash'])) {
        return $user;
    }
    
    return null;
}

/**
 * Persist a user in the session.
 */
function login_user(array $user): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    $_SESSION['user_id']    = $user['user_id'];
    // Check for username, name, or fallback to the email prefix
    $_SESSION['user_name']  = $user['username'] ?? $user['name'] ?? explode('@', $user['email'])[0];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role']  = $user['role'];
}

/**
 * Destroy the current session.
 */
function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

/**
 * Redirect helper.
 */
function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

/**
 * Require the visitor to be logged in.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        flash_set('error', 'Please sign in to continue.');
        redirect(BASE_URL . '/login.php');
    }

    if (!User::isActive((int) $_SESSION['user_id'])) {
        logout_user();
        init_session();
        flash_set('error', 'Your account is deactivated. Contact an administrator for access.');
        redirect(BASE_URL . '/login.php');
    }
}

/**
 * Require a specific role.
 */
function require_role(string $role): void
{
    if (!is_logged_in()) {
        flash_set('error', 'Please sign in to continue.');
        redirect(login_url_for($role));
    }

    require_login();

    if (current_role() !== $role) {
        flash_set('error', 'You do not have permission to access that page.');
        redirect(login_url_for($role));
    }
}

/**
 * Login URL for a role.
 */
function login_url_for(string $role): string
{
    return match ($role) {
        'staff' => BASE_URL . '/login.php?form=staff',
        'admin' => BASE_URL . '/login.php?form=admin',
        default => BASE_URL . '/login.php',
    };
}

/**
 * Dashboard URL for a role.
 */
function dashboard_url_for(string $role): string
{
    return BASE_URL . '/dashboard.php';
}
