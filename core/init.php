<?php
// 1. Config first (constants must exist before helpers use them)
require_once dirname(__DIR__) . '/config/config.php';

if (!is_dir(LOG_PATH)) {
    @mkdir(LOG_PATH, 0700, true);
}

// Centralize PHP errors in a private application log and keep production details
// out of HTTP responses. DEBUG_MODE is intended only for local development.
ini_set('log_errors', '1');
ini_set('error_log', LOG_FILE);
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
}
function log_exception(string $context, Throwable $error): void
{
    error_log(sprintf('%s: %s in %s:%d', $context, $error->getMessage(), $error->getFile(), $error->getLine()));
}
set_exception_handler(static function (Throwable $error): void {
    log_exception('Uncaught ' . get_class($error), $error);
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
    }
    echo DEBUG_MODE
        ? '<h1>Application error</h1><pre>' . htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') . '</pre>'
        : '<h1>Something went wrong</h1><p>Please try again later.</p>';
});

// 2. Database connection
require_once CORE_PATH . '/Database.php';
require_once CORE_PATH . '/ActivityLog.php';

// 3. Load Models
require_once MODEL_PATH . '/Owner.php';
require_once MODEL_PATH . '/Pet.php';
require_once MODEL_PATH . '/Appointment.php';
require_once MODEL_PATH . '/User.php';
require_once CORE_PATH . '/Controller.php';

// 4. Helpers
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/csrf.php';       // ← NEW: Loads CSRF protection
require_once __DIR__ . '/auth.php';

// 5. Start session
init_session();
