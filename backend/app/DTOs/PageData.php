<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ContentStatus;
use Carbon\CarbonImmutable;

final readonly class PageData
{
    public function __construct(
        public string $title,
        public ?string $slug,
        public ?string $excerpt,
        public ?string $content,
        public ContentStatus $status,
        public ?CarbonImmutable $publishedAt,
        public ?int $featuredMediaId,
        public ?string $metaTitle,
        public ?string $metaDescription,
    ) {}
}
