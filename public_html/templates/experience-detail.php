<?php
/**
 * Experience Detail Page Template
 */

include INCLUDES_PATH . '/header.php';
include INCLUDES_PATH . '/nav.php';

$lang = $this->pageData['lang'] ?? 'en';
$experience = $this->pageData['experience'] ?? [];
$meta = $experience['meta'] ?? [];
$content = $experience['content'] ?? [];
$paths = $experience['_paths'] ?? [];

// Detail page translations
$detailText = [
    'en' => [
        'amenities' => 'Amenities',
        'location' => 'Location',
        'gallery' => 'Gallery',
        'inquire' => 'Inquire Now',
        'back' => 'Back to Listings',
        'capacity' => 'Capacity',
        'price' => 'Price'
    ],
    'pl' => [
        'amenities' => 'Udogodnienia',
        'location' => 'Lokalizacja',
        'gallery' => 'Galeria',
        'inquire' => 'Zapytaj Teraz',
        'back' => 'Powrót do Listy',
        'capacity' => 'Pojemność',
        'price' => 'Cena'
    ],
    'es' => [
        'amenities' => 'Comodidades',
        'location' => 'Ubicación',
        'gallery' => 'Galería',
        'inquire' => 'Consultar Ahora',
        'back' => 'Volver al Listado',
        'capacity' => 'Capacidad',
        'price' => 'Precio'
    ],
    'de' => [
        'amenities' => 'Ausstattung',
        'location' => 'Standort',
        'gallery' => 'Galerie',
        'inquire' => 'Jetzt Anfragen',
        'back' => 'Zurück zur Liste',
        'capacity' => 'Kapazität',
        'price' => 'Preis'
    ]
];

$text = $detailText[$lang] ?? $detailText['en'];
?>

<main class="experience-detail-page">
    <!-- Hero Image -->
    <section class="detail-hero">
        <div class="hero-image-wrapper">
            <img
                src="<?= e($paths['hero'] ?? '/assets/img/placeholder.jpg') ?>"
                alt="<?= e($content['images']['hero_alt'] ?? $meta['title'] ?? 'Experience') ?>"
                class="hero-image"
            >
        </div>
    </section>

    <!-- Experience Info -->
    <section class="detail-content section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Back Link -->
                    <a href="<?= BASE_URL ?>/<?= e($lang) ?>/experiences/<?= e($this->pageData['region'] ?? '') ?>" class="back-link">
                        &larr; <?= e($text['back']) ?>
                    </a>

                    <!-- Title & Heading -->
                    <h1 class="detail-title"><?= e($meta['title'] ?? 'Experience') ?></h1>
                    <p class="detail-heading"><?= e($content['heading'] ?? '') ?></p>

                    <!-- Description -->
                    <div class="detail-description">
                        <?php foreach (($content['description_paragraphs'] ?? []) as $paragraph): ?>
                        <p><?= e($paragraph) ?></p>
                        <?php endforeach; ?>
                    </div>

                    <!-- Amenities -->
                    <?php if (!empty($content['amenities_list'])): ?>
                    <div class="detail-amenities">
                        <h2 class="section-subtitle"><?= e($text['amenities']) ?></h2>
                        <ul class="amenities-list">
                            <?php foreach ($content['amenities_list'] as $amenity): ?>
                            <li><?= e($amenity) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="col-lg-4">
                    <!-- Booking Card -->
                    <div class="booking-card">
                        <div class="booking-price">
                            <span class="label"><?= e($text['price']) ?></span>
                            <span class="value"><?= e($meta['price_label'] ?? '') ?></span>
                        </div>
                        <div class="booking-capacity">
                            <span class="label"><?= e($text['capacity']) ?></span>
                            <span class="value"><?= e($meta['capacity'] ?? '') ?></span>
                        </div>
                        <a href="<?= BASE_URL ?>/<?= e($lang) ?>/contact?ref=<?= e($meta['slug'] ?? '') ?>" class="btn btn-dark btn-lg btn-block">
                            <?= e($text['inquire']) ?>
                        </a>
                    </div>

                    <!-- Location -->
                    <?php if (!empty($meta['location_coords'])): ?>
                    <div class="location-card">
                        <h3 class="card-heading"><?= e($text['location']) ?></h3>
                        <div class="map-placeholder" data-coords="<?= e($meta['location_coords']) ?>">
                            <p class="text-muted text-center py-4">Map</p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery -->
    <?php if (!empty($content['images']['gallery_alts'])): ?>
    <section class="detail-gallery section-padding bg-light">
        <div class="container">
            <h2 class="section-title text-center"><?= e($text['gallery']) ?></h2>
            <div class="row g-3">
                <?php foreach ($content['images']['gallery_alts'] as $filename => $altText): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="gallery-item">
                        <img
                            src="<?= e($paths['gallery'] . '/' . $filename) ?>"
                            alt="<?= e($altText) ?>"
                            class="gallery-image"
                            loading="lazy"
                        >
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php include INCLUDES_PATH . '/footer.php'; ?>
