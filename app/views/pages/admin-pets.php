<?php
require_role('admin');

$pets = Pet::findAllWithOwners();

$pageTitle = 'All Pets — ' . SITE_NAME;
$pageScripts = ['admin-search.js'];
require INCLUDES_PATH . '/header.php';
?>

<section class="section">
    <div class="container">
        <header class="page-head">
            <div>
                <h1>All Registered Pets</h1>
                <p class="text-muted">A list of all pets in the system.</p>
            </div>
        </header>

        <div class="table-wrap">
            <label for="adminSearch">Search pets by pet, breed, or owner</label>
            <input id="adminSearch" type="search" data-admin-search data-search-type="pets" autocomplete="off">
            <p data-search-status role="status" aria-live="polite"></p>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pet Name</th>
                        <th>Species</th>
                        <th>Breed</th>
                        <th>Owner</th>
                        <th>Date of Birth</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pets)): ?>
                        <tr><td colspan="6" class="table__empty">No pets in the system.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pets as $pet): ?>
                            <tr data-search-id="<?= (int) $pet['pet_id'] ?>">
                                <td>#<?= $pet['pet_id'] ?></td>
                                <td><strong><?= htmlspecialchars($pet['name']) ?></strong></td>
                                <td><?= htmlspecialchars($pet['species']) ?></td>
                                <td><?= htmlspecialchars($pet['breed']) ?></td>
                                <td><?= htmlspecialchars($pet['owner_name']) ?></td>
                                <td><?= date('M j, Y', strtotime($pet['dob'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require INCLUDES_PATH . '/footer.php'; ?>
