<?php

$requestedForm = $_GET['form'] ?? ($_POST['auth_form'] ?? '');
if (is_logged_in() && !in_array($requestedForm, ['register', 'create-owner'], true)) {
    redirect(dashboard_url_for(current_role()));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = isset($_POST['auth_form']) && is_string($_POST['auth_form']) ? $_POST['auth_form'] : 'owner';
    $handlers = [
        'owner' => 'login-handler.php',
        'staff' => 'staff-login-handler.php',
        'admin' => 'admin-login-handler.php',
        'register' => 'register-handler.php',
        'create-owner' => 'create-owner-handler.php',
    ];
    require HANDLERS_PATH . '/' . ($handlers[$form] ?? $handlers['owner']);
    exit;
}

$activeForm = $_GET['form'] ?? '';
$errors = $_SESSION['form_errors'] ?? [];
$old = $_SESSION['form_old'] ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);
$flash = flash_render();
$pageTitle = 'Login — ' . SITE_NAME;
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="auth-body">
<main class="auth">
    <section class="auth__card" aria-labelledby="owner-title">
        <a href="<?= BASE_URL ?>/index.php" class="auth__brand" aria-label="PetCare home">
            <span class="auth__brand-mark" aria-hidden="true">P</span>
            <span><?= htmlspecialchars(SITE_NAME) ?></span>
        </a>
        <h1 id="owner-title">Owner login</h1>
        <p class="auth__sub">Welcome back. Sign in to manage your pets.</p>
        <?php if ($activeForm === '' || $activeForm === 'owner'): ?><?= $flash ?><?php endif; ?>
        <?php if ($activeForm === 'owner' && $errors): ?><div class="flash flash--error" role="alert">Please fix the errors below.</div><?php endif; ?>
        <form class="form" method="post" action="<?= BASE_URL ?>/login.php" novalidate>
            <input type="hidden" name="auth_form" value="owner">
            <?= csrf_field() ?>
            <div class="form__group"><label for="owner-email">Email address</label><input type="email" id="owner-email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" placeholder="you@example.com" autocomplete="email" required><?php if (!empty($errors['email']) && $activeForm === 'owner'): ?><small class="form__error"><?= htmlspecialchars($errors['email']) ?></small><?php endif; ?></div>
            <div class="form__group"><label for="owner-password">Password</label><div class="password-wrap"><input type="password" id="owner-password" name="password" placeholder="Your password" autocomplete="current-password" required><button type="button" class="password-toggle" aria-label="Show password">SHOW</button></div><?php if (!empty($errors['password']) && $activeForm === 'owner'): ?><small class="form__error"><?= htmlspecialchars($errors['password']) ?></small><?php endif; ?></div>
            <button type="submit" class="btn btn--primary btn--block">Sign in</button>
        </form>
        <div class="auth__options" aria-label="Other account options">
            <button type="button" class="btn btn--ghost" data-modal-open="register-dialog">Create an account</button>
            <button type="button" class="btn btn--ghost" data-modal-open="owner-create-dialog">Create owner</button>
            <button type="button" class="btn btn--ghost" data-modal-open="staff-dialog">Log in as staff</button>
            <button type="button" class="btn btn--ghost" data-modal-open="admin-dialog">Log in as admin</button>
        </div>
    </section>

    <?php foreach (['staff' => ['Staff login', 'For vets and groomers only.', 'staff-dialog', 'staff@petcare.rw'], 'admin' => ['Admin login', 'Restricted area — system administrators only.', 'admin-dialog', 'admin@petcare.rw']] as $formKey => [$title, $subtitle, $dialogId, $placeholder]): ?>
    <dialog class="auth-dialog auth__card auth__card--<?= $formKey ?>" id="<?= $dialogId ?>" aria-labelledby="<?= $formKey ?>-title">
        <button class="auth-dialog__close" type="button" data-modal-close aria-label="Close">&times;</button>
        <h2 id="<?= $formKey ?>-title"><?= $title ?></h2><p class="auth__sub"><?= $subtitle ?></p>
        <?php if ($activeForm === $formKey): ?><?= $flash ?><?php endif; ?>
        <?php if ($activeForm === $formKey && $errors): ?><div class="flash flash--error" role="alert">Please check your details and try again.</div><?php endif; ?>
        <form class="form" method="post" action="<?= BASE_URL ?>/login.php" novalidate>
            <input type="hidden" name="auth_form" value="<?= $formKey ?>">
            <?= csrf_field() ?>
            <div class="form__group"><label for="<?= $formKey ?>-email">Email address</label><input type="email" id="<?= $formKey ?>-email" name="email" placeholder="<?= $placeholder ?>" autocomplete="email" required></div>
            <div class="form__group"><label for="<?= $formKey ?>-password">Password</label><div class="password-wrap"><input type="password" id="<?= $formKey ?>-password" name="password" placeholder="Your password" autocomplete="current-password" required><button type="button" class="password-toggle" aria-label="Show password">SHOW</button></div></div>
            <button type="submit" class="btn btn--primary btn--block">Sign in as <?= $formKey ?></button>
        </form>
    </dialog>
    <?php endforeach; ?>

    <dialog class="auth-dialog auth__card" id="register-dialog" aria-labelledby="register-title">
        <button class="auth-dialog__close" type="button" data-modal-close aria-label="Close">&times;</button>
        <h2 id="register-title">Create an account</h2><p class="auth__sub">Create a staff or admin login account.</p>
    <?php if ($activeForm === 'register'): ?><?= $flash ?><?php endif; ?>
        <?php if ($activeForm === 'register' && $errors): ?><div class="flash flash--error" role="alert">Please fix the errors below.</div><?php endif; ?>
        <form class="form" method="post" action="<?= BASE_URL ?>/login.php">
            <input type="hidden" name="auth_form" value="register">
            <?= csrf_field() ?>
            <div class="form__group"><label for="register-username">Username</label><input type="text" id="register-username" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>" minlength="3" maxlength="50" autocomplete="username" required><?php if (!empty($errors['username']) && $activeForm === 'register'): ?><small class="form__error"><?= htmlspecialchars($errors['username']) ?></small><?php endif; ?></div>
            <div class="form__group"><label for="register-email">Email address</label><input type="email" id="register-email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" minlength="3" maxlength="100" autocomplete="email" required><?php if (!empty($errors['email']) && $activeForm === 'register'): ?><small class="form__error"><?= htmlspecialchars($errors['email']) ?></small><?php endif; ?></div>
            <div class="form__group"><label for="register-password-hash">Password</label><div class="password-wrap"><input type="password" id="register-password-hash" name="password_hash" minlength="8" autocomplete="new-password" required><button type="button" class="password-toggle" aria-label="Show password">SHOW</button></div><?php if (!empty($errors['password_hash']) && $activeForm === 'register'): ?><small class="form__error"><?= htmlspecialchars($errors['password_hash']) ?></small><?php endif; ?></div>
            <div class="form__group"><label for="register-role">Role</label><select id="register-role" name="role" required><option value="">Select a role</option><option value="staff" <?= ($old['role'] ?? '') === 'staff' ? 'selected' : '' ?>>Staff</option><option value="admin" <?= ($old['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option></select><?php if (!empty($errors['role']) && $activeForm === 'register'): ?><small class="form__error"><?= htmlspecialchars($errors['role']) ?></small><?php endif; ?></div>
            <button type="submit" class="btn btn--primary btn--block">Create account</button>
        </form>
    </dialog>
    <dialog class="auth-dialog auth__card" id="owner-create-dialog" aria-labelledby="owner-create-title">
        <button class="auth-dialog__close" type="button" data-modal-close aria-label="Close">&times;</button>
        <h2 id="owner-create-title">Create owner</h2>
        <p class="auth__sub">Create an owner profile and login account.</p>
        <p class="text-muted">A one-time temporary password will be shown after the account is created.</p>
        <?php if ($activeForm === 'create-owner'): ?><?= $flash ?><?php endif; ?>
        <?php if ($activeForm === 'create-owner' && $errors): ?><div class="flash flash--error" role="alert">Please fix the errors below.</div><?php endif; ?>
        <form class="form" method="post" action="<?= BASE_URL ?>/login.php">
            <input type="hidden" name="auth_form" value="create-owner">
            <?= csrf_field() ?>
            <div class="form__group"><label for="create-owner-full-name">Full name</label><input type="text" id="create-owner-full-name" name="full_name" value="<?= htmlspecialchars($old['full_name'] ?? '') ?>" minlength="3" maxlength="100" autocomplete="name" required><?php if (!empty($errors['full_name']) && $activeForm === 'create-owner'): ?><small class="form__error"><?= htmlspecialchars($errors['full_name']) ?></small><?php endif; ?></div>
            <div class="form__group"><label for="create-owner-phone">Phone</label><input type="tel" id="create-owner-phone" name="phone" value="<?= htmlspecialchars($old['phone'] ?? '') ?>" minlength="3" maxlength="20" autocomplete="tel" required><?php if (!empty($errors['phone']) && $activeForm === 'create-owner'): ?><small class="form__error"><?= htmlspecialchars($errors['phone']) ?></small><?php endif; ?></div>
            <div class="form__group"><label for="create-owner-email">Email address</label><input type="email" id="create-owner-email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" minlength="3" maxlength="100" autocomplete="email" required><?php if (!empty($errors['email']) && $activeForm === 'create-owner'): ?><small class="form__error"><?= htmlspecialchars($errors['email']) ?></small><?php endif; ?></div>
            <button type="submit" class="btn btn--primary btn--block">Create owner</button>
        </form>
    </dialog>
</main>
<script src="<?= BASE_URL ?>/assets/js/modal.js" defer></script>
</body>
</html>
