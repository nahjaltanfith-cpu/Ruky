<?php

declare(strict_types=1);

namespace App\Services\Content;

use App\Enums\ContentStatus;
use Carbon\CarbonInterface;

final class PublishDate
{
    /**
     * Published content keeps its first publish date unless a new one is
     * given; publishing without a date means "now".
     */
    public static function resolve(
        ContentStatus $status,
        ?CarbonInterface $requested,
        ?CarbonInterface $current,
    ): ?CarbonInterface {
        if ($requested !== null) {
            return $requested;
        }

        if ($status === ContentStatus::Published) {
            return $current ?? now();
        }

        return $current;
    }
}
