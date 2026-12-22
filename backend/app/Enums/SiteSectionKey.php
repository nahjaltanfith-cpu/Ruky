<?php

declare(strict_types=1);

namespace App\Enums;

use App\Rules\SiteAsset;
use App\Rules\SiteLink;
use Illuminate\Validation\Rule;

/**
 * The editable parts of the public website. Each part is one row in
 * `site_sections` (a JSON document); its shape is fixed by rules() below.
 * Only keys that have a rule survive validation, so the CMS cannot store
 * anything the site does not read.
 *
 * Text is stored as plain text and escaped by Vue when rendered.
 */
enum SiteSectionKey: string
{
    case Identity = 'identity';
    case About = 'about';
    case Values = 'values';
    case Goals = 'goals';
    case Paths = 'paths';
    case Programs = 'programs';
    case Services = 'services';
    case Governance = 'governance';
    case Board = 'board';
    case Bylaws = 'bylaws';
    case Volunteer = 'volunteer';
    case Donate = 'donate';
    case Contact = 'contact';

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $text = static fn (int $max): array => ['required', 'string', 'max:'.$max];
        $optional = static fn (int $max): array => ['nullable', 'string', 'max:'.$max];
        $icon = ['nullable', 'string', Rule::in(config('cms.icons'))];
        $image = ['nullable', 'string', new SiteAsset('image')];
        $pageHead = ['page_title' => $text(80), 'page_lead' => $optional(400)];
        // A titled list of short cards (volunteer areas, support ways, partnership steps).
        $cards = static fn (string $key, int $min, int $max) => [
            $key => ['required', 'array', 'min:'.$min, 'max:'.$max],
            $key.'.*.title' => $text(80),
            $key.'.*.text' => $text(400),
        ];
        // Fields added after launch: a stored copy without them still saves (the site shows the shipped text).
        $later = static fn (array $rules): array => array_map(static fn (array $r): array => ['sometimes', ...$r], $rules);
        $faq = [
            'faq_title' => $text(80),
            'faq' => ['present', 'array', 'max:12'],
            'faq.*.q' => $text(200),
            'faq.*.a' => $text(1000),
        ];

