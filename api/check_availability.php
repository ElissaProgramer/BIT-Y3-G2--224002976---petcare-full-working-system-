<?php
require_once dirname(__DIR__) . '/core/init.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
ini_set('display_errors', '0');

function availability_json(int $status, array $body): never {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') availability_json(405, ['ok' => false, 'error' => 'Method not allowed.']);
$date = $_GET['date'] ?? null;
if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) availability_json(422, ['ok' => false, 'error' => 'Provide a valid appointment date.']);
$parsed = DateTime::createFromFormat('!Y-m-d', $date);
$errors = DateTime::getLastErrors();
if (!$parsed || ($errors && ($errors['warning_count'] || $errors['error_count'])) || $parsed->format('Y-m-d') !== $date || $date < date('Y-m-d')) availability_json(422, ['ok' => false, 'error' => 'Choose a valid date that is not in the past.']);
try {
    $available = Appointment::isDateAvailable($date);
    availability_json(200, ['ok' => true, 'date' => $date, 'available' => $available, 'message' => $available ? 'This date is available.' : 'This date is fully booked. Choose another date.']);
} catch (Throwable $error) {
    log_exception('Availability check failed', $error);
    availability_json(500, ['ok' => false, 'error' => 'Availability could not be checked. Please try again.']);
}
