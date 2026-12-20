<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Public;

use App\Http\Resources\Public\PageResource;
use App\Services\Content\PageService;
use App\Services\Content\PublicContentCache;
use Illuminate\Http\JsonResponse;

final class PageController extends PublicController
{
    public function __construct(
        PublicContentCache $cache,
        private readonly PageService $pages,
    ) {
        parent::__construct($cache);
    }

    public function show(string $slug): JsonResponse
    {
        return $this->cached("page:{$slug}", function () use ($slug): ?PageResource {
            $page = $this->pages->findPublishedBySlug($slug);

            return $page ? PageResource::make($page) : null;
        });
    }
}
