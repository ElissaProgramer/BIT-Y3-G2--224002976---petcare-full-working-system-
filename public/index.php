<?php
require dirname(__DIR__) . '/core/init.php';

$route = isset($_GET['route']) && is_string($_GET['route'])
    ? basename(str_replace('\\', '/', $_GET['route']))
    : basename(parse_url($_SERVER['REQUEST_URI'] ?? '/index.php', PHP_URL_PATH) ?: 'index.php');
$route = ($route === '' || $route === 'public') ? 'index.php' : $route;

$pages = [
    'index.php', 'services.php', 'calendar.php', 'login.php', 'dashboard.php', 'book.php',
    'owner-profile.php', 'owner-pets.php', 'owner-pet-form.php', 'owner-appointments.php',
    'staff-pets.php', 'staff-appointments.php', 'admin-pets.php', 'admin-users.php',
    'admin-appointments.php', 'admin-activity.php',
];
$actions = [
    'appointment-action.php' => 'appointment-handler.php',
    'pet-action.php' => 'pet-handler.php',
    'status-action.php' => 'status-handler.php',
    'user-action.php' => 'user-handler.php',
    'owner-profile-action.php' => 'owner-profile-handler.php',
];

if (isset($actions[$route])) {
    require CONTROLLER_PATH . '/' . $actions[$route];
    exit;
}

if (in_array($route, $pages, true)) {
    require VIEW_PATH . '/pages/' . $route;
    exit;
}

http_response_code(404);
echo 'Page not found.';
