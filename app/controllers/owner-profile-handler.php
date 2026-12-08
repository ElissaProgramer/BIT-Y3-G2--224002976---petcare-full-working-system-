<?php
class OwnerProfileController extends Controller
{
    public function handle(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            redirect(BASE_URL . '/owner-profile.php');
        }

        require_role('owner');
        csrf_verify();

        $userId = (int) current_user()['user_id'];
        $action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';

        if ($action === 'update_profile') {
            $fullName = self::postString('full_name');
            $phone = self::postString('phone');
            $email = strtolower(self::postString('email'));
            $errors = [];
            $nameLength = self::characterLength($fullName);
            $phoneLength = self::characterLength($phone);

            if ($fullName === '' || $nameLength < 3) $errors['full_name'] = 'Enter your full name (at least 3 characters).';
            elseif ($nameLength > 100) $errors['full_name'] = 'Your name cannot exceed 100 characters.';
            if ($phone === '' || $phoneLength < 3) $errors['phone'] = 'Enter a valid phone number.';
            elseif ($phoneLength > 20) $errors['phone'] = 'Your phone number cannot exceed 20 characters.';
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email address.';
            elseif (strlen($email) > 100) $errors['email'] = 'Your email address cannot exceed 100 characters.';

            if ($errors) {
                $_SESSION['profile_errors'] = $errors;
                $_SESSION['profile_old'] = ['full_name' => $fullName, 'phone' => $phone, 'email' => $email];
                redirect(BASE_URL . '/owner-profile.php');
            }

            try {
                Owner::updateProfile($userId, $fullName, $phone, $email);
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $fullName;
                flash_set('success', 'Your profile has been updated.');
            } catch (PDOException $error) {
                if ((string) $error->getCode() === '23000') {
                    $_SESSION['profile_errors'] = ['email' => 'That email address is already in use.'];
                    $_SESSION['profile_old'] = ['full_name' => $fullName, 'phone' => $phone, 'email' => $email];
                } else {
                    log_exception('Owner profile update failed', $error);
                    flash_set('error', 'Your profile could not be updated. Please try again.');
                }
            } catch (Throwable $error) {
                log_exception('Owner profile update failed', $error);
                flash_set('error', 'Your profile could not be updated. Please try again.');
            }
            redirect(BASE_URL . '/owner-profile.php');
        }

        if ($action === 'change_password') {
            $currentPassword = self::postString('current_password', false);
            $newPassword = self::postString('new_password', false);
            $confirmPassword = self::postString('confirm_password', false);
            $errors = [];

            if ($currentPassword === '') $errors['current_password'] = 'Enter your current password.';
            if (strlen($newPassword) < 8) $errors['new_password'] = 'Your new password must be at least 8 characters.';
            elseif (strlen($newPassword) > 200) $errors['new_password'] = 'Your new password is too long.';
            if ($newPassword !== $confirmPassword) $errors['confirm_password'] = 'The new passwords do not match.';

            $currentHash = null;
            try {
                if (!$errors) {
                    $currentHash = User::findPasswordHash($userId);
                    if (!$currentHash || !password_verify($currentPassword, $currentHash)) {
                        $errors['current_password'] = 'Your current password is incorrect.';
                    } elseif (password_verify($newPassword, $currentHash)) {
                        $errors['new_password'] = 'Choose a password different from your current password.';
                    }
                }

                if ($errors) {
                    $_SESSION['password_errors'] = $errors;
                    redirect(BASE_URL . '/owner-profile.php');
                }

                if (!User::updatePasswordHash($userId, password_hash($newPassword, PASSWORD_DEFAULT))) {
                    $_SESSION['password_errors'] = ['current_password' => 'Your password could not be changed. Please sign in again.'];
                    redirect(BASE_URL . '/owner-profile.php');
                }

                session_regenerate_id(true);
                flash_set('success', 'Your password has been changed.');
            } catch (Throwable $error) {
                log_exception('Owner password change failed', $error);
                flash_set('error', 'Your password could not be changed. Please try again.');
            }
            redirect(BASE_URL . '/owner-profile.php');
        }

        flash_set('error', 'Invalid profile action.');
        redirect(BASE_URL . '/owner-profile.php');
    }

    private static function postString(string $key, bool $trim = true): string
    {
        $value = isset($_POST[$key]) && is_string($_POST[$key]) ? $_POST[$key] : '';
        return $trim ? trim($value) : $value;
    }

    private static function characterLength(string $value): int
    {
        $count = preg_match_all('/./us', $value);
        return $count === false ? strlen($value) : $count;
    }
}

(new OwnerProfileController())->handle();
