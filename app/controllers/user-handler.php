<?php
class UserController extends Controller {
    public function handle(): void {
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(BASE_URL . '/admin-users.php');
}

require_role('admin');
csrf_verify();

$targetUserId = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
$active = isset($_POST['active']) && is_string($_POST['active']) ? $_POST['active'] : '';
$currentUserId = (int) current_user()['user_id'];
$redirectUrl = BASE_URL . '/admin-users.php';

if ($targetUserId < 1 || !in_array($active, ['0', '1'], true)) {
    flash_set('error', 'Invalid account action.');
    redirect($redirectUrl);
}
if ($targetUserId === $currentUserId && $active === '0') {
    flash_set('error', 'You cannot deactivate your own account.');
    redirect($redirectUrl);
}

if ($active === '0') {
    // Keep at least one enabled administrator able to manage the system.
    $changed = User::setActive($targetUserId, false);
} else {
    $changed = User::setActive($targetUserId, true);
}

if ($changed > 0) {
    ActivityLog::record('user.' . ($active === '1' ? 'activated' : 'deactivated'), 'User #' . $targetUserId);
    flash_set('success', $active === '1' ? 'Account activated. The user can sign in again.' : 'Account deactivated.');
} else {
    flash_set('error', 'The account was not changed. It may already have that status, or it is the last active admin.');
}
redirect($redirectUrl);

    }
}
(new UserController())->handle();
