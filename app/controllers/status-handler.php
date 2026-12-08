<?php
class StatusController extends Controller {
    public function handle(): void {
$role = current_role();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . ($role === 'admin' ? '/admin-appointments.php' : '/staff-appointments.php'));
}
require_login();
$role = current_role();
if (!in_array($role, ['staff', 'admin'], true)) {
    flash_set('error', 'You do not have permission to change appointment statuses.');
    redirect(BASE_URL . '/dashboard.php');
}
csrf_verify();

$appointmentId = filter_var($_POST['appointment_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
$action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
$redirectUrl = BASE_URL . ($role === 'admin' ? '/admin-appointments.php' : '/staff-appointments.php');
$transitions = [
    'confirm' => ['pending', 'confirmed'],
    'complete' => ['confirmed', 'completed'],
];
if ($role === 'staff') {
    $transitions['cancel'] = [['pending', 'confirmed'], 'cancelled'];
}

if ($appointmentId < 1 || !isset($transitions[$action])) {
    flash_set('error', 'Invalid appointment action.');
    redirect($redirectUrl);
}

[$from, $to] = $transitions[$action];
try {
    $changed = Appointment::updateStatus($appointmentId, $to, $from);
} catch (Throwable $error) {
    log_exception('Appointment status update failed', $error);
    flash_set('error', 'The appointment could not be updated. Please try again.');
    redirect($redirectUrl);
}

if ($changed > 0) {
    ActivityLog::record('appointment.' . $to, 'Appointment #' . $appointmentId . ' status changed to ' . $to);
    $messages = ['confirm' => 'Appointment confirmed.', 'complete' => 'Appointment marked as completed.', 'cancel' => 'Appointment cancelled.'];
    flash_set('success', $messages[$action]);
} else {
    flash_set('error', 'The appointment could not be updated. It may have changed already.');
}
redirect($redirectUrl);

    }
}
(new StatusController())->handle();
