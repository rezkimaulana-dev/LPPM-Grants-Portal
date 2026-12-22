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

foreach ([
    'LARAVEL_STORAGE_PATH' => $storagePath,
    'VIEW_COMPILED_PATH' => $viewPath,
    'LOG_CHANNEL' => $logChannel,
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
] as $directory) {
    if (! is_dir($directory)) {
        @mkdir($directory, 0775, true);
    }
}

require __DIR__.'/../public/index.php';
