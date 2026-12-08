<?php
class RegisterController extends Controller {
    public function handle(): void {
/** Create a staff or admin login account. */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/login.php?form=register');
}

csrf_verify();

$username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password_hash']) && is_string($_POST['password_hash']) ? $_POST['password_hash'] : '';
$role = isset($_POST['role']) && is_string($_POST['role']) ? $_POST['role'] : '';
$errors = [];
$characterCount = static function (string $value): int {
    $count = preg_match_all('/./us', $value);
    return $count === false ? strlen($value) : $count;
};

if ($username === '') {
    $errors['username'] = 'Username is required.';
} elseif ($characterCount($username) < 3) {
    $errors['username'] = 'Username must be at least 3 characters.';
} elseif ($characterCount($username) > 50) {
    $errors['username'] = 'Username cannot exceed 50 characters.';
}
if ($email === '') {
    $errors['email'] = 'Email is required.';
} elseif ($characterCount($email) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Enter a valid email address with at least 3 characters.';
} elseif ($characterCount($email) > 100) {
    $errors['email'] = 'Email cannot exceed 100 characters.';
}
if ($password === '') {
    $errors['password_hash'] = 'Password is required.';
} elseif (strlen($password) < 8) {
    $errors['password_hash'] = 'Password must be at least 8 characters.';
}
if (!in_array($role, ['staff', 'admin'], true)) {
    $errors['role'] = 'Select either staff or admin.';
}

if ($errors) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old'] = ['username' => $username, 'email' => $email, 'role' => $role];
    redirect(BASE_URL . '/login.php?form=register');
}

$duplicate = User::findDuplicate($username, $email);
if ($duplicate) {
    $duplicateErrors = [];
    if (strcasecmp($duplicate['username'], $username) === 0) {
        $duplicateErrors['username'] = 'That username is already in use.';
    }
    if (strcasecmp($duplicate['email'], $email) === 0) {
        $duplicateErrors['email'] = 'That email is already registered.';
    }
    $_SESSION['form_errors'] = $duplicateErrors;
    $_SESSION['form_old'] = ['username' => $username, 'email' => $email, 'role' => $role];
    redirect(BASE_URL . '/login.php?form=register');
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
try {
    User::create($username, $email, $passwordHash, $role);
    ActivityLog::record($role . '.account_created', 'Created account ' . $email);
} catch (PDOException $error) {
    if ((string) $error->getCode() !== '23000') {
        log_exception('Account creation failed', $error);
        $_SESSION['form_errors'] = ['email' => 'The account could not be created. Please try again.'];
    } else {
        $_SESSION['form_errors'] = ['email' => 'The username or email is already in use.'];
    }
    $_SESSION['form_old'] = ['username' => $username, 'email' => $email, 'role' => $role];
    redirect(BASE_URL . '/login.php?form=register');
}

logout_user();
init_session();
session_regenerate_id(true);
flash_set('success', ucfirst($role) . ' account created. Sign in with your new credentials.');
redirect(BASE_URL . '/login.php?form=' . $role);

    }
}
(new RegisterController())->handle();
