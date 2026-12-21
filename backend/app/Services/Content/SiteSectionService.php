<?php

declare(strict_types=1);

namespace App\Services\Content;

use App\Enums\AuditAction;
use App\Enums\SiteSectionKey;
use App\Models\SiteSection;
use App\Models\User;
use App\Services\Security\AuditLogger;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final class SiteSectionService
{
    public function __construct(
        private readonly AuditLogger $audit,
        private readonly PublicContentCache $cache,
    ) {}

    /** @return Collection<int, SiteSection> */
    public function all(): Collection
    {
        return SiteSection::query()
            ->with('editor:id,name')
            ->whereIn('key', SiteSectionKey::values())
            ->orderBy('key')
            ->get();
    }

    /**
     * Every section for the public site as { key: data }. A key that has no
     * row yet is left out, and the site falls back to its built-in text.
     *
     * @return array<string, array<string, mixed>>
     */
    public function publicData(): array
    {
        return $this->cache->remember('sections:public', fn (): array => SiteSection::query()
            ->whereIn('key', SiteSectionKey::values())
            ->get(['key', 'data'])
            ->mapWithKeys(fn (SiteSection $s): array => [$s->key => $s->data])
            ->all()) ?? [];
    }

    /** @param  array<string, mixed>  $data  already validated against the key's rules */
    public function update(SiteSectionKey $key, array $data, User $editor): SiteSection
    {
        return DB::transaction(function () use ($key, $data, $editor): SiteSection {
            $section = SiteSection::query()->where('key', $key->value)->lockForUpdate()->first()
                ?? new SiteSection(['key' => $key->value]);
            $isNew = ! $section->exists;

            $section->data = $data;
            $section->updated_by = $editor->id;

            if ($isNew || $section->isDirty('data')) {
                $section->save();
                $isNew
                    ? $this->audit->log(AuditAction::Created, $section, null, ['key' => $key->value])
                    : $this->audit->logChanges(AuditAction::Updated, $section);
                $this->cache->flush();
            }

            return $section->load('editor:id,name');
        });
    }
}
