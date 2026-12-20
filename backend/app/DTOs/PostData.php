<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ContentStatus;
use Carbon\CarbonImmutable;

final readonly class PostData
{
    public function __construct(
        public string $title,
        public ?string $slug,
        public ?int $categoryId,
        public ?string $excerpt,
        public ?string $content,
        public ContentStatus $status,
        public bool $isFeatured,
        public ?CarbonImmutable $publishedAt,
        public ?int $featuredMediaId,
        public ?string $metaTitle,
        public ?string $metaDescription,
    ) {}
}
