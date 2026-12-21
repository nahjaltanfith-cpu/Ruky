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

        // Images. PDFs (governance documents) may be larger: max_document_kb.
        'max_size_kb' => (int) env('CMS_MEDIA_MAX_KB', 5120),
        'max_document_kb' => (int) env('CMS_MEDIA_MAX_DOCUMENT_KB', 20480),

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

    // Icons the CMS can pick for goals, services and governance folders
    // (Lucide names; the frontend registry in shared/icons/registry.ts matches).
    'icons' => [
        'graduation-cap', 'badge-check', 'briefcase', 'lightbulb', 'book-open', 'layers', 'route', 'gauge',
        'users', 'user-check', 'handshake', 'heart-handshake', 'target', 'award', 'trophy', 'chart-line',
        'chart-column', 'clipboard-check', 'file-text', 'file-badge', 'folder', 'folder-open', 'archive',
        'scale', 'shield-check', 'landmark', 'building-2', 'globe', 'compass', 'rocket', 'puzzle', 'sprout',
        'messages-square', 'presentation', 'network', 'calendar-check', 'star', 'flag', 'telescope',
        'scroll-text', 'book-marked', 'wallet', 'receipt', 'settings',
    ],

    // First super admin, created by `php artisan db:seed`. No default password.
    'bootstrap_admin' => [
        'name' => env('ADMIN_NAME', 'Super Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
