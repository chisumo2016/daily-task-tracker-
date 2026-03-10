<?php

namespace App\Actions\Task;

use App\Actions\Category\ResolveCategory;
use App\Models\Task;
use App\Models\User;


readonly class CreateTask
{
    public function __construct(private  readonly  ResolveCategory $resolveCategory)
    {
    }

    public function  execute(array $taskData, User $user): Task
   {
       $taskData['category_id'] = $this->resolveCategory->execute($taskData['category_id'] ?? '', $user);

       /**
        * @var Task
        */
       return$user->tasks()->create($taskData);
   }
}
