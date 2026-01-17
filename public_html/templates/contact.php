<?php
/**
 * Contact Page Template
 */

include INCLUDES_PATH . '/header.php';
include INCLUDES_PATH . '/nav.php';

$lang = $this->pageData['lang'] ?? 'en';

// Contact page translations
$contactText = [
    'en' => [
        'title' => 'Contact Us',
        'subtitle' => 'Our concierge team is here to assist you with any inquiry.',
        'name' => 'Your Name',
        'email' => 'Email Address',
        'phone' => 'Phone Number',
        'message' => 'Your Message',
        'submit' => 'Send Message',
        'direct_contact' => 'Direct Contact',
        'location' => 'Location'
    ],
    'pl' => [
        'title' => 'Kontakt',
        'subtitle' => 'Nasz zespół concierge jest tutaj, aby pomóc w każdym zapytaniu.',
        'name' => 'Twoje Imię',
        'email' => 'Adres Email',
        'phone' => 'Numer Telefonu',
        'message' => 'Twoja Wiadomość',
        'submit' => 'Wyślij Wiadomość',
        'direct_contact' => 'Kontakt Bezpośredni',
        'location' => 'Lokalizacja'
    ],
    'es' => [
        'title' => 'Contáctenos',
        'subtitle' => 'Nuestro equipo de conserjería está aquí para ayudarle con cualquier consulta.',
        'name' => 'Su Nombre',
        'email' => 'Correo Electrónico',
        'phone' => 'Número de Teléfono',
        'message' => 'Su Mensaje',
        'submit' => 'Enviar Mensaje',
        'direct_contact' => 'Contacto Directo',
        'location' => 'Ubicación'
    ],
    'de' => [
        'title' => 'Kontaktieren Sie Uns',
        'subtitle' => 'Unser Concierge-Team steht Ihnen bei jeder Anfrage zur Verfügung.',
        'name' => 'Ihr Name',
        'email' => 'E-Mail-Adresse',
        'phone' => 'Telefonnummer',
        'message' => 'Ihre Nachricht',
        'submit' => 'Nachricht Senden',
        'direct_contact' => 'Direkter Kontakt',
        'location' => 'Standort'
    ]
];

$text = $contactText[$lang] ?? $contactText['en'];
$ref = $_GET['ref'] ?? '';
?>

<main class="contact-page">
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title"><?= e($text['title']) ?></h1>
            <p class="page-subtitle"><?= e($text['subtitle']) ?></p>
        </div>
    </section>

    <!-- Contact Form -->
    <section class="contact-section section-padding">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <form class="contact-form" action="<?= BASE_URL ?>/<?= e($lang) ?>/contact" method="POST">
                        <input type="hidden" name="ref" value="<?= e($ref) ?>">

                        <div class="mb-4">
                            <label for="name" class="form-label"><?= e($text['name']) ?></label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <label for="email" class="form-label"><?= e($text['email']) ?></label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label"><?= e($text['phone']) ?></label>
                                <input type="tel" class="form-control" id="phone" name="phone">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="message" class="form-label"><?= e($text['message']) ?></label>
                            <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-dark btn-lg"><?= e($text['submit']) ?></button>
                    </form>
                </div>

                <div class="col-lg-5">
                    <div class="contact-info">
                        <h2 class="info-heading"><?= e($text['direct_contact']) ?></h2>
                        <ul class="contact-list">
                            <li>
                                <strong>Email</strong>
                                <a href="mailto:concierge@cleopatrajones.com">concierge@cleopatrajones.com</a>
                            </li>
                            <li>
                                <strong>Phone</strong>
                                <a href="tel:+34600000000">+34 600 000 000</a>
                            </li>
                            <li>
                                <strong>WhatsApp</strong>
                                <a href="https://wa.me/34600000000">+34 600 000 000</a>
                            </li>
                        </ul>

                        <h2 class="info-heading mt-5"><?= e($text['location']) ?></h2>
                        <address class="contact-address">
                            Cleopatra Jones<br>
                            Marina Ibiza<br>
                            07800 Ibiza, Spain
                        </address>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include INCLUDES_PATH . '/footer.php'; ?>
