<?php
class LoginController extends Controller {
    public function handle(): void {
/**
 * PetCare — Owner Login Handler
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/login.php?form=owner');
}

csrf_verify();

$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$errors   = [];

if ($email === '') {
    $errors['email'] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

if ($password === '') {
    $errors['password'] = 'Password is required.';
}

if (!empty($errors)) {
    $_SESSION['form_errors'] = $errors;
    $_SESSION['form_old']    = ['email' => $email];
    redirect(BASE_URL . '/login.php?form=owner');
}

try {
    $user = attempt_login($email, $password);

    if (!$user) {
        flash_set('error', 'Invalid email or password.');
        $_SESSION['form_old'] = ['email' => $email];
        redirect(BASE_URL . '/login.php?form=owner');
    }

    if ($user['role'] !== 'owner') {
        flash_set('error', 'This login is for pet owners only.');
        redirect(BASE_URL . '/login.php?form=owner');
    }

    login_user($user);
    flash_set('success', 'Welcome back!');
    redirect(BASE_URL . '/dashboard.php');

} catch (Throwable $error) {
    log_exception('Owner login failed', $error);
    flash_set('error', 'Sign in is temporarily unavailable. Please try again.');
    redirect(BASE_URL . '/login.php?form=owner');
}

    }
}
(new LoginController())->handle();
