<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Public;

use App\Http\Resources\Public\CategoryResource;
use App\Services\Content\CategoryService;
use App\Services\Content\PublicContentCache;
use Illuminate\Http\JsonResponse;

final class CategoryController extends PublicController
{
    public function __construct(
        PublicContentCache $cache,
        private readonly CategoryService $categories,
    ) {
        parent::__construct($cache);
    }

    public function index(): JsonResponse
    {
        return $this->cached('categories:tree', fn () => CategoryResource::collection($this->categories->publicTree()));
    }

    public function show(string $slug): JsonResponse
    {
        return $this->cached("category:{$slug}", function () use ($slug): ?CategoryResource {
            $category = $this->categories->findActiveBySlug($slug);

            return $category ? CategoryResource::make($category) : null;
        });
    }
}
