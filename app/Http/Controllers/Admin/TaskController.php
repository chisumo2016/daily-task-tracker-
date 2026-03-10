<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Category\GetCategories;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;


class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $category = null;

        if ($request->filled('category_uuid')) {
            $category = Category::where('uuid', $request->category_id)->first();

            if (!$category || $request->user()->cannot('manage', $category)) {
                throw ValidationException::withMessages([
                    'category_uuid' => 'The given category does not exist.',
                ]);
            }
        }

        $tasks = $user->tasks()->with('category')
            ->when($request->status === 'completed', fn ($query) =>$query->whereNotNull('completed_at'))
            ->when($request->status === 'incomplete', fn ($query) => $query->whereNull('completed_at'))
            ->when($category, fn ($query) => $query->where('category_id', $category->id))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('task_date', '>=', $request->date_from))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('task_date', '<=', $request->date_to))
            ->latest()
            ->paginate()
            ->withQueryString();

       $categories = $user->categories()->orderBy('name')->get();
       //$categories = $user->categories()->orderBy('name')->pluck('name','id')->toArray();

       //dd($categories);

        return view('admin.pages.tasks.index', compact('tasks', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, GetCategories $getCategories)
    {
        $categories = $getCategories->execute($request->user());

        return view('admin.pages.tasks.create',['categories' => $categories ,'task' => new Task()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        //$request->user()->tasks()->create($request->validated());

        $taskData = $request->validated();

        if ($request->filled('category_uuid')) {
            $category = Category::where('uuid', $request->category_uuid)->first();

            if (!$category || $request->user()->cannot('manage', $category)) {
                throw ValidationException::withMessages([
                    'category_uuid' => 'The given category does not exist.',
                ]);
            }
               $taskData['category_id'] = $category->id;
        }

         unset($taskData['category_uuid']);

         $request->user()->tasks()->create($taskData);

        return to_route('tasks.index')->with('success', 'Task created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Task $task)
    {
        $task->load('category');

        //$categories = $task->user->categories()->orderBy('name')->pluck('name')->get();
        $categories = $request->user()->categories()->orderBy('name')->pluck('name','uuid')->get()->toArray();
        dd($categories);


        return view('admin.pages.tasks.edit', compact('task', 'categories'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $validData = $request->validated();

        $category = null;

        if ($request->filled('category_uuid')) {
            $category = Category::where('uuid', $request->category_uuid)->first();

            if (! $category || $request->user()->cannot('manage', $category)) {
                throw ValidationException::withMessages([
                    'category_uuid' => 'The given category does not exist.',
                ]);
            }
            $task->category()->associate($category);

            unset($validData['category_uuid']);
        }

       // $validData['is_recurring'] = $request->boolean('is_recurring');

        $task->fill($validData);

        $task->save();

        return to_route('tasks.index')->with('success', 'Task updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return to_route('tasks.index')->with('success', 'Task deleted successfully');
    }

    /**
     * Toggle the completion status of a task.
     */
    public function toggle(Task $task): RedirectResponse
    {
        $task->completed_at = $task->completed_at ? null : now();

        $task->save();

        //return  response()->json(['completed' => $task->completed_at !== null]);

        $message = $task->completed_at ? 'Task marked as completed' : 'Task marked as incomplete';

        return back()->with('success', $message);
    }
}
