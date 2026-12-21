<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\SiteSectionKey;
use App\Models\SiteSection;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Starting content of the editable site parts (the text the site shipped with).
 * Runs on every deploy: it only creates missing sections and never overwrites
 * what was edited in the CMS.
 */
final class SiteSectionsSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('data/site-sections.json'));
        $defaults = is_string($json) ? json_decode($json, true, flags: JSON_THROW_ON_ERROR) : null;

        if (! is_array($defaults)) {
            throw new RuntimeException('database/data/site-sections.json could not be read.');
        }

        foreach (SiteSectionKey::cases() as $key) {
            if (isset($defaults[$key->value])) {
                SiteSection::query()->firstOrCreate(['key' => $key->value], ['data' => $defaults[$key->value]]);
            }
        }
    }
}
