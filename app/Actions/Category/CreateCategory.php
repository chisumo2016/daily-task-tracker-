<?php

namespace App\Actions\Category;

use App\Models\Category;
use App\Models\User;
use App\Services\CategoryCacheService;

class CreateCategory
{
    /**
     * Create a new class instance.
     */
    public function __construct(private readonly CategoryCacheService $categoryCacheService)
    {

    }

    public  function execute(array $categoryData, User $user) : Category
    {
        /** @var Category $category*/
       return $user->categories()->create($categoryData);

        $this->categoryCacheService->clear($user->id);

       return  $category;
    }
}
