<?php
/**
 * PetCare — Public Services Page
 */


$pageTitle = 'Services — ' . SITE_NAME;

require INCLUDES_PATH . '/header.php';
?>

<section class="section">
    <div class="container">
        <header class="section__head">
            <h1>Services &amp; pricing</h1>
            <p>Everything your pet needs, in one place.</p>
        </header>

        <div class="grid grid--2">
            <?php foreach (SERVICES as $key => $svc): ?>
                <article class="card card--row">
                    <span class="card__num <?= $key === 'grooming' ? 'card__num--secondary' : '' ?>" aria-hidden="true">
                        <?= str_pad((string) (array_search($key, array_keys(SERVICES)) + 1), 2, '0', STR_PAD_LEFT) ?>
                    </span>
                    <div>
                        <h3><?= htmlspecialchars($svc['label']) ?></h3>
                        <p><?= htmlspecialchars($svc['description'] ?? '') ?></p>
                        <p class="card__price">$<?= number_format($svc['price'], 2) ?> <small>· <?= (int) $svc['duration'] ?> min</small></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="notice">
            <p>Sign in to book a slot. <a href="<?= BASE_URL ?>/login.php">Login</a> or <a href="<?= BASE_URL ?>/login.php?form=create-owner">create an account</a>.</p>
        </div>
    </div>
</section>

<?php require INCLUDES_PATH . '/footer.php'; ?>
