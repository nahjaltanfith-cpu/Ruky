<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Services\SettingService;
use Illuminate\Http\JsonResponse;

final class SettingController extends Controller
{
    public function __invoke(SettingService $settings): JsonResponse
    {
        return response()->json(['data' => (object) $settings->publicValues()]);
    }
}
