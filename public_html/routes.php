<?php
/**
 * Router - URL handling logic
 */

declare(strict_types=1);

class Router
{
    private string $lang = DEFAULT_LANGUAGE;
    private array $pageData = [];

    /**
     * Dispatch the request to the appropriate handler
     */
    public function dispatch(string $uri): void
    {
        // Home page
        if ($uri === '' || $uri === '/') {
            $this->redirectToLanguage();
            return;
        }

        // Parse URI segments
        $segments = $this->parseUri($uri);

        if (empty($segments)) {
            $this->render404();
            return;
        }

        // First segment should be language
        $this->lang = $this->validateLanguage($segments[0] ?? '');

        // Route based on segment count
        $segmentCount = count($segments);

        switch ($segmentCount) {
            case 1:
                // /{lang} - Home page in specific language
                $this->renderHome();
                break;

            case 2:
                // /{lang}/services or /{lang}/contact
                $this->handleStaticPage($segments[1]);
                break;

            case 3:
                // /{lang}/experiences/{region} - Listing page
                if ($segments[1] === 'experiences') {
                    $this->renderListing($segments[2]);
                } else {
                    $this->render404();
                }
                break;

            case 4:
                // /{lang}/{region}/{service_type}/{slug} - Experience detail
                $this->renderExperience($segments[1], $segments[2], $segments[3]);
                break;

            default:
                $this->render404();
        }
    }

    /**
     * Parse and sanitize URI segments
     */
    private function parseUri(string $uri): array
    {
        $uri = trim($uri, '/');

        if (empty($uri)) {
            return [];
        }

        $segments = explode('/', $uri);

        // Sanitize each segment
        return array_map([$this, 'sanitizeSegment'], $segments);
    }

    /**
     * Sanitize a URL segment to prevent directory traversal
     */
    private function sanitizeSegment(string $segment): string
    {
        // Remove dangerous characters and patterns
        $segment = str_replace(['..', '/', '\\', "\0"], '', $segment);

        // Only allow alphanumeric, hyphens, and underscores
        $segment = preg_replace('/[^a-zA-Z0-9\-_]/', '', $segment);

        return strtolower($segment);
    }

    /**
     * Validate and return language code
     */
    private function validateLanguage(string $lang): string
    {
        if (in_array($lang, SUPPORTED_LANGUAGES, true)) {
            return $lang;
        }

        return DEFAULT_LANGUAGE;
    }

    /**
     * Redirect to default language home
     */
    private function redirectToLanguage(): void
    {
        // Detect browser language preference
        $browserLang = $this->detectBrowserLanguage();
        header("Location: " . BASE_URL . "/{$browserLang}", true, 302);
        exit;
    }

    /**
     * Detect browser language from Accept-Language header
     */
    private function detectBrowserLanguage(): string
    {
        $acceptLang = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';

        foreach (SUPPORTED_LANGUAGES as $lang) {
            if (stripos($acceptLang, $lang) !== false) {
                return $lang;
            }
        }

        return DEFAULT_LANGUAGE;
    }

    /**
     * Load JSON config file for an experience
     */
    private function loadExperienceConfig(string $region, string $serviceType, string $slug): ?array
    {
        $configPath = sprintf(
            '%s/%s/%s/%s/config.%s.json',
            DATA_PATH,
            $region,
            $serviceType,
            $slug,
            $this->lang
        );

        if (!file_exists($configPath)) {
            // Fallback to English
            $configPath = sprintf(
                '%s/%s/%s/%s/config.en.json',
                DATA_PATH,
                $region,
                $serviceType,
                $slug
            );

            if (!file_exists($configPath)) {
                return null;
            }
        }

        $json = file_get_contents($configPath);

        if ($json === false) {
            return null;
        }

        // Force UTF-8 encoding
        $json = mb_convert_encoding($json, 'UTF-8', 'UTF-8');

        $data = json_decode($json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("JSON parse error in {$configPath}: " . json_last_error_msg());
            return null;
        }

        // Add computed paths
        $basePath = BASE_URL . "/data/{$region}/{$serviceType}/{$slug}";
        $data['_paths'] = [
            'hero' => $basePath . '/hero.jpg',
            'gallery' => $basePath . '/gallery',
            'base' => $basePath
        ];

        return $data;
    }

