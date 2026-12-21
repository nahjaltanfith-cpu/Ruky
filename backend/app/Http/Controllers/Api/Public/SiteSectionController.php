<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Services\Content\SiteSectionService;
use Illuminate\Http\JsonResponse;

final class SiteSectionController extends Controller
{
    public function __invoke(SiteSectionService $sections): JsonResponse
    {
        return response()->json(['data' => (object) $sections->publicData()]);
    }
}
