<?php
require_role('owner');
$user = current_user();
$owner = Owner::findByUserId((int) $user['user_id']);
if (!$owner) {
    flash_set('error', 'Your owner profile could not be found.');
    redirect(BASE_URL . '/dashboard.php');
}

$profileErrors = $_SESSION['profile_errors'] ?? [];
$passwordErrors = $_SESSION['password_errors'] ?? [];
$profileOld = $_SESSION['profile_old'] ?? [];
unset($_SESSION['profile_errors'], $_SESSION['password_errors'], $_SESSION['profile_old']);

$profileName = $profileOld['full_name'] ?? $owner['full_name'];
$profilePhone = $profileOld['phone'] ?? $owner['phone'];
$profileEmail = $profileOld['email'] ?? $owner['email'];
$pageTitle = 'My Profile - ' . SITE_NAME;
require INCLUDES_PATH . '/header.php';
?>
<section class="section">
    <div class="container">
        <header class="page-head">
            <div><h1>My Profile</h1><p class="text-muted">Update your contact details and account password.</p></div>
            <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn--ghost">Back to dashboard</a>
        </header>

        <div class="grid grid--2">
            <section class="panel" aria-labelledby="profile-details-title">
                <div class="panel__head"><h2 id="profile-details-title">Contact details</h2></div>
                <form class="form" method="post" action="<?= BASE_URL ?>/owner-profile-action.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_profile">
                    <div class="form__group">
                        <label for="profile-full-name">Full name</label>
                        <input id="profile-full-name" type="text" name="full_name" value="<?= htmlspecialchars((string) $profileName, ENT_QUOTES, 'UTF-8') ?>" maxlength="100" autocomplete="name" required>
                        <?php if (!empty($profileErrors['full_name'])): ?><small class="form__error"><?= htmlspecialchars($profileErrors['full_name'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                    </div>
                    <div class="form__group">
                        <label for="profile-phone">Phone</label>
                        <input id="profile-phone" type="tel" name="phone" value="<?= htmlspecialchars((string) $profilePhone, ENT_QUOTES, 'UTF-8') ?>" maxlength="20" autocomplete="tel" required>
                        <?php if (!empty($profileErrors['phone'])): ?><small class="form__error"><?= htmlspecialchars($profileErrors['phone'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                    </div>
                    <div class="form__group">
                        <label for="profile-email">Email address</label>
                        <input id="profile-email" type="email" name="email" value="<?= htmlspecialchars((string) $profileEmail, ENT_QUOTES, 'UTF-8') ?>" maxlength="100" autocomplete="email" required>
                        <?php if (!empty($profileErrors['email'])): ?><small class="form__error"><?= htmlspecialchars($profileErrors['email'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn--primary">Save profile</button>
                </form>
            </section>

            <section class="panel" aria-labelledby="change-password-title">
                <div class="panel__head"><h2 id="change-password-title">Change password</h2></div>
                <form class="form" method="post" action="<?= BASE_URL ?>/owner-profile-action.php">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="change_password">
                    <div class="form__group">
                        <label for="current-password">Current password</label>
                        <input id="current-password" type="password" name="current_password" autocomplete="current-password" required>
                        <?php if (!empty($passwordErrors['current_password'])): ?><small class="form__error"><?= htmlspecialchars($passwordErrors['current_password'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                    </div>
                    <div class="form__group">
                        <label for="new-password">New password</label>
                        <input id="new-password" type="password" name="new_password" minlength="8" maxlength="200" autocomplete="new-password" required>
                        <?php if (!empty($passwordErrors['new_password'])): ?><small class="form__error"><?= htmlspecialchars($passwordErrors['new_password'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                    </div>
                    <div class="form__group">
                        <label for="confirm-password">Confirm new password</label>
                        <input id="confirm-password" type="password" name="confirm_password" minlength="8" maxlength="200" autocomplete="new-password" required>
                        <?php if (!empty($passwordErrors['confirm_password'])): ?><small class="form__error"><?= htmlspecialchars($passwordErrors['confirm_password'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn--primary">Change password</button>
                </form>
            </section>
        </div>
    </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
