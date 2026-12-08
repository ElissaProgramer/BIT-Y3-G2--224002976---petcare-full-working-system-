<?php
class StaffLoginController extends Controller {
    public function handle(): void {
/**
 * PetCare — Staff Login Handler (Final)
 */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/login.php?form=staff');
}

csrf_verify();

$email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

if ($email === '' || $password === '') {
    flash_set('error', 'Please fill in both fields.');
    redirect(BASE_URL . '/login.php?form=staff');
}

try {
    $user = attempt_login($email, $password);
} catch (Throwable $error) {
    log_exception('Staff login failed', $error);
    flash_set('error', 'Sign in is temporarily unavailable. Please try again.');
    redirect(BASE_URL . '/login.php?form=staff');
}

if (!$user) {
    flash_set('error', 'Invalid email or password. Please check your credentials.');
    redirect(BASE_URL . '/login.php?form=staff');
}

if ($user['role'] !== 'staff') {
    flash_set('error', 'Access Denied. This account is not a staff member.');
    redirect(BASE_URL . '/login.php?form=staff');
}

// Success!
login_user($user);
ActivityLog::record('session.login', 'Signed in');
flash_set('success', 'Welcome Staff!');
redirect(BASE_URL . '/dashboard.php');

    }
}
(new StaffLoginController())->handle();
