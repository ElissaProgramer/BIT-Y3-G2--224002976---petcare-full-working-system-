<?php
class CreateOwnerController extends Controller {
    public function handle(): void {
/** Create an owner login account and its linked profile. */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/login.php?form=create-owner');
}

csrf_verify();

$fullName = isset($_POST['full_name']) && is_string($_POST['full_name']) ? trim($_POST['full_name']) : '';
$phone = isset($_POST['phone']) && is_string($_POST['phone']) ? trim($_POST['phone']) : '';
$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$errors = [];
$characterCount = static function (string $value): int {
    $count = preg_match_all('/./us', $value);
    return $count === false ? strlen($value) : $count;
};

foreach (['full_name' => $fullName, 'phone' => $phone, 'email' => $email] as $field => $value) {
    if ($value === '') {
        $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
    } elseif ($characterCount($value) < 3) {
        $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' must be at least 3 characters.';
    }
}
if ($characterCount($fullName) > 100) $errors['full_name'] = 'Full name cannot exceed 100 characters.';
if ($characterCount($phone) > 20) $errors['phone'] = 'Phone cannot exceed 20 characters.';
if ($email !== '' && $characterCount($email) >= 3 && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address.';
}
if ($characterCount($email) > 100) $errors['email'] = 'Email cannot exceed 100 characters.';

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = ['full_name' => $fullName, 'phone' => $phone, 'email' => $email];
    redirect(BASE_URL . '/login.php?form=create-owner');
}

$normalizedEmail = strtolower($email);
$temporaryPassword = bin2hex(random_bytes(8));
$passwordHash = password_hash($temporaryPassword, PASSWORD_DEFAULT);
try {
    Owner::createAccount($fullName, $phone, $normalizedEmail, $passwordHash);
    ActivityLog::record('owner.created', 'Created owner account ' . $normalizedEmail);
} catch (Throwable $error) {
    if ($error instanceof DomainException && $error->getMessage() === 'non-owner') {
        $_SESSION['form_errors'] = ['email' => 'This email belongs to a non-owner account.'];
        $_SESSION['form_old'] = ['full_name' => $fullName, 'phone' => $phone, 'email' => $email];
        redirect(BASE_URL . '/login.php?form=create-owner');
    }
    if ($error instanceof DomainException && $error->getMessage() === 'existing-owner') {
        $_SESSION['form_errors'] = ['email' => 'An owner profile already exists for this account.'];
        $_SESSION['form_old'] = ['full_name' => $fullName, 'phone' => $phone, 'email' => $email];
        redirect(BASE_URL . '/login.php?form=create-owner');
    }
    if ($error instanceof PDOException && (string) $error->getCode() === '23000') {
        $_SESSION['form_errors'] = ['email' => 'An account or owner profile already uses these details.'];
        $_SESSION['form_old'] = ['full_name' => $fullName, 'phone' => $phone, 'email' => $email];
        redirect(BASE_URL . '/login.php?form=create-owner');
    }
    log_exception('Owner creation failed', $error);
    $_SESSION['form_errors'] = ['email' => 'The owner could not be created. Please try again.'];
    $_SESSION['form_old'] = ['full_name' => $fullName, 'phone' => $phone, 'email' => $email];
    redirect(BASE_URL . '/login.php?form=create-owner');
}

logout_user();
init_session();
session_regenerate_id(true);
flash_set('success', 'Owner account created. Email: ' . $normalizedEmail . ' · Temporary password: ' . $temporaryPassword);
redirect(BASE_URL . '/login.php?form=owner');

    }
}
(new CreateOwnerController())->handle();
