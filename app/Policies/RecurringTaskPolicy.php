<?php

namespace App\Policies;

use App\Models\RecurringTask;
use App\Models\User;

class RecurringTaskPolicy
{
    /**
     * Determine whether the user can manage the recurring task.
     */
    public function manage(User $user, RecurringTask $recurringTask): bool
    {
        return $recurringTask->user()->is($user);
        //return $recurringTask->user_id === $user->id;
    }
}
