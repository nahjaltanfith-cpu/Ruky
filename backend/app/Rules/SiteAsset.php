<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * A file the public site may show or link to. Only two places are allowed:
 *  - CMS uploads, as a site-relative path: /storage/media/2026/12/<uuid>.webp
 *  - documents shipped with the site build: /docs/...
 * Relative paths keep working when the domain changes, and no outside URL
 * (or javascript:/data: URL) can ever be stored.
 */
final class SiteAsset implements ValidationRule
{
    private const EXTENSIONS = [
        'image' => 'jpg|jpeg|png|webp|gif|avif',
        'pdf' => 'pdf',
    ];

    /** @param  'image'|'pdf'  $kind */
    public function __construct(
        private readonly string $kind,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $ext = self::EXTENSIONS[$this->kind];
        $pattern = '#^/(storage/media/\d{4}/\d{2}/[0-9a-f-]{36}|docs/[A-Za-z0-9_\-/]+)\.('.$ext.')$#';

        if (! is_string($value) || str_contains($value, '..') || preg_match($pattern, $value) !== 1) {
            $fail($this->kind === 'pdf' ? 'Choose a PDF uploaded to the site.' : 'Choose an image uploaded to the site.');
        }
    }
}
