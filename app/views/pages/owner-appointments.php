<?php
require_role('owner');

$user    = current_user();
$owner   = Owner::findByUserId($user['user_id']);
if (!$owner) {
    flash_set('error', 'Your owner profile could not be found.');
    redirect(BASE_URL . '/dashboard.php');
}
$ownerId = (int) $owner['owner_id'];

// Fetch all appointments for this owner (not just upcoming)
$appointments = Appointment::findAllByOwner((int) $ownerId);

$pageTitle = 'My Appointments — ' . SITE_NAME;
require INCLUDES_PATH . '/header.php';
?>

<section class="section">
    <div class="container">
        <header class="page-head">
            <div>
                <h1>My appointments</h1>
                <p class="text-muted">View and manage your bookings.</p>
            </div>
            <a href="<?= BASE_URL ?>/book.php" class="btn btn--primary">+ Book appointment</a>
        </header>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Pet</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($appointments)): ?>
                        <tr><td colspan="5" class="table__empty">no appointment is available</td></tr>
                    <?php else: ?>
                        <?php foreach ($appointments as $appt): ?>
                            <tr>
                                <td><?= htmlspecialchars($appt['pet_name']) ?></td>
                                <td><?= htmlspecialchars(ucfirst($appt['service_type'])) ?></td>
                                <td><?= date('M j, Y', strtotime($appt['appointment_date'])) ?></td>
                                <td>
                                    <span class="badge badge--<?= 
                                        $appt['status'] === 'confirmed' ? 'success' : 
                                        ($appt['status'] === 'pending' ? 'warning' : 'muted')
                                    ?>">
                                        <?= ucfirst($appt['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (in_array($appt['status'], ['pending', 'confirmed'], true)): ?>
                                        <form method="POST" action="<?= BASE_URL ?>/appointment-action.php" onsubmit="return confirm('Are you sure you want to cancel this appointment?');" style="display:inline;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="cancel">
                                            <input type="hidden" name="appointment_id" value="<?= $appt['appointment_id'] ?>">
                                            <button type="submit" class="btn btn--sm btn--danger">Cancel</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require INCLUDES_PATH . '/footer.php'; ?>
