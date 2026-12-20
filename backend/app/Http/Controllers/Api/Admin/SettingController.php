<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Http\Resources\Admin\SettingResource;
use App\Models\Setting;
use App\Services\SettingService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

final class SettingController extends Controller
{
    public function __construct(
        private readonly SettingService $settings,
    ) {}

    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Setting::class);

        return SettingResource::collection($this->settings->all());
    }

    public function update(UpdateSettingsRequest $request): AnonymousResourceCollection
    {
        $this->settings->update($request->items());

        return SettingResource::collection($this->settings->all());
    }
}
