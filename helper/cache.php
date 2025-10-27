<?php

/**
 * Simple Laravel-like file cache system for plain PHP.
 * Works great on shared hosting (like cPanel).
 */

// -------------------------------------------------
//  CONFIGURATION
// -------------------------------------------------

define('CACHE_PATH', dirname(__DIR__) . '/storage/cache/');

if (!is_dir(CACHE_PATH)) {
    mkdir(CACHE_PATH, 0777, true);
}

// -------------------------------------------------
//  HELPER FUNCTIONS
// -------------------------------------------------

function cache_path(string $key): string
{
    return CACHE_PATH . sha1($key) . '.cache';
}

/**
 * Get cached data by key.
 */
function cache_get(string $key)
{
    $file = cache_path($key);
    if (!file_exists($file)) return null;

    $data = @unserialize(file_get_contents($file));
    if (!is_array($data) || !isset($data['value'], $data['expires'])) return null;

    // Check expiration
    if (time() > $data['expires']) {
        unlink($file);
        return null;
    }

    return $data['value'];
}

/**
 * Save data to cache with expiration.
 */
function cache_put(string $key, $value, int $seconds = 300): void
{
    $file = cache_path($key);
    $data = [
        'key' => $key,
        'expires' => time() + $seconds,
        'value' => $value
    ];
    file_put_contents($file, serialize($data), LOCK_EX);
}

/**
 * Laravel-style "remember" cache.
 */
function cache_remember(string $key, int $seconds, callable $callback)
{
    $value = cache_get($key);
    if ($value !== null) return $value;

    $value = $callback();
    cache_put($key, $value, $seconds);
    return $value;
}

/**
 * Forget (delete) a specific cache key.
 */
function cache_forget(string $key): void
{
    $file = cache_path($key);
    if (file_exists($file)) unlink($file);
}

/**
 * Flush ALL cache files.
 */
function cache_flush(): void
{
    foreach (glob(CACHE_PATH . '*.cache') as $file) {
        unlink($file);
    }
}

/**
 * âœ… Update a specific cache entry without flushing all.
 */
function cache_update(string $key, callable $callback, int $seconds = 300): void
{
    $newValue = $callback();
    cache_put($key, $newValue, $seconds);
}

/**
 * ðŸ§¹ Flush cache entries that start with a given prefix (e.g. 'products_buyer_').
 */
function cache_flush_prefix(string $prefix): void
{
    foreach (glob(CACHE_PATH . '*.cache') as $file) {
        $data = @unserialize(file_get_contents($file));
        if (is_array($data) && isset($data['key']) && str_starts_with($data['key'], $prefix)) {
            unlink($file);
        }
    }
}

function cache_list(): array
{
    $items = [];

    foreach (glob(CACHE_PATH . '*.cache') as $file) {
        $data = @unserialize(file_get_contents($file));
        if (!is_array($data)) continue;

        $items[] = [
            'file' => basename($file),
            'key' => $data['key'] ?? '(unknown)',
            'expires_in' => isset($data['expires']) ? max(0, $data['expires'] - time()) : null,
            'size_kb' => round(filesize($file) / 1024, 2)
        ];
    }

    return $items;
}
