<?php
$role = current_role();   // null | 'owner' | 'staff' | 'admin'
$user = current_user();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PetCare — book trusted veterinary and grooming appointments for your pets online.">
    <title><?= htmlspecialchars($pageTitle ?? SITE_NAME) ?></title>
    
    <!-- CSS LINK (Relative path) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body<?= $role ? ' data-role="' . htmlspecialchars($role) . '"' : '' ?>>

<header class="nav">
    <div class="container nav__inner">

        <!-- Brand Logo -->
        <a href="index.php" class="nav__brand" aria-label="PetCare home">
            <span class="nav__brand-mark" aria-hidden="true">P</span>
            <span><?= htmlspecialchars(SITE_NAME) ?></span>
            <?php if ($role === 'staff'): ?>
                <span class="badge badge--primary" style="margin-left:6px;font-size:.7rem;">Staff</span>
            <?php elseif ($role === 'admin'): ?>
                <span class="badge badge--danger" style="margin-left:6px;font-size:.7rem;">Admin</span>
            <?php endif; ?>
        </a>

        <button class="nav__toggle" aria-label="Toggle menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="nav__links" aria-label="Main navigation">
            <?php if (!$role): ?>
                <!-- Public nav -->
                <a href="index.php">Home</a>
                <a href="services.php">Services</a>
                <a href="calendar.php">Availability</a>
                <a href="login.php" class="btn btn--ghost">Login</a>
                <a href="login.php?form=create-owner" class="btn btn--primary">Register</a>

            <?php elseif ($role === 'owner'): ?>
                <!-- Owner nav -->
                <a href="dashboard.php">Dashboard</a>
                <a href="owner-pets.php">My Pets</a>
                <a href="book.php">Book</a>
                <a href="owner-appointments.php">Appointments</a>
                <a href="owner-profile.php">Profile</a>
                <span class="nav__user">Hi, <?= htmlspecialchars($user['name'] ?? 'there') ?></span>
                <button type="button" class="btn btn--ghost" data-logout-open>Logout</button>

            <?php elseif ($role === 'staff'): ?>
                <!-- Staff nav -->
                <a href="dashboard.php">Today</a>
                <a href="staff-appointments.php">Appointments</a>
                <a href="staff-pets.php">Pets</a>
                <span class="nav__user"><?= htmlspecialchars($user['name'] ?? 'Staff') ?></span>
                <button type="button" class="btn btn--ghost" data-logout-open>Logout</button>

            <?php elseif ($role === 'admin'): ?>
                <!-- Admin nav -->
                <a href="dashboard.php">Dashboard</a>
                <a href="admin-appointments.php">Appointments</a>
                <a href="admin-users.php">Users</a>
                <a href="admin-pets.php">Pets</a>
                <a href="admin-activity.php">Activity</a>
                <button type="button" class="btn btn--ghost" data-logout-open>Logout</button>
            <?php endif; ?>
        </nav>

    </div>
</header>

<?php
// Flash messages appear right below the nav
$flash = flash_render();
if ($flash): ?>
    <div class="container" style="padding-top: var(--s4);">
        <?= $flash /* already escaped in flash_render() */ ?>
    </div>
<?php endif; ?>

<main>
<script>window.PetCare = window.PetCare || {}; window.PetCare.apiBase = <?= json_encode(rtrim(dirname(parse_url(BASE_URL, PHP_URL_PATH)), '/') . '/api') ?>;</script>
<?php if ($role): ?>
<dialog class="logout-dialog" id="logout-dialog" aria-labelledby="logout-title" aria-describedby="logout-message">
    <div class="logout-dialog__card">
        <h2 id="logout-title">Log out?</h2>
        <p id="logout-message">Are you sure you want to end your session?</p>
        <div class="logout-dialog__actions">
            <form method="post" action="<?= BASE_URL ?>/dashboard.php">
                <input type="hidden" name="action" value="logout">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn--primary">Logout</button>
            </form>
            <button type="button" class="btn btn--ghost" data-logout-cancel>Cancel</button>
        </div>
    </div>
</dialog>
<?php endif; ?>
