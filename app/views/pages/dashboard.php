<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
    csrf_verify();
    if (in_array(current_role(), ['admin', 'staff'], true)) ActivityLog::record('session.logout', 'Signed out');
    logout_user();
    init_session();
    flash_set('success', 'You have been signed out.');
    redirect(BASE_URL . '/index.php');
}

require_login();

$role = current_role();
if (!in_array($role, ['owner', 'staff', 'admin'], true)) {
    logout_user();
    flash_set('error', 'Your account role is not recognized. Please sign in again.');
    redirect(BASE_URL . '/login.php');
}

$user = current_user();
$pageTitle = ucfirst($role) . ' Dashboard — ' . SITE_NAME;

if ($role === 'owner') {
    $owner = Owner::findByUserId($user['user_id']);
    if (!$owner) {
        http_response_code(404);
        exit('Owner profile not found.');
    }
    $pets = Pet::findByOwnerId((int) $owner['owner_id']);
    $upcomingAppts = Appointment::findUpcomingByOwner((int) $owner['owner_id']);
    $completedVisits = Appointment::countByStatus((int) $owner['owner_id'], 'completed');
} elseif ($role === 'staff') {
    $todayCount = Appointment::countToday();
    $pendingCount = Appointment::countAllByStatus('pending');
    $completedCount = Appointment::countAllByStatus('completed');
    $todayAppointments = Appointment::findTodayForStaff();
} else {
    $totalPets = Pet::countAll();
    $totalPending = Appointment::countAllByStatus('pending');
    $totalCompleted = Appointment::countAllByStatus('completed');
    $totalUsers = User::countAll();
}

require INCLUDES_PATH . '/header.php';
?>

<?php if ($role === 'owner'): ?>
<section class="section" aria-labelledby="dashboard-title">
    <div class="container">
        <header class="page-head">
            <div><h1 id="dashboard-title">Hi, <?= htmlspecialchars($owner['full_name']) ?></h1><p class="text-muted">Here's what's happening with your pets.</p></div>
            <a href="<?= BASE_URL ?>/book.php" class="btn btn--primary">+ Book appointment</a>
        </header>
        <div class="grid grid--3">
            <div class="stat"><span class="stat__label">My pets</span><strong class="stat__value"><?= count($pets) ?></strong></div>
            <div class="stat"><span class="stat__label">Upcoming appointments</span><strong class="stat__value"><?= count($upcomingAppts) ?></strong></div>
            <div class="stat"><span class="stat__label">Completed appointments</span><strong class="stat__value"><?= $completedVisits ?></strong></div>
        </div>
        <section class="panel">
            <div class="panel__head"><h2>Upcoming appointments</h2></div>
            <?php if (!$upcomingAppts): ?><p class="text-muted">No upcoming appointments. Book one today!</p>
            <?php else: ?><ul class="appt-list"><?php foreach ($upcomingAppts as $appt): ?><li class="appt"><div class="appt__icon"><?= strtoupper(substr($appt['service_type'], 0, 1)) ?></div><div class="appt__body"><strong><?= htmlspecialchars($appt['pet_name']) ?> · <?= htmlspecialchars(ucfirst($appt['service_type'])) ?></strong><small><?= date('M j, Y', strtotime($appt['appointment_date'])) ?></small></div><span class="badge badge--<?= $appt['status'] === 'confirmed' ? 'success' : 'warning' ?>"><?= ucfirst($appt['status']) ?></span></li><?php endforeach; ?></ul><?php endif; ?>
        </section>
        <section class="panel">
            <div class="panel__head"><h2>My pets</h2></div>
            <?php if (!$pets): ?><p class="text-muted">You haven't added any pets yet.</p>
            <?php else: ?><div class="grid grid--2"><?php foreach ($pets as $pet): ?><article class="pet-card"><div class="pet-card__photo"><?= strtoupper(substr($pet['name'], 0, 1)) ?></div><div class="pet-card__body"><h3><?= htmlspecialchars($pet['name']) ?></h3><p class="text-muted"><?= htmlspecialchars($pet['species']) ?> · <?= htmlspecialchars($pet['breed']) ?></p></div></article><?php endforeach; ?></div><?php endif; ?>
        </section>
    </div>
