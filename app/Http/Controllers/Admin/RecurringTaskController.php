<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use Illuminate\View\View;
use App\Enums\TaskFrequency;
use Illuminate\Http\Request;
use App\Models\RecurringTask;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\StoreRecurringTaskRequest;
use App\Http\Requests\UpdateRecurringTaskRequest;

class RecurringTaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $recurringTasks = $user->recurringTasks()
            ->with('category')
            ->latest()
            ->paginate();

        $catetegories = $user->categories()->orderBy('name')->get()->pluck('name', 'uuid')->toarray();

        return view('admin.pages.recurring-tasks.index', compact('recurringTasks', 'catetegories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $categories = $request->user()->categories()->orderBy('name')->get();
        $frequencies = TaskFrequency::cases();

        return view('admin.pages.recurring-tasks.create', [
            'recurringTask' => new RecurringTask,
            'categories' => $categories,
            'frequencies' => $frequencies,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRecurringTaskRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->filled('category_uuid')) {
            $category = Category::where('uuid', $request->category_uuid)->first();

            if (! $category || $request->user()->cannot('manage', $category)) {
                throw ValidationException::withMessages([
                    'category_uuid' => 'The given category does not exist.',
                ]);
            }

            $data['category_id'] = $category->id;
        }

        unset($data['category_uuid']);

        $data['frequency_config'] = $this->buildFrequencyConfig($data);

        unset($data['days'] , $data['day_of_month']);

        $request->user()->recurringTasks()->create($data);

        return to_route('recurring-tasks.index')->with('success', 'Recurring task created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RecurringTask $recurringTask): View
    {

        $recurringTask->load('category');

        $categories = $recurringTask->user->categories()->orderBy('name')->get();
        $frequencies = TaskFrequency::cases();

        return view('admin.pages.recurring-tasks.edit', compact('recurringTask', 'categories', 'frequencies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRecurringTaskRequest $request, RecurringTask $recurringTask): RedirectResponse
    {

        $data = $request->validated();

        if ($request->filled('category_uuid')) {
            $category = Category::where('uuid', $request->category_uuid)->first();

            if (! $category || $request->user()->cannot('manage', $category)) {
                throw ValidationException::withMessages([
                    'category_uuid' => 'The given category does not exist.',
                ]);
            }

            $recurringTask->category()->associate($category);
        } else {
            $recurringTask->category()->dissociate();
        }

        unset($data['category_uuid']);

        $data['frequency_config'] = $this->buildFrequencyConfig($data);

        $recurringTask->fill($data);
        $recurringTask->save();

        return to_route('recurring-tasks.index')->with('success', 'Recurring task updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RecurringTask $recurringTask): RedirectResponse
    {
        $recurringTask->delete();

        return to_route('recurring-tasks.index')->with('success', 'Recurring task deleted successfully');
    }

    /**
     * Build the frequency_config array from request data.
     *
     * @return array<string, mixed>|null
     */
    private function buildFrequencyConfig(array $data): ?array
    {
        $frequency = $data['frequency'];

        if ($frequency === TaskFrequency::Weekly->value && isset($data['days'])) {
            return ['days' => $data['days']];
        }

        if ($frequency === TaskFrequency::Monthly->value && isset($data['day_of_month'])) {
            return ['day_of_month' => (int) $data['day_of_month']];
        }

        return null;
    }
}
