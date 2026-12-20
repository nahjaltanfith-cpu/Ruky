<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMediaRequest;
use App\Http\Requests\Admin\UpdateMediaRequest;
use App\Http\Resources\Admin\MediaResource;
use App\Models\Media;
use App\Services\Media\MediaUploadService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

final class MediaController extends Controller
{
    public function __construct(
        private readonly MediaUploadService $media,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Media::class);
        $validated = $request->validate([
            'type' => ['sometimes', 'in:image,application'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return MediaResource::collection($this->media->paginate(
            $validated['type'] ?? null,
            (int) ($validated['per_page'] ?? config('cms.pagination.admin_per_page')),
        ));
    }

    public function store(StoreMediaRequest $request): MediaResource
    {
        $media = $this->media->store($request->file('file'), $request->user(), $request->input('alt_text'));

        return MediaResource::make($media);
    }

    public function show(Media $media): MediaResource
    {
        Gate::authorize('view', $media);

        return MediaResource::make($media->load('uploader:id,name'));
    }

    public function update(UpdateMediaRequest $request, Media $media): MediaResource
    {
        return MediaResource::make($this->media->updateAltText($media, $request->input('alt_text')));
    }

    public function destroy(Media $media): Response
    {
        Gate::authorize('delete', $media);
        $this->media->delete($media);

        return response()->noContent();
    }
}