    /**
     * Load master index from cache
     */
    private function loadMasterIndex(): array
    {
        $indexPath = CACHE_PATH . '/master_index.json';

        if (!file_exists($indexPath)) {
            return [];
        }

        $json = file_get_contents($indexPath);
        $data = json_decode($json, true);

        return $data ?? [];
    }

    /**
     * Render the home page
     */
    private function renderHome(): void
    {
        $this->pageData = [
            'lang' => $this->lang,
            'page_title' => 'Luxury Experiences',
            'featured' => $this->getFeaturedExperiences()
        ];

        include TEMPLATES_PATH . '/home.php';
    }

    /**
     * Handle static pages
     */
    private function handleStaticPage(string $page): void
    {
        $allowedPages = ['services', 'contact', 'about'];

        if (!in_array($page, $allowedPages, true)) {
            $this->render404();
            return;
        }

        $this->pageData = [
            'lang' => $this->lang,
            'page_title' => ucfirst($page)
        ];

        $templatePath = TEMPLATES_PATH . "/{$page}.php";

        if (file_exists($templatePath)) {
            include $templatePath;
        } else {
            $this->render404();
        }
    }

    /**
     * Render listing page for a region
     */
    private function renderListing(?string $region = null): void
    {
        $index = $this->loadMasterIndex();

        // Filter by region if specified
        if ($region) {
            $index = array_filter($index, function ($item) use ($region) {
                return ($item['region'] ?? '') === $region;
            });
        }

        $this->pageData = [
            'lang' => $this->lang,
            'page_title' => $region ? ucfirst($region) . ' Experiences' : 'All Experiences',
            'region' => $region,
            'experiences' => array_values($index)
        ];

        include TEMPLATES_PATH . '/listing.php';
    }

    /**
     * Render experience detail page
     */
    private function renderExperience(string $region, string $serviceType, string $slug): void
    {
        $config = $this->loadExperienceConfig($region, $serviceType, $slug);

        if ($config === null) {
            $this->render404();
            return;
        }

        // Check if experience is active
        if (!($config['meta']['is_active'] ?? true)) {
            $this->render404();
            return;
        }

        $this->pageData = [
            'lang' => $this->lang,
            'page_title' => $config['meta']['title'] ?? 'Experience',
            'experience' => $config,
            'region' => $region,
            'service_type' => $serviceType
        ];

        include TEMPLATES_PATH . '/experience-detail.php';
    }

    /**
     * Get featured experiences for home page
     */
    private function getFeaturedExperiences(): array
    {
        $index = $this->loadMasterIndex();

        // Return first 6 active experiences
        $featured = array_filter($index, function ($item) {
            return $item['is_active'] ?? true;
        });

        return array_slice($featured, 0, 6);
    }

    /**
     * Render 404 error page
     */
    private function render404(): void
    {
        http_response_code(404);

        $this->pageData = [
            'lang' => $this->lang,
            'page_title' => 'Page Not Found'
        ];

        include TEMPLATES_PATH . '/404.php';
    }

    /**
     * Get current language
     */
    public function getLang(): string
    {
        return $this->lang;
    }

    /**
     * Get page data
     */
    public function getPageData(): array
    {
        return $this->pageData;
    }
}

/**
 * Helper function to get asset URL
 */
function asset(string $path): string
{
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

/**
 * Helper function to generate URL
 */
function url(string $path, ?string $lang = null): string
{
    global $router;
    $lang = $lang ?? ($router?->getLang() ?? DEFAULT_LANGUAGE);
    $path = ltrim($path, '/');
    return BASE_URL . '/' . $lang . ($path ? '/' . $path : '');
}

/**
 * Helper function to generate language-switched URL for current page
 */
function langUrl(string $targetLang): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $uri = strtok($uri, '?'); // Remove query string
    $uri = rtrim($uri, '/');

    // Use regex to find and replace the language code in the URL
    // Pattern: BASE_URL followed by /lang where lang is 2 letters
    $pattern = '#^' . preg_quote(BASE_URL, '#') . '/([a-z]{2})(/.*)?$#';

    if (preg_match($pattern, $uri, $matches)) {
        // URL has a language code - replace it
        $rest = $matches[2] ?? '';
        return BASE_URL . '/' . $targetLang . $rest;
    }

    // No language in URL or doesn't match pattern - just append language to BASE_URL
    return BASE_URL . '/' . $targetLang;
}

/**
 * Helper function to escape output
 */
function e(string $string): string
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
