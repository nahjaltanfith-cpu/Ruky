<?php

declare(strict_types=1);

namespace App\Services\Security;

use Mews\Purifier\Facades\Purifier;

/** The single place rich text from the CMS is cleaned before it is stored (Stored XSS). */
final class HtmlSanitizer
{
    public function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        $clean = Purifier::clean($html, 'cms');

        return is_string($clean) && trim($clean) !== '' ? $clean : null;
    }

    /** Plain text fields: strip every tag. */
    public function plain(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }

        $text = trim(strip_tags($text));

        return $text === '' ? null : $text;
    }
}
