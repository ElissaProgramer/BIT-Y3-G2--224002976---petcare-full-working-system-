<?php
require_role('owner');

$user    = current_user();
$owner   = Owner::findByUserId($user['user_id']);
if (!$owner) {
    flash_set('error', 'Your owner profile could not be found.');
    redirect(BASE_URL . '/dashboard.php');
}
$ownerId = (int) $owner['owner_id'];

$pets = Pet::findByOwnerId((int) $ownerId);

$pageTitle = 'My Pets — ' . SITE_NAME;
require INCLUDES_PATH . '/header.php';
?>

<section class="section">
    <div class="container">
        <header class="page-head">
            <div>
                <h1>My Pets</h1>
                <p class="text-muted">Manage your pets' profiles.</p>
            </div>
            <a href="<?= BASE_URL ?>/owner-pet-form.php" class="btn btn--primary">+ Add Pet</a>
        </header>

        <?php if (empty($pets)): ?>
            <div class="panel">
                <p class="text-muted">No pet is available for you.</p>
            </div>
        <?php else: ?>
            <div class="grid grid--3">
                <?php foreach ($pets as $pet): ?>
                    <article class="pet-card pet-card--full">
                        <div class="pet-card__photo"><?= strtoupper(substr($pet['name'], 0, 1)) ?></div>
                        <div class="pet-card__body">
                            <h3><?= htmlspecialchars($pet['name']) ?></h3>
                            <p class="text-muted"><?= htmlspecialchars($pet['species']) ?> · <?= htmlspecialchars($pet['breed']) ?></p>
                            <p class="text-muted">Born: <?= date('M j, Y', strtotime($pet['dob'])) ?></p>
                            
                            <div class="pet-card__actions">
                                <a href="<?= BASE_URL ?>/owner-pet-form.php?id=<?= $pet['pet_id'] ?>" class="btn btn--sm btn--ghost">Edit</a>
                                
                                <form method="POST" action="<?= BASE_URL ?>/pet-action.php" onsubmit="return confirm('Are you sure you want to delete this pet?');" style="display:inline;">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="pet_id" value="<?= $pet['pet_id'] ?>">
                                    <button type="submit" class="btn btn--sm btn--danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require INCLUDES_PATH . '/footer.php'; ?>
