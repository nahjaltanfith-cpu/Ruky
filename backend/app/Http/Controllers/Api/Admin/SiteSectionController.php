<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSiteSectionRequest;
use App\Http\Resources\Admin\SiteSectionResource;
use App\Models\SiteSection;
use App\Services\Content\SiteSectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

final class SiteSectionController extends Controller
{
    public function __construct(
        private readonly SiteSectionService $sections,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', SiteSection::class);

        return SiteSectionResource::collection($this->sections->all());
    }

    /** Always 200: saving a section replaces it, even the first time it is stored. */
    public function update(UpdateSiteSectionRequest $request): JsonResponse
    {
        $section = $this->sections->update($request->sectionKey(), $request->sectionData(), $request->user());

        // Wrapped by hand: the resource has its own `data` field, so Laravel would skip the wrapper.
        return response()->json(['data' => SiteSectionResource::make($section)->resolve($request)]);
    }
}
