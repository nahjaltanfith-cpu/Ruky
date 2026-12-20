<?php

declare(strict_types=1);

return [

    // Seconds a public API response stays in cache. Any content change in
    // the CMS clears the whole public cache (see PublicContentCache).
    'public_cache_ttl' => (int) env('CMS_PUBLIC_CACHE_TTL', 600),

    // Browser/CDN cache for public API responses (Cache-Control max-age).
    'public_http_max_age' => (int) env('CMS_PUBLIC_HTTP_MAX_AGE', 60),

    'pagination' => [
        'public_per_page' => 12,
        'admin_per_page' => 20,
        'max_per_page' => 100,
    ],

    'media' => [
        'disk' => env('CMS_MEDIA_DISK', 'media'),

        'max_size_kb' => (int) env('CMS_MEDIA_MAX_KB', 5120),

        'max_image_dimension' => 6000,

        // Detected MIME type (from file bytes) => extension used on disk.
        // SVG is deliberately absent: it can carry scripts (Stored XSS).
        'allowed_types' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            'image/avif' => 'avif',
            'application/pdf' => 'pdf',
        ],
    ],

    // First super admin, created by `php artisan db:seed`. No default password.
    'bootstrap_admin' => [
        'name' => env('ADMIN_NAME', 'Super Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
