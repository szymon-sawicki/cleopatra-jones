<?php
/**
 * Navigation partial
 */

$currentLang = $this->pageData['lang'] ?? DEFAULT_LANGUAGE;

// Navigation translations
$navTranslations = [
    'en' => [
        'home' => 'Home',
        'villas' => 'Villas',
        'yachts' => 'Yachts',
        'cars' => 'Cars',
        'contact' => 'Contact'
    ],
    'pl' => [
        'home' => 'Strona',
        'villas' => 'Wille',
        'yachts' => 'Jachty',
        'cars' => 'Samochody',
        'contact' => 'Kontakt'
    ],
    'es' => [
        'home' => 'Inicio',
        'villas' => 'Villas',
        'yachts' => 'Yates',
        'cars' => 'Coches',
        'contact' => 'Contacto'
    ],
    'de' => [
        'home' => 'Startseite',
        'villas' => 'Villen',
        'yachts' => 'Yachten',
        'cars' => 'Autos',
        'contact' => 'Kontakt'
    ]
];

$nav = $navTranslations[$currentLang] ?? $navTranslations['en'];
?>

<nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/<?= e($currentLang) ?>">
            <span class="brand-text">Cleopatra Jones</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/<?= e($currentLang) ?>"><?= e($nav['home']) ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/<?= e($currentLang) ?>/experiences/ibiza"><?= e($nav['villas']) ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/<?= e($currentLang) ?>/experiences/ibiza"><?= e($nav['yachts']) ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/<?= e($currentLang) ?>/experiences/ibiza"><?= e($nav['cars']) ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/<?= e($currentLang) ?>/contact"><?= e($nav['contact']) ?></a>
                </li>
            </ul>

            <!-- Language Switcher -->
            <?php
            // Build language switch URLs
            $currentPath = $_SERVER['REQUEST_URI'] ?? '';
            $currentPath = strtok($currentPath, '?');
            $currentPath = rtrim($currentPath, '/');

            // Remove BASE_URL prefix and current language to get the rest of the path
            $basePath = '/cleopatra-jones/public_html';
            $pathAfterBase = substr($currentPath, strlen($basePath));
            $pathAfterBase = ltrim($pathAfterBase, '/');

            // Remove current language from path if present
            $pathWithoutLang = $pathAfterBase;
            foreach (SUPPORTED_LANGUAGES as $checkLang) {
                if (strpos($pathAfterBase, $checkLang . '/') === 0) {
                    $pathWithoutLang = substr($pathAfterBase, 3);
                    break;
                } elseif ($pathAfterBase === $checkLang) {
                    $pathWithoutLang = '';
                    break;
                }
            }
            ?>
            <ul class="navbar-nav ms-3">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <?= strtoupper($currentLang) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
                        <?php foreach (SUPPORTED_LANGUAGES as $lang): ?>
                        <li>
                            <a class="dropdown-item <?= $lang === $currentLang ? 'active' : '' ?>" href="<?= $basePath ?>/<?= $lang ?><?= $pathWithoutLang ? '/' . $pathWithoutLang : '' ?>">
                                <?= strtoupper($lang) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
