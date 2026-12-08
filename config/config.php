<?php
// ---------- SITE IDENTITY ----------
define('SITE_NAME',    'PetCare');
define('SITE_TAGLINE', 'Online Pet Care System');

// ---------- SERVICES (used on home + services pages) ----------
define('SERVICES', [
    'vet' => [
        'label'       => 'Vet Visit',
        'description' => 'General checkups, vaccinations, and health consultations with licensed vets.',
        'price'       => 30,
        'duration'    => 30,
    ],
    'grooming' => [
        'label'       => 'Grooming',
        'description' => 'Bathing, brushing, nail trimming, and full coat care for all breeds.',
        'price'       => 25,
        'duration'    => 60,
    ],
]);

// ---------- URL CONSTANTS ----------
// The public base URL. No trailing slash.
// Change this:
define('BASE_URL', rtrim(getenv('PETCARE_BASE_URL') ?: 'http://localhost/PetCare%20Version%20Development/petcare-full working system/public', '/'));

// Asset URLs — derived from BASE_URL
define('ASSETS_URL', BASE_URL . '/assets');
define('CSS_URL',    ASSETS_URL . '/css');
define('JS_URL',     ASSETS_URL . '/js');
define('IMG_URL',    ASSETS_URL . '/img');

// ---------- FILESYSTEM PATHS ----------
define('ROOT_PATH',     dirname(__DIR__));
define('APP_PATH',      ROOT_PATH . '/app');
define('CONFIG_PATH',   ROOT_PATH . '/config');
define('INCLUDES_PATH', APP_PATH . '/views/layout');
define('HANDLERS_PATH', APP_PATH . '/controllers');
define('CONTROLLER_PATH', APP_PATH . '/controllers');
define('MODEL_PATH',    APP_PATH . '/models');
define('VIEW_PATH',     APP_PATH . '/views');
define('CORE_PATH',     ROOT_PATH . '/core');
define('DATABASE_PATH', ROOT_PATH . '/database');
define('API_PATH',      ROOT_PATH . '/api');
define('LOG_PATH',      ROOT_PATH . '/storage/logs');
define('LOG_FILE',      LOG_PATH . '/application.log');
define('ACTIVITY_LOG_FILE', LOG_PATH . '/activity.log');

// XAMPP defaults: host=localhost, user=root, password='', db=petcare_db.
define('DB_HOST', getenv('PETCARE_DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('PETCARE_DB_NAME') ?: 'petcare_db');
define('DB_USER', getenv('PETCARE_DB_USER') ?: 'root');
define('DB_PASS', getenv('PETCARE_DB_PASS') !== false ? getenv('PETCARE_DB_PASS') : '');
define('DB_CHARSET', getenv('PETCARE_DB_CHARSET') ?: 'utf8mb4');

// ---------- ENVIRONMENT ----------
// Set to true during development (shows errors), false in production.
define('DEBUG_MODE', false);

// ---------- SESSION CONFIG ----------
define('SESSION_NAME', 'PETCARESESSID');

// ---------- APP DEFAULTS ----------
date_default_timezone_set('Africa/Kigali');

// Error reporting and display are configured in core/init.php.
