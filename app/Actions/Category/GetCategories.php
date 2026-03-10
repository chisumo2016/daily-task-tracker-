<?php

namespace App\Actions\Category;

use App\Models\Category;
use App\Models\User;
use App\Services\CategoryCacheService;
use Illuminate\Support\Facades\Cache;

class GetCategories
{
    public function __construct(
        private  readonly CategoryCacheService $categoryCacheService)
    {
    }

    public  function execute(int $userId) : array
    {
        //return $user->categories()->orderBy('name')->pluck('name');
        //return $user->categories()->orderBy('name')->pluck('name')->get();

        return $this->categoryCacheService($userId , fn() => Category::query()
            ->where('user_id', $userId)
            ->orderBy('name')
            ->pluck('name')
            ->toArray());
    }
}
