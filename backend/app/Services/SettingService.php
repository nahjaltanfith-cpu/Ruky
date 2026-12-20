<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\AuditAction;
use App\Models\Setting;
use App\Services\Content\PublicContentCache;
use App\Services\Security\AuditLogger;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final class SettingService
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly PublicContentCache $cache,
    ) {}

    /** @return Collection<int, Setting> */
    public function all(): Collection
    {
        return Setting::query()->orderBy('group')->orderBy('key')->get();
    }

    /**
     * Public settings as { group: { key: value } }.
     *
     * @return array<string, array<string, mixed>>
     */
    public function publicValues(): array
    {
        return $this->cache->remember('settings:public', fn (): array => Setting::query()
            ->where('is_public', true)
            ->get(['group', 'key', 'value'])
            ->groupBy('group')
            ->map(fn ($items) => $items->pluck('value', 'key')->all())
            ->all()) ?? [];
    }

    /**
     * Update existing settings only; keys that are not defined are ignored,
     * so the CMS cannot create arbitrary settings or change `is_public`.
     *
     * @param  array<int, array{group: string, key: string, value: mixed}>  $items
     */
    public function update(array $items): void
    {
        DB::transaction(function () use ($items): void {
            foreach ($items as $item) {
                $setting = Setting::query()
                    ->where('group', $item['group'])
                    ->where('key', $item['key'])
                    ->lockForUpdate()
                    ->first();

                if ($setting === null) {
                    continue;
                }

                $setting->value = $item['value'];
                if ($setting->isDirty('value')) {
                    $setting->save();
                    $this->audit->logChanges(AuditAction::Updated, $setting);
                }
            }

            $this->cache->flush();
        });
    }
}
