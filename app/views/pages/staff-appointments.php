<?php
require_role('staff');

$appointments = Appointment::findAllForStaff();
$pageTitle = 'Appointments — ' . SITE_NAME;
require INCLUDES_PATH . '/header.php';
?>
<section class="section">
    <div class="container">
        <header class="page-head">
            <div><h1>All Appointments</h1><p class="text-muted">Review bookings and update their status.</p></div>
            <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn--ghost">Back to dashboard</a>
        </header>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Pet</th><th>Owner</th><th>Service</th><th>Date</th><th>Notes</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (!$appointments): ?>
                    <tr><td colspan="7" class="table__empty">No appointments have been booked.</td></tr>
                <?php else: foreach ($appointments as $appt): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($appt['pet_name']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($appt['species'] . ' · ' . $appt['breed']) ?></small></td>
                        <td><?= htmlspecialchars($appt['owner_name']) ?><br><small class="text-muted"><?= htmlspecialchars($appt['owner_phone']) ?></small></td>
                        <td><?= htmlspecialchars(ucfirst($appt['service_type'])) ?></td>
                        <td><?= date('M j, Y', strtotime($appt['appointment_date'])) ?></td>
                        <td><?= $appt['notes'] !== '' ? nl2br(htmlspecialchars($appt['notes'])) : '<span class="text-muted">—</span>' ?></td>
                        <td><span class="badge badge--<?= $appt['status'] === 'confirmed' ? 'success' : ($appt['status'] === 'pending' ? 'warning' : 'muted') ?>"><?= htmlspecialchars(ucfirst($appt['status'])) ?></span></td>
                        <td>
                        <?php if (in_array($appt['status'], ['pending', 'confirmed'], true)): ?>
                            <div style="display:flex;gap:5px;flex-wrap:wrap">
                                <?php if ($appt['status'] === 'pending'): ?>
                                    <form method="post" action="<?= BASE_URL ?>/status-action.php"><?= csrf_field() ?><input type="hidden" name="appointment_id" value="<?= (int) $appt['appointment_id'] ?>"><input type="hidden" name="action" value="confirm"><button class="btn btn--sm btn--primary" type="submit">Confirm</button></form>
                                <?php else: ?>
                                    <form method="post" action="<?= BASE_URL ?>/status-action.php"><?= csrf_field() ?><input type="hidden" name="appointment_id" value="<?= (int) $appt['appointment_id'] ?>"><input type="hidden" name="action" value="complete"><button class="btn btn--sm btn--primary" type="submit">Complete</button></form>
                                <?php endif; ?>
                                <form method="post" action="<?= BASE_URL ?>/status-action.php" onsubmit="return confirm('Cancel this appointment?');"><?= csrf_field() ?><input type="hidden" name="appointment_id" value="<?= (int) $appt['appointment_id'] ?>"><input type="hidden" name="action" value="cancel"><button class="btn btn--sm btn--danger" type="submit">Cancel</button></form>
                            </div>
                        <?php else: ?><span class="text-muted">No actions</span><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
