<?php
/**
 * Cache Builder Script
 *
 * This script scans the /data directory and builds the master_index.json
 * for fast listing page lookups.
 *
 * SECURITY: Protect this script with a secret key or basic auth in production.
 *
 * Usage: /build_cache.php?key=YOUR_SECRET_KEY
 */

declare(strict_types=1);

// Configuration
define('ROOT_PATH', __DIR__);
define('DATA_PATH', ROOT_PATH . '/data');
define('CACHE_PATH', ROOT_PATH . '/cache');

// Secret key for protection (change this in production!)
define('BUILD_KEY', 'change_this_secret_key_in_production');

// Verify access
$providedKey = $_GET['key'] ?? '';

if ($providedKey !== BUILD_KEY) {
    http_response_code(403);
    die('Access denied. Please provide a valid key.');
}

// Set content type
header('Content-Type: application/json');

/**
 * Recursively scan the data directory for experiences
 */
function scanDataDirectory(string $basePath): array
{
    $experiences = [];

    // Get all regions
    $regions = glob($basePath . '/*', GLOB_ONLYDIR);

    foreach ($regions as $regionPath) {
        $region = basename($regionPath);

        // Get all service types in this region
        $serviceTypes = glob($regionPath . '/*', GLOB_ONLYDIR);

        foreach ($serviceTypes as $serviceTypePath) {
            $serviceType = basename($serviceTypePath);

            // Get all experiences in this service type
            $experienceDirs = glob($serviceTypePath . '/*', GLOB_ONLYDIR);

            foreach ($experienceDirs as $experiencePath) {
                $slug = basename($experiencePath);
                $configPath = $experiencePath . '/config.en.json';

                // Skip if no English config exists
                if (!file_exists($configPath)) {
                    continue;
                }

                // Load and parse config
                $json = file_get_contents($configPath);
                $json = mb_convert_encoding($json, 'UTF-8', 'UTF-8');
                $config = json_decode($json, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    error_log("JSON error in {$configPath}: " . json_last_error_msg());
                    continue;
                }

                // Check if active
                $isActive = $config['meta']['is_active'] ?? true;

                // Build experience entry
                $experience = [
                    'slug' => $slug,
                    'region' => $region,
                    'service_type' => $serviceType,
                    'title' => $config['meta']['title'] ?? 'Untitled',
                    'price_label' => $config['meta']['price_label'] ?? '',
                    'capacity' => $config['meta']['capacity'] ?? '',
                    'summary' => $config['content']['summary'] ?? '',
                    'hero_path' => "/data/{$region}/{$serviceType}/{$slug}/hero.jpg",
                    'is_active' => $isActive,
                    'updated_at' => filemtime($configPath)
                ];

                $experiences[] = $experience;
            }
        }
    }

    // Sort by updated_at descending (newest first)
    usort($experiences, function ($a, $b) {
        return $b['updated_at'] <=> $a['updated_at'];
    });

    return $experiences;
}

// Main execution
try {
    $startTime = microtime(true);

    // Ensure cache directory exists
    if (!is_dir(CACHE_PATH)) {
        mkdir(CACHE_PATH, 0755, true);
    }

    // Scan and build index
    $experiences = scanDataDirectory(DATA_PATH);

    // Save to cache file
    $indexPath = CACHE_PATH . '/master_index.json';
    $jsonContent = json_encode($experiences, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    if (file_put_contents($indexPath, $jsonContent) === false) {
        throw new Exception('Failed to write cache file');
    }

    $endTime = microtime(true);
    $duration = round(($endTime - $startTime) * 1000, 2);

    // Return success response
    echo json_encode([
        'success' => true,
        'message' => 'Cache built successfully',
        'stats' => [
            'total_experiences' => count($experiences),
            'active_experiences' => count(array_filter($experiences, fn($e) => $e['is_active'])),
            'cache_file' => $indexPath,
            'build_time_ms' => $duration
        ],
        'experiences' => $experiences
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
