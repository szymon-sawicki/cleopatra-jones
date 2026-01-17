<?php
/**
 * 404 Not Found Page Template
 */

include INCLUDES_PATH . '/header.php';
include INCLUDES_PATH . '/nav.php';

$lang = $this->pageData['lang'] ?? 'en';

// 404 translations
$errorText = [
    'en' => [
        'title' => 'Page Not Found',
        'message' => 'The page you are looking for does not exist or has been moved.',
        'home_btn' => 'Return Home'
    ],
    'pl' => [
        'title' => 'Nie Znaleziono Strony',
        'message' => 'Strona, której szukasz, nie istnieje lub została przeniesiona.',
        'home_btn' => 'Wróć do Strony Głównej'
    ],
    'es' => [
        'title' => 'Página No Encontrada',
        'message' => 'La página que busca no existe o ha sido movida.',
        'home_btn' => 'Volver al Inicio'
    ],
    'de' => [
        'title' => 'Seite Nicht Gefunden',
        'message' => 'Die gesuchte Seite existiert nicht oder wurde verschoben.',
        'home_btn' => 'Zur Startseite'
    ]
];

$text = $errorText[$lang] ?? $errorText['en'];
?>

<main class="error-page">
    <div class="container">
        <div class="error-content text-center">
            <h1 class="error-code">404</h1>
            <h2 class="error-title"><?= e($text['title']) ?></h2>
            <p class="error-message"><?= e($text['message']) ?></p>
            <a href="<?= BASE_URL ?>/<?= e($lang) ?>" class="btn btn-dark btn-lg"><?= e($text['home_btn']) ?></a>
        </div>
    </div>
</main>

<?php include INCLUDES_PATH . '/footer.php'; ?>
