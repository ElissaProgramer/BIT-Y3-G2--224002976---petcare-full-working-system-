<?php
require_role('owner');

$user    = current_user();
$owner   = Owner::findByUserId($user['user_id']);
if (!$owner) {
    flash_set('error', 'Your owner profile could not be found.');
    redirect(BASE_URL . '/dashboard.php');
}
$ownerId = (int) $owner['owner_id'];

$petId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
$pet = [
    'name' => '', 'species' => '', 'breed' => '', 'dob' => ''
];
$isEdit = false;

// If editing, fetch pet and verify ownership
if ($petId > 0) {
    $existing = Pet::findOwned($petId, (int) $ownerId);
    
    if (!$existing) {
        die("<h2>404 Not Found</h2><p>You do not own this pet, or it doesn't exist.</p>");
    }
    $pet = $existing;
    $isEdit = true;
}

// Restore form data from failed validation
$errors = $_SESSION['form_errors'] ?? [];
$old    = $_SESSION['form_old']    ?? [];
unset($_SESSION['form_errors'], $_SESSION['form_old']);

if (!empty($old)) {
    $pet = array_merge($pet, $old);
}

$pageTitle = ($isEdit ? 'Edit' : 'Add') . ' Pet — ' . SITE_NAME;
require INCLUDES_PATH . '/header.php';
?>

<section class="section">
    <div class="container container--narrow">
        <header class="page-head">
            <div>
                <h1><?= $isEdit ? 'Edit Pet' : 'Add a Pet' ?></h1>
                <p class="text-muted">Tell us about your furry friend.</p>
            </div>
        </header>

        <form class="form form--card" method="POST" action="<?= BASE_URL ?>/pet-action.php" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="<?= $isEdit ? 'edit' : 'add' ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="pet_id" value="<?= $petId ?>">
            <?php endif; ?>

            <div class="form__grid">
                <div class="form__group">
                    <label for="name">Pet name</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($pet['name']) ?>" maxlength="50" required>
                    <?php if (!empty($errors['name'])): ?><small class="form__error"><?= htmlspecialchars($errors['name']) ?></small><?php endif; ?>
                </div>
                
                <div class="form__group">
                    <label for="species">Species</label>
                    <select id="species" name="species" required>
                        <option value="">Select...</option>
                        <?php foreach (['Dog', 'Cat', 'Bird', 'Rabbit', 'Other'] as $s): ?>
                            <option value="<?= $s ?>" <?= $pet['species'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errors['species'])): ?><small class="form__error"><?= htmlspecialchars($errors['species']) ?></small><?php endif; ?>
                </div>

                <div class="form__group">
                    <label for="breed">Breed</label>
                    <input type="text" id="breed" name="breed" value="<?= htmlspecialchars($pet['breed']) ?>" maxlength="50" required>
                    <?php if (!empty($errors['breed'])): ?><small class="form__error"><?= htmlspecialchars($errors['breed']) ?></small><?php endif; ?>
                </div>

                <div class="form__group">
                    <label for="dob">Date of birth</label>
                    <input type="date" id="dob" name="dob" value="<?= htmlspecialchars($pet['dob']) ?>" required>
                    <?php if (!empty($errors['dob'])): ?><small class="form__error"><?= htmlspecialchars($errors['dob']) ?></small><?php endif; ?>
                </div>
            </div>

            <div class="form__actions">
                <a href="<?= BASE_URL ?>/owner-pets.php" class="btn btn--ghost">Cancel</a>
                <button type="submit" class="btn btn--primary"><?= $isEdit ? 'Save Changes' : 'Add Pet' ?></button>
            </div>
        </form>
    </div>
</section>

<?php require INCLUDES_PATH . '/footer.php'; ?>