</section>
<?php elseif ($role === 'staff'): ?>
<section class="section" aria-labelledby="dashboard-title">
    <div class="container">
        <header class="page-head"><div><h1 id="dashboard-title">Good morning, <?= htmlspecialchars($user['name']) ?></h1><p class="text-muted">Here's your schedule for today.</p></div></header>
        <div class="grid grid--3">
            <div class="stat"><span class="stat__label">Today's appointments</span><strong class="stat__value"><?= $todayCount ?></strong></div>
            <div class="stat"><span class="stat__label">Pending confirmation</span><strong class="stat__value"><?= $pendingCount ?></strong></div>
            <div class="stat"><span class="stat__label">Closed appointments</span><strong class="stat__value"><?= $completedCount ?></strong></div>
        </div>
        <section class="panel"><div class="panel__head"><h2>Today's appointments</h2><a href="<?= BASE_URL ?>/staff-appointments.php">Manage all appointments</a></div><div class="table-wrap"><table class="table"><thead><tr><th>Pet</th><th>Owner</th><th>Service</th><th>Status</th></tr></thead><tbody>
            <?php if (!$todayAppointments): ?><tr><td colspan="4" class="table__empty">No appointments scheduled for today.</td></tr>
            <?php else: foreach ($todayAppointments as $appt): ?><tr><td><?= htmlspecialchars($appt['pet_name']) ?></td><td><?= htmlspecialchars($appt['owner_name']) ?></td><td><?= htmlspecialchars(ucfirst($appt['service_type'])) ?></td><td><span class="badge badge--<?= $appt['status'] === 'confirmed' ? 'success' : ($appt['status'] === 'pending' ? 'warning' : 'muted') ?>"><?= htmlspecialchars(ucfirst($appt['status'])) ?></span></td></tr><?php endforeach; endif; ?>
        </tbody></table></div></section>
    </div>
</section>
<?php else: ?>
<section class="section" aria-labelledby="dashboard-title">
    <div class="container">
        <header class="page-head"><div><h1 id="dashboard-title">System Dashboard</h1><p class="text-muted">Welcome, <?= htmlspecialchars($user['name']) ?></p></div><div class="form__actions"><a href="<?= BASE_URL ?>/login.php?form=register" class="btn btn--ghost">Create staff/admin account</a><a href="<?= BASE_URL ?>/login.php?form=create-owner" class="btn btn--primary">Create owner</a></div></header>
        <div class="grid grid--4">
            <div class="stat"><span class="stat__label">Total Users</span><strong class="stat__value"><?= $totalUsers ?></strong></div>
            <div class="stat"><span class="stat__label">Pets Registered</span><strong class="stat__value"><?= $totalPets ?></strong></div>
            <div class="stat"><span class="stat__label">Pending Appointments</span><strong class="stat__value"><?= $totalPending ?></strong></div>
            <div class="stat"><span class="stat__label">Completed Visits</span><strong class="stat__value"><?= $totalCompleted ?></strong></div>
        </div>
        <section class="panel"><div class="panel__head"><h2>Recent Activity</h2><a href="<?= BASE_URL ?>/admin-activity.php">View activity log</a></div>
            <?php $recentActivity = ActivityLog::recent(5); ?>
            <?php if (!$recentActivity): ?><p class="text-muted">No admin or staff actions have been recorded yet.</p>
            <?php else: ?><ul class="appt-list"><?php foreach ($recentActivity as $entry): ?><li class="appt"><div class="appt__body"><strong><?= htmlspecialchars((string) ($entry['action'] ?? 'Action')) ?>: <?= htmlspecialchars((string) ($entry['detail'] ?? '')) ?></strong><small><?= htmlspecialchars((string) ($entry['timestamp'] ?? '')) ?> · <?= htmlspecialchars((string) ($entry['user_name'] ?? '')) ?></small></div></li><?php endforeach; ?></ul><?php endif; ?>
        </section>
    </div>
</section>
<?php endif; ?>

<script src="<?= BASE_URL ?>/assets/js/modal.js" defer></script>
<?php require INCLUDES_PATH . '/footer.php'; ?>
