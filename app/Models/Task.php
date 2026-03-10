<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @property int $id
 * @property string $uuid
 * @property string $title
 * @property string $description
 * @property Carbon $task_date
 * @property Carbon|null $completed_at
 * @property int $user_id
 * @property int|null $category_id
 * @property int|null $recurring_task_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read \App\Models\Category|null $category
 * @property-read \App\Models\RecurringTask|null $recurringTask
 * @property-read \App\Models\User $user
 *
 * @method static Builder<static>|Task newModelQuery()
 * @method static Builder<static>|Task newQuery()
 * @method static Builder<static>|Task query()
 * @method static Builder<static>|Task whereCategoryId($value)
 * @method static Builder<static>|Task whereCompletedAt($value)
 * @method static Builder<static>|Task whereCreatedAt($value)
 * @method static Builder<static>|Task whereDescription($value)
 * @method static Builder<static>|Task whereId($value)
 * @method static Builder<static>|Task whereRecurringTaskId($value)
 * @method static Builder<static>|Task whereTaskDate($value)
 * @method static Builder<static>|Task whereTitle($value)
 * @method static Builder<static>|Task whereUpdatedAt($value)
 * @method static Builder<static>|Task whereUserId($value)
 * @method static Builder<static>|Task whereUuid($value)
 *
 * @mixin \Eloquent
 */
class Task extends Model
{
    use HasFactory;
    use HasUuids;

    protected $fillable = [
        'title',
        'user_id',
        'recurring_task_id',
        'description',
        'task_date',
        'category_id',
    ];

    public function uniqueIds(): array
    {
        return ['uuid'];
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'task_date' => 'datetime',
        ];
    }

    /**
     * Task belong to a user  - inverse 1: m
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /***
     * Task belong to category
    */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function recurringTask(): BelongsTo
    {
        return $this->belongsTo(RecurringTask::class);
    }
}
