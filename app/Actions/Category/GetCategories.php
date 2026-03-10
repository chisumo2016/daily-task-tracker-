<?php

declare(strict_types=1);

namespace App\Actions\Category;

use App\Models\Category;
use Illuminate\Support\Collection;
use App\Services\CategoryCacheService;

class GetCategories
{
    public function __construct(
        private CategoryCacheService $categoryCacheService)
    {
    }

    public function execute(int $userId): Collection
    {
        // return $user->categories()->orderBy('name')->pluck('name');
        // return $user->categories()->orderBy('name')->pluck('name')->get();

        return $this->categoryCacheService->remember(
            $userId,
            fn () => Category::query()
                ->where('user_id', $userId)
                ->orderBy('name')
                ->get(['uuid', 'name'])
        );
    }
}
