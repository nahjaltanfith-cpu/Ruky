<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ListRequest;
use App\Http\Requests\Admin\PageRequest;
use App\Http\Resources\Admin\PageResource;
use App\Models\Page;
use App\Services\Content\PageService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class PageController extends Controller
{
    public function __construct(
        private readonly PageService $pages,
    ) {}

    public function index(ListRequest $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Page::class);

        return PageResource::collection($this->pages->paginate($request->toFilters()));
    }

    public function store(PageRequest $request): PageResource
    {
        return PageResource::make($this->pages->create($request->toData(), $request->user()));
    }

    public function show(Page $page): PageResource
    {
        Gate::authorize('view', $page);

        return PageResource::make($page->load(['author:id,name', 'featuredMedia']));
    }

    public function update(PageRequest $request, Page $page): PageResource
    {
        return PageResource::make($this->pages->update($page, $request->toData()));
    }

    public function destroy(Page $page): Response
    {
        Gate::authorize('delete', $page);
        $this->pages->delete($page);

        return response()->noContent();
    }
}
