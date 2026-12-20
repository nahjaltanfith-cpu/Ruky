<?php

declare(strict_types=1);

namespace App\Http\Resources\Public;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Category */
final class CategoryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->whenHas('description'),
            'meta' => $this->when($this->resource->hasAttribute('meta_title'), fn (): array => [
                'title' => $this->meta_title ?? $this->name,
                'description' => $this->meta_description,
            ]),
            'children' => self::collection($this->whenLoaded('children')),
        ];
    }
}
