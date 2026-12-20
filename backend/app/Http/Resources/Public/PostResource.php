<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Public shape of a post: no IDs, statuses or internal timestamps.
 * `content` is included only on the detail endpoint.
 *
 * @mixin Post
 */
final class PostResource extends JsonResource
{
    private bool $withContent = false;

    public function withContent(): self
    {
        $this->withContent = true;

        return $this;
    }

    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->when($this->withContent, $this->content),
            'is_featured' => $this->is_featured,
            'published_at' => $this->published_at?->toIso8601String(),
            'category' => CategoryResource::make($this->whenLoaded('category')),
            'author' => $this->whenLoaded('author', fn (): ?array => $this->author ? ['name' => $this->author->name] : null),
            'image' => MediaResource::make($this->whenLoaded('featuredMedia')),
            'meta' => [
                'title' => $this->meta_title ?? $this->title,
                'description' => $this->meta_description ?? $this->excerpt,
            ],
        ];
    }
}
