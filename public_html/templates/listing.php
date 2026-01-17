<?php
/**
 * Listing Page Template - Shows all experiences in a region
 */

include INCLUDES_PATH . '/header.php';
include INCLUDES_PATH . '/nav.php';

$lang = $this->pageData['lang'] ?? 'en';
$region = $this->pageData['region'] ?? null;
$experiences = $this->pageData['experiences'] ?? [];

// Listing page translations
$listingText = [
    'en' => [
        'all_experiences' => 'All Experiences',
        'no_results' => 'No experiences found in this region.',
        'guests' => 'Guests',
        'view_details' => 'View Details',
        'filter_all' => 'All',
        'filter_villas' => 'Villas',
        'filter_yachts' => 'Yachts',
        'filter_cars' => 'Cars'
    ],
    'pl' => [
        'all_experiences' => 'Wszystkie Doświadczenia',
        'no_results' => 'Brak doświadczeń w tym regionie.',
        'guests' => 'Gości',
        'view_details' => 'Zobacz Szczegóły',
        'filter_all' => 'Wszystko',
        'filter_villas' => 'Wille',
        'filter_yachts' => 'Jachty',
        'filter_cars' => 'Samochody'
    ],
    'es' => [
        'all_experiences' => 'Todas las Experiencias',
        'no_results' => 'No se encontraron experiencias en esta región.',
        'guests' => 'Huéspedes',
        'view_details' => 'Ver Detalles',
        'filter_all' => 'Todo',
        'filter_villas' => 'Villas',
        'filter_yachts' => 'Yates',
        'filter_cars' => 'Coches'
    ],
    'de' => [
        'all_experiences' => 'Alle Erlebnisse',
        'no_results' => 'Keine Erlebnisse in dieser Region gefunden.',
        'guests' => 'Gäste',
        'view_details' => 'Details Anzeigen',
        'filter_all' => 'Alle',
        'filter_villas' => 'Villen',
        'filter_yachts' => 'Yachten',
        'filter_cars' => 'Autos'
    ]
];

$text = $listingText[$lang] ?? $listingText['en'];
$pageHeading = $region ? ucfirst($region) : $text['all_experiences'];
?>

<main class="listing-page">
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title"><?= e($pageHeading) ?></h1>
        </div>
    </section>

    <!-- Filters -->
    <section class="filters-section">
        <div class="container">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all"><?= e($text['filter_all']) ?></button>
                <button class="filter-btn" data-filter="villas"><?= e($text['filter_villas']) ?></button>
                <button class="filter-btn" data-filter="yachts"><?= e($text['filter_yachts']) ?></button>
                <button class="filter-btn" data-filter="cars"><?= e($text['filter_cars']) ?></button>
            </div>
        </div>
    </section>

    <!-- Experience Grid -->
    <section class="listing-section section-padding">
        <div class="container">
            <?php if (empty($experiences)): ?>
            <div class="text-center py-5">
                <p class="text-muted"><?= e($text['no_results']) ?></p>
            </div>
            <?php else: ?>
            <div class="row g-4" id="experienceGrid">
                <?php foreach ($experiences as $experience): ?>
                <div class="col-md-6 col-lg-4 experience-item" data-category="<?= e($experience['service_type'] ?? '') ?>">
                    <article class="experience-card">
                        <div class="card-image-wrapper">
                            <img
                                src="<?= e($experience['hero_path'] ?? '/assets/img/placeholder.jpg') ?>"
                                alt="<?= e($experience['title'] ?? 'Experience') ?>"
                                class="card-image"
                                loading="lazy"
                            >
                            <span class="card-badge"><?= e(ucfirst($experience['service_type'] ?? '')) ?></span>
                        </div>
                        <div class="card-body">
                            <h2 class="card-title"><?= e($experience['title'] ?? 'Untitled') ?></h2>
                            <p class="card-summary"><?= e($experience['summary'] ?? '') ?></p>
                            <div class="card-meta">
                                <span class="card-capacity"><?= e($experience['capacity'] ?? '') ?></span>
                                <span class="card-price"><?= e($experience['price_label'] ?? '') ?></span>
                            </div>
                            <a href="<?= BASE_URL ?>/<?= e($lang) ?>/<?= e($experience['region'] ?? '') ?>/<?= e($experience['service_type'] ?? '') ?>/<?= e($experience['slug'] ?? '') ?>" class="btn btn-dark btn-block">
                                <?= e($text['view_details']) ?>
                            </a>
                        </div>
                    </article>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include INCLUDES_PATH . '/footer.php'; ?>
