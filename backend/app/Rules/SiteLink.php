<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** A button target: a page of this site (/programs, /contact?type=program) or an https:// address. */
final class SiteLink implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $internal = is_string($value) && preg_match('#^/(?!/)[A-Za-z0-9\-_/]*(\?[A-Za-z0-9\-_=&]*)?(\#[A-Za-z0-9\-_]*)?$#', $value) === 1;
        $external = is_string($value) && strlen($value) <= 500 && preg_match('#^https://[^\s<>"\']+$#', $value) === 1;

        if (! $internal && ! $external) {
            $fail('Choose a page of the site or an address that starts with https://.');
        }
    }
}
