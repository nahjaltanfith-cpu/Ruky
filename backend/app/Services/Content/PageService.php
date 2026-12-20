<?php

declare(strict_types=1);

namespace App\Services\Content;

use App\DTOs\ListFilters;
use App\DTOs\PageData;
use App\Enums\AuditAction;
use App\Enums\ContentStatus;
use App\Models\Page;
use App\Models\User;
use App\Services\Security\AuditLogger;
use App\Services\Security\HtmlSanitizer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class PageService
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly SlugGenerator $slugs,
        private readonly AuditLogger $audit,
        private readonly PublicContentCache $cache,
    ) {}

    /** @return LengthAwarePaginator<int, Page> */
    public function paginate(ListFilters $filters): LengthAwarePaginator
    {
        return Page::query()
            ->with(['author:id,name', 'featuredMedia'])
            ->when($filters->status, fn ($q, ContentStatus $s) => $q->where('status', $s->value))
            ->when($filters->search, fn ($q, string $s) => $q->where('title', 'like', '%'.addcslashes($s, '%_\\').'%'))
            ->latest('updated_at')
            ->paginate($filters->perPage);
    }

    public function findPublishedBySlug(string $slug): ?Page
    {
        return Page::query()
            ->published()
            ->with('featuredMedia')
            ->where('slug', $slug)
            ->first();
    }

    public function create(PageData $data, User $author): Page
    {
        return DB::transaction(function () use ($data, $author): Page {
            $page = new Page($this->attributes($data));
            $page->slug = $this->slugs->unique(Page::class, $data->slug ?? $data->title);
            $page->author()->associate($author);
            $page->save();

            $this->audit->log(AuditAction::Created, $page, null, $page->only(['title', 'slug', 'status']));
            $this->cache->flush();

            return $page;
        });
    }

    public function update(Page $page, PageData $data): Page
    {
        return DB::transaction(function () use ($page, $data): Page {
            $page->fill($this->attributes($data, $page));
            $page->slug = $this->slugs->unique(Page::class, $data->slug ?? $page->slug, $page->id);
            $page->save();

            $this->audit->logChanges(AuditAction::Updated, $page);
            $this->cache->flush();

            return $page;
        });
    }

    public function delete(Page $page): void
    {
        DB::transaction(function () use ($page): void {
            $page->delete();
            $this->audit->log(AuditAction::Deleted, $page);
            $this->cache->flush();
        });
    }

    /** @return array<string, mixed> */
    private function attributes(PageData $data, ?Page $existing = null): array
    {
        return [
            'title' => $this->sanitizer->plain($data->title),
            'excerpt' => $this->sanitizer->plain($data->excerpt),
            'content' => $this->sanitizer->clean($data->content),
            'status' => $data->status,
            'published_at' => PublishDate::resolve($data->status, $data->publishedAt, $existing?->published_at),
            'featured_media_id' => $data->featuredMediaId,
            'meta_title' => $this->sanitizer->plain($data->metaTitle),
            'meta_description' => $this->sanitizer->plain($data->metaDescription),
        ];
    }
}
