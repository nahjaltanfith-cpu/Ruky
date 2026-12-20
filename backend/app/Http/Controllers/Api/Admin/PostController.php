<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListRequest;
use App\Http\Requests\Admin\PostRequest;
use App\Http\Resources\Admin\PostResource;
use App\Models\Post;
use App\Services\Content\PostService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class PostController extends Controller
{
    public function __construct(
        private readonly PostService $posts,
    ) {}

    public function index(ListRequest $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Post::class);

        return PostResource::collection($this->posts->paginateFor($request->user(), $request->toFilters()));
    }

    public function store(PostRequest $request): PostResource
    {
        return PostResource::make($this->posts->create($request->toData(), $request->user()));
    }

    public function show(Post $post): PostResource
    {
        Gate::authorize('view', $post);

        return PostResource::make($post->load(['author:id,name', 'category:id,name,slug', 'featuredMedia']));
    }

    public function update(PostRequest $request, Post $post): PostResource
    {
        return PostResource::make($this->posts->update($post, $request->toData()));
    }

    public function destroy(Post $post): Response
    {
        Gate::authorize('delete', $post);
        $this->posts->delete($post);

        return response()->noContent();
    }
}
