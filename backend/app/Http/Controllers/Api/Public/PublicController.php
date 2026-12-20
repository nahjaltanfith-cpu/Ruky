<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Services\Content\PublicContentCache;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

abstract class PublicController extends Controller
{
    public function __construct(
        protected readonly PublicContentCache $cache,
    ) {}

    /**
     * Serve a public resource from cache; 404 when the resolver finds nothing.
     *
     * @param  Closure(): (JsonResource|null)  $resolve
     */
    protected function cached(string $key, Closure $resolve): JsonResponse
    {
        $payload = $this->cache->remember($key, static function () use ($resolve): ?array {
            $resource = $resolve();

            /** @var array<array-key, mixed>|null */
            return $resource?->response()->getData(true);
        });

        abort_if($payload === null, 404, 'Resource not found.');

        return response()->json($payload);
    }
}
