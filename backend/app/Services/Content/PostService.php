<?php

declare(strict_types=1);

namespace App\Services\Content;

use App\DTOs\ListFilters;
use App\DTOs\PostData;
use App\Enums\AuditAction;
use App\Enums\ContentStatus;
use App\Enums\Permission;
use App\Models\Post;
use App\Models\User;
use App\Services\Security\AuditLogger;
use App\Services\Security\HtmlSanitizer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

final class PostService
{
    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly SlugGenerator $slugs,
        private readonly AuditLogger $audit,
        private readonly PublicContentCache $cache,
    ) {}

    /**
     * Admin listing. Users who may only edit their own posts see only
     * their own posts (no IDOR through the listing).
     *
     * @return LengthAwarePaginator<int, Post>
     */
    public function paginateFor(User $user, ListFilters $filters): LengthAwarePaginator
    {
        return Post::query()
            ->with(['author:id,name', 'category:id,name,slug', 'featuredMedia'])
            ->unless(
                $user->can(Permission::PostsUpdateAny->value),
                fn (Builder $q) => $q->where('author_id', $user->id),
            )
            ->when($filters->status, fn ($q, ContentStatus $s) => $q->where('status', $s->value))
            ->when($filters->categoryId, fn ($q, int $id) => $q->where('category_id', $id))
            ->when($filters->search, fn ($q, string $s) => $q->where('title', 'like', '%'.addcslashes($s, '%_\\').'%'))
            ->latest('updated_at')
            ->paginate($filters->perPage);
    }

    /** @return LengthAwarePaginator<int, Post> */
    public function paginatePublished(?string $categorySlug, int $page, int $perPage): LengthAwarePaginator
    {
        return Post::query()
            ->published()
            ->with(['category:id,name,slug', 'author:id,name', 'featuredMedia'])
            ->when($categorySlug, fn (Builder $q, string $slug) => $q->whereHas(
                'category',
                fn (Builder $c) => $c->active()->where('slug', $slug),
            ))
            ->latest('published_at')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function findPublishedBySlug(string $slug): ?Post
    {
        return Post::query()
            ->published()
            ->with(['category:id,name,slug', 'author:id,name', 'featuredMedia'])
            ->where('slug', $slug)
            ->first();
    }

    public function create(PostData $data, User $author): Post
    {
        return DB::transaction(function () use ($data, $author): Post {
            $post = new Post($this->attributes($data));
            $post->slug = $this->slugs->unique(Post::class, $data->slug ?? $data->title);
            $post->author()->associate($author);
            $post->save();

            $this->audit->log(AuditAction::Created, $post, null, $post->only(['title', 'slug', 'status']));
            $this->cache->flush();

            return $post;
        });
    }

    public function update(Post $post, PostData $data): Post
    {
        return DB::transaction(function () use ($post, $data): Post {
            $post->fill($this->attributes($data, $post));
            $post->slug = $this->slugs->unique(Post::class, $data->slug ?? $post->slug, $post->id);
            $post->save();

            $this->audit->logChanges(AuditAction::Updated, $post);
            $this->cache->flush();

            return $post;
        });
    }

    public function delete(Post $post): void
    {
        DB::transaction(function () use ($post): void {
            $post->delete();
            $this->audit->log(AuditAction::Deleted, $post);
            $this->cache->flush();
        });
    }

    /** @return array<string, mixed> */
    private function attributes(PostData $data, ?Post $existing = null): array
    {
        return [
            'title' => $this->sanitizer->plain($data->title),
            'category_id' => $data->categoryId,
            'excerpt' => $this->sanitizer->plain($data->excerpt),
            'content' => $this->sanitizer->clean($data->content),
            'status' => $data->status,
            'is_featured' => $data->isFeatured,
            'published_at' => PublishDate::resolve($data->status, $data->publishedAt, $existing?->published_at),
            'featured_media_id' => $data->featuredMediaId,
            'meta_title' => $this->sanitizer->plain($data->metaTitle),
            'meta_description' => $this->sanitizer->plain($data->metaDescription),
        ];
    }
}
