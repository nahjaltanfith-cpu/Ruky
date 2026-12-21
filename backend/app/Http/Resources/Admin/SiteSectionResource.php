<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Models\SiteSection;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin SiteSection */
final class SiteSectionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'key' => $this->key,
            'data' => $this->data,
            'updated_by' => $this->whenLoaded('editor', fn (): ?array => $this->editor
                ? ['id' => $this->editor->id, 'name' => $this->editor->name]
                : null),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
