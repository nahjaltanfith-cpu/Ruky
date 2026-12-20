<?php

declare(strict_types=1);

namespace App\Services\Content;

use Closure;
use Illuminate\Contracts\Cache\Repository as Cache;
use Illuminate\Support\Facades\DB;

/**
 * Cache for public API responses. It stores plain arrays (resolved API
 * resources), never models: the cache store refuses to unserialize PHP
 * objects (config/cache.php serializable_classes = false).
 *
 * Keys carry a version number; any content change bumps the version, so
 * every public entry expires at once without a store that supports tags.
 */
final class PublicContentCache
{
    private const VERSION_KEY = 'public-content:version';

    public function __construct(
        private readonly Cache $cache,
    ) {}

    /**
     * @param  Closure(): (array<array-key, mixed>|null)  $callback
     * @return array<array-key, mixed>|null
     */
    public function remember(string $key, Closure $callback): ?array
    {
        $ttl = (int) config('cms.public_cache_ttl', 600);

        return $this->cache->remember($this->key($key), $ttl, $callback);
    }

    /** Runs after the surrounding transaction commits, so stale data is never re-cached. */
    public function flush(): void
    {
        DB::afterCommit(fn () => $this->cache->forever(self::VERSION_KEY, $this->version() + 1));
    }

    private function key(string $key): string
    {
        return sprintf('public-content:v%d:%s', $this->version(), $key);
    }

    private function version(): int
    {
        return (int) $this->cache->rememberForever(self::VERSION_KEY, static fn (): int => 1);
    }
}
