<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Task;
use Illuminate\Support\Str;
use App\Enums\TaskFrequency;
use App\Models\RecurringTask;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Builder;

class GenerateRecurringTask extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-recurring-task';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate recurring tasks';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 1: Determine which date we're generating the tasks for (default it to today }
        $targetDate = today();

        // 1: Find all recurring task templates that are within their date and are no not marked as soft deleted
        $recurringTaskQuery = RecurringTask::query()
            ->where(fn (Builder $query) => $query->whereNull('start_date')->orWhere('start_date', '<=', $targetDate))
            ->where(fn (Builder $query) => $query->whereNull('end_date')->orWhere('end_date', '>=', $targetDate))
            ->whereDoesntHave('tasks', fn ($q) => $q->whereDate('task_date', $targetDate));

        $totalRecurringTasks = $recurringTaskQuery->count();

        if (! $totalRecurringTasks) {
            $this->info('No active recurring tasks found');

            return self::FAILURE;
        }

        $this->info('Processing ', $totalRecurringTasks . ' recurring tasks templates.....');

        $created = 0;
        $skipped = 0;

        $recurringTaskQuery->chunkById(
            250,
            function (Collection $recurringTasks) use ($targetDate, &$skipped, &$created): void {
                try {
                    $insertTaskBatch = [];

                    foreach ($recurringTasks as $recurringTask) {
                        try {
                            // For each recurring template, check if we should generate a task for this date based on frequency rules
                            if (! $this->isRecurringTaskDue($recurringTask, $targetDate)) {
                                $skipped++;

                                continue;
                            }

                            $now = new \DateTime;
                            // Create tha task instance
                            $insertTaskBatch[] = [
                                'uuid' => (string) Str::uuid7(),
                                'user_id' => $recurringTask->user_id,
                                'category_id' => $recurringTask->category_id,
                                'title' => $recurringTask->title,
                                'description' => $recurringTask->description,
                                'recurring_task_id' => $recurringTask->id,
                                'task_date' => $targetDate,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        } catch (\Exception $exception) {
                            report($exception);
                        }

                    }

                    if ($insertTaskBatch) {
                        Task::insert($insertTaskBatch);

                        $created += count($insertTaskBatch);
                    }
                } catch (\Exception $exception) {
                    report($exception);
                }
            });

        // Output feedback so we know what happeend

        /** cd /path-to-your-project && php artisan schedule:run*/
        $this->info('Created ' . $created . ' recurring tasks');

        if ($skipped > 0) {
            $this->warn('Skipped ' . $skipped . ' recurring tasks');
        }

        $this->newLine();

        return self::SUCCESS;
    }

    private function isRecurringTaskDue(RecurringTask $recurringTask, Carbon $targetDate): ?bool
    {
        // if frequency == daily  return true , weekdays return true if its weekday or false otherwise
        // if its weekly check the weekly schedule and if its monthly check monthly

        return match ($recurringTask->frequency) {
            TaskFrequency::Daily => true,
            TaskFrequency::Weekdays => $targetDate->isWeekday(),
            TaskFrequency::Weekly => $this->isWeeklyRecurringTaskDue($recurringTask, $targetDate),
            TaskFrequency::Monthly => $this->isMonthlyRecurringTaskDue($recurringTask, $targetDate),

            default => false,

        };
    }

    private function isWeeklyRecurringTaskDue(RecurringTask $recurringTask, Carbon $targetDate): bool
    {
        $config = $recurringTask->frequency_config;

        if (! $config || ! isset($config['days']) || ! is_array($config['days'])) {
            return false;
        }

        return in_array($targetDate->englishDayOfWeek, $config['days'], true);
    }

    private function isMonthlyRecurringTaskDue(RecurringTask $recurringTask, Carbon $targetDate): bool
    {
        $config = $recurringTask->frequency_config;

        if (! $config || ! isset($config['days'])) {
            return false;
        }

        $dayOfMonth = min($config['days'], $targetDate->daysInMonth);

        return $targetDate->day === $dayOfMonth;
    }
}
