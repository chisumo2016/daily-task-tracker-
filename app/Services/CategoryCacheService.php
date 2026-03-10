<?php

namespace App\Services;

use Illuminate\Cache\CacheManager;
use Illuminate\Support\Facades\Cache;

readonly class CategoryCacheService
{
    /**
     * Create a new class instance.
     */
    public function __construct( private  CacheManager $cache)
    {
        //
    }

    /**
     * @param int $userId
     * @param Closure(): array $callback
     * @return array
     */
    public function remember(int $userId, \Closure $callback) : array
    {
          return $this->cache->remember($this->getKey($userId),  3600 ,$callback);
    }

    public  function getKey(int $userId): string
    {
        return  'categories.user.' . $userId;
    }

    public function clear(int $id)
    {
        return $this->cache->forget($this->getKey($id));
    }
}
