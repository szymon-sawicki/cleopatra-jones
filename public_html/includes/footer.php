<?php
/**
 * Footer partial - Closes HTML document
 */

$currentLang = $this->pageData['lang'] ?? DEFAULT_LANGUAGE;
$currentYear = date('Y');

// Footer translations
$footerTranslations = [
    'en' => [
        'tagline' => 'Curated luxury experiences for the discerning traveler.',
        'quick_links' => 'Quick Links',
        'contact' => 'Contact',
        'privacy' => 'Privacy Policy',
        'terms' => 'Terms of Service',
        'rights' => 'All rights reserved.'
    ],
    'pl' => [
        'tagline' => 'Wyselekcjonowane luksusowe doświadczenia dla wymagających podróżników.',
        'quick_links' => 'Szybkie Linki',
        'contact' => 'Kontakt',
        'privacy' => 'Polityka Prywatności',
        'terms' => 'Warunki Usługi',
        'rights' => 'Wszelkie prawa zastrzeżone.'
    ],
    'es' => [
        'tagline' => 'Experiencias de lujo seleccionadas para viajeros exigentes.',
        'quick_links' => 'Enlaces Rápidos',
        'contact' => 'Contacto',
        'privacy' => 'Política de Privacidad',
        'terms' => 'Términos de Servicio',
        'rights' => 'Todos los derechos reservados.'
    ],
    'de' => [
        'tagline' => 'Kuratierte Luxuserlebnisse für anspruchsvolle Reisende.',
        'quick_links' => 'Schnelllinks',
        'contact' => 'Kontakt',
        'privacy' => 'Datenschutz',
        'terms' => 'Nutzungsbedingungen',
        'rights' => 'Alle Rechte vorbehalten.'
    ]
];

$footer = $footerTranslations[$currentLang] ?? $footerTranslations['en'];
?>

<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0">
                <h3 class="footer-brand">Cleopatra Jones</h3>
                <p class="footer-tagline"><?= e($footer['tagline']) ?></p>
            </div>

            <div class="col-lg-4 mb-4 mb-lg-0">
                <h4 class="footer-heading"><?= e($footer['quick_links']) ?></h4>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>/<?= e($currentLang) ?>/experiences/ibiza">Villas</a></li>
                    <li><a href="<?= BASE_URL ?>/<?= e($currentLang) ?>/experiences/ibiza">Yachts</a></li>
                    <li><a href="<?= BASE_URL ?>/<?= e($currentLang) ?>/experiences/ibiza">Cars</a></li>
                </ul>
            </div>

            <div class="col-lg-4">
                <h4 class="footer-heading"><?= e($footer['contact']) ?></h4>
                <ul class="footer-links">
                    <li><a href="mailto:concierge@cleopatrajones.com">concierge@cleopatrajones.com</a></li>
                    <li><a href="tel:+34600000000">+34 600 000 000</a></li>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="copyright">&copy; <?= $currentYear ?> Cleopatra Jones. <?= e($footer['rights']) ?></p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <ul class="footer-legal">
                    <li><a href="<?= BASE_URL ?>/<?= e($currentLang) ?>/privacy"><?= e($footer['privacy']) ?></a></li>
                    <li><a href="<?= BASE_URL ?>/<?= e($currentLang) ?>/terms"><?= e($footer['terms']) ?></a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
