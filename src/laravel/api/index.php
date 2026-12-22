<?php

/**
 * Vercel serverless entry point for the Laravel application.
 */

$getEnv = static function (string $key): ?string {
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    return ($value === false || $value === '') ? null : (string) $value;
};

// Only /tmp is writable on Vercel's serverless filesystem.
$storagePath = $getEnv('LARAVEL_STORAGE_PATH') ?? '/tmp/storage';
$viewPath = $getEnv('VIEW_COMPILED_PATH') ?? '/tmp/views';
$logChannel = $getEnv('LOG_CHANNEL') ?? 'stderr';
$bootstrapCachePath = $getEnv('LARAVEL_BOOTSTRAP_CACHE_PATH') ?? '/tmp/bootstrap-cache';

// Laravel writes packages.php/services.php manifests into bootstrap/cache on boot.
// That directory is read-only on Vercel, so redirect all bootstrap caches to /tmp.
// Without this, provider registration fails and surfaces as "Target class [view] does not exist".
foreach ([
    'LARAVEL_STORAGE_PATH' => $storagePath,
    'VIEW_COMPILED_PATH' => $viewPath,
    'LOG_CHANNEL' => $logChannel,
    'APP_PACKAGES_CACHE' => $bootstrapCachePath.'/packages.php',
    'APP_SERVICES_CACHE' => $bootstrapCachePath.'/services.php',
    'APP_CONFIG_CACHE' => $bootstrapCachePath.'/config.php',
    'APP_ROUTES_CACHE' => $bootstrapCachePath.'/routes-v7.php',
    'APP_EVENTS_CACHE' => $bootstrapCachePath.'/events.php',
] as $key => $value) {
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
    putenv($key.'='.$value);
}

foreach ([
    $storagePath,
    $storagePath.'/app/private',
    $storagePath.'/app/public',
    $storagePath.'/framework/cache/data',
    $storagePath.'/framework/cache/locks',
    $storagePath.'/framework/sessions',
    $storagePath.'/framework/views',
    $storagePath.'/logs',
    $viewPath,
    $bootstrapCachePath,
] as $directory) {
    if (! is_dir($directory)) {
        @mkdir($directory, 0775, true);
    }
}

require __DIR__.'/../public/index.php';
