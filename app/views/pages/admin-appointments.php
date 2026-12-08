<?php
require_role('admin');

$appointments = Appointment::findAllWithOwners();

$pageTitle = 'Manage Appointments — ' . SITE_NAME;
$pageScripts = ['admin-search.js'];
require INCLUDES_PATH . '/header.php';
?>

<section class="section">
    <div class="container">
        <header class="page-head">
            <div>
                <h1>All Appointments</h1>
                <p class="text-muted">Manage every booking in the system.</p>
            </div>
        </header>

        <div class="table-wrap">
            <label for="adminSearch">Search appointments by pet, owner, service, date, or status</label>
            <input id="adminSearch" type="search" data-admin-search data-search-type="appointments" autocomplete="off">
            <p data-search-status role="status" aria-live="polite"></p>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pet</th>
                        <th>Owner</th>
                        <th>Service</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($appointments)): ?>
                        <tr><td colspan="7" class="table__empty">No appointments in the system.</td></tr>
                    <?php else: ?>
                        <?php foreach ($appointments as $appt): ?>
                            <tr data-search-id="<?= (int) $appt['appointment_id'] ?>">
                                <td>#<?= $appt['appointment_id'] ?></td>
                                <td><?= htmlspecialchars($appt['pet_name']) ?></td>
                                <td><?= htmlspecialchars($appt['owner_name']) ?></td>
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
                                        <form method="POST" action="<?= BASE_URL ?>/status-action.php" style="display:flex; gap:5px;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="appointment_id" value="<?= (int) $appt['appointment_id'] ?>">
                                            <input type="hidden" name="action" value="<?= $appt['status'] === 'pending' ? 'confirm' : 'complete' ?>">
                                            <button type="submit" class="btn btn--sm btn--primary"><?= $appt['status'] === 'pending' ? 'Confirm' : 'Complete' ?></button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-muted">No actions</span>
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
