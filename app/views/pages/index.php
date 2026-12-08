<?php
/**
 * PetCare — Public Home Page
 */


$pageTitle = 'PetCare — Online Pet Care System';

require INCLUDES_PATH . '/header.php';
?>

<section class="hero">
    <div class="container hero__inner">
        <div class="hero__text">
            <span class="hero__eyebrow">Online pet care</span>
            <h1>Book trusted vet &amp; grooming care for your pet.</h1>
            <p class="hero__sub">
                Fast, simple appointment booking. Manage your pets, view live
                availability, and keep all their records in one place.
            </p>
            <div class="hero__actions">
                <a href="<?= BASE_URL ?>/login.php" class="btn btn--primary btn--lg">Book an appointment</a>
                <a href="<?= BASE_URL ?>/services.php" class="btn btn--ghost btn--lg">Explore services</a>
            </div>
            <ul class="hero__stats" aria-label="Key figures">
                <li><strong>500+</strong><span>pets cared for</span></li>
                <li><strong>4.9 / 5</strong><span>owner rating</span></li>
                <li><strong>6 days</strong><span>open per week</span></li>
            </ul>
        </div>

        <div class="hero__art">
            <img
                class="hero__image"
                src="<?= IMG_URL ?>/vet-team.jpg"
                alt="Veterinary team with cats and dogs"
                fetchpriority="high"
                decoding="async"
            >
            <div class="hero__badge">Trusted vets &amp; groomers</div>
        </div>
    </div>
</section>

<section class="section" id="services">
    <div class="container">
        <header class="section__head">
            <h2>Our services</h2>
            <p>Clear pricing. No hidden fees.</p>
        </header>

        <div class="grid grid--3">
            <?php foreach (SERVICES as $key => $svc): ?>
                <article class="card">
                    <span class="card__num <?= $key === 'grooming' ? 'card__num--secondary' : '' ?>" aria-hidden="true">
                        <?= str_pad((string) (array_search($key, array_keys(SERVICES)) + 1), 2, '0', STR_PAD_LEFT) ?>
                    </span>
                    <h3><?= htmlspecialchars($svc['label']) ?></h3>
                    <p><?= htmlspecialchars($svc['description'] ?? '') ?></p>
                    <p class="card__price">$<?= number_format($svc['price'], 2) ?> <small>· <?= (int) $svc['duration'] ?> min</small></p>
                </article>
            <?php endforeach; ?>

            <article class="card">
                <span class="card__num" aria-hidden="true">03</span>
                <h3>Easy booking</h3>
                <p>See live availability and book your slot in under a minute.</p>
                <p class="card__price">Free</p>
            </article>
        </div>
    </div>
</section>

<section class="section section--alt">
    <div class="container">
        <header class="section__head">
            <h2>How it works</h2>
            <p>Three simple steps.</p>
        </header>
        <ol class="steps">
            <li class="step">
                <span class="step__num" aria-hidden="true">1</span>
                <h3>Create an account</h3>
                <p>Register as a pet owner in seconds.</p>
            </li>
            <li class="step">
                <span class="step__num" aria-hidden="true">2</span>
                <h3>Add your pets</h3>
                <p>Name, species, breed, and photo.</p>
            </li>
            <li class="step">
                <span class="step__num" aria-hidden="true">3</span>
                <h3>Book a visit</h3>
                <p>Pick a free slot and confirm.</p>
            </li>
        </ol>
    </div>
</section>

<section class="cta">
    <div class="container">
        <h2>Ready to book your pet&rsquo;s next visit?</h2>
        <a href="<?= BASE_URL ?>/login.php?form=create-owner" class="btn btn--primary btn--lg">Get started — it&rsquo;s free</a>
    </div>
</section>

<?php require INCLUDES_PATH . '/footer.php'; ?>
