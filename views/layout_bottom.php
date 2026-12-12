</main>
<footer class="foot">
    <div class="foot-inner">
        <section class="foot-brand">
            <a class="foot-logo" href="<?= url('home') ?>">Restaurantly</a>
            <p>&copy; <?= date('Y') ?> Restaurantly</p>
        </section>
        <section>
            <h3>Explore</h3>
            <nav class="footer-links" aria-label="Footer navigation">
                <a href="<?= url('about') ?>">About</a>
                <a href="<?= url('menu') ?>">Menu</a>
                <a href="<?= url('our_restaurants') ?>">Our Restaurants</a>
                <a href="<?= url('reserve') ?>">Reservations</a>
                <a href="<?= url('contact') ?>">Contact</a>
            </nav>
        </section>
        <section>
            <h3>Visit us</h3>
            <address class="foot-address">
                <p>Kigali, Rwanda</p>
                <p><a href="tel:+250794108738">+250 794 108 738</a></p>
                <p><a href="mailto:info@restaurantly.rw">info@restaurantly.rw</a></p>
            </address>
        </section>
    </div>
</footer>
<script src="../assets/js/app.js"></script>
</body>

</html>