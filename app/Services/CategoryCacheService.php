<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Cache\CacheManager;
use Illuminate\Support\Collection;

readonly class CategoryCacheService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private CacheManager $cache)
    {
        //
    }

    /**
     * @param  Closure(): array  $callback
     * @return array
     */
    public function remember(int $userId, \Closure $callback): Collection
    {
        return $this->cache->remember(
            $this->getKey($userId),
            3600,
            $callback);
    }

    public function getKey(int $userId): string
    {
        return 'categories.user.' . $userId;
    }

    public function clear(int $userId)
    {
        return $this->cache->forget($this->getKey($userId));
    }
}
