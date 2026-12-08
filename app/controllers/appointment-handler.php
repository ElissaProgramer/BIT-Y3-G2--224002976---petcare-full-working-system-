<?php
class AppointmentController extends Controller {
    public function handle(): void {
/**
 * PetCare — Appointment Handler (Book / Cancel)
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/owner-appointments.php');
}

require_role('owner');
csrf_verify();

$action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
if (!in_array($action, ['book', 'cancel'], true)) {
    flash_set('error', 'Invalid appointment action.');
    redirect(BASE_URL . '/owner-appointments.php');
}
$user   = current_user();
$owner  = $user ? Owner::findByUserId((int) $user['user_id']) : null;
if (!$owner) {
    flash_set('error', 'Your owner profile could not be found.');
    redirect(BASE_URL . '/dashboard.php');
}
$ownerId = (int) $owner['owner_id'];

// ==========================================
// CANCEL APPOINTMENT
// ==========================================
if ($action === 'cancel') {
    $apptId = filter_var($_POST['appointment_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
    if ($apptId < 1) {
        flash_set('error', 'Select a valid appointment to cancel.');
        redirect(BASE_URL . '/owner-appointments.php');
    }
    
    // We use a JOIN to verify the owner owns the pet before cancelling
    try {
        $changed = Appointment::cancelOwned($apptId, $ownerId);
    } catch (Throwable $error) {
        log_exception('Appointment cancellation failed', $error);
        flash_set('error', 'The appointment could not be cancelled. Please try again.');
        redirect(BASE_URL . '/owner-appointments.php');
    }
    
    if ($changed > 0) {
        flash_set('success', 'Appointment cancelled successfully.');
    } else {
        flash_set('error', 'Could not cancel appointment. It may already be completed, cancelled, or unavailable.');
    }
    redirect(BASE_URL . '/owner-appointments.php');
}

// ==========================================
// BOOK NEW APPOINTMENT
// ==========================================
if ($action === 'book') {
    $petId = filter_var($_POST['pet_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
    $service = isset($_POST['service_type']) && is_string($_POST['service_type']) ? trim($_POST['service_type']) : '';
    $date = isset($_POST['appointment_date']) && is_string($_POST['appointment_date']) ? trim($_POST['appointment_date']) : '';
    $notes = isset($_POST['notes']) && is_string($_POST['notes']) ? trim($_POST['notes']) : '';

    $errors = [];

    // Verify ownership of the pet being booked
    if (!Appointment::petBelongsToOwner($petId, $ownerId)) {
        $errors[] = 'Invalid pet selected.';
    }

    if (!in_array($service, array_keys(SERVICES), true)) $errors[] = 'Please choose a valid service.';
    $validDateFormat = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) === 1;
    $parsedDate = $validDateFormat ? DateTime::createFromFormat('!Y-m-d', $date) : false;
    $dateErrors = DateTime::getLastErrors();
    if (!$parsedDate || ($dateErrors && ($dateErrors['warning_count'] || $dateErrors['error_count'])) || $parsedDate->format('Y-m-d') !== $date) {
        $errors[] = 'Please enter a valid appointment date.';
    } elseif ($date < date('Y-m-d')) {
        $errors[] = 'Appointment date cannot be in the past.';
    }
    // Bookings always await staff confirmation; do not accept a status from the browser.
    if (strlen($notes) > 5000) $errors[] = 'Notes must be 5000 characters or fewer.';

    if (!empty($errors)) {
        flash_set('error', implode(' ', $errors));
        redirect(BASE_URL . '/book.php');
    }

    $appointmentNotes = $notes;
    try {
        if (!Appointment::createIfDateAvailable($petId, $service, $date, $appointmentNotes)) {
            flash_set('error', 'That date has just been booked. Please choose another date.');
            redirect(BASE_URL . '/book.php');
        }
    } catch (PDOException $exception) {
        log_exception('Appointment insert failed', $exception);
        flash_set('error', 'The appointment could not be saved. Please try again.');
        redirect(BASE_URL . '/book.php');
    }

    flash_set('success', 'Appointment booked successfully! Waiting for staff confirmation.');
    redirect(BASE_URL . '/owner-appointments.php');
}

    }
}
(new AppointmentController())->handle();
