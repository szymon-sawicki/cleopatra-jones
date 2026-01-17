<?php
/**
 * Header partial - Opens HTML document
 */

$pageTitle = $this->pageData['page_title'] ?? 'Luxury Experiences';
$currentLang = $this->pageData['lang'] ?? DEFAULT_LANGUAGE;
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Exclusive luxury villas, yachts, and cars for discerning travelers.">

    <title><?= e($pageTitle) ?> | Cleopatra Jones</title>

    <!-- Preconnect to external resources -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts - Elegant typography -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">

    <!-- Alternate language versions for SEO -->
    <?php
    $hrefBasePath = '/cleopatra-jones/public_html';
    $hrefCurrentPath = $_SERVER['REQUEST_URI'] ?? '';
    $hrefCurrentPath = strtok($hrefCurrentPath, '?');
    $hrefCurrentPath = rtrim($hrefCurrentPath, '/');
    $hrefPathAfterBase = substr($hrefCurrentPath, strlen($hrefBasePath));
    $hrefPathAfterBase = ltrim($hrefPathAfterBase, '/');
    $hrefPathWithoutLang = $hrefPathAfterBase;
    foreach (SUPPORTED_LANGUAGES as $checkLang) {
        if (strpos($hrefPathAfterBase, $checkLang . '/') === 0) {
            $hrefPathWithoutLang = substr($hrefPathAfterBase, 3);
            break;
        } elseif ($hrefPathAfterBase === $checkLang) {
            $hrefPathWithoutLang = '';
            break;
        }
    }
    foreach (SUPPORTED_LANGUAGES as $lang): ?>
    <link rel="alternate" hreflang="<?= $lang ?>" href="<?= $hrefBasePath ?>/<?= $lang ?><?= $hrefPathWithoutLang ? '/' . $hrefPathWithoutLang : '' ?>">
    <?php endforeach; ?>
</head>
<body>
