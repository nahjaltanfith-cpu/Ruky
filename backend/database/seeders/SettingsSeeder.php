<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

/** Defines the settings the CMS can edit. Existing values are kept. */
final class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            ['group' => 'general', 'key' => 'site_name', 'value' => config('app.name'), 'is_public' => true],
            ['group' => 'general', 'key' => 'site_description', 'value' => null, 'is_public' => true],
            ['group' => 'contact', 'key' => 'email', 'value' => null, 'is_public' => true],
            ['group' => 'contact', 'key' => 'phone', 'value' => null, 'is_public' => true],
            ['group' => 'contact', 'key' => 'address', 'value' => null, 'is_public' => true],
            ['group' => 'social', 'key' => 'links', 'value' => [], 'is_public' => true],
            ['group' => 'seo', 'key' => 'default_meta_description', 'value' => null, 'is_public' => true],
            ['group' => 'notifications', 'key' => 'contact_recipient', 'value' => null, 'is_public' => false],
        ];

        foreach ($definitions as $definition) {
            Setting::query()->firstOrCreate(
                ['group' => $definition['group'], 'key' => $definition['key']],
                ['value' => $definition['value'], 'is_public' => $definition['is_public']],
            );
        }
    }
}
