<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\SiteSectionKey;
use App\Models\SiteSection;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Starting content of the editable site parts (the text the site shipped with).
 * Runs on every deploy: it creates missing sections, and adds to an existing
 * section any field it does not hold yet (a field added after launch, e.g. the
 * home hero headline), with its shipped value. It never overwrites a field
 * that is already stored, so what was edited in the CMS stays.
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
            $shipped = $defaults[$key->value] ?? null;
            if (! is_array($shipped)) {
                continue;
            }

            $section = SiteSection::query()->firstOrCreate(['key' => $key->value], ['data' => $shipped]);
            if ($section->wasRecentlyCreated) {
                continue;
            }

            $stored = is_array($section->data) ? $section->data : [];
            $missing = array_diff_key($shipped, $stored);
            if ($missing !== []) {
                $section->data = [...$stored, ...$missing];
                $section->save();
            }
        }
    }
}
