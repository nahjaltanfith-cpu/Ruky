<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ContentStatus;

/** Filters shared by admin listing endpoints. */
final readonly class ListFilters
{
    public const MAX_PER_PAGE = 100;

    public function __construct(
        public ?string $search = null,
        public ?ContentStatus $status = null,
        public ?int $categoryId = null,
        public int $perPage = 20,
    ) {}
}
