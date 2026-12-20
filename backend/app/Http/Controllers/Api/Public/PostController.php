<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Public;

use App\Http\Requests\Public\PostIndexRequest;
use App\Http\Resources\Public\PostResource;
use App\Services\Content\PostService;
use App\Services\Content\PublicContentCache;
use Illuminate\Http\JsonResponse;

final class PostController extends PublicController
{
    public function __construct(
        PublicContentCache $cache,
        private readonly PostService $posts,
    ) {
        parent::__construct($cache);
    }

    public function index(PostIndexRequest $request): JsonResponse
    {
        $category = $request->filled('category') ? $request->string('category')->toString() : null;
        $page = $request->integer('page', 1);
        $perPage = $request->integer('per_page', (int) config('cms.pagination.public_per_page'));

        return $this->cached(
            sprintf('posts:%s:%d:%d', $category ?? '*', $page, $perPage),
            fn () => PostResource::collection($this->posts->paginatePublished($category, $page, $perPage)),
        );
    }

    public function show(string $slug): JsonResponse
    {
        return $this->cached("post:{$slug}", function () use ($slug): ?PostResource {
            $post = $this->posts->findPublishedBySlug($slug);

            return $post ? PostResource::make($post)->withContent() : null;
        });
    }
}
