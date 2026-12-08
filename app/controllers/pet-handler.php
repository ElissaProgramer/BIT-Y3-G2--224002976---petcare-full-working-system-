<?php
class PetController extends Controller {
    public function handle(): void {
/** PetCare — Pet Handler (Add / Edit / Delete) */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/owner-pets.php');
}

require_role('owner');
csrf_verify();

$readPost = static function (string $key): string {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
};
$action = $readPost('action');
if (!in_array($action, ['add', 'edit', 'delete'], true)) {
    flash_set('error', 'Invalid pet action.');
    redirect(BASE_URL . '/owner-pets.php');
}

$user = current_user();
$owner = Owner::findByUserId((int) $user['user_id']);
if (!$owner) {
    flash_set('error', 'Your owner profile could not be found.');
    redirect(BASE_URL . '/dashboard.php');
}
$ownerId = (int) $owner['owner_id'];
if ($action === 'delete') {
    $petId = filter_var($_POST['pet_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$petId || $petId < 1) {
        flash_set('error', 'Select a valid pet to delete.');
        redirect(BASE_URL . '/owner-pets.php');
    }
    try {
        $deleted = Pet::deleteOwned($petId, $ownerId);
        flash_set($deleted ? 'success' : 'error', $deleted ? 'Pet deleted successfully.' : 'Pet not found.');
    } catch (PDOException $error) {
        if ((string) $error->getCode() === '23000') {
            flash_set('error', 'This pet cannot be deleted because it has an appointment.');
        } else {
            log_exception('Pet deletion failed', $error);
            flash_set('error', 'The pet could not be deleted. Please try again.');
        }
    }
    redirect(BASE_URL . '/owner-pets.php');
}

$petId = 0;
if ($action === 'edit') {
    $petId = filter_var($_POST['pet_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
    if ($petId < 1) {
        flash_set('error', 'Select a valid pet to edit.');
        redirect(BASE_URL . '/owner-pets.php');
    }
    if (!Pet::findOwned($petId, $ownerId)) {
        http_response_code(404);
        exit('Pet not found.');
    }
}

$name = $readPost('name');
$species = $readPost('species');
$breed = $readPost('breed');
$dob = $readPost('dob');
$errors = [];
$characterCount = static function (string $value): int {
    $count = preg_match_all('/./us', $value);
    return $count === false ? strlen($value) : $count;
};

if ($name === '') {
    $errors['name'] = 'Pet name is required.';
} elseif ($characterCount($name) > 50) {
    $errors['name'] = 'Pet name cannot exceed 50 characters.';
}
if (!in_array($species, ['Dog', 'Cat', 'Bird', 'Rabbit', 'Other'], true)) {
    $errors['species'] = 'Select a valid species.';
}
if ($breed === '') {
    $errors['breed'] = 'Breed is required.';
} elseif ($characterCount($breed) > 50) {
    $errors['breed'] = 'Breed cannot exceed 50 characters.';
}
$validDobFormat = preg_match('/^\d{4}-\d{2}-\d{2}$/D', $dob) === 1;
$date = $validDobFormat ? DateTime::createFromFormat('!Y-m-d', $dob) : false;
$dateErrors = DateTime::getLastErrors();
if ($dob === '' || !$date || ($dateErrors && ($dateErrors['warning_count'] || $dateErrors['error_count'])) || $date->format('Y-m-d') !== $dob) {
    $errors['dob'] = 'Enter a valid date of birth.';
} elseif ($date > new DateTime('today')) {
    $errors['dob'] = 'Date of birth cannot be in the future.';
}

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = compact('name', 'species', 'breed', 'dob');
    redirect(BASE_URL . ($petId ? '/owner-pet-form.php?id=' . $petId : '/owner-pet-form.php'));
}

try {
    if ($action === 'edit') {
        Pet::saveOwned($ownerId, compact('name', 'species', 'breed', 'dob'), $petId);
        flash_set('success', 'Pet updated successfully.');
    } else {
        Pet::saveOwned($ownerId, compact('name', 'species', 'breed', 'dob'));
        flash_set('success', 'Pet added successfully.');
    }
} catch (Throwable $error) {
    log_exception('Pet save failed', $error);
    $_SESSION['form_errors'] = ['name' => 'The pet could not be saved. Please try again.'];
    $_SESSION['form_old'] = compact('name', 'species', 'breed', 'dob');
    redirect(BASE_URL . ($petId ? '/owner-pet-form.php?id=' . $petId : '/owner-pet-form.php'));
}

redirect(BASE_URL . '/owner-pets.php');

    }
}
(new PetController())->handle();