        return match ($this) {
            self::Identity => [
                'vision' => $text(1000),
                'mission' => $text(1500),
                'mission_short' => $text(1000),
                'aim' => $text(600),
                ...$later(['tagline' => $text(200)]),
            ],
            self::About => [
                'home_lead' => $text(400),
                'home_image' => $image,
                'hero_image' => $image,
                'hero_bg_image' => $image,
                ...$later(['hero_title' => $text(120), 'hero_lead' => $text(400)]),
                ...$pageHead,
                'mission_image' => $image,
                'values_lead' => $optional(200),
                'highlights' => ['present', 'array', 'max:6'],
                'highlights.*.value' => $text(20),
                'highlights.*.label' => $text(80),
            ],
            self::Values => [
                'items' => ['required', 'array', 'min:1', 'max:12'],
                'items.*.title' => $text(60),
                'items.*.text' => $text(300),
            ],
            self::Goals => [
                'image' => $image,
                // Locked to five: the home layout is built around exactly five tiles.
                'items' => ['required', 'array', 'size:5'],
                'items.*.title' => $text(80),
                'items.*.text' => $text(500),
                'items.*.icon' => $icon,
                'items.*.icon_image' => $image,
            ],
            self::Paths => [
                'items' => ['required', 'array', 'size:2'],
                'items.*.key' => ['required', 'string', 'distinct', Rule::in(['people', 'orgs'])],
                'items.*.label' => $text(40),
                'items.*.title' => $text(100),
                'items.*.text' => $text(400),
                'items.*.includes' => ['required', 'array', 'min:1', 'max:10'],
                'items.*.includes.*' => $text(120),
                'items.*.cta_label' => $text(40),
                'items.*.cta_link' => ['required', 'string', new SiteLink],
            ],
            self::Programs => [
                ...$pageHead,
                'items' => ['required', 'array', 'min:1', 'max:12'],
                'items.*.slug' => ['required', 'string', 'distinct', 'regex:/^[a-z0-9-]{1,60}$/'],
                'items.*.title' => $text(80),
                'items.*.audience' => $optional(120),
                'items.*.summary' => $text(500),
                'items.*.points' => ['present', 'array', 'max:8'],
                'items.*.points.*' => $text(160),
                'items.*.tags' => ['present', 'array', 'max:4'],
                'items.*.tags.*' => $text(40),
                'items.*.image' => $image,
                'items.*.image_alt' => $optional(120),
                'items.*.cta_label' => $text(40),
                ...$later([
                    'partner_title' => $text(80),
                    'partner_lead' => $optional(400),
                    ...$cards('partner_steps', 1, 6),
                    'band_text' => $optional(120),
                    'band_title' => $text(120),
                ]),
            ],
            self::Services => [
                ...$pageHead,
                'items' => ['required', 'array', 'min:1', 'max:12'],
                'items.*.title' => $text(80),
                'items.*.text' => $text(400),
                'items.*.tags' => ['present', 'array', 'max:5'],
                'items.*.tags.*' => $text(40),
                'items.*.icon' => $icon,
                'items.*.icon_image' => $image,
                // The request band at the bottom of the page: title, line, button and its questions.
                ...$later([
                    'request_title' => $text(80),
                    'request_text' => $text(300),
                    'request_button' => $text(40),
                    'faq' => ['present', 'array', 'max:12'],
                    'faq.*.q' => $text(200),
                    'faq.*.a' => $text(1000),
                ]),
            ],
            self::Governance => [
                ...$pageHead,
                'folders' => ['present', 'array', 'max:20'],
                'folders.*.id' => ['required', 'string', 'distinct', 'regex:/^[a-z0-9-]{1,40}$/'],
                'folders.*.title' => $text(80),
                'folders.*.text' => $optional(200),
                'folders.*.icon' => $icon,
                'folders.*.coming_soon' => ['required', 'boolean'],
                'folders.*.files' => ['present', 'array', 'max:30'],
                'folders.*.files.*.id' => ['required', 'string', 'regex:/^[a-z0-9-]{1,40}$/'],
                'folders.*.files.*.title' => $text(120),
                'folders.*.files.*.href' => ['required', 'string', new SiteAsset('pdf')],
                'folders.*.files.*.pages' => ['present', 'array', 'max:120'],
                'folders.*.files.*.pages.*' => ['required', 'string', new SiteAsset('image')],
                'folders.*.files.*.size' => ['nullable', 'integer', 'min:0'],
            ],
            self::Board => [
                ...$pageHead,
                'term_label' => $optional(60),
                // Names and roles only: never ID numbers (the board letter stays private).
                'members' => ['required', 'array', 'min:1', 'max:15'],
                'members.*.name' => $text(120),
                'members.*.role' => $text(80),
                'chairman_message' => $text(1500),
                'chairman_image' => $image,
            ],
            self::Bylaws => [
                ...$pageHead,
                'title' => $text(80),
                'text' => $optional(400),
                'document' => ['required', 'array'],
                'document.href' => ['required', 'string', new SiteAsset('pdf')],
                'document.pages' => ['required', 'array', 'min:1', 'max:120'],
                'document.pages.*' => ['required', 'string', new SiteAsset('image')],
                'document.size' => ['nullable', 'integer', 'min:0'],
                'facts' => ['present', 'array', 'max:8'],
                'facts.*.label' => $text(60),
                'facts.*.value' => $text(120),
                'parts' => ['present', 'array', 'max:12'],
                'parts.*' => $text(160),
                ...$faq,
            ],
            self::Volunteer => [
                ...$pageHead,
                'areas_title' => $text(80),
                ...$cards('areas', 1, 8),
                'image' => $image,
                ...$faq,
            ],
            self::Donate => [
                ...$pageHead,
                'ways_title' => $text(80),
                ...$cards('ways', 1, 6),
                'form_title' => $text(80),
                'form_lead' => $optional(400),
                'band_text' => $optional(120),
                'band_title' => $text(120),
            ],
            self::Contact => [
                ...$pageHead,
                'reply_note' => $optional(200),
                // The photo beside the form and the line quoted over it.
                ...$later(['quote' => $text(200), 'image' => $image]),
            ],
        };
    }

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
