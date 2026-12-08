<?php
require_role('staff');

$pets = Pet::findForStaff();
$pageTitle = 'Pets in Care — ' . SITE_NAME;
require INCLUDES_PATH . '/header.php';
?>
<section class="section">
    <div class="container">
        <header class="page-head">
            <div><h1>Pets in My Care</h1><p class="text-muted">Read-only records for pets with appointments.</p></div>
            <a href="<?= BASE_URL ?>/dashboard.php" class="btn btn--ghost">Back to dashboard</a>
        </header>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>Pet</th><th>Species / Breed</th><th>Date of birth</th><th>Owner</th><th>Last appointment</th><th>Upcoming</th></tr></thead>
                <tbody>
                <?php if (!$pets): ?>
                    <tr><td colspan="6" class="table__empty">No pets with appointments are currently in your care.</td></tr>
                <?php else: foreach ($pets as $pet): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($pet['name']) ?></strong></td>
                        <td><?= htmlspecialchars($pet['species'] . ' / ' . $pet['breed']) ?></td>
                        <td><?= date('M j, Y', strtotime($pet['dob'])) ?></td>
                        <td><?= htmlspecialchars($pet['owner_name']) ?><br><small class="text-muted"><?= htmlspecialchars($pet['owner_phone']) ?> · <?= htmlspecialchars($pet['owner_email']) ?></small></td>
                        <td><?= $pet['last_appointment'] ? date('M j, Y', strtotime($pet['last_appointment'])) : '—' ?></td>
                        <td><?= (int) $pet['upcoming_count'] ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>
