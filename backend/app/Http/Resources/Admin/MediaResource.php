<?php

declare(strict_types=1);

namespace App\Http\Resources\Admin;

use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Server paths and disk names are never exposed, only the public URL.
 *
 * @mixin Media
 */
final class MediaResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'url' => $this->url,
            'original_name' => $this->original_name,
            'mime_type' => $this->mime_type,
            'size' => $this->size,
            'width' => $this->width,
            'height' => $this->height,
            'alt_text' => $this->alt_text,
            'uploaded_by' => $this->whenLoaded('uploader', fn (): ?array => $this->uploader
                ? ['id' => $this->uploader->id, 'name' => $this->uploader->name]
                : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
