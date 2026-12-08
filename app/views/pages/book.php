<?php
/**
 * PetCare ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â Booking Wizard
 */

require_role('owner');

$user      = current_user();
$owner = Owner::findByUserId((int) $user['user_id']);
if (!$owner) {
    flash_set('error', 'Your owner profile could not be found.');
    redirect(BASE_URL . '/dashboard.php');
}
$pets = Pet::findByOwnerId((int) $owner['owner_id']);
$pageTitle = 'Book Appointment - ' . SITE_NAME;
$pageScripts = ['booking.js'];

require INCLUDES_PATH . '/header.php';
?>

<section class="section">
    <div class="container container--narrow">
        <header class="section__head">
            <h1>Book an appointment</h1>
            <p>Three quick steps.</p>
        </header>

        <ol class="wizard-steps" aria-label="Booking progress">
            <li class="wizard-step is-active" data-step="1"><span>1</span> Choose pet</li>
            <li class="wizard-step" data-step="2"><span>2</span> Choose service</li>
            <li class="wizard-step" data-step="3"><span>3</span> Choose date</li>
        </ol>

        <noscript><style>.wizard-steps{display:none}.wizard-panel[hidden]{display:block!important}</style></noscript>

        <form class="form form--card" id="bookingForm" method="POST" action="<?= BASE_URL ?>/appointment-action.php" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="book">
            <fieldset class="wizard-panel is-active" data-panel="1">
                <legend class="sr-only">Step 1 Choose pet</legend>
                <h2 class="wizard-title">Which pet is this for?</h2>
                <?php if ($pets): ?>
                    <div class="choice-grid">
                        <?php foreach ($pets as $pet): ?>
                            <label class="choice">
                                <input type="radio" name="pet_id" value="<?= (int) $pet['pet_id'] ?>" required>
                                <span class="choice__body"><strong><?= htmlspecialchars($pet['name']) ?></strong><small><?= htmlspecialchars($pet['species']) ?> <?= htmlspecialchars($pet['breed']) ?></small></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>You do not have any pets registered yet. Add a pet before booking.</p>
                    <a class="btn btn--primary" href="<?= BASE_URL ?>/owner-pets.php">Add a pet</a>
                <?php endif; ?>                <div class="wizard-actions">
                    <button type="button" class="btn btn--primary" data-next <?= !$pets ? 'disabled' : '' ?>>Next </button>
                </div>
            </fieldset>

            <fieldset class="wizard-panel" data-panel="2" hidden>
                <legend class="sr-only">Step 2 Choose service</legend>
                <h2 class="wizard-title">What service do you need?</h2>
                <div class="choice-grid">
                    <?php foreach (SERVICES as $key => $svc): ?>
                        <label class="choice">
                            <input type="radio" name="service_type" value="<?= htmlspecialchars($key) ?>" required>
                            <span class="choice__body">
                                <strong><?= htmlspecialchars($svc['label']) ?></strong>
                                <small>$<?= number_format($svc['price'], 2) ?> <?= (int) $svc['duration'] ?> min</small>
                            </span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="wizard-actions">
                    <button type="button" class="btn btn--ghost" data-prev>Back</button>
                    <button type="button" class="btn btn--primary" data-next <?= !$pets ? 'disabled' : '' ?>>Next</button>
                </div>
            </fieldset>

            <fieldset class="wizard-panel" data-panel="3" hidden>
                <legend class="sr-only">Step 3 Choose date</legend>
                <h2 class="wizard-title">Choose a date</h2>
                <div class="form__grid">
                    <div class="form__group">
                        <label for="appointment_date">Date</label>
                        <input type="date" id="appointment_date" name="appointment_date" required>
                    </div>
                </div>
                <p id="availabilityMessage" role="status" aria-live="polite">Each date is one appointment slot. Availability is checked when you choose a date.</p>
                <div class="form__group">
                    <label for="notes">Notes (optional)</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Anything we should know?"></textarea>
                </div>
                <div class="wizard-actions">
                    <button type="button" class="btn btn--ghost" data-prev>Back</button>
                    <button type="submit" class="btn btn--primary" id="bookingSubmit">Confirm booking</button>
                </div>
            </fieldset>
        </form>
    </div>
</section>

<?php require INCLUDES_PATH . '/footer.php'; ?>
