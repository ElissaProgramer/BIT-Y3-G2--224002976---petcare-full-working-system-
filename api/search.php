<?php
require_once dirname(__DIR__) . '/core/init.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
ini_set('display_errors', '0');

function search_json(int $status, array $body): never {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') search_json(405, ['ok' => false, 'error' => 'Method not allowed.']);
if (!is_logged_in() || current_role() !== 'admin' || !User::isActive((int) $_SESSION['user_id'])) {
    search_json(403, ['ok' => false, 'error' => 'Administrator access required.']);
}
$query = trim((string) ($_GET['q'] ?? ''));
$type = (string) ($_GET['type'] ?? 'users');
if (strlen($query) > 100) search_json(422, ['ok' => false, 'error' => 'Search text is too long.']);
if (!in_array($type, ['users', 'pets', 'appointments'], true)) search_json(422, ['ok' => false, 'error' => 'Invalid search type.']);
if ($query === '') search_json(200, ['ok' => true, 'results' => []]);

try {
    $like = '%' . $query . '%';
    $pdo = get_db_connection();
    if ($type === 'users') {
        $stmt = $pdo->prepare("SELECT DISTINCT u.user_id AS id FROM users u LEFT JOIN owners o ON o.user_id = u.user_id WHERE u.username LIKE ? OR u.email LIKE ? OR o.full_name LIKE ? OR o.phone LIKE ? ORDER BY u.user_id");
        $stmt->execute([$like, $like, $like, $like]);
    } elseif ($type === 'pets') {
        $stmt = $pdo->prepare("SELECT p.pet_id AS id FROM pets p JOIN owners o ON o.owner_id = p.owner_id WHERE p.name LIKE ? OR p.species LIKE ? OR p.breed LIKE ? OR o.full_name LIKE ? OR o.phone LIKE ? ORDER BY p.name");
        $stmt->execute([$like, $like, $like, $like, $like]);
    } else {
        $stmt = $pdo->prepare("SELECT a.appointment_id AS id FROM appointments a JOIN pets p ON p.pet_id = a.pet_id JOIN owners o ON o.owner_id = p.owner_id WHERE p.name LIKE ? OR o.full_name LIKE ? OR o.phone LIKE ? OR a.service_type LIKE ? OR a.status LIKE ? OR CAST(a.appointment_id AS CHAR) LIKE ? OR a.appointment_date LIKE ? ORDER BY a.appointment_date DESC");
        $stmt->execute([$like, $like, $like, $like, $like, $like, $like]);
    }
    search_json(200, ['ok' => true, 'results' => $stmt->fetchAll()]);
} catch (Throwable $error) {
    log_exception('Admin search failed', $error);
    search_json(500, ['ok' => false, 'error' => 'Search is temporarily unavailable.']);
}
