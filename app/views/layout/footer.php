<?php
/**
 * PetCare — Shared Footer
 */
?>
</main>

<footer class="footer">
    <div class="container footer__grid">

        <div class="footer__col">
            <a href="index.php" class="footer__brand" aria-label="PetCare home">
                <span class="footer__brand-mark" aria-hidden="true">P</span>
                <span><?= htmlspecialchars(SITE_NAME) ?></span>
            </a>
            <p class="footer__desc">
                Trusted veterinary and grooming care for your pets. Book online in minutes.
            </p>
            <ul class="footer__social" aria-label="Social media">
                <li><a href="#" aria-label="Facebook">FB</a></li>
                <li><a href="#" aria-label="Instagram">IG</a></li>
                <li><a href="#" aria-label="Twitter / X">X</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h4>Quick links</h4>
            <ul>
                <li><a href="services.php">Services</a></li>
                <li><a href="calendar.php">Availability</a></li>
                <li><a href="login.php">Book a visit</a></li>
                <li><a href="login.php">Create account</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <h4>Contact</h4>
            <ul class="footer__contact">
                <li><span>+250 788 123 456</span></li>
                <li><span>hello@petcare.rw</span></li>
                <li><span>KG 11 Ave, Kigali</span></li>
            </ul>
        </div>

        <div class="footer__col">
            <h4>Opening hours</h4>
            <ul class="footer__hours">
                <li><span>Mon – Fri</span><span>08:00 – 18:00</span></li>
                <li><span>Saturday</span><span>09:00 – 14:00</span></li>
                <li><span>Sunday</span><span>Closed</span></li>
            </ul>
        </div>

    </div>

    <div class="footer__bottom">
        <div class="container footer__bottom-inner">
            <p>&copy; <?= date('Y') ?> <?= htmlspecialchars(SITE_NAME) ?>. All rights reserved.</p>
            <ul class="footer__legal">
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms of Service</a></li>
                <li><a href="#">Cookie Policy</a></li>
            </ul>
        </div>
    </div>
</footer>

<!-- RELATIVE PATHS FOR JS -->
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
<script src="<?= BASE_URL ?>/assets/js/forms.js?v=<?= (int) filemtime(__DIR__ . '/../../../public/assets/js/forms.js') ?>"></script>
<script src="<?= BASE_URL ?>/assets/js/modal.js"></script>

<?php if (!empty($pageScripts)): ?>
    <?php foreach ((array) $pageScripts as $script): ?>
        <?php $scriptPath = __DIR__ . '/../../../public/assets/js/' . basename($script); ?>
        <script src="<?= BASE_URL ?>/assets/js/<?= htmlspecialchars($script) ?>?v=<?= is_file($scriptPath) ? (int) filemtime($scriptPath) : 1 ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
