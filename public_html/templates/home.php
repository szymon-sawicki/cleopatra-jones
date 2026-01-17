<?php
/**
 * Home Page Template
 */

include INCLUDES_PATH . '/header.php';
include INCLUDES_PATH . '/nav.php';

$lang = $this->pageData['lang'] ?? 'en';
$featured = $this->pageData['featured'] ?? [];

// Home page translations
$homeText = [
    'en' => [
        'hero_title' => 'Extraordinary Experiences',
        'hero_subtitle' => 'Discover curated luxury villas, yachts, and cars in the world\'s most exclusive destinations.',
        'explore_btn' => 'Explore',
        'featured_title' => 'Featured Experiences',
        'view_all' => 'View All'
    ],
    'pl' => [
        'hero_title' => 'Niezwykłe Doświadczenia',
        'hero_subtitle' => 'Odkryj wyselekcjonowane luksusowe wille, jachty i samochody w najbardziej ekskluzywnych miejscach na świecie.',
        'explore_btn' => 'Odkryj',
        'featured_title' => 'Wyróżnione',
        'view_all' => 'Zobacz Wszystkie'
    ],
    'es' => [
        'hero_title' => 'Experiencias Extraordinarias',
        'hero_subtitle' => 'Descubre villas, yates y coches de lujo en los destinos más exclusivos del mundo.',
        'explore_btn' => 'Explorar',
        'featured_title' => 'Destacados',
        'view_all' => 'Ver Todo'
    ],
    'de' => [
        'hero_title' => 'Außergewöhnliche Erlebnisse',
        'hero_subtitle' => 'Entdecken Sie kuratierte Luxusvillen, Yachten und Autos an den exklusivsten Reisezielen der Welt.',
        'explore_btn' => 'Entdecken',
        'featured_title' => 'Ausgewählte Erlebnisse',
        'view_all' => 'Alle Anzeigen'
    ]
];

$text = $homeText[$lang] ?? $homeText['en'];
?>

<main>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h1 class="hero-title"><?= e($text['hero_title']) ?></h1>
            <p class="hero-subtitle"><?= e($text['hero_subtitle']) ?></p>
            <a href="<?= BASE_URL ?>/<?= e($lang) ?>/experiences/ibiza" class="btn btn-hero"><?= e($text['explore_btn']) ?></a>
        </div>
    </section>

    <!-- Featured Experiences -->
    <section class="featured-section section-padding">
        <div class="container">
            <h2 class="section-title text-center"><?= e($text['featured_title']) ?></h2>

            <div class="row g-4">
                <?php if (empty($featured)): ?>
                <div class="col-12 text-center">
                    <p class="text-muted">No experiences available yet.</p>
                </div>
                <?php else: ?>
                    <?php foreach ($featured as $experience): ?>
                    <div class="col-md-6 col-lg-4">
                        <article class="experience-card">
                            <div class="card-image-wrapper">
                                <img
                                    src="<?= e($experience['hero_path'] ?? '/assets/img/placeholder.jpg') ?>"
                                    alt="<?= e($experience['title'] ?? 'Experience') ?>"
                                    class="card-image"
                                    loading="lazy"
                                >
                            </div>
                            <div class="card-body">
                                <h3 class="card-title"><?= e($experience['title'] ?? 'Untitled') ?></h3>
                                <p class="card-location"><?= e(ucfirst($experience['region'] ?? '')) ?></p>
                                <p class="card-price"><?= e($experience['price_label'] ?? '') ?></p>
                                <a href="<?= BASE_URL ?>/<?= e($lang) ?>/<?= e($experience['region'] ?? '') ?>/<?= e($experience['service_type'] ?? '') ?>/<?= e($experience['slug'] ?? '') ?>" class="btn btn-outline-dark btn-sm">
                                    <?= e($text['explore_btn']) ?>
                                </a>
                            </div>
                        </article>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if (!empty($featured)): ?>
            <div class="text-center mt-5">
                <a href="<?= BASE_URL ?>/<?= e($lang) ?>/experiences/ibiza" class="btn btn-dark"><?= e($text['view_all']) ?></a>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="services-section section-padding bg-light">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-4 text-center">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146z"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Villas</h3>
                    <p class="service-desc">Exceptional properties with stunning views and world-class amenities.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M2.866 14.85c-.078.444.36.791.746.593l4.39-2.256 4.389 2.256c.386.198.824-.149.746-.592l-.83-4.73 3.523-3.356c.329-.314.158-.888-.283-.95l-4.898-.696L8.465.792a.513.513 0 0 0-.927 0L5.354 5.12l-4.898.696c-.441.062-.612.636-.283.95l3.523 3.356-.83 4.73zm4.905-2.767-3.686 1.894.694-3.957a.56.56 0 0 0-.163-.505L1.71 6.745l4.052-.576a.53.53 0 0 0 .393-.288L8 2.223l1.847 3.658a.53.53 0 0 0 .393.288l4.052.575-2.906 2.77a.56.56 0 0 0-.163.506l.694 3.957-3.686-1.894a.5.5 0 0 0-.461 0z"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Yachts</h3>
                    <p class="service-desc">Luxury vessels for unforgettable Mediterranean adventures.</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="service-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M2.52 3.515A2.5 2.5 0 0 1 4.82 2h6.362c1 0 1.904.596 2.298 1.515l.792 1.848c.075.175.21.319.38.404.5.25.855.715.965 1.262l.335 1.679c.033.161.049.325.049.49v.413c0 .814-.39 1.543-1 1.997V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.338c-1.292.048-2.745.088-4 .088s-2.708-.04-4-.088V13.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-1.892c-.61-.454-1-1.183-1-1.997v-.413a2.5 2.5 0 0 1 .049-.49l.335-1.68c.11-.546.465-1.012.964-1.261a.8.8 0 0 0 .381-.404l.792-1.848z"/>
                        </svg>
                    </div>
                    <h3 class="service-title">Cars</h3>
                    <p class="service-desc">Premium vehicles to explore in style and comfort.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include INCLUDES_PATH . '/footer.php'; ?>
